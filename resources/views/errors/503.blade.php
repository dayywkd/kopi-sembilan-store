<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Dalam Pemeliharaan | Toko Kopi Sembilan</title>
    
    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,300;0,400;0,600;0,700;0,800;0,900;1,400;1,700&family=Playfair+Display:ital,wght@0,600;0,800;1,600;1,800&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material-Symbols-Outlined:opsz,wght,FILL,GRAD@24,300,0,0" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-cream': '#FBF9F5',
                        'brand-dark': '#121212',
                        'brand-accent': '#C8A97E',
                    },
                    fontFamily: {
                        sans: ['Inter', 'Hanken Grotesk', 'sans-serif'],
                        display: ['Playfair Display', 'serif'],
                        mono: ['Courier', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        .label-tiny {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.25em;
            text-transform: uppercase;
        }

        /* Ambient Background Grid */
        .bg-grid {
            background-size: 36px 36px;
            background-image: 
                linear-gradient(to right, rgba(18, 18, 18, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(18, 18, 18, 0.04) 1px, transparent 1px);
        }

        /* === MOTION GRAPHIC VECTOR ANIMATIONS === */

        /* Barista Arm Gentle Pouring Loop */
        @keyframes scoopDipPour {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            35% { transform: translateY(3px) rotate(-3deg); }
            65% { transform: translateY(-4px) rotate(5deg); }
        }
        .animate-barista-arm {
            animation: scoopDipPour 3.8s ease-in-out infinite;
            transform-origin: 300px 145px;
        }

        /* Stream of Falling Coffee Beans */
        @keyframes fallingBeans1 {
            0% { transform: translateY(-8px) scale(0.6); opacity: 0; }
            20% { opacity: 1; }
            80% { opacity: 1; }
            100% { transform: translateY(38px) scale(1); opacity: 0; }
        }
        @keyframes fallingBeans2 {
            0% { transform: translateY(-10px) scale(0.5); opacity: 0; }
            25% { opacity: 1; }
            85% { opacity: 1; }
            100% { transform: translateY(42px) scale(1.1); opacity: 0; }
        }
        .falling-bean-1 { animation: fallingBeans1 1.3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .falling-bean-2 { animation: fallingBeans2 1.3s cubic-bezier(0.4, 0, 0.6, 1) infinite 0.3s; }
        .falling-bean-3 { animation: fallingBeans1 1.3s cubic-bezier(0.4, 0, 0.6, 1) infinite 0.65s; }
        .falling-bean-4 { animation: fallingBeans2 1.3s cubic-bezier(0.4, 0, 0.6, 1) infinite 0.95s; }

        /* Moka Pot Lid Gentle Tilt Float */
        @keyframes mokaLidFloat {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(-2deg); }
        }
        .animate-moka-lid {
            animation: mokaLidFloat 4.5s ease-in-out infinite;
            transform-origin: 200px 115px;
        }

        /* Steam Trails Wafting Loop */
        @keyframes steamLoop1 {
            0% { transform: translateY(0) scaleX(1); opacity: 0; }
            30% { opacity: 0.7; }
            70% { opacity: 0.3; transform: translateY(-22px) scaleX(1.3); }
            100% { transform: translateY(-40px) scaleX(1.8); opacity: 0; }
        }
        @keyframes steamLoop2 {
            0% { transform: translateY(0) scaleX(1); opacity: 0; }
            40% { opacity: 0.8; }
            80% { opacity: 0.3; transform: translateY(-28px) scaleX(1.4); }
            100% { transform: translateY(-48px) scaleX(2); opacity: 0; }
        }
        .steam-waft-1 { animation: steamLoop1 3.2s ease-out infinite; }
        .steam-waft-2 { animation: steamLoop2 3.8s ease-out infinite 1s; }

        /* Shimmer Bar Loading Animation */
        @keyframes shimmerBar {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .animate-shimmer-bar { animation: shimmerBar 2s linear infinite; }
    </style>
</head>
<body class="bg-brand-cream text-[#121212] font-sans h-full overflow-x-hidden selection:bg-[#121212] selection:text-white">

    <!-- Background Grid -->
    <div class="fixed inset-0 bg-grid z-0 pointer-events-none"></div>

    <main class="relative z-10 min-h-screen flex flex-col justify-between px-6 py-8 md:px-16 max-w-[1440px] mx-auto">
        
        <!-- Header Branding -->
        <header class="flex justify-between items-center w-full border-b border-[#E5E7EB] pb-6">
            <a href="/" class="flex items-center">
                <img src="{{ asset('images/logo_toko_kopi_9.png') }}" alt="Toko Kopi Sembilan" class="h-10 md:h-12 w-auto object-contain">
            </a>
            
            <!-- LED Pulse Status Badge -->
            <div class="flex items-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 px-4 py-2 rounded-full shadow-sm">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-500 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-600"></span>
                </span>
                <span class="label-tiny text-[10px] md:text-xs text-[#121212]">MAINTENANCE IN PROGRESS</span>
            </div>
        </header>

        <!-- Main Content Area -->
        <section class="my-auto py-6 flex flex-col items-center text-center max-w-3xl mx-auto space-y-8">
            
            <!-- MINIMALIST VECTOR MOTION GRAPHIC ILLUSTRATION (Barista & Moka Pot) -->
            <div class="relative w-full max-w-[380px] mx-auto flex justify-center items-center">
                <svg class="w-full h-auto max-h-[300px]" viewBox="0 0 460 380" fill="none" xmlns="http://www.w3.org/2000/svg">
                    
                    <!-- Ground Shadow -->
                    <ellipse cx="230" cy="360" rx="170" ry="10" fill="#121212" fill-opacity="0.05"/>

                    <!-- === RISING STEAM TRAILS === -->
                    <g opacity="0.5">
                        <path class="steam-waft-1" d="M 200 135 Q 190 110 200 85 T 200 40" stroke="#121212" stroke-width="2" stroke-linecap="round" stroke-dasharray="3 5"/>
                        <path class="steam-waft-2" d="M 220 130 Q 235 105 225 80 T 225 35" stroke="#121212" stroke-width="2.5" stroke-linecap="round"/>
                    </g>

                    <!-- === MOKA POT BREWER (Minimalist Line Art) === -->
                    <!-- Handle (Left) -->
                    <path d="M 115 170 C 80 170 75 225 90 265 C 100 288 115 282 115 278" stroke="#121212" stroke-width="10" stroke-linecap="round" fill="none"/>
                    
                    <!-- Bottom Octagonal Base -->
                    <polygon points="115,280 135,355 235,355 255,280" fill="#FBF9F5" stroke="#121212" stroke-width="3.5" stroke-linejoin="round"/>
                    <line x1="150" y1="280" x2="160" y2="355" stroke="#121212" stroke-width="2"/>
                    <line x1="185" y1="280" x2="185" y2="355" stroke="#121212" stroke-width="2"/>
                    <line x1="220" y1="280" x2="210" y2="355" stroke="#121212" stroke-width="2"/>

                    <!-- Middle Collar Ring -->
                    <rect x="110" y="260" width="150" height="20" rx="3" fill="#FBF9F5" stroke="#121212" stroke-width="3.5"/>
                    <line x1="110" y1="270" x2="260" y2="270" stroke="#121212" stroke-width="1.8"/>

                    <!-- Top Chamber -->
                    <polygon points="115,260 130,165 240,165 255,260" fill="#FBF9F5" stroke="#121212" stroke-width="3.5" stroke-linejoin="round"/>
                    <line x1="150" y1="260" x2="160" y2="165" stroke="#121212" stroke-width="2"/>
                    <line x1="185" y1="260" x2="185" y2="165" stroke="#121212" stroke-width="2"/>
                    <line x1="220" y1="260" x2="210" y2="165" stroke="#121212" stroke-width="2"/>

                    <!-- Spout Rim -->
                    <path d="M 115 175 L 98 170 L 115 165" fill="#FBF9F5" stroke="#121212" stroke-width="3.5" stroke-linejoin="round"/>

                    <!-- Hinged Lid (Animated Open Lid) -->
                    <g class="animate-moka-lid">
                        <path d="M 115 165 L 195 100 L 215 115 L 135 170 Z" fill="#FBF9F5" stroke="#121212" stroke-width="3.5" stroke-linejoin="round"/>
                        <path d="M 155 130 L 142 116 L 150 106 L 163 120 Z" fill="#121212" stroke="#121212" stroke-width="1.5"/>
                    </g>

                    <!-- === FALLING COFFEE BEANS ANIMATION === -->
                    <g>
                        <ellipse class="falling-bean-1" cx="210" cy="130" rx="3.5" ry="5" fill="#121212" transform="rotate(20 210 130)"/>
                        <ellipse class="falling-bean-2" cx="220" cy="135" rx="4" ry="5.5" fill="#121212" transform="rotate(-15 220 135)"/>
                        <ellipse class="falling-bean-3" cx="205" cy="140" rx="3.5" ry="5" fill="#121212" transform="rotate(35 205 140)"/>
                        <ellipse class="falling-bean-4" cx="215" cy="145" rx="4.5" ry="6" fill="#121212" transform="rotate(-30 215 145)"/>
                    </g>

                    <!-- === MINIMALIST BARISTA IN APRON === -->
                    <!-- Legs & Trousers -->
                    <path d="M 285 250 L 275 350" stroke="#121212" stroke-width="12" stroke-linecap="round"/>
                    <path d="M 340 250 L 350 350" stroke="#121212" stroke-width="12" stroke-linecap="round"/>

                    <!-- Sneakers -->
                    <path d="M 255 350 C 255 345 275 340 295 350 C 295 356 270 358 255 350 Z" fill="#FBF9F5" stroke="#121212" stroke-width="3" stroke-linejoin="round"/>
                    <line x1="265" y1="353" x2="285" y2="353" stroke="#121212" stroke-width="1.5"/>
                    <path d="M 330 350 C 330 345 350 340 370 350 C 370 356 345 358 330 350 Z" fill="#FBF9F5" stroke="#121212" stroke-width="3" stroke-linejoin="round"/>
                    <line x1="340" y1="353" x2="360" y2="353" stroke="#121212" stroke-width="1.5"/>

                    <!-- Apron Body -->
                    <path d="M 290 120 L 345 125 L 365 255 L 280 250 Z" fill="#121212" stroke="#121212" stroke-width="3" stroke-linejoin="round"/>
                    <!-- Apron Front Pocket -->
                    <path d="M 308 175 L 345 177 L 340 218 L 310 216 Z" fill="none" stroke="#FBF9F5" stroke-width="2" stroke-linejoin="round"/>
                    <!-- Apron Ties -->
                    <path d="M 355 165 C 375 155 390 175 380 190 C 370 205 355 185 360 170" fill="none" stroke="#121212" stroke-width="2.5" stroke-linecap="round"/>

                    <!-- Torso Shirt -->
                    <path d="M 295 120 L 280 88 C 310 75 348 80 358 95 L 345 125" fill="#FBF9F5" stroke="#121212" stroke-width="3" stroke-linejoin="round"/>

                    <!-- Head & Hair -->
                    <path d="M 265 68 C 255 54 270 36 290 40 C 300 45 305 63 285 76 Z" fill="#FBF9F5" stroke="#121212" stroke-width="3"/>
                    <path d="M 260 58 C 255 40 275 26 295 31 C 305 34 310 46 300 55 C 290 46 275 50 260 58 Z" fill="#121212" stroke="#121212" stroke-width="1.8"/>

                    <!-- Left Arm Holding Open Lid -->
                    <path d="M 300 95 L 235 78 L 195 100" fill="none" stroke="#121212" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="195" cy="100" r="4.5" fill="#FBF9F5" stroke="#121212" stroke-width="2"/>

                    <!-- Right Arm & Hand Holding Scoop (Animated Motion Group) -->
                    <g class="animate-barista-arm">
                        <path d="M 320 95 L 270 112 L 225 122" fill="none" stroke="#121212" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="305" y="90" width="10" height="14" rx="2.5" fill="#FBF9F5" stroke="#121212" stroke-width="1.8" transform="rotate(-15 305 90)"/>
                        <line x1="225" y1="122" x2="208" y2="120" stroke="#121212" stroke-width="3.5" stroke-linecap="round"/>
                        <path d="M 208 120 C 198 114 194 123 203 129 C 212 132 216 125 208 120 Z" fill="#121212" stroke="#121212" stroke-width="1.8"/>
                        <circle cx="205" cy="118" r="2.5" fill="#121212"/>
                        <circle cx="209" cy="116" r="2" fill="#121212"/>
                    </g>
                </svg>
            </div>

            <!-- Typography & Messages (Font matching Foto 4: Bold Sans-Serif) -->
            <div class="space-y-4">
                <h1 class="font-sans font-black text-3xl sm:text-5xl md:text-6xl uppercase tracking-tight leading-none text-[#121212]">
                    Roastery Under Maintenance
                </h1>
                
                <p class="font-sans text-xs sm:text-sm text-neutral-600 max-w-xl mx-auto leading-relaxed">
                    Kami sedang menyempurnakan sistem dan menyangrai pengalaman <i>specialty coffee</i> yang lebih baik untuk Anda. Website Toko Kopi Sembilan akan segera kembali aktif.
                </p>
            </div>

            <!-- SOLID BLACK TEXT: WE'LL BE BACK SOON (No Shimmer) -->
            <div class="w-full max-w-md space-y-3 pt-2">
                <div class="text-center">
                    <span class="font-sans text-sm sm:text-base font-extrabold uppercase tracking-[0.25em] text-[#121212]">
                        WE'LL BE BACK SOON
                    </span>
                </div>
                <div class="h-1.5 w-full bg-neutral-200 rounded-full overflow-hidden relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#121212] to-transparent w-full h-full animate-shimmer-bar"></div>
                </div>
            </div>

            <!-- Action Buttons (Matched Height, Font Size & Style) -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4 w-full max-w-md">
                
                <!-- Refresh Button (Single Clean Normal REFRESH Text) -->
                <button onclick="window.location.reload()" 
                        class="group flex w-full sm:w-auto flex-1 items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-8 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white">
                    <span>REFRESH</span>
                </button>

                <!-- Contact Us Direct WhatsApp Link -->
                <a href="https://wa.me/6285336688839?text=Halo%20Toko%20Kopi%20Sembilan,%20saya%20ingin%20bertanya%20mengenai%20pesanan%20saat%20maintenance" 
                   target="_blank" rel="noopener noreferrer"
                   class="group flex w-full sm:w-auto flex-1 items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-8 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <svg class="fill-current text-[#121212] transition-colors duration-300 group-hover:text-white group-hover:scale-110" style="width:18px;height:18px;" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                    </svg>
                    <span>CONTACT US</span>
                </a>
            </div>
        </section>

        <!-- Footer Info -->
        <footer class="w-full border-t border-[#E5E7EB] pt-6 flex flex-col md:flex-row justify-between items-center text-xs text-neutral-500 font-sans gap-4">
            <div class="label-tiny text-[10px] text-neutral-400">
                TOKO KOPI SEMBILAN — SPECIALTY COFFEE ROASTERY
            </div>
            <div class="label-tiny text-[10px] text-neutral-400">
                KUTOREJO, TUBAN, JAWA TIMUR 62311
            </div>
        </footer>
    </main>

</body>
</html>
