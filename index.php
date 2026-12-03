<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>From Skills to Income | Virtual Conference by <?php echo ACADEMY_NAME; ?></title>
    <!-- Favicon & Social Meta -->
    <link rel="icon" type="image/jpeg" href="assets/favicon.jpg">
    <link rel="apple-touch-icon" href="assets/favicon.jpg">
    <meta property="og:title" content="Digital and Financial Literacy Conference - Newton Academy">
    <meta property="og:description" content="A premier virtual conference curated for ambitious women ready to transform their skills into sustainable income, powerful brands, and AI-driven growth.">
    <meta property="og:image" content="assets/favicon.jpg">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        heading: ['Poppins', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            bg: '#f1f5f9',
                            50: '#f0f9f8',
                            100: '#d9f0ee',
                            200: '#b6e2de',
                            300: '#86cec8',
                            400: '#4fb2ab',
                            500: '#007771',
                            600: '#005f5a',
                            700: '#004d49',
                            800: '#003e3b',
                            900: '#002f2d',
                            950: '#001a19',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .brand-shadow {
            box-shadow: 0 20px 40px -15px rgba(0, 95, 90, 0.15);
        }
        .gold-glow {
            box-shadow: 0 10px 30px -8px rgba(245, 158, 11, 0.35);
        }
        .app-touch-tap {
            -webkit-tap-highlight-color: transparent;
        }
    
        p {
            line-height: 1.65 !important;
        }
        .prose-readable {
            line-height: 1.65 !important;
        }
        .heading-highlight {
            text-decoration-color: #f59e0b;
            text-underline-offset: 8px;
        }
        .animate-border-spin {
        animation: borderSpin 4s linear infinite;
    }
    @keyframes borderSpin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .curvy-underline-path {
        stroke-dasharray: 300;
        stroke-dashoffset: 300;
        animation: curvyLoop 3.2s cubic-bezier(0.45, 0, 0.2, 1) infinite;
    }
    @keyframes curvyLoop {
        0% { stroke-dashoffset: 300; opacity: 0.35; }
        38% { stroke-dashoffset: 0; opacity: 1; }
        72% { stroke-dashoffset: 0; opacity: 1; }
        100% { stroke-dashoffset: -300; opacity: 0.35; }
    }
</style>
    <link rel="stylesheet" href="assets/css/animations.css">
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2445154982353284');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=2445154982353284&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
</head>
<body class="bg-white text-[#1e293b] font-sans antialiased selection:bg-[#005f5a] selection:text-white">

    <header class="border-b-2 border-amber-400/70 bg-gradient-to-r from-[#003835] via-[#004d49] to-[#005f5a] shadow-md md:sticky md:top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 flex items-center justify-between gap-3">
            <a href="index.php" class="flex items-center shrink-0">
                <img src="assets/logo.png" alt="<?php echo ACADEMY_NAME; ?>" class="h-8 sm:h-11 w-auto max-w-[135px] sm:max-w-none object-contain brightness-0 invert">
            </a>

            <!-- Quick Action Button -->
            <div class="flex items-center gap-5 shrink-0">
                <nav class="hidden sm:flex items-center gap-5 text-xs font-semibold text-teal-100">
                    <a href="#tracks" class="hover:text-amber-300 transition-colors">Tracks</a>
                    <a href="#register" class="hover:text-amber-300 transition-colors">Free Pass</a>
                    <a href="scholarship.php" class="hover:text-amber-300 transition-colors">Scholarship</a>
                </nav>
                <a href="#register" class="bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 hover:from-amber-600 hover:to-yellow-500 text-slate-950 font-black text-[11px] sm:text-xs px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full gold-glow transition-all transform active:scale-95 text-center whitespace-nowrap">
                    Reserve Pass
                </a>
            </div>
        </div>
    </header>

    <!-- HERO SECTION: High-Converting AIDA Layout -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-x-12 lg:gap-y-6 items-start">
            
            <!-- Left Row 1: Psychological Headline & Conference Flyer Graphic -->
            <div class="lg:col-span-7 lg:col-start-1 lg:row-start-1 space-y-5 pt-1 order-1">
                
                <div class="text-center">
                    <h1 class="text-3xl sm:text-5xl lg:text-[3.1rem] font-extrabold text-slate-900 tracking-tight leading-[1.12] text-center">
                        Stop Entering Another Year Underpaid: <span class="bg-gradient-to-r from-[#005f5a] via-teal-700 to-[#004d49] text-transparent bg-clip-text">Discover How You Can Make the Best Out of Your Skills,</span> Your Brand &amp; <span class="bg-gradient-to-r from-amber-600 via-amber-500 to-yellow-600 text-transparent bg-clip-text">AI Before 2027</span>
                    </h1>
                    <svg class="mx-auto w-56 sm:w-80 h-5 mt-2 block overflow-visible" viewBox="0 0 280 22" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="headlineCurveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#005f5a" />
                                <stop offset="50%" stop-color="#f59e0b" />
                                <stop offset="100%" stop-color="#0d9488" />
                            </linearGradient>
                        </defs>
                        <path class="curvy-underline-path" d="M8 14 C 55 3, 95 21, 145 11 C 195 1, 235 19, 272 8" stroke="url(#headlineCurveGrad)" stroke-width="4" stroke-linecap="round" />
                    </svg>
                </div>

                <!-- Official Conference Flyer Graphic -->
                <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white brand-shadow max-w-md mx-auto lg:max-w-none">
                    <picture>
                        <source srcset="assets/images/conference_flyer_dec19.webp" type="image/webp">
                        <img src="assets/images/conference_flyer_dec19.png" alt="Newton Academy From Skill to Income Conference — 19th Dec 2026 Live Online" width="1080" height="1349" loading="eager" fetchpriority="high" decoding="async" class="w-full h-auto block">
                    </picture>
                </div>

                <!-- Mobile Jump Nudge directly into Form -->
                <div class="lg:hidden text-center pt-1">
                    <a href="#register" class="inline-flex items-center gap-2 bg-[#005f5a] hover:bg-[#004d49] text-white font-extrabold text-xs sm:text-sm px-5 py-2.5 rounded-full shadow-lg transition-all active:scale-95">
                        <span>👇 Register Below in 30 Seconds (Free Pass)</span>
                    </a>
                </div>

            </div>

            <!-- Left Row 2 (Appears after Form on Mobile): Subheadings, Tracks & Virtual Preview -->
            <div class="lg:col-span-7 lg:col-start-1 lg:row-start-2 space-y-6 order-3">

                <p class="text-xs sm:text-sm md:text-base lg:text-lg text-slate-600 leading-relaxed font-normal">
                    A premier virtual gathering curated for ambitious women who are done being undervalued in this economy. Join leading female founders, growth architects, and AI practitioners to learn how to turn your expertise into consistent revenue, build an authoritative brand, and execute at 5x speed using modern Artificial Intelligence.
                </p>

                <!-- Inclusivity & Convener Card -->
                <div class="border-l-4 border-amber-500 pl-4 py-3 bg-white rounded-r-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs sm:text-sm text-slate-700 font-sans leading-relaxed">
                        Curated primarily for ambitious women navigating today's economic climate, while warmly welcoming all visionary builders ready to upgrade their commercial leverage.
                    </p>
                    <p class="text-[11px] text-slate-500 font-sans mt-1.5 font-bold">
                        Hosted &amp; Convened by Newton Academy
                    </p>
                </div>

                <!-- Three Transformational Tracks (App-style Cards) -->
                <div id="tracks" class="space-y-3 pt-2">
                    <div class="flex items-start gap-3.5 bg-white p-4 rounded-2xl border border-slate-200/90 brand-shadow">
                        <div class="w-7 h-7 rounded-full bg-teal-50 text-[#005f5a] border border-teal-200 flex items-center justify-center font-bold text-xs mt-0.5 shrink-0">
                            ✓
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Personal & Commercial Brand Authority</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Move from being invisible to being sought after. Learn how leading women package their brilliance, position themselves on social platforms, and command high-ticket client fees.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 bg-white p-4 rounded-2xl border border-slate-200/90 brand-shadow">
                        <div class="w-7 h-7 rounded-full bg-teal-50 text-[#005f5a] border border-teal-200 flex items-center justify-center font-bold text-xs mt-0.5 shrink-0">
                            ✓
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Sustainable Business Growth & Pricing Power</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Stop undercharging. Master customer acquisition systems and automated marketing funnels that turn casual social media scrollers into high-paying, repeat clients.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 bg-white p-4 rounded-2xl border border-slate-200/90 brand-shadow">
                        <div class="w-7 h-7 rounded-full bg-teal-50 text-[#005f5a] border border-teal-200 flex items-center justify-center font-bold text-xs mt-0.5 shrink-0">
                            ✓
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Using Artificial Intelligence to Get Ahead</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Demystify AI. Watch live demonstrations on prompt engineering, viral AI video generation (Runway Gen-3 & Kling AI), and automated content workflows to reclaim 15 hours weekly.</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right (Appears immediately after Headline & Image on Mobile): Registration Form -->
            <div id="register" class="relative lg:col-span-5 lg:col-start-8 lg:row-start-1 lg:row-span-2 lg:sticky lg:top-24 self-start order-2">
                <!-- High-Contrast Ambient Glow -->
                <div class="absolute -inset-1.5 bg-gradient-to-r from-[#005f5a]/40 via-amber-400/35 to-[#005f5a]/40 rounded-3xl blur-lg pointer-events-none"></div>

                <!-- Animated Continuous Looped Colourful Moving Border Beam -->
                <div class="relative rounded-3xl p-[3px] overflow-hidden shadow-[0_24px_55px_-12px_rgba(0,95,90,0.38)] bg-slate-200">
                    <div class="absolute -inset-[150%] animate-border-spin bg-[conic-gradient(from_0deg,#005f5a_0deg,#f59e0b_90deg,#0d9488_180deg,#f59e0b_270deg,#005f5a_360deg)] pointer-events-none"></div>

                    <!-- Inner Card Content -->
                    <div class="relative bg-[#f8fafc] rounded-[21px] p-6 sm:p-8 overflow-hidden">
                        
                        <!-- Decorative Gold Accent -->
                        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 z-10"></div>

                        <div class="-mx-6 sm:-mx-8 -mt-6 sm:-mt-8 px-6 sm:px-8 pt-7 pb-5 mb-6 bg-gradient-to-r from-[#004643] via-[#005f5a] to-teal-700 text-white border-b border-teal-800/40">
                            <span class="inline-block bg-amber-400 text-slate-950 font-black text-[10px] sm:text-[11px] uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2">
                                Step 1 &bull; Free Virtual Registration
                            </span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                                Reserve Your Delegate Pass
                            </h2>
                            <p class="text-xs sm:text-sm text-teal-100 mt-1.5 leading-relaxed">
                                Virtual access is 100% complimentary, but room bandwidth is strictly capped. Complete your details below to receive your private broadcast link.
                            </p>
                        </div>

                    <div id="formAlert" class="hidden mb-4 p-3.5 rounded-xl text-xs sm:text-sm font-medium"></div>

                    <form id="optinForm" class="space-y-4">
                        <!-- Full Legal Name -->
                        <div>
                            <label for="fullName" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Full Legal Name
                            </label>
                            <input 
                                type="text" 
                                id="fullName" 
                                name="fullName" 
                                required 
                                placeholder="e.g. Amina Bello"
                                class="w-full bg-[#f1f5f9] border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#005f5a] focus:bg-white transition-all"
                            >
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Primary Email Address
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                required 
                                placeholder="e.g. amina@example.com"
                                class="w-full bg-[#f1f5f9] border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#005f5a] focus:bg-white transition-all"
                            >
                            <span class="text-[11px] text-slate-500 mt-1 block">Your conference login pass and schedule will be delivered here.</span>
                        </div>

                        <!-- WhatsApp Phone Number -->
                        <div>
                            <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                WhatsApp Contact Number
                            </label>
                            <div class="flex gap-2">
                                <select 
                                    name="countryCode" 
                                    id="countryCode" 
                                    class="bg-[#f1f5f9] border border-slate-300 rounded-xl px-3 py-3 text-xs sm:text-sm text-slate-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#005f5a]"
                                >
                                    <option value="+234" selected>+234 (NG)</option>
                                    <option value="+233">+233 (GH)</option>
                                    <option value="+254">+254 (KE)</option>
                                    <option value="+27">+27 (ZA)</option>
                                    <option value="+44">+44 (UK)</option>
                                    <option value="+1">+1 (US/CA)</option>
                                    <option value="+971">+971 (UAE)</option>
                                </select>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    required 
                                    placeholder="801 234 5678"
                                    class="w-full bg-[#f1f5f9] border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#005f5a] focus:bg-white transition-all"
                                >
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">For instant WhatsApp broadcast access and delegate slides.</span>
                        </div>

                        <!-- Big High-Impact Gold Button -->
                        <div class="pt-2">
                            <button 
                                type="submit" 
                                id="submitBtn"
                                class="w-full bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 hover:from-amber-600 hover:to-yellow-500 text-slate-950 font-black py-4 px-6 rounded-xl text-base gold-glow transform active:scale-95 transition-all cursor-pointer text-center"
                            >
                                Secure My Free Conference Delegate Pass
                            </button>
                        </div>

                        <p class="text-[11px] text-slate-500 text-center pt-1">
                            Newton Academy guarantees zero spam and complete confidentiality.
                        </p>
                    </form>
                    

                </div>
                </div>
            </div>
        </div>
    </main>

    <!-- LEAN FACULTY CREDIBILITY BAR -->
    <section class="border-t border-slate-200 bg-[#f8fafc] py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-[11px] font-bold text-[#005f5a] uppercase tracking-widest mb-3">
                Convened by Newton Academy &bull; Practitioners With Direct Experience At:
            </p>
            <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-10 font-extrabold text-xs sm:text-sm text-slate-800">
                <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Microsoft</span>
                <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Meta (Facebook)</span>
                <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Accenture</span>
                <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>7Up Bottling Company</span>
            </div>
        </div>
    </section>

    <!-- Clean Minimal Brand Footer -->
    <footer class="bg-[#003835] text-slate-300 py-8 border-t border-emerald-900/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-5 pb-5 border-b border-emerald-800/40 text-center sm:text-left">
                <!-- Logo -->
                <a href="index.html" class="inline-block">
                    <img src="assets/logo.png" alt="Newton Academy" class="h-8 w-auto object-contain brightness-0 invert" onerror="this.src='assets/images/logo.png'">
                </a>

                <!-- Quick Links & Contact -->
                <div class="flex flex-wrap items-center justify-center gap-5 sm:gap-7 text-xs text-slate-300 font-medium">
                    <a href="curriculum-dm.html" class="hover:text-amber-400 transition-colors">Digital Marketing</a>
                    <a href="curriculum-de.html" class="hover:text-amber-400 transition-colors">Digital Entrepreneurship</a>
                    <a href="scholarship.html" class="hover:text-amber-400 transition-colors">Scholarship</a>
                    <a href="mailto:na@newtoncore.com" class="hover:text-amber-400 transition-colors">na@newtoncore.com</a>
                </div>
            </div>

            <!-- Copyright & Minimal Disclaimer -->
            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left text-[11px] text-slate-400">
                <p>&copy; 2026 Newton Academy. All rights reserved.</p>
                <p class="text-slate-400/80">
                    Professional education only. Not affiliated with Meta Platforms, Inc. or Google LLC.
                </p>
            </div>
        </div>
    </footer>




    <!-- SCRIPTS -->
    <script>
        // Form Submission
        const form = document.getElementById('optinForm');
        const submitBtn = document.getElementById('submitBtn');
        const alertBox = document.getElementById('formAlert');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            submitBtn.disabled = true;
            submitBtn.textContent = 'Registering Delegate Pass...';
            alertBox.classList.add('hidden');

            const fullName = (document.getElementById('fullName').value || '').trim();
            const email = (document.getElementById('email').value || '').trim();
            const phone = (document.getElementById('phone').value || '').trim();
            try {
                localStorage.setItem('newton_name', fullName);
                localStorage.setItem('newton_email', email);
                localStorage.setItem('newton_phone', phone);
            } catch (err) {}

            if (typeof fbq === 'function') { fbq('track', 'Lead', { content_name: 'Virtual Conference Delegate' }); }

            // Extract traffic source & place attribution
            const urlParams = new URLSearchParams(window.location.search);
            let trafficSource = urlParams.get('utm_source') || urlParams.get('source') || urlParams.get('ref') || '';
            if (!trafficSource && urlParams.get('fbclid')) {
                trafficSource = 'Meta Ads';
            }
            if (!trafficSource) {
                const ref = (document.referrer || '').toLowerCase();
                if (ref.includes('whatsapp') || ref.includes('wa.me')) trafficSource = 'WhatsApp';
                else if (ref.includes('facebook') || ref.includes('fb.com')) trafficSource = 'Meta Ads';
                else if (ref.includes('instagram')) trafficSource = 'Instagram';
                else if (ref.includes('twitter') || ref.includes('t.co') || ref.includes('x.com')) trafficSource = 'Twitter / X';
                else if (ref.includes('tiktok')) trafficSource = 'TikTok';
                else if (ref.includes('google')) trafficSource = 'Google';
                else trafficSource = localStorage.getItem('newton_traffic_source') || 'Direct / Organic';
            }
            try { localStorage.setItem('newton_traffic_source', trafficSource); } catch(e) {}

            const formData = new FormData(form);
            formData.append('source', trafficSource);

            try {
                const response = await fetch('api/optin.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.className = 'mb-4 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-emerald-50 text-emerald-800 border border-emerald-200';
                    alertBox.textContent = 'Conference Pass Confirmed. Directing to your event briefing...';
                    alertBox.classList.remove('hidden');

                    setTimeout(() => {
                        let target = data.redirect || 'thank-you.php';
                        if (trafficSource && !target.includes('source=')) {
                            target += (target.includes('?') ? '&' : '?') + 'source=' + encodeURIComponent(trafficSource) + '&utm_source=' + encodeURIComponent(trafficSource);
                        }
                        window.location.href = target;
                    }, 600);
                } else {
                    throw new Error(data.message || 'An error occurred during registration. Please try again.');
                }
            } catch (err) {
                alertBox.className = 'mb-4 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200';
                alertBox.textContent = err.message;
                alertBox.classList.remove('hidden');

                submitBtn.disabled = false;
                submitBtn.textContent = 'Secure My Free Conference Delegate Pass';
            }
        });
    </script>
    <script src="assets/js/animations.js"></script>

    <!-- FLOATING WHATSAPP BUTTON (FIXED BOTTOM RIGHT) -->
    <a href="https://wa.me/2347019602639?text=Hello%20Odunayo%2C%20I%20need%20assistance%20with%20Newton%20Academy" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white shadow-2xl flex items-center justify-center transition-all hover:scale-110 active:scale-95 group" aria-label="Chat with Newton Academy Support on WhatsApp">
        <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        <span class="sr-only">Support WhatsApp</span>
    </a>

</body>
</html>
