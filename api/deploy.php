<?php
/**
 * Newton Academy - Automatic Deployment Webhook
 * Enables instant continuous deployment from GitHub to the live Ubuntu/Nginx server.
 * 
 * Usage:
 * URL: https://apply.newtoncore.com/api/deploy.php?secret=NewtonDeploy2026!
 * Payload: GitHub Webhook (Push event) or direct browser trigger
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

// Secret token for authorized deployments
$secretToken = defined('DEPLOY_SECRET') ? DEPLOY_SECRET : 'NewtonDeploy2026!';

// Check Authorization: query param or header
$authProvided = $_GET['secret'] ?? $_POST['secret'] ?? '';

// Also check GitHub webhook signature header if configured
$githubSignature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

$isAuthorized = false;
if (!empty($authProvided) && hash_equals($secretToken, $authProvided)) {
    $isAuthorized = true;
} elseif (!empty($githubSignature)) {
    $rawPayload = file_get_contents('php://input');
    $expectedSignature = 'sha256=' . hash_hmac('sha256', $rawPayload, $secretToken);
    if (hash_equals($expectedSignature, $githubSignature)) {
        $isAuthorized = true;
    }
}

if (!$isAuthorized) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized: Invalid or missing deployment secret.'
    ]);
    exit;
}

// Move to project root directory
$projectDir = realpath(__DIR__ . '/..');
chdir($projectDir);

// Execute git pull with safe.directory override to prevent dubious ownership errors across web server users
$output = [];
$returnCode = 0;
$command = 'git -c safe.directory=* pull origin main 2>&1';

exec($command, $output, $returnCode);

// Reset PHP OPcache so latest changes take effect immediately
if (function_exists('opcache_reset')) {
    @opcache_reset();
}

$outputStr = implode("\n", $output);
$isSuccess = ($returnCode === 0);

// Log deployment to data folder if available
$logDir = __DIR__ . '/../data';
if (is_dir($logDir) && is_writable($logDir)) {
    $logEntry = sprintf(
        "[%s] Deploy %s - IP: %s\n%s\n--------------------\n",
        date('Y-m-d H:i:s'),
        $isSuccess ? 'SUCCESS' : 'FAILED',
        $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
        $outputStr
    );
    @file_put_contents($logDir . '/deploy.log', $logEntry, FILE_APPEND);
}

echo json_encode([
    'success' => $isSuccess,
    'timestamp' => date('c'),
    'directory' => $projectDir,
    'output' => $output,
    'message' => $isSuccess ? 'Deployment successful! Code is up to date.' : 'Git pull exited with non-zero status.'
], JSON_PRETTY_PRINT);
