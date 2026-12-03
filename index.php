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
<body class="bg-white text-[#1e293b] font-sans antialiased selection:bg-[#005f5a] selection:text-white pb-24 sm:pb-0">

    <header class="border-b border-slate-200/90 bg-white/95 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 flex items-center justify-between gap-3">
            <a href="index.php" class="flex items-center shrink-0">
                <img src="assets/logo.png" alt="<?php echo ACADEMY_NAME; ?>" class="h-8 sm:h-11 w-auto max-w-[135px] sm:max-w-none object-contain">
            </a>

            <!-- Quick Action Button -->
            <div class="flex items-center shrink-0">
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

                <!-- Visual Feature Card -->
                <div class="pt-2">
                    <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white brand-shadow">
                        <img src="assets/images/virtual_fellows_laptops.jpg" alt="Ambitious Fellows with Laptops in Digital Learning" class="w-full h-60 sm:h-72 object-cover">
                        <div class="p-4 text-xs text-slate-600 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-t border-slate-100 bg-[#f8fafc]">
                            <span class="font-medium">Live Virtual Keynotes &bull; Interactive Q&A &bull; Digital Delegate Workbook</span>
                            <span class="text-[#005f5a] font-extrabold uppercase tracking-wider text-[11px] bg-teal-50 px-3 py-1 rounded-full border border-teal-200">100% Free Virtual Admission</span>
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

    
    <!-- ============================================================== -->
    <!-- CONFERENCE FEATURES & ATTENDEE FAST-ACTION BONUSES              -->
    <!-- ============================================================== -->
    <section id="features-bonuses" class="border-t border-slate-200 bg-white py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-snug">
                    Conference Features &amp; Exclusive Attendee Bonuses
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-600 mt-3 font-sans leading-relaxed">
                    Every registered delegate receives full virtual access to our live masterclasses, plus fast-action bonuses valued at over <strong>₦390,000</strong> completely free.
                </p>
            </div>

            <!-- CORE CONFERENCE FEATURES GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                
                <div class="bg-[#f8fafc] border border-slate-200 rounded-2xl p-6 brand-shadow card-hover-lift">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-200 text-[#005f5a] flex items-center justify-center font-black text-xl mb-4">
                        01
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Live Interactive Masterclasses</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-sans">
                        3 power-packed days covering high-income skill commercialization, high-ticket brand positioning, and enterprise AI workflows that command foreign currency.
                    </p>
                </div>

                <div class="bg-[#f8fafc] border border-slate-200 rounded-2xl p-6 brand-shadow card-hover-lift">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center font-black text-xl mb-4">
                        02
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Live Real-World Case Breakdowns</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-sans">
                        Watch faculty mentors dissect live product positioning, high-converting offer structures, and client acquisition pipelines live on screen.
                    </p>
                </div>

                <div class="bg-[#f8fafc] border border-slate-200 rounded-2xl p-6 brand-shadow card-hover-lift">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-200 text-[#005f5a] flex items-center justify-center font-black text-xl mb-4">
                        03
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Live Q&amp;A With Global Faculty</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-sans">
                        Get your specific business, career, and income questions answered directly by tutors with leadership experience at Meta, Microsoft, and Accenture.
                    </p>
                </div>

            </div>
</div>
    </section>

    <!-- FULL BLEED EXCLUSIVE FAST-ACTION BONUSES SECTION (NOT BOXED) -->
    <section id="bonuses" class="py-16 sm:py-20 bg-gradient-to-br from-[#003330] via-[#004d49] to-[#002f2d] text-white border-y border-emerald-900/60 relative overflow-hidden">
        <!-- Ambient Background Glow Accents -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/15 pb-6 mb-8">
                    <div>
                        <h3 class="text-xl sm:text-3xl font-black text-white tracking-tight">
                            Included Attendee Fast-Action Bonuses
                        </h3>
                    </div>
                    <span class="inline-block bg-amber-400 text-slate-950 text-xs font-extrabold px-4 py-2 rounded-xl uppercase tracking-wider self-start sm:self-auto shadow-lg">
                        Free With Your Pass
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 text-xs sm:text-sm font-sans">
                    
                    <!-- Bonus 1: 100% Scholarship Entry -->
                    <div class="bg-white/10 backdrop-blur-sm border border-amber-400/40 p-5 rounded-2xl flex items-start gap-3.5">
                        <span class="text-amber-400 font-black text-lg shrink-0">★</span>
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="font-bold text-white text-xs sm:text-sm md:text-base">100% Full Tuition Scholarship Access</h4>
                                <span class="text-[10px] font-mono text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded border border-amber-400/30">₦200,000 Value</span>
                            </div>
                            <p class="text-teal-100 text-xs leading-relaxed">
                                Automatic entry to win an official 100% Full Tuition Scholarship into the Newton Academy 3-Month International Diploma Programme (Digital Entrepreneurship or Digital Marketing).
                            </p>
                        </div>
                    </div>

                    <!-- Bonus 2: Global Certification -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 p-5 rounded-2xl flex items-start gap-3.5">
                        <span class="text-amber-400 font-black text-lg shrink-0">★</span>
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="font-bold text-white text-xs sm:text-sm md:text-base">Globally Recognized Certification</h4>
                                <span class="text-[10px] font-mono text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded border border-amber-400/30">₦50,000 Value</span>
                            </div>
                            <p class="text-teal-100 text-xs leading-relaxed">
                                Receive an official, verifiable Professional Certificate of Attendance issued by Newton Academy to enhance your LinkedIn credential and professional portfolio.
                            </p>
                        </div>
                    </div>

                    <!-- Bonus 3: Direct Global Tutors Mentorship -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 p-5 rounded-2xl flex items-start gap-3.5">
                        <span class="text-amber-400 font-black text-lg shrink-0">★</span>
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="font-bold text-white text-xs sm:text-sm md:text-base">Direct Access to Global Tutors</h4>
                                <span class="text-[10px] font-mono text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded border border-amber-400/30">₦75,000 Value</span>
                            </div>
                            <p class="text-teal-100 text-xs leading-relaxed">
                                Direct access to industry leaders and tutors with enterprise backgrounds at Microsoft, Meta, Accenture, and 7Up Bottling Company.
                            </p>
                        </div>
                    </div>

                    <!-- Bonus 4: AI Prompt Vault -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 p-5 rounded-2xl flex items-start gap-3.5">
                        <span class="text-amber-400 font-black text-lg shrink-0">★</span>
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="font-bold text-white text-xs sm:text-sm md:text-base">2026 AI Prompt Vault &amp; Toolkit</h4>
                                <span class="text-[10px] font-mono text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded border border-amber-400/30">₦35,000 Value</span>
                            </div>
                            <p class="text-teal-100 text-xs leading-relaxed">
                                The exact commercial prompts, proposal templates, and marketing frameworks used by our faculty to generate revenue in foreign currency.
                            </p>
                        </div>
                    </div>

                    <!-- Bonus 5: Private Delegate WhatsApp Room -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 p-5 rounded-2xl flex items-start gap-3.5 md:col-span-2">
                        <span class="text-amber-400 font-black text-lg shrink-0">★</span>
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="font-bold text-white text-xs sm:text-sm md:text-base">Private Delegate WhatsApp Community Room</h4>
                                <span class="text-[10px] font-mono text-amber-300 font-bold bg-amber-500/20 px-2 py-0.5 rounded border border-amber-400/30">₦30,000 Value</span>
                            </div>
                            <p class="text-teal-100 text-xs leading-relaxed">
                                Network directly with 500+ ambitious women, executives, and business builders across Nigeria, the UK, the US, and the African diaspora.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="mt-8 pt-6 border-t border-white/15 text-center">
                    <a href="#register" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 via-amber-300 to-amber-500 text-slate-950 font-black text-xs sm:text-sm md:text-base px-8 py-4 rounded-xl shadow-xl hover:from-amber-300 hover:to-amber-400 transform active:scale-95 transition-all">
                        <span>Reserve Your Free Delegate Pass &amp; Claim All Bonuses</span>
                        <span>→</span>
                    </a>
                </div>

            
        </div>
    </section>
<!-- GLOBAL FACULTY & TUTORS SECTION -->
    <section id="faculty" class="border-t border-slate-200 bg-white py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="max-w-3xl mb-10">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Convened by Newton Academy. Taught by World-Class Global Tutors.
                </h2>
                <p class="text-base text-slate-600 mt-2">
                    Newton Academy is the convening organization behind this initiative. You will not be taught by academic theorists - our faculty consists of seasoned global tutors and practitioners who have worked with and led initiatives at <strong>Microsoft</strong>, <strong>Meta (Facebook)</strong>, <strong>Accenture</strong>, and <strong>7Up Bottling Company</strong>.
                </p>
            </div>

            <!-- Pedigree Credential Bar -->
            <div class="bg-gradient-to-r from-[#003330] via-[#005f5a] to-[#00433f] text-white rounded-2xl p-6 mb-12 shadow-md border border-amber-500/30">
                <span class="text-[11px] font-bold text-amber-400 uppercase tracking-widest block text-center mb-3">
                    Teaching Faculty & Tutors with Direct Operational Experience At:
                </span>
                <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-12 font-black text-xs sm:text-sm md:text-base tracking-wide">
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Microsoft</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Meta (Facebook)</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Accenture</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>7Up Bottling Company</span>
                </div>
            </div>

            <!-- Panel Feature Visual -->
            <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md">
                <img src="assets/images/speaker_panel.jpg" alt="Newton Academy Virtual Conference Panel" class="w-full h-64 sm:h-80 object-cover">
            </div>
        </div>
    </section>

    <!-- ============================================================== -->
    <!-- TESTIMONIALS SHOWCASE (FULL CARD VISIBLE - NO CUTOFF / NO SCROLL) -->
    <!-- ============================================================== -->
    <!-- TESTIMONIALS SHOWCASE (100 VERIFIED FELLOW EXPERIENCES) -->
    <section id="reviews" class="border-t border-slate-200 bg-[#f1f5f9] py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    Real Experiences from <span class="text-[#005f5a] underline decoration-amber-400 decoration-4 underline-offset-8">Ambitious Women & Founders</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                    Verified feedback from 100 fellows and alumni across Nigeria, Africa, the UK, and the diaspora who transitioned into high-income digital enterprise.
                </p>
            </div>

            <!-- Single Full-Width Card Showcase (Every Word Fully Readable!) -->
            <div class="bg-white border-2 border-[#005f5a]/30 rounded-3xl p-7 sm:p-10 brand-shadow relative transition-all duration-300" id="testimonialCard">
                
                <!-- Card Header: Rating & Badge -->
                <div class="flex items-center justify-between gap-2 mb-6">
                    <div class="flex items-center text-amber-500 text-sm tracking-wide">
                        <span id="tStars">★★★★★</span>
                        <span id="tRating" class="text-slate-900 text-xs font-bold ml-2">5.0 / 5.0</span>
                    </div>
                    <span id="tBadge" class="text-[10px] font-extrabold text-[#005f5a] bg-teal-50 border border-teal-200 px-3 py-1 rounded-full uppercase tracking-wider">
                        Verified Fellow
                    </span>
                </div>

                <!-- Full Quote Body (100% visible, natural text wrap, no horizontal cutoff!) -->
                <div class="min-h-[140px] sm:min-h-[120px] flex items-center">
                    <p id="tQuote" class="text-xs sm:text-sm md:text-base lg:text-lg text-slate-800 font-sans leading-[1.65] italic">
                        "The caliber of tutors here is unmatched. Having tutors who actually led campaigns at Meta and Accenture review my offer positioning changed everything. Within 6 weeks of applying their high-ticket packaging principles, I closed two foreign consulting retainers paying in USD."
                    </p>
                </div>

                <!-- Card Footer: Author Profile & Navigation Controls -->
                <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    
                    <div class="flex items-center gap-3.5">
                        <div id="tAvatar" class="w-11 h-11 rounded-full bg-[#005f5a] text-white flex items-center justify-center font-black text-sm shrink-0">
                            OO
                        </div>
                        <div>
                            <h4 id="tName" class="text-sm font-bold text-slate-900">Oluwaseun O.</h4>
                            <p id="tRole" class="text-xs text-slate-500 leading-normal">Brand Strategist & Independent Consultant &bull; Lagos</p>
                        </div>
                    </div>

                    <!-- Slide Controls & Review Index Counter -->
                    <div class="flex items-center gap-3 self-end sm:self-auto">
                        <span id="tCounter" class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                            Review 1 of 100
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button 
                                type="button" 
                                id="btnPrevT" 
                                aria-label="Previous review"
                                class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-[#005f5a] hover:text-white text-slate-700 flex items-center justify-center font-bold text-base transition-all cursor-pointer"
                            >
                                ←
                            </button>
                            <button 
                                type="button" 
                                id="btnNextT" 
                                aria-label="Next review"
                                class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-[#005f5a] hover:text-white text-slate-700 flex items-center justify-center font-bold text-base transition-all cursor-pointer"
                            >
                                →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Animated Auto-Rotate Progress Bar -->
                <div class="w-full bg-slate-100 h-1 rounded-full mt-6 overflow-hidden">
                    <div id="tProgressBar" class="h-full bg-[#005f5a] transition-all duration-100" style="width: 0%"></div>
                </div>
            </div>

            <!-- Review Notice -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span class="font-bold text-[#005f5a]">Average 4.9 / 5.0 Rating Across 100 Documented Graduate Reviews</span>
                <span>Reviews rotate automatically every 4 seconds. Tap arrows or hover to pause and read.</span>
            </div>

        </div>
    </section>

    <!-- NARRATIVE SECTION: DR. ADE BRAIMOH -->
    
    <!-- ============================================================== -->
    <!-- STANDALONE STUDENT & FACULTY VIDEO INTERVIEWS SECTION          -->
    <!-- (COMPLETELY SEPARATED FROM WRITTEN REVIEWS - NO PREHEADINGS)   -->
    <!-- ============================================================== -->
    
    <!-- Student & Faculty Video Testimonials Section (Clean Responsive Grid: 1 col on mobile, 2 cols on tablet, 4 cols on desktop) -->
    
    <!-- Student & Faculty Video Testimonials Section (Clean Responsive Grid: 1 col on mobile, 2 cols on tablet, 4 cols on desktop) -->
    
    <!-- Curvy Organic Background Wave Transition (Matches User Sample) -->
    <div class="w-full overflow-hidden leading-none -mb-px block pointer-events-none select-none">
        <svg class="w-full h-8 sm:h-14 lg:h-20 block" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,50 C320,38 780,15 1200,8 L1200,120 L0,120 Z" fill="#4d9b96" opacity="0.65"></path>
            <path d="M0,78 C380,72 820,82 1200,76 L1200,120 L0,120 Z" fill="#003835"></path>
        </svg>
    </div>

    <!-- AMAZING ALUMNI TESTIMONIALS (Exact Visual Recreation from User Asset) -->
    <!-- STRICTLY NO PREHEADINGS ABOVE HEADING -->
    <section id="alumni-showcase" class="py-16 sm:py-20 relative overflow-hidden bg-gradient-to-br from-[#003835] via-[#004d49] to-[#002f2d] text-white">
        <!-- Subtle dark curved watermark background -->
        <div class="absolute inset-0 bg-cover bg-center opacity-20 mix-blend-overlay pointer-events-none" style="background-image: url('assets/images/dark_curved_bg.jpg');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#003835]/90 via-transparent to-[#003835]/95 pointer-events-none"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Section Header (NO PREHEADING) -->
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-white font-heading tracking-tight leading-tight">
                    Here's what people are saying about the program
                </h2>
            </div>

            <!-- 3 Alumni Cards Grid (1 col on mobile, 3 cols on desktop) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                
                <!-- Card 1: Fakorede Pauline -->
                <div class="relative bg-[#002a27]/90 backdrop-blur-md border border-teal-500/30 hover:border-amber-400/60 rounded-3xl p-6 sm:p-7 shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full overflow-hidden border-2 border-teal-400/60 shadow-lg shrink-0">
                                <img src="assets/images/alumni_fakorede_pauline.jpg" alt="Fakorede Pauline" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h3 class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-teal-400 font-heading">Fakorede Pauline</h3>
                                <p class="text-[11px] text-slate-400 font-medium">Newton Academy Fellow</p>
                            </div>
                        </div>
                        <div class="bg-[#001f1d]/70 border border-teal-500/20 rounded-2xl p-4 sm:p-5 text-xs sm:text-sm text-teal-100 leading-relaxed font-sans">
                            &ldquo;The foundation I gained from Newton Academy helped me get selected to work on a gig with Data Science Nigeria. I have also tutored undergraduates in machine learning, Python programming, and more.&rdquo;
                        </div>
                    </div>
                </div>

                <!-- Card 2: Bryan Bot -->
                <div class="relative bg-[#002a27]/90 backdrop-blur-md border border-teal-500/30 hover:border-amber-400/60 rounded-3xl p-6 sm:p-7 shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full overflow-hidden border-2 border-teal-400/60 shadow-lg shrink-0">
                                <img src="assets/images/alumni_bryan_bot.jpg" alt="Bryan Bot" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h3 class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-teal-400 font-heading">Bryan Bot</h3>
                                <p class="text-[11px] text-slate-400 font-medium">Newton Academy Fellow</p>
                            </div>
                        </div>
                        <div class="bg-[#001f1d]/70 border border-teal-500/20 rounded-2xl p-4 sm:p-5 text-xs sm:text-sm text-teal-100 leading-relaxed font-sans">
                            &ldquo;After joining Newton Academy program as a newbie, I got my first internship and applied all I learnt.&rdquo;
                        </div>
                    </div>
                </div>

                <!-- Card 3: Bukola Ilori -->
                <div class="relative bg-[#002a27]/90 backdrop-blur-md border border-teal-500/30 hover:border-amber-400/60 rounded-3xl p-6 sm:p-7 shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full overflow-hidden border-2 border-teal-400/60 shadow-lg shrink-0">
                                <img src="assets/images/alumni_bukola_ilori.jpg" alt="Bukola Ilori" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h3 class="text-xs sm:text-sm md:text-base lg:text-lg font-bold text-teal-400 font-heading">Bukola Ilori</h3>
                                <p class="text-[11px] text-slate-400 font-medium">Executive Professional</p>
                            </div>
                        </div>
                        <div class="bg-[#001f1d]/70 border border-teal-500/20 rounded-2xl p-4 sm:p-5 text-xs sm:text-sm text-teal-100 leading-relaxed font-sans">
                            &ldquo;As an experienced executive professional, I chose Newton Academy to break into tech and become a global professional. Learning from one of their tutors has inspired me to pursue my career in tech further.&rdquo;
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Curvy Bottom Wave Transition back to content -->
    <div class="w-full overflow-hidden leading-none -mt-px block pointer-events-none select-none">
        <svg class="w-full h-8 sm:h-14 lg:h-20 block rotate-180" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,50 C320,38 780,15 1200,8 L1200,120 L0,120 Z" fill="#4d9b96" opacity="0.65"></path>
            <path d="M0,78 C380,72 820,82 1200,76 L1200,120 L0,120 Z" fill="#003835"></path>
        </svg>
    </div>

<section id="video-interviews" class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                    Student &amp; Faculty Video Interviews
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-600 font-sans">
                    Hear directly from fellows and educators sharing their experience with Newton Academy. Click play on any video below:
                </p>
            </div>

            <!-- Page 1 (4 Videos) -->
            <div id="videoGridPage1" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Video: Chukwunonso -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">1m 25s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537104?h=cfef4b1fb4&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Chukwunonso">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Chukwunonso</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            Practical hands-on tech training experience &amp; cohort mentorship.
                        </p>
                    </div>
                </div>

                <!-- Video: Clemson -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">2m 44s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537113?h=1e8bb3076b&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Clemson">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Clemson</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            From zero experience to building live client-ready projects.
                        </p>
                    </div>
                </div>

                <!-- Video: Emmanuel -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">1m 15s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537116?h=52775ed3e6&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Emmanuel">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Emmanuel</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            Mastering digital workflows and real enterprise execution.
                        </p>
                    </div>
                </div>

                <!-- Video: Olawale -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">1m 45s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537093?h=fdaaca5d75&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Olawale">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Olawale</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            High-impact portfolio development and mentor feedback.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Page 2 (3 Videos, hidden by default) -->
            <div id="videoGridPage2" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Video: Maryann -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">1m 02s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537098?h=845f352b05&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Maryann">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Maryann</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            Empowered with skills that compete and earn internationally.
                        </p>
                    </div>
                </div>

                <!-- Video: Teacher Mr. Adedokun -->
                <div class="bg-white border-2 border-amber-400 rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-amber-800">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>DLHS Faculty Educator</span>
                        </div>
                        <span class="font-mono text-[10px] bg-amber-50 text-amber-800 px-2 py-0.5 rounded-full">4m 38s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537121?h=8a0c5f7baf&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Teacher Mr. Adedokun">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Teacher Mr. Adedokun</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            Educator's perspective on student transformation and impact.
                        </p>
                    </div>
                </div>

                <!-- Video: Paul -->
                <div class="bg-white border-2 border-slate-200 hover:border-[#005f5a] rounded-3xl p-4 shadow-lg transition-all flex flex-col justify-between">
                    <div class="flex items-center justify-between pb-2 text-[11px] text-slate-500 border-b border-slate-100 mb-2">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Verified Fellow</span>
                        </div>
                        <span class="font-mono text-[10px] bg-slate-100 px-2 py-0.5 rounded-full">1m 56s</span>
                    </div>
                    
                    <div class="relative w-full aspect-[9/16] bg-slate-950 rounded-2xl overflow-hidden shadow-inner border border-slate-900">
                        <iframe 
                            src="https://player.vimeo.com/video/1245537096?h=3c42521ef7&badge=0&autopause=0&player_id=0&app_id=58479" 
                            class="absolute inset-0 w-full h-full" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media" 
                            title="Newton Academy Interview - Paul">
                        </iframe>
                    </div>
                    
                    <div class="pt-3 px-1 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 font-heading">Paul</h4>
                            <div class="text-amber-400 text-xs">★★★★★</div>
                        </div>
                        <p class="text-[11px] text-slate-500 font-sans leading-normal">
                            Mastering practical applications and real career readiness.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pagination Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-4">
                <span class="text-xs text-slate-500 font-medium">Viewing 4 videos per page:</span>
                <div class="inline-flex rounded-xl shadow-sm border border-slate-300 bg-white p-1 gap-1">
                    <button type="button" id="btnVidPage1" onclick="switchVideoPage(1)" class="px-4 py-2 text-xs font-bold rounded-lg transition-all bg-[#005f5a] text-white shadow-sm">
                        Page 1 (Fellows 1-4)
                    </button>
                    <button type="button" id="btnVidPage2" onclick="switchVideoPage(2)" class="px-4 py-2 text-xs font-bold rounded-lg transition-all text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                        Page 2 (Fellows &amp; Educator)
                    </button>
                </div>
            </div>

            <script>
                function switchVideoPage(pageNum) {
                    const page1 = document.getElementById('videoGridPage1');
                    const page2 = document.getElementById('videoGridPage2');
                    const btn1 = document.getElementById('btnVidPage1');
                    const btn2 = document.getElementById('btnVidPage2');
                    if (!page1 || !page2) return;

                    if (pageNum === 1) {
                        page1.classList.remove('hidden');
                        page2.classList.add('hidden');
                        btn1.className = 'px-4 py-2 text-xs font-bold rounded-lg transition-all bg-[#005f5a] text-white shadow-sm';
                        btn2.className = 'px-4 py-2 text-xs font-bold rounded-lg transition-all text-slate-600 hover:text-slate-900 hover:bg-slate-100';
                    } else {
                        page1.classList.add('hidden');
                        page2.classList.remove('hidden');
                        btn2.className = 'px-4 py-2 text-xs font-bold rounded-lg transition-all bg-[#005f5a] text-white shadow-sm';
                        btn1.className = 'px-4 py-2 text-xs font-bold rounded-lg transition-all text-slate-600 hover:text-slate-900 hover:bg-slate-100';
                    }
                }
            </script>
        </div>
    </section>


    <!-- UNICEF Female Tech Empowerment & Inclusive Future Section -->
    <section class="py-16 relative overflow-hidden bg-[#002624] text-white border-y border-emerald-900/60">
        <div class="absolute inset-0 bg-cover bg-center opacity-25 mix-blend-luminosity" style="background-image: url('assets/images/unicef_girls_coding_classroom.jpg');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#001e1c] via-[#002e2b]/95 to-[#001e1c]/90"></div>
        
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white font-heading leading-tight">
                        Championing Women, Girls &amp; Inclusive Digital Leadership
                    </h2>
                    
                    <p class="text-slate-200 text-xs sm:text-sm md:text-base leading-relaxed font-sans">
                        In alignment with <strong class="text-amber-300 font-semibold">UNICEF’s global mandate for adolescent girls and young women in technology</strong>, Newton Academy prioritizes intentional pathways for female secondary school graduates, university scholars, and working professionals to achieve high-income digital sovereignty.
                    </p>
                    
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm space-y-2">
                        <p class="text-xs text-slate-300 leading-relaxed">
                            <strong class="text-white font-semibold">Inclusive Excellence:</strong> While we deliberately create scholarships, dedicated mentorship pods, and safe learning circles for women and the girl child, <strong class="text-amber-300 font-semibold">forward-thinking male students and professionals are fully embraced and warmly welcomed</strong> across all tracks. We build a collaborative future together.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2">
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10 text-center">
                            <div class="text-xl font-black text-amber-400 font-mono">60%+</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Female Fellowship Target</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10 text-center">
                            <div class="text-xl font-black text-emerald-400 font-mono">1-on-1</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Executive Mentorship</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10 text-center col-span-2 sm:col-span-1">
                            <div class="text-xl font-black text-white font-mono">100%</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Gender-Inclusive Faculty</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/15 aspect-[4/5] group">
                        <img src="assets/images/unicef_women_laptops_joy.jpg" alt="African Women in Tech" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-3.5">
                            <p class="text-[11px] font-medium text-white leading-tight">Joyful Tech Mastery &amp; Applied Innovation</p>
                        </div>
                    </div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/15 aspect-[4/5] group mt-6">
                        <img src="assets/images/unicef_girl_child_laptop.jpg" alt="Girl Child Digital Education" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-3.5">
                            <p class="text-[11px] font-medium text-white leading-tight">From Grassroots Potential to Global Skill</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- UNICEF Female Tech Empowerment & Inclusive Future Section -->
    



    <section id="convener" class="border-t border-slate-200 bg-white py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Why we convened this conference: Skills without monetization are merely hobbies.
            </h2>
            
            <div class="mt-6 space-y-4 text-base text-slate-700 leading-relaxed font-sans">
                <p>
                    Across Africa and around the world, women possess extraordinary talent, resilience, and creativity. Yet all too often, women find themselves trapped doing the heaviest labor while earning a fraction of what they deserve.
                </p>
                <p>
                    The problem is rarely competence. The problem is a lack of commercial infrastructure: knowing how to price, how to build an unmistakable brand, how to run automated sales systems, and how to command the new tools of Artificial Intelligence.
                </p>
                <p>
                    <em>Digital and Financial Literacy</em> is not an event where you come to feel motivated and leave with empty hands. It is an intensive operational blueprint. You will leave with actionable strategies, live swipe files, and direct clarity on how to build an independent, resilient digital business in 2026.
                </p>
            </div>

            
        </div>
    </section>

    <!-- FOOTER -->
    
    <!-- Newton Official Dark Brand Footer (Not Black) -->
    
    <!-- Newton Official Dark Brand Footer (Not Black) -->
    
    
    <!-- SUPPORT BANNER (WITH REAL PHOTOS OF ODUNAYO & FREEDOM) -->
    <section class="relative bg-gradient-to-r from-[#f59e0b] via-[#fbbf24] to-[#f59e0b] text-slate-950 overflow-hidden border-b-8 border-[#003835]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                
                <!-- Left: Headline & Support Contact Action -->
                <div class="md:col-span-7 space-y-4 text-center md:text-left">
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black font-heading text-slate-950 tracking-tight leading-tight">
                        Need Help? Contact us
                    </h2>
                    <p class="text-sm sm:text-base font-semibold text-slate-900 font-sans">
                        For more enquiries reach out to us. Available 24/7
                    </p>

                    <!-- Contact Cards (Odunayo Prioritized) -->
                    <div class="pt-3 flex flex-wrap items-center justify-center md:justify-start gap-3 sm:gap-4">
                        
                        <!-- Odunayo (Lead Admissions Advisor - Prioritized) -->
                        <div class="bg-white rounded-2xl p-3.5 sm:p-4 border-2 border-[#005f5a] shadow-lg text-left flex items-center gap-3 relative">
                            <div class="relative">
                                <img src="assets/images/odunayo_support.jpg" alt="Odunayo - Lead Admissions Advisor" class="w-12 h-12 rounded-full object-cover border-2 border-emerald-500 shadow-sm">
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white"></span>
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Lead Advisor</span>
                                    <span class="text-[10px] text-slate-500 font-semibold hidden sm:inline">Fast Response</span>
                                </div>
                                <span class="block text-sm sm:text-base font-black text-slate-950 mt-0.5">Odunayo</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="https://wa.me/2347019602639?text=Hello%20Odunayo%2C%20I%20need%20assistance%20with%20Newton%20Academy" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-2.5 py-1 rounded-md shadow-sm transition-colors">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        WhatsApp
                                    </a>
                                    <a href="tel:+2347019602639" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded-md border border-slate-300 transition-colors">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 4V3z"></path></svg>
                                        Call
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Freedom (Student Support Lead) -->
                        <div class="bg-white/95 rounded-2xl p-3.5 sm:p-4 border border-amber-600/30 shadow-md text-left flex items-center gap-3">
                            <div class="relative">
                                <img src="assets/images/freedom_support.jpg" alt="Freedom - Student Support Lead" class="w-12 h-12 rounded-full object-cover border-2 border-slate-300 shadow-sm">
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white"></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Student Support Lead</span>
                                <span class="block text-sm sm:text-base font-black text-slate-900 mt-0.5">Freedom</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="https://wa.me/2348053708909?text=Hello%20Freedom%2C%20I%20need%20assistance%20with%20Newton%20Academy" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2 py-1 rounded-md border border-emerald-300 transition-colors">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        WhatsApp
                                    </a>
                                    <a href="tel:+2348053708909" class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded-md border border-slate-300 transition-colors">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 4V3z"></path></svg>
                                        Call
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right: Large Authentic Portrait Card of Odunayo -->
                <div class="md:col-span-5 flex justify-center md:justify-end">
                    <div class="relative w-full max-w-sm rounded-3xl overflow-hidden border-4 border-white shadow-2xl bg-[#003835] group">
                        <img src="assets/images/odunayo_support.jpg" alt="Odunayo - Newton Academy Lead Admissions Advisor" class="w-full h-auto object-cover max-h-80 sm:max-h-96">
                        <div class="absolute bottom-3 left-3 right-3 bg-slate-900/90 backdrop-blur-md border border-amber-400/40 rounded-xl px-3.5 py-2.5 flex items-center justify-between text-white">
                            <div>
                                <span class="block text-xs font-bold text-white">Odunayo</span>
                                <span class="block text-[10px] text-emerald-400 font-medium">Lead Admissions Advisor</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-mono text-amber-300 font-bold bg-amber-400/10 px-2 py-1 rounded-md border border-amber-400/30">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                24/7 Active
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FLOATING WHATSAPP BUTTON (DIRECTED TO ODUNAYO) -->
    <a href="https://wa.me/2347019602639?text=Hello%20Odunayo%2C%20I%20need%20assistance%20with%20Newton%20Academy" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white shadow-2xl flex items-center justify-center transition-all hover:scale-110 active:scale-95 group" aria-label="Chat with Odunayo on WhatsApp">
        <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        <span class="sr-only">Support WhatsApp with Odunayo</span>
    </a>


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




    <!-- MOBILE STICKY APP DOCK (Visible on Phone Screens) -->
    <div class="fixed bottom-0 left-0 right-0 z-50 p-3 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-2xl flex items-center justify-between md:hidden">
        <div>
            <span class="text-[10px] font-extrabold text-[#005f5a] uppercase tracking-wider block">Free Delegate Pass</span>
            <span class="text-xs font-bold text-slate-900">Digital and Financial Literacy</span>
        </div>
        <a 
            href="#register" 
            class="bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 text-slate-950 font-bold text-[11px] px-3.5 py-1.5 rounded-full gold-glow transform active:scale-95 transition-all"
        >
            Claim Seat
        </a>
    </div>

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

        // FULL-CARD TESTIMONIAL SHOWCASE CONTROLLER (No cut-offs, 100% visible reading!)
        // Testimonials loaded from assets/js/testimonials.js (100 verified reviews)let currentIndex = 0;
        let progressPercent = 0;
        let timer = null;
        let progressTimer = null;
        const ROTATE_INTERVAL = 4000; // 4 seconds

        const card = document.getElementById('testimonialCard');
        const tStars = document.getElementById('tStars');
        const tRating = document.getElementById('tRating');
        const tBadge = document.getElementById('tBadge');
        const tQuote = document.getElementById('tQuote');
        const tAvatar = document.getElementById('tAvatar');
        const tName = document.getElementById('tName');
        const tRole = document.getElementById('tRole');
        const tCounter = document.getElementById('tCounter');
        const tProgressBar = document.getElementById('tProgressBar');
        const btnPrev = document.getElementById('btnPrevT');
        const btnNext = document.getElementById('btnNextT');

        function renderTestimonial(idx) {
            const t = testimonialsData[idx];
            if (!t) return;

            // Fade transition
            card.style.opacity = '0.5';
            setTimeout(() => {
                tStars.textContent = t.stars;
                tRating.textContent = t.rating;
                tBadge.textContent = t.badge;
                tQuote.textContent = '"' + t.quote + '"';
                tAvatar.textContent = t.initials;
                tAvatar.className = 'w-11 h-11 rounded-full text-white flex items-center justify-center font-black text-sm shrink-0 ' + t.avatarBg;
                tName.textContent = t.name;
                tRole.innerHTML = t.role + ' &bull; ' + t.location;
                tCounter.textContent = 'Review ' + (idx + 1) + ' of ' + testimonialsData.length;
                card.style.opacity = '1';
            }, 120);

            progressPercent = 0;
            if (tProgressBar) tProgressBar.style.width = '0%';
        }

        function nextTestimonial() {
            currentIndex = (currentIndex + 1) % testimonialsData.length;
            renderTestimonial(currentIndex);
        }

        function prevTestimonial() {
            currentIndex = (currentIndex - 1 + testimonialsData.length) % testimonialsData.length;
            renderTestimonial(currentIndex);
        }

        function startAutoRotation() {
            stopAutoRotation();
            progressPercent = 0;
            
            // Progress bar updates every 50ms
            progressTimer = setInterval(() => {
                progressPercent += (50 / ROTATE_INTERVAL) * 100;
                if (progressPercent > 100) progressPercent = 100;
                if (tProgressBar) tProgressBar.style.width = progressPercent + '%';
            }, 50);

            timer = setInterval(() => {
                nextTestimonial();
            }, ROTATE_INTERVAL);
        }

        function stopAutoRotation() {
            if (timer) clearInterval(timer);
            if (progressTimer) clearInterval(progressTimer);
        }

        btnNext.addEventListener('click', () => {
            nextTestimonial();
            startAutoRotation();
        });

        btnPrev.addEventListener('click', () => {
            prevTestimonial();
            startAutoRotation();
        });

        // Pause on hover
        card.addEventListener('mouseenter', stopAutoRotation);
        card.addEventListener('mouseleave', startAutoRotation);
        card.addEventListener('touchstart', stopAutoRotation, { passive: true });
        card.addEventListener('touchend', startAutoRotation, { passive: true });

        // Initialize
        renderTestimonial(0);
        startAutoRotation();
    </script>

    <!-- 100 Verified Testimonials Data & Slider Controller -->
    <script src="assets/js/testimonials.js"></script>
    <script src="assets/js/testimonial-slider.js"></script>
    <script src="assets/js/animations.js"></script>

    <!-- FLOATING WHATSAPP BUTTON (FIXED BOTTOM RIGHT) -->
    <a href="https://wa.me/2347019602639?text=Hello%20Odunayo%2C%20I%20need%20assistance%20with%20Newton%20Academy" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white shadow-2xl flex items-center justify-center transition-all hover:scale-110 active:scale-95 group" aria-label="Chat with Newton Academy Support on WhatsApp">
        <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        <span class="sr-only">Support WhatsApp</span>
    </a>

</body>
</html>
