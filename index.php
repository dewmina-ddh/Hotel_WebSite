<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIORA | Coastal Sanctuary & Curated Private Villas — Hikkaduwa, Sri Lanka</title>
    <meta name="description" content="Experience timeless luxury, comfort, and architectural serenity overlooking the Indian Ocean. Curated rooms and private pool villas in Hikkaduwa, Sri Lanka.">
    
    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN with Exact Luxury Palette from User Reference -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        luxury: {
                            pale: '#E8D9C4',        /* Swatch 1: Warm Sand Linen */
                            paleLight: '#F7F3EE',   /* Alabaster / Clean Cream */
                            paleDark: '#D4C1A8',
                            gold: '#785D32',        /* Swatch 2: Earthy Antique Gold */
                            goldHover: '#634C28',
                            goldLight: '#A38453',
                            rough: '#3E160C',       /* Swatch 3: Deep Roasted Teak / Mahogany */
                            roughLight: '#592416',
                            navy: '#050A30',        /* Swatch 4: Off-Navy / Midnight Obsidian */
                            navySurface: '#0B1342',
                            borderGold: 'rgba(120, 93, 50, 0.25)',
                            borderPale: 'rgba(232, 217, 196, 0.4)',
                        },
                        royal: {
                            midnight: '#050A30',
                            sapphire: '#0B1342',
                            gold: '#E8D9C4',
                            goldHover: '#D4C1A8',
                            goldLight: '#A38453',
                            cardBorder: 'rgba(120, 93, 50, 0.25)',
                        }
                    },
                    boxShadow: {
                        'gold-soft': '0 10px 28px rgba(120, 93, 50, 0.18)',
                        'luxury-card': '0 20px 45px -12px rgba(5, 10, 48, 0.12)',
                        'card-depth': '0 25px 50px -15px rgba(5, 10, 48, 0.65)',
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom smooth scrollbar matching the Nature & Luxury Palette */
        ::-webkit-scrollbar {
            width: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #050A30;
        }
        ::-webkit-scrollbar-thumb {
            background: #785D32;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #A38453;
        }

        /* Subtle button hover shimmer */
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .shimmer-hover {
            position: relative;
            overflow: hidden;
        }
        .shimmer-hover::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(232, 217, 196, 0.35), transparent);
            transform: translateX(-100%);
        }
        .shimmer-hover:hover::after {
            animation: shimmer 1.3s infinite;
        }
    </style>
</head>
<body class="bg-[#FAF8F5] text-stone-800 font-sans antialiased selection:bg-luxury-gold selection:text-white relative">

    <!-- 0. TOP EDITORIAL GOLD & OFF-NAVY TICKER BAR -->
    <div class="bg-black text-luxury-pale/90 text-[10px] uppercase tracking-[0.22em] border-b border-white/15 hidden lg:block relative z-50">
        <div class="max-w-7xl mx-auto px-6 py-2.5 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <span class="flex items-center gap-2 text-luxury-goldLight font-semibold">
                    <span class="w-2 h-2 rounded-full bg-luxury-goldLight animate-ping"></span>
                    <span>Hikkaduwa Coast, Sri Lanka</span>
                </span>
                <span class="text-white/20">•</span>
                <span id="live-weather" class="text-luxury-pale/90">28°C Gentle Ocean Breeze</span>
                <span class="text-white/20">•</span>
                <span id="local-time-ticker" class="text-white/90">Local Time: 09:30 PM IST</span>
            </div>

            <div class="flex items-center space-x-6">
                <div class="flex items-center gap-2">
                    <span class="text-white/50">CURRENCY:</span>
                    <select id="currency-selector" onchange="changeCurrency(this.value)" class="bg-transparent text-luxury-pale font-bold border-none cursor-pointer focus:outline-none text-[10px]">
                        <option value="USD" class="bg-black text-white">USD ($)</option>
                        <option value="LKR" class="bg-black text-white">LKR (Rs.)</option>
                        <option value="EUR" class="bg-black text-white">EUR (€)</option>
                        <option value="GBP" class="bg-black text-white">GBP (£)</option>
                    </select>
                </div>
                <span class="text-white/20">•</span>
                <a href="tel:+94912245890" class="hover:text-luxury-pale transition flex items-center gap-1.5 text-white/90">
                    <span>Direct Concierge: +94 (91) 224 5890</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 1. FULL-BLEED HERO SECTION (ORGANIC NATURE ARCHITECTURE & CENTERED HERO) -->
    <section id="home" class="relative min-h-[92vh] flex flex-col justify-between text-white overflow-hidden">
        <!-- Background Hero (Sunlit Coastal Ocean & Infinity Pool Sanctuary) -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=2600&q=90" 
                 alt="Liora Nature Sanctuary Hikkaduwa Coastal Horizon" 
                 class="w-full h-full object-cover scale-105 duration-1000 ease-out transition-transform">
            <!-- Refined Contrast Vignette (Bright Coastal Sky & Pristine Typography Clarity) -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/25 to-black/70"></div>
            <div class="absolute inset-0 bg-[#050A30]/20 mix-blend-multiply"></div>
        </div>
        </div>

        <!-- Transparent Navigation (Balanced, Essential Links & Absolute Centered Brand Name) -->
        <header id="main-header" class="relative z-40 w-full transition-all duration-300 border-b border-white/10">
            <nav class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex items-center justify-between relative">
                <!-- Left Menu Links (Essential Stays & Celebrations) -->
                <div class="hidden md:flex items-center space-x-10 text-[11px] uppercase tracking-[0.22em] font-medium text-white/90 flex-1 justify-start">
                    <a href="#accommodations" class="hover:text-[#E5B582] transition duration-200">Rooms &amp; Villas</a>
                    <a href="#weddings" class="hover:text-[#E5B582] transition duration-200">Weddings</a>
                </div>

                <!-- Center Brand Logo (Absolute Dead Center on Screen) -->
                <a href="#" class="text-center group flex flex-col items-center shrink-0 mx-auto md:absolute md:left-1/2 md:-translate-x-1/2">
                    <span class="font-serif text-3xl sm:text-4xl font-normal tracking-[0.28em] block leading-none text-white group-hover:text-[#E5B582] transition duration-300">LIORA</span>
                    <span class="text-[8px] uppercase tracking-[0.45em] text-[#E5B582] block mt-1.5 font-semibold">NATURE SANCTUARY • HIKKADUWA</span>
                </a>

                <!-- Right Menu Links & CTA (Essential Amenities & Contact) -->
                <div class="hidden md:flex items-center space-x-8 text-[11px] uppercase tracking-[0.22em] font-medium text-white/90 flex-1 justify-end">
                    <a href="#resources" class="hover:text-[#E5B582] transition duration-200">Amenities</a>
                    <a href="#contact" class="hover:text-[#E5B582] transition duration-200">Contact</a>
                    <a href="#book" class="bg-luxury-gold hover:bg-luxury-goldHover text-white text-[10px] uppercase font-bold tracking-[0.2em] px-6 py-2.5 rounded-none transition shadow-gold-soft shimmer-hover">
                        Reserve Stay
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="menu-btn" aria-label="Toggle Navigation Menu" class="md:hidden p-2 rounded-none bg-white/10 backdrop-blur-md border border-white/20 ml-auto">
                    <svg class="w-6 h-6 text-luxury-pale" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </nav>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu" class="hidden md:hidden bg-luxury-navy/98 backdrop-blur-2xl border-b border-white/10 px-6 py-6 space-y-4 text-xs uppercase tracking-widest text-white/90 shadow-2xl transition-all">
                <a href="#experience" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Nature Experience</a>
                <a href="#accommodations" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Rooms & Villas</a>
                <a href="#weddings" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Wedding & Banquet Halls</a>
                <a href="#resources" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Sanctuary Amenities</a>
                <a href="#packages" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Curated Packages</a>
                <a href="#gallery" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Visual Journal</a>
                <a href="#reviews" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Guest Reviews</a>
                <a href="#contact" onclick="toggleMobileMenu()" class="block py-2 border-b border-white/10 hover:text-luxury-pale transition">✦ Contact & Location</a>
                <div class="pt-2 flex items-center justify-between">
                    <span class="text-white/60 text-[10px]">CURRENCY:</span>
                    <select onchange="changeCurrency(this.value)" class="bg-luxury-navySurface text-luxury-pale border border-white/20 rounded-none px-3 py-1.5 text-xs">
                        <option value="USD">USD ($)</option>
                        <option value="LKR">LKR (Rs.)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="GBP">GBP (£)</option>
                    </select>
                </div>
                <a href="#book" onclick="toggleMobileMenu()" class="block text-center bg-luxury-gold text-white py-3 rounded-none font-bold uppercase tracking-widest mt-3 shadow-lg">
                    Check Availability
                </a>
            </div>
        </header>

        <!-- Hero Main Content Area (Centered in Middle) -->
        <div class="relative z-20 max-w-5xl mx-auto w-full px-5 sm:px-8 pb-28 pt-16 flex flex-col items-center justify-center text-center">
            <h1 class="font-serif text-5xl sm:text-6xl md:text-7xl lg:text-[84px] font-normal leading-[1.06] tracking-tight text-white max-w-4xl mx-auto drop-shadow-[0_4px_24px_rgba(0,0,0,0.65)]">
                Unlock Your <br>
                <span class="italic font-light text-[#E5B582] drop-shadow-[0_4px_22px_rgba(229,181,130,0.5)]">Best Stays</span>
            </h1>

            <p class="text-white/95 text-sm sm:text-base md:text-lg mt-5 max-w-2xl mx-auto leading-relaxed font-light drop-shadow-[0_2px_12px_rgba(0,0,0,0.7)]">
                Where sculpted natural teak and organic limestone architecture meet the serene ocean tides of Hikkaduwa. Discover secluded pool residences, coastal Ayurveda, and pristine coral sanctuary calm.
            </p>

            <!-- Balanced Button Row (Sharp Architectural Edges) -->
            <div class="mt-9 flex flex-wrap justify-center items-center gap-3.5">
                <a href="#accommodations" class="bg-luxury-gold hover:bg-luxury-goldHover text-white text-xs font-bold uppercase tracking-[0.2em] px-8 py-3.5 rounded-none transition shadow-gold-soft flex items-center gap-2 shimmer-hover">
                    <span>Explore Stays</span>
                    <span>↓</span>
                </a>
                <a href="#packages" class="bg-black/50 hover:bg-black/75 backdrop-blur-md border border-white/30 text-white text-xs font-semibold uppercase tracking-[0.18em] px-7 py-3.5 rounded-none transition">
                    Curated Packages
                </a>
                <div onclick="openVideoModal()" class="cursor-pointer inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white text-xs font-medium uppercase tracking-[0.18em] px-6 py-3.5 rounded-none transition shadow-lg">
                    <span class="w-5 h-5 rounded-none bg-luxury-gold text-white flex items-center justify-center text-[10px] font-bold">▶</span>
                    <span>Watch Sanctuary Film</span>
                </div>
            </div>
        </div>
    </section>

    <!-- OVERLAPPING QUICK RESERVATION BAR (Floating Seamlessly into Clean Linen Section) -->
    <div id="book" class="max-w-6xl mx-auto px-5 sm:px-8 -mt-16 sm:-mt-20 relative z-30">
        <div class="bg-white rounded-none shadow-[0_20px_55px_-10px_rgba(5,10,48,0.14)] border border-stone-200/90 p-6 sm:p-8 text-stone-900">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-5 pb-4 border-b border-stone-100">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-luxury-gold block">DIRECT RESERVATIONS • BEST NATURE RETREAT GUARANTEE</span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-luxury-navy mt-0.5">Check Availability & Instant Rates</h3>
                </div>
                <div class="mt-2 md:mt-0 flex items-center gap-3 text-xs text-stone-600">
                    <span class="inline-flex items-center gap-1.5 text-emerald-800 font-semibold bg-emerald-50 px-3 py-1 rounded-none border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> 30% Advance Deposit Allowed
                    </span>
                    <span class="text-stone-300">•</span>
                    <span class="text-stone-600 font-light">Free 72h Cancellation</span>
                </div>
            </div>

            <form id="booking-form" onsubmit="handleBookingSubmit(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <!-- Custom Interactive Datepicker Trigger: Check-In -->
                <div onclick="openCalendarModal('checkin')" class="cursor-pointer group">
                    <label class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-500 mb-1.5 group-hover:text-luxury-gold transition">Check-In</label>
                    <div class="w-full bg-[#FAF8F5] border border-stone-300 rounded-xl px-4 py-2.5 flex items-center justify-between text-stone-900 group-hover:border-luxury-gold transition shadow-sm h-[48px]">
                        <div>
                            <span id="display-checkin" class="text-xs font-semibold text-luxury-navy block leading-tight">Select Arrival</span>
                            <span class="text-[10px] text-stone-400 font-normal">From 02:00 PM</span>
                        </div>
                        <span class="text-luxury-gold text-sm">📅</span>
                    </div>
                    <input type="hidden" id="book-checkin" value="">
                </div>

                <!-- Custom Interactive Datepicker Trigger: Check-Out -->
                <div onclick="openCalendarModal('checkout')" class="cursor-pointer group">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-500 group-hover:text-luxury-gold transition">Check-Out</label>
                        <span id="display-nights-badge" class="text-[9px] bg-luxury-pale text-luxury-rough font-bold px-2 py-0.5 rounded-none">3 Nights</span>
                    </div>
                    <div class="w-full bg-[#FAF8F5] border border-stone-300 rounded-xl px-4 py-2.5 flex items-center justify-between text-stone-900 group-hover:border-luxury-gold transition shadow-sm h-[48px]">
                        <div>
                            <span id="display-checkout" class="text-xs font-semibold text-luxury-navy block leading-tight">Select Departure</span>
                            <span class="text-[10px] text-stone-400 font-normal">Until 12:00 PM</span>
                        </div>
                        <span class="text-luxury-gold text-sm">📅</span>
                    </div>
                    <input type="hidden" id="book-checkout" value="">
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-500 mb-1.5">Guests</label>
                    <select id="book-guests" class="w-full bg-[#FAF8F5] border border-stone-300 rounded-xl px-4 py-3 text-xs font-medium text-stone-900 focus:outline-none focus:border-luxury-gold transition shadow-sm h-[48px]">
                        <option value="2 Adults">2 Adults (Couples)</option>
                        <option value="2 Adults, 1 Child">2 Adults, 1 Child</option>
                        <option value="4 Adults (Family)">4 Adults (Family)</option>
                        <option value="6 Adults (Group Villa)">6 Adults (Group Residence)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-500 mb-1.5">Room / Villa</label>
                    <select id="book-room-select" class="w-full bg-[#FAF8F5] border border-stone-300 rounded-xl px-4 py-3 text-xs font-medium text-stone-900 focus:outline-none focus:border-luxury-gold transition shadow-sm h-[48px]">
                        <option value="Any">All Rooms & Villas</option>
                        <option value="Deluxe Garden Room" data-price="95">Deluxe Garden Room ($95)</option>
                        <option value="Ocean Panorama Suite" data-price="145">Ocean Panorama Suite ($145)</option>
                        <option value="Forest Canopy Villa" data-price="220">Forest Canopy Villa ($220)</option>
                        <option value="Horizon Cliff Pool Villa" data-price="290">Horizon Cliff Pool Villa ($290)</option>
                        <option value="Royal 2-Bedroom Pool Villa" data-price="420">Royal 2-Bedroom Pool Villa ($420)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-luxury-gold hover:bg-luxury-goldHover text-white text-xs font-bold uppercase tracking-[0.18em] py-3.5 px-6 rounded-xl transition shadow-xl h-[48px] hover:scale-[1.02] flex items-center justify-center gap-1.5">
                    <span>Check & Book Stay</span>
                    <span>→</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 2. SECTION 1: EXPERIENCE UNMATCHED LUXURY (Warm Linen Canvas) -->
    <section id="experience" class="bg-[#FAF8F5] text-luxury-navy pt-28 pb-24 px-5 sm:px-8 relative border-b border-stone-200">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="text-[10px] uppercase tracking-[0.3em] text-luxury-gold font-bold">ABOUT LIORA SANCTUARY</div>
                <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal leading-[1.1] text-luxury-navy">
                    Life Along <br>
                    <span class="italic font-light text-luxury-rough">The Coast</span>
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed max-w-lg font-light">
                    Nestled among dramatic coastal rock formations, towering coconut palms, and organic gardens in Hikkaduwa, Liora offers an intimate dialogue between human comfort and wild ocean stillness. Designed with local quarried limestone, weathered teakwood, and panoramic glass to immerse your senses in total nature.
                </p>

                <div class="pt-2">
                    <a href="#accommodations" class="inline-block border border-luxury-gold text-luxury-gold hover:bg-luxury-gold hover:text-white px-7 py-3 rounded-full text-xs uppercase tracking-widest font-bold transition">
                        Explore Residences →
                    </a>
                </div>

                <!-- Three Big Statistics Ticker -->
                <div class="grid grid-cols-3 gap-6 pt-10 border-t border-stone-200 max-w-md">
                    <div>
                        <span class="font-serif text-3xl sm:text-4xl font-normal text-luxury-rough block">100%</span>
                        <span class="text-[10px] uppercase tracking-wider text-stone-500 block mt-1">Ocean & Forest</span>
                    </div>
                    <div>
                        <span class="font-serif text-3xl sm:text-4xl font-normal text-luxury-rough block">5 MIN</span>
                        <span class="text-[10px] uppercase tracking-wider text-stone-500 block mt-1">To Coral Sanctuary</span>
                    </div>
                    <div>
                        <span class="font-serif text-3xl sm:text-4xl font-normal text-luxury-rough block">10</span>
                        <span class="text-[10px] uppercase tracking-wider text-stone-500 block mt-1">Acres Seclusion</span>
                    </div>
                </div>
            </div>

            <!-- Right Vertical Sanctuary Image -->
            <div class="lg:col-span-6">
                <div class="rounded-none overflow-hidden shadow-card-depth aspect-[4/3] sm:aspect-[16/11] border border-stone-200">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=85" 
                         alt="Luxury Forest Room" 
                         class="w-full h-full object-cover hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>
    </section>

    <!-- CUSTOM LUXURY CALENDAR DATE PICKER MODAL -->
    <div id="luxury-calendar-modal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md hidden items-center justify-center p-4 overflow-y-auto" onclick="closeCalendarModal()">
        <div class="bg-white text-luxury-navy rounded-[28px] max-w-md w-full p-6 sm:p-7 shadow-2xl relative border border-stone-200 my-8" onclick="event.stopPropagation()">
            <button onclick="closeCalendarModal()" aria-label="Close Calendar" class="absolute top-5 right-5 text-stone-400 hover:text-stone-800 text-sm font-bold w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center transition">✕</button>
            
            <div class="text-center pb-3.5 border-b border-stone-200">
                <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-luxury-gold block">SELECT RESERVATION DATES</span>
                <h3 class="font-serif text-2xl font-semibold text-luxury-navy mt-0.5">Plan Your Sanctuary Stay</h3>
                <p class="text-xs text-stone-500 mt-0.5 font-light">Select your arrival and departure dates</p>
            </div>

            <!-- Quick Duration Presets -->
            <div class="pt-3.5 pb-2">
                <span class="text-[9px] font-bold uppercase tracking-wider text-stone-400 block mb-2">Duration Presets:</span>
                <div class="flex flex-wrap gap-1.5 text-xs">
                    <button type="button" onclick="setCalendarPreset(2)" class="px-3 py-1 rounded-full border border-stone-200 bg-[#fbfaf8] hover:border-luxury-gold hover:text-luxury-gold font-semibold transition text-stone-700 text-[11px]">✦ 2 Nights (Weekend)</button>
                    <button type="button" onclick="setCalendarPreset(3)" class="px-3 py-1 rounded-full border border-luxury-gold bg-luxury-pale/50 text-luxury-rough font-bold transition text-[11px]">✦ 3 Nights (Popular)</button>
                    <button type="button" onclick="setCalendarPreset(5)" class="px-3 py-1 rounded-full border border-stone-200 bg-[#fbfaf8] hover:border-luxury-gold hover:text-luxury-gold font-semibold transition text-stone-700 text-[11px]">✦ 5 Nights (Wellness)</button>
                    <button type="button" onclick="setCalendarPreset(7)" class="px-3 py-1 rounded-full border border-stone-200 bg-[#fbfaf8] hover:border-luxury-gold hover:text-luxury-gold font-semibold transition text-stone-700 text-[11px]">✦ 7 Nights (Week)</button>
                </div>
            </div>

            <!-- Month Navigator -->
            <div class="flex items-center justify-between py-3 px-1 border-t border-stone-100 mt-2">
                <button type="button" onclick="navCalendarMonth(-1)" aria-label="Previous Month" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-luxury-pale flex items-center justify-center text-stone-700 font-bold transition">‹</button>
                <span id="calendar-month-title" class="font-serif text-lg font-semibold text-luxury-navy tracking-wide"></span>
                <button type="button" onclick="navCalendarMonth(1)" aria-label="Next Month" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-luxury-pale flex items-center justify-center text-stone-700 font-bold transition">›</button>
            </div>

            <!-- Calendar Days Header -->
            <div class="grid grid-cols-7 text-center text-[10px] font-bold text-stone-400 uppercase tracking-widest pb-2">
                <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
            </div>

            <!-- Days Grid -->
            <div id="calendar-days-grid" class="grid grid-cols-7 gap-y-1 text-center text-xs font-medium min-h-[220px]"></div>

            <!-- Calendar Summary Footer -->
            <div class="mt-4 pt-4 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-stone-600 text-center sm:text-left">
                    <span id="calendar-selection-summary" class="font-semibold text-luxury-navy block text-sm">3 Nights Selected</span>
                    <span id="calendar-dates-summary" class="text-[11px] text-stone-500">Selected range</span>
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="button" onclick="closeCalendarModal()" class="w-1/2 sm:w-auto px-4 py-2.5 rounded-xl text-xs font-semibold text-stone-500 hover:text-stone-900 transition">Cancel</button>
                    <button type="button" onclick="applyCalendarDates()" class="w-1/2 sm:w-auto bg-luxury-gold hover:bg-luxury-goldHover text-white px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-md">Apply Dates</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CINEMATIC OCEAN RESORT BANNER (Matching Reference Image) -->
    <div class="relative w-full h-[240px] sm:h-[320px] overflow-hidden my-14 border-t border-b border-luxury-borderPale">
        <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=2000&q=85" 
             alt="Liora Luxury Resort Ocean Horizon" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-luxury-navy/85 via-luxury-navy/40 to-luxury-navy/85 flex flex-col items-center justify-center text-center px-4">
            <span class="text-[10px] uppercase tracking-[0.4em] text-luxury-pale font-semibold block mb-2">HIKKADUWA • SRI LANKA</span>
            <h2 class="font-serif text-4xl sm:text-6xl text-white font-normal tracking-[0.3em] uppercase drop-shadow-md">LIORA</h2>
            <span class="text-xs sm:text-sm uppercase tracking-[0.45em] text-luxury-pale/90 font-medium block mt-1">LUXURY & RESORT</span>
        </div>
    </div>

    <!-- 3. SECTION 2: ELEGANTLY CURATED ROOMS & VILLAS (Clean White Luxury Canvas) -->
    <section id="accommodations" class="bg-[#faf9f6] text-stone-900 py-24 px-5 sm:px-8 border-t border-b border-stone-200">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-gold font-bold block">ACCOMMODATIONS</span>
                    <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal mt-2 leading-tight text-stone-900">
                        Elegantly <br class="hidden sm:inline">
                        <span class="italic font-light text-luxury-rough">Curated Rooms</span>
                    </h2>
                    <p class="text-stone-500 text-xs sm:text-sm mt-3 max-w-md font-light">
                        Discover 5 handcrafted ocean sanctuaries with handcrafted teak, limestone bathrooms, and flexible 30% advance deposit booking.
                    </p>
                </div>

                <!-- Category Switcher Filter Pills -->
                <div class="inline-flex bg-white p-1 rounded-none border border-stone-200 shadow-sm">
                    <button onclick="filterStays('all', this)" class="stay-tab bg-luxury-navy text-luxury-pale px-6 py-2.5 rounded-none text-xs font-bold uppercase tracking-wider transition shadow">
                        All Stays (5)
                    </button>
                    <button onclick="filterStays('room', this)" class="stay-tab text-stone-600 hover:text-stone-900 px-6 py-2.5 rounded-none text-xs font-semibold uppercase tracking-wider transition">
                        Rooms (2)
                    </button>
                    <button onclick="filterStays('villa', this)" class="stay-tab text-stone-600 hover:text-stone-900 px-6 py-2.5 rounded-none text-xs font-semibold uppercase tracking-wider transition">
                        Private Villas (3)
                    </button>
                </div>
            </div>

            <!-- Cards Container Grid -->
            <div id="stays-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"></div>
        </div>
    </section>

    <!-- STAY MULTI-PHOTO DETAILS MODAL (Exact Matching Reference Screenshot) -->
    <div id="stay-modal" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md hidden items-center justify-center p-3 sm:p-6 overflow-y-auto" onclick="closeStayModal()">
        <div class="bg-[#050A30] text-slate-100 rounded-none max-w-4xl w-full overflow-hidden shadow-2xl my-6 relative border border-white/10" onclick="event.stopPropagation()">
            <!-- Modal Media Header -->
            <div class="relative bg-black/40 aspect-[16/10] sm:aspect-[16/9] max-h-[420px] overflow-hidden group">
                <img id="modal-main-img" src="" alt="Preview" class="w-full h-full object-cover transition-all duration-700">
                <span id="modal-badge" class="absolute top-5 left-5 bg-[#050A30]/85 backdrop-blur-md text-luxury-pale border border-luxury-gold/40 text-[10px] font-bold uppercase tracking-[0.25em] px-4 py-1.5 rounded-full shadow-lg z-20">LUXURY ROOM</span>
                <button onclick="closeStayModal()" aria-label="Close Modal" class="absolute top-5 right-5 bg-black/60 hover:bg-black/90 text-white w-10 h-10 rounded-full font-bold shadow-xl flex items-center justify-center transition border border-white/20 hover:scale-105 z-20">✕</button>
            </div>

            <!-- Photo Thumbnails Strip -->
            <div id="modal-thumbs" class="flex gap-3 px-6 sm:px-8 py-3.5 overflow-x-auto bg-[#080E38] border-b border-white/10"></div>

            <div class="p-6 sm:p-9 space-y-6 bg-[#050A30]">
                <!-- Title & Rate Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
                    <div>
                        <h3 id="modal-title" class="font-serif text-3xl sm:text-4xl font-normal text-white">Deluxe Garden Room</h3>
                        <p id="modal-subtitle" class="text-xs sm:text-sm text-slate-300 mt-1 font-light">Tropical Garden • Complimentary Breakfast & Wi-Fi</p>
                    </div>
                    <div class="bg-[#0B1342] px-6 py-3.5 rounded-2xl border border-luxury-gold/30 text-left sm:text-right shrink-0">
                        <span class="text-[9px] uppercase tracking-[0.2em] text-slate-400 block font-semibold">NIGHTLY RATE</span>
                        <div class="flex items-baseline gap-1 sm:justify-end mt-0.5">
                            <span id="modal-price" class="font-serif text-2xl sm:text-3xl font-bold text-luxury-pale">$95 / night</span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-light block">Includes Breakfast & Taxes</span>
                    </div>
                </div>

                <!-- Key Specs Grid: 4 dark luxury cards matching screenshot -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="bg-[#0B1342] p-4 rounded-2xl border border-white/10">
                        <span class="text-[9px] uppercase tracking-wider text-slate-400 block font-bold">CAPACITY</span>
                        <strong id="modal-guests" class="text-white font-semibold block mt-1.5 text-sm sm:text-base">2 Adults</strong>
                    </div>
                    <div class="bg-[#0B1342] p-4 rounded-2xl border border-white/10">
                        <span class="text-[9px] uppercase tracking-wider text-slate-400 block font-bold">AREA</span>
                        <strong id="modal-size" class="text-white font-semibold block mt-1.5 text-sm sm:text-base">42 m²</strong>
                    </div>
                    <div class="bg-[#0B1342] p-4 rounded-2xl border border-white/10">
                        <span class="text-[9px] uppercase tracking-wider text-slate-400 block font-bold">BEDDING</span>
                        <strong id="modal-bed" class="text-white font-semibold block mt-1.5 text-sm sm:text-base">1 King Teak Bed</strong>
                    </div>
                    <div class="bg-[#0B1342] p-4 rounded-2xl border border-white/10">
                        <span class="text-[9px] uppercase tracking-wider text-slate-400 block font-bold">VIEW</span>
                        <strong id="modal-view" class="text-white font-semibold block mt-1.5 text-sm sm:text-base">Tropical Garden</strong>
                    </div>
                </div>

                <!-- Advance Deposit Banner -->
                <div class="bg-gradient-to-r from-[#3E160C]/60 via-[#0B1342] to-[#785D32]/30 p-4 rounded-2xl border border-luxury-gold/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-luxury-gold text-white flex items-center justify-center text-base shrink-0 shadow">💳</span>
                        <div>
                            <h4 class="font-semibold text-xs sm:text-sm text-white">Flexible Advance Deposit Booking</h4>
                            <p class="text-[11px] text-slate-300 mt-0.5">Pay only <strong class="text-luxury-pale">30% advance now</strong> to lock your stay. Pay remaining 70% balance at check-in.</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-white/10 text-luxury-pale px-3 py-1 rounded-full border border-luxury-pale/30 shrink-0">Instant Lock</span>
                </div>

                <!-- Room Description -->
                <div class="space-y-1.5 pt-1">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-luxury-goldLight block">ROOM DESCRIPTION</span>
                    <p id="modal-desc" class="text-slate-300 text-xs sm:text-sm leading-relaxed font-light"></p>
                </div>

                <!-- Included Amenities -->
                <div class="space-y-2 pt-1">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-luxury-goldLight block">INCLUDED AMENITIES</span>
                    <div id="modal-amenities" class="flex flex-wrap gap-2"></div>
                </div>

                <!-- Action Footer Buttons -->
                <div class="pt-5 border-t border-white/10 flex items-center justify-between gap-4">
                    <button onclick="closeStayModal()" class="text-xs font-semibold uppercase tracking-widest text-slate-400 hover:text-white transition px-2 py-2">
                        CLOSE
                    </button>
                    <div class="flex items-center gap-3">
                        <button onclick="contactConciergeViaWhatsApp()" class="hidden sm:inline-flex text-emerald-400 hover:text-emerald-300 bg-emerald-950/50 hover:bg-emerald-900/50 border border-emerald-500/30 px-5 py-3 rounded-full text-xs font-bold uppercase tracking-wider transition items-center gap-1.5">
                            <span>💬 WhatsApp</span>
                        </button>
                        <button id="modal-book-btn" class="bg-luxury-pale hover:bg-white text-luxury-navy px-8 py-3 rounded-none text-xs font-bold uppercase tracking-widest shadow-xl transition flex items-center gap-2 hover:scale-[1.02]">
                            <span>BOOK THIS STAY →</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3.5. WEDDINGS & GRAND BANQUET CELEBRATIONS (Architectural Luxury Venues) -->
    <section id="weddings" class="bg-[#FAF8F5] text-stone-900 py-24 sm:py-28 px-5 sm:px-8 border-t border-b border-stone-200 relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                <span class="text-[10px] font-bold uppercase tracking-[0.35em] text-[#785D32] block mb-2">✦ DESTINATION WEDDINGS &amp; CELEBRATIONS • HIKKADUWA</span>
                <h2 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-[#1A202C] leading-tight">
                    Weddings &amp; Grand Banquets
                </h2>
                <p class="text-stone-600 text-xs sm:text-sm mt-3 font-light leading-relaxed max-w-xl mx-auto">
                    Experience timeless coastal romance where handcrafted teak architecture meets the gentle rhythm of the Indian Ocean. From grand pillarless ballroom banquets to sunset beach ceremonies, our event specialists curate every memory to perfection.
                </p>
                <div class="inline-flex items-center gap-2 bg-white px-4 py-1.5 rounded-none border border-stone-300/80 text-[11px] text-stone-600 mt-5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span class="font-medium tracking-wide">Bespoke Event Consultations • No Online Payment Required • Personalized Quotations</span>
                </div>
            </div>

            <!-- 3 Main Wedding Venues / Halls Grid (Sharp Corners / rounded-none) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Hall 1: The Grand Coral Ballroom -->
                <div class="bg-white border border-stone-200/90 rounded-none overflow-hidden shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 flex flex-col group">
                    <div class="relative aspect-[16/11] overflow-hidden bg-black/20">
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80" 
                             alt="The Grand Coral Ballroom" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#050A30] text-[#E8D9C4] text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-none border border-[#785D32]/40 shadow-md">
                            Indoor Pillarless Ballroom
                        </span>
                        <div class="absolute bottom-3 left-4 right-4 text-white">
                            <h3 class="font-serif text-2xl font-normal text-white">The Grand Coral Ballroom</h3>
                            <p class="text-[11px] text-[#E8D9C4] uppercase tracking-wider mt-0.5">Grand Receptions &amp; Luxury Banquets</p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Specifications Table -->
                            <div class="grid grid-cols-2 gap-3 py-3 border-b border-stone-200 text-xs">
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Capacity</span>
                                    <strong class="text-stone-800 font-semibold">300 – 500 Guests</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Area</span>
                                    <strong class="text-stone-800 font-semibold">650 m² (7,000 sq.ft)</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Setting</span>
                                    <strong class="text-stone-800 font-semibold">Climate-Controlled Indoor</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Foyer</span>
                                    <strong class="text-stone-800 font-semibold">Private Cocktail Terrace</strong>
                                </div>
                            </div>

                            <p class="text-xs text-stone-600 leading-relaxed font-light mt-4 mb-4">
                                Our premier air-conditioned grand ballroom features soaring 6-meter ceilings, acoustic crystal chandeliers, intelligent dynamic mood lighting, and an expansive pillarless floor accommodating lavish banquets, stage productions, and dance floors.
                            </p>

                            <!-- Inclusions List -->
                            <div class="space-y-2 text-xs text-stone-700 pb-4 border-b border-stone-200">
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Dedicated Bridal Dressing &amp; Relaxation Suite</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> State-of-the-Art JBL Sound System &amp; 4K LED Screen</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Separate Champagne Welcome Foyer</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Valet Parking for up to 150 Vehicles</div>
                            </div>
                        </div>

                        <div class="mt-6 pt-2 flex items-center justify-between gap-3">
                            <button onclick="openWeddingHallModal('coral')" 
                                    class="text-xs font-semibold uppercase tracking-wider text-[#785D32] hover:text-[#3E160C] flex items-center gap-1.5 transition cursor-pointer">
                                <span>Hall Details</span> →
                            </button>
                            <button onclick="openWeddingEnquiryModal('The Grand Coral Ballroom')" 
                                    class="px-5 py-2.5 bg-[#050A30] hover:bg-[#785D32] text-white rounded-none text-xs font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                                Enquire Hall →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hall 2: The Ocean Crest Lawn & Coastal Pavilion -->
                <div class="bg-white border border-stone-200/90 rounded-none overflow-hidden shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 flex flex-col group">
                    <div class="relative aspect-[16/11] overflow-hidden bg-black/20">
                        <img src="https://images.unsplash.com/photo-1544077960-604201fe74bc?auto=format&fit=crop&w=900&q=80" 
                             alt="The Ocean Crest Lawn & Coastal Pavilion" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#3E160C] text-[#E8D9C4] text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-none border border-[#785D32]/40 shadow-md">
                            Beachfront Lawn &amp; Pavilion
                        </span>
                        <div class="absolute bottom-3 left-4 right-4 text-white">
                            <h3 class="font-serif text-2xl font-normal text-white">The Ocean Crest Lawn</h3>
                            <p class="text-[11px] text-[#E8D9C4] uppercase tracking-wider mt-0.5">Sunset Beach Ceremonies &amp; Dinners</p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Specifications Table -->
                            <div class="grid grid-cols-2 gap-3 py-3 border-b border-stone-200 text-xs">
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Capacity</span>
                                    <strong class="text-stone-800 font-semibold">150 – 350 Guests</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Area</span>
                                    <strong class="text-stone-800 font-semibold">1,200 m² Ocean Grounds</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Setting</span>
                                    <strong class="text-stone-800 font-semibold">Open-Air Oceanfront</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Backup</span>
                                    <strong class="text-stone-800 font-semibold">Covered Glass Pavilion</strong>
                                </div>
                            </div>

                            <p class="text-xs text-stone-600 leading-relaxed font-light mt-4 mb-4">
                                Exchange your vows under a tropical palm canopy with the gentle waves of Hikkaduwa coral shore as your backdrop. Features festoon illumination, seaside wooden staging, and direct beach access for couple portraits.
                            </p>

                            <!-- Inclusions List -->
                            <div class="space-y-2 text-xs text-stone-700 pb-4 border-b border-stone-200">
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Panoramic Sunset Ceremony Aisle &amp; Floral Arch</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Outdoor Festoon &amp; Fairy-light Ambient Canopy</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Live Seafood &amp; Tropical Grill Live Cooking Island</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Complimentary Sunset Yacht Photo Voyage for Couple</div>
                            </div>
                        </div>

                        <div class="mt-6 pt-2 flex items-center justify-between gap-3">
                            <button onclick="openWeddingHallModal('ocean')" 
                                    class="text-xs font-semibold uppercase tracking-wider text-[#785D32] hover:text-[#3E160C] flex items-center gap-1.5 transition cursor-pointer">
                                <span>Hall Details</span> →
                            </button>
                            <button onclick="openWeddingEnquiryModal('The Ocean Crest Lawn & Coastal Pavilion')" 
                                    class="px-5 py-2.5 bg-[#050A30] hover:bg-[#785D32] text-white rounded-none text-xs font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                                Enquire Hall →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hall 3: The Heritage Teak Sanctuary -->
                <div class="bg-white border border-stone-200/90 rounded-none overflow-hidden shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 flex flex-col group">
                    <div class="relative aspect-[16/11] overflow-hidden bg-black/20">
                        <img src="https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=900&q=80" 
                             alt="The Heritage Teak Sanctuary" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#785D32] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-none border border-white/20 shadow-md">
                            Intimate Heritage Hall
                        </span>
                        <div class="absolute bottom-3 left-4 right-4 text-white">
                            <h3 class="font-serif text-2xl font-normal text-white">The Heritage Teak Sanctuary</h3>
                            <p class="text-[11px] text-[#E8D9C4] uppercase tracking-wider mt-0.5">Traditional Poruwa &amp; Intimate Gatherings</p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Specifications Table -->
                            <div class="grid grid-cols-2 gap-3 py-3 border-b border-stone-200 text-xs">
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Capacity</span>
                                    <strong class="text-stone-800 font-semibold">60 – 150 Guests</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Area</span>
                                    <strong class="text-stone-800 font-semibold">280 m² (3,000 sq.ft)</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Setting</span>
                                    <strong class="text-stone-800 font-semibold">Teak Architecture &amp; Garden</strong>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-stone-600 font-bold block">Ambiance</span>
                                    <strong class="text-stone-800 font-semibold">Warm Teak &amp; Lantern Glow</strong>
                                </div>
                            </div>

                            <p class="text-xs text-stone-600 leading-relaxed font-light mt-4 mb-4">
                                Crafted with handcrafted solid teak woodwork, authentic clay roof tiles, and open garden verandahs. Purpose-designed for traditional Sri Lankan Poruwa rituals, close family wedding feasts, and anniversary soirees.
                            </p>

                            <!-- Inclusions List -->
                            <div class="space-y-2 text-xs text-stone-700 pb-4 border-b border-stone-200">
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Authentic Handcarved Poruwa &amp; Traditional Brass Oil Lamp</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Traditional Magul Bera &amp; Jayamangala Gatha Troupe Assistance</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Private Tropical Garden Courtyard for Welcome Cocktails</div>
                                <div class="flex items-center gap-2"><span class="text-[#785D32] font-bold">✦</span> Curated Festive Sri Lankan Feast &amp; High-Tea Service</div>
                            </div>
                        </div>

                        <div class="mt-6 pt-2 flex items-center justify-between gap-3">
                            <button onclick="openWeddingHallModal('teak')" 
                                    class="text-xs font-semibold uppercase tracking-wider text-[#785D32] hover:text-[#3E160C] flex items-center gap-1.5 transition cursor-pointer">
                                <span>Hall Details</span> →
                            </button>
                            <button onclick="openWeddingEnquiryModal('The Heritage Teak Sanctuary')" 
                                    class="px-5 py-2.5 bg-[#050A30] hover:bg-[#785D32] text-white rounded-none text-xs font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                                Enquire Hall →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Wedding Planning Banner (Zero Payment - Direct Concierge Consultation) -->
            <div class="mt-14 bg-white border border-stone-200 p-8 sm:p-10 rounded-none shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#785D32] block mb-1">BESPOKE WEDDINGS &amp; OCCASIONS</span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-normal text-[#1A202C]">Plan Your Dream Coastal Celebration</h3>
                    <p class="text-xs sm:text-sm text-stone-600 font-light mt-2 leading-relaxed">
                        Every wedding at LIORA is bespoke. Our executive chefs curate personalized menus, while our event directors coordinate decor, entertainment, and luxury bridal suites. Speak directly with our dedicated wedding team.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto shrink-0">
                    <button onclick="openWeddingEnquiryModal('General Wedding Enquiry')" 
                            class="w-full sm:w-auto px-7 py-3.5 bg-[#050A30] hover:bg-[#785D32] text-white rounded-none text-xs font-bold uppercase tracking-widest transition shadow-md flex items-center justify-center gap-2 cursor-pointer">
                        <span>📋 Request Hall Brochure</span>
                    </button>
                    <a href="https://wa.me/94770000000?text=Hello%20LIORA%20Luxury%20Resort,%20I%20would%20like%20to%20enquire%20about%20your%20Wedding%20Halls%20and%20reception%20packages%20in%20Hikkaduwa." 
                       target="_blank" rel="noopener"
                       class="w-full sm:w-auto px-7 py-3.5 bg-[#25D366] hover:bg-[#1EBE5D] text-white rounded-none text-xs font-bold uppercase tracking-widest transition shadow-md flex items-center justify-center gap-2">
                        <span>💬 WhatsApp Specialist</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SECTION 3: HOTEL & NATURAL RESOURCES (Clean Coastal Luxury Canvas & Responsive Architectural Cards) -->
    <section id="resources" class="bg-[#FAF8F5] text-stone-900 py-24 sm:py-28 px-5 sm:px-8 border-t border-b border-stone-200">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 sm:mb-16 gap-6">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.35em] text-[#785D32] font-bold block mb-2">✦ RESORT AMENITIES &amp; SANCTUARY • HIKKADUWA</span>
                    <h2 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-stone-900 leading-tight">
                        Hotel And Natural <br class="hidden sm:inline">
                        <span class="italic font-light text-[#785D32]">Resources</span>
                    </h2>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <p class="text-stone-600 text-xs sm:text-sm max-w-sm font-light leading-relaxed">
                        Every facility has been designed to honor the surrounding natural coastal topography while providing world-class bespoke hospitality.
                    </p>
                    <a href="tel:+94912245890" class="inline-flex items-center gap-2 bg-[#050A30] hover:bg-[#785D32] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-none transition shadow-sm">
                        <span>📞 Call Us: +94 (91) 224 5890</span>
                    </a>
                </div>
            </div>

            <!-- Responsive 2x2 Architectural Grid (Mobile: Full-width cinematic photo; Desktop: 2-column balanced) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8" id="amenities-accordion">
                <!-- Card 1: Luxury Spa & Wellness -->
                <div class="amenity-card bg-white rounded-none border border-stone-200/90 shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 overflow-hidden group flex flex-col justify-between cursor-pointer" onclick="selectAmenity(0)">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1200&q=85" alt="Luxury Spa &amp; Wellness" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#050A30] text-[#E8D9C4] text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-none border border-[#785D32]/50 shadow-md">
                            AYURVEDA &amp; WELLNESS
                        </span>
                        <span class="absolute top-4 right-4 bg-white/95 text-stone-800 text-[10px] font-semibold tracking-wider px-3 py-1 rounded-none shadow-sm">
                            08:00 AM – 08:00 PM
                        </span>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col justify-between flex-1 space-y-4">
                        <div>
                            <h3 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 group-hover:text-[#785D32] transition leading-snug">Luxury Spa &amp; Wellness</h3>
                            <p class="text-stone-600 text-xs sm:text-sm mt-2 font-light leading-relaxed">
                                Authentic Sri Lankan herbal oils, cliffside steam pavilions, and therapeutic Ayurveda rituals guided by resident doctors.
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-3">
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Resident Ayurvedic Doctor</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Herbal Steam Bath</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Sunrise Yoga</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#785D32] group-hover:text-stone-900 transition">
                            <span>Explore Sanctuary Wellness</span>
                            <span class="w-8 h-8 rounded-none bg-stone-50 group-hover:bg-[#050A30] group-hover:text-white flex items-center justify-center transition border border-stone-200">→</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Infinity Saltwater Pool & Ocean Views -->
                <div class="amenity-card bg-white rounded-none border border-stone-200/90 shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 overflow-hidden group flex flex-col justify-between cursor-pointer" onclick="selectAmenity(1)">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1200&q=85" alt="Infinity Saltwater Pool &amp; Ocean Views" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#050A30] text-[#E8D9C4] text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-none border border-[#785D32]/50 shadow-md">
                            OCEAN HORIZON
                        </span>
                        <span class="absolute top-4 right-4 bg-white/95 text-stone-800 text-[10px] font-semibold tracking-wider px-3 py-1 rounded-none shadow-sm">
                            06:30 AM – 10:00 PM
                        </span>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col justify-between flex-1 space-y-4">
                        <div>
                            <h3 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 group-hover:text-[#785D32] transition leading-snug">Infinity Saltwater Pool &amp; Ocean Views</h3>
                            <p class="text-stone-600 text-xs sm:text-sm mt-2 font-light leading-relaxed">
                                Heated mineral infinity pool blending seamlessly into the Indian Ocean horizon, with sunken sunset cabanas and loungers.
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-3">
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ 28°C Mineral Saltwater</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Sunken Cabanas</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Sunset Cocktail Bar</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#785D32] group-hover:text-stone-900 transition">
                            <span>Explore Pool &amp; Cabanas</span>
                            <span class="w-8 h-8 rounded-none bg-stone-50 group-hover:bg-[#050A30] group-hover:text-white flex items-center justify-center transition border border-stone-200">→</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Coastal Cliffside Dining Experience -->
                <div class="amenity-card bg-white rounded-none border border-stone-200/90 shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 overflow-hidden group flex flex-col justify-between cursor-pointer" onclick="selectAmenity(2)">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85" alt="Coastal Cliffside Dining Experience" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#050A30] text-[#E8D9C4] text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-none border border-[#785D32]/50 shadow-md">
                            MICHELIN PHILOSOPHY
                        </span>
                        <span class="absolute top-4 right-4 bg-white/95 text-stone-800 text-[10px] font-semibold tracking-wider px-3 py-1 rounded-none shadow-sm">
                            Breakfast &amp; Dinner
                        </span>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col justify-between flex-1 space-y-4">
                        <div>
                            <h3 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 group-hover:text-[#785D32] transition leading-snug">Coastal Cliffside Dining Experience</h3>
                            <p class="text-stone-600 text-xs sm:text-sm mt-2 font-light leading-relaxed">
                                Farm-to-table contemporary Sri Lankan tasting menus and fresh daily ocean catch served under open timber pavilions.
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-3">
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Fresh Daily Seafood Catch</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Sommelier Wine Cellar</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Private Beach Tables</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#785D32] group-hover:text-stone-900 transition">
                            <span>Explore Culinary Pavilion</span>
                            <span class="w-8 h-8 rounded-none bg-stone-50 group-hover:bg-[#050A30] group-hover:text-white flex items-center justify-center transition border border-stone-200">→</span>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Private Catamaran & Coral Reef Expeditions -->
                <div class="amenity-card bg-white rounded-none border border-stone-200/90 shadow-sm hover:shadow-xl hover:border-[#785D32]/50 transition duration-500 overflow-hidden group flex flex-col justify-between cursor-pointer" onclick="selectAmenity(3)">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=85" alt="Private Catamaran &amp; Coral Reef Expeditions" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#050A30] text-[#E8D9C4] text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-none border border-[#785D32]/50 shadow-md">
                            OCEAN EXPEDITIONS
                        </span>
                        <span class="absolute top-4 right-4 bg-white/95 text-stone-800 text-[10px] font-semibold tracking-wider px-3 py-1 rounded-none shadow-sm">
                            Concierge Booking
                        </span>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col justify-between flex-1 space-y-4">
                        <div>
                            <h3 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 group-hover:text-[#785D32] transition leading-snug">Private Catamaran &amp; Coral Reef Expeditions</h3>
                            <p class="text-stone-600 text-xs sm:text-sm mt-2 font-light leading-relaxed">
                                Chartered catamaran sunset sails from our private jetty, guided trails to secluded Southern coves, and snorkeling along the coral sanctuary.
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-3">
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Private Catamaran Charter</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Guided Reef Snorkel</span>
                                <span class="bg-[#FAF8F5] text-stone-700 border border-stone-200 px-2.5 py-1 text-[11px] font-medium rounded-none">✦ Sunset Champagne</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#785D32] group-hover:text-stone-900 transition">
                            <span>Explore Ocean Expeditions</span>
                            <span class="w-8 h-8 rounded-none bg-stone-50 group-hover:bg-[#050A30] group-hover:text-white flex items-center justify-center transition border border-stone-200">→</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION 4: DESIGNED FOR COMFORT & STYLE (Coastal Slate Ambiance) -->
    <section class="bg-[#334654] text-white py-28 px-5 sm:px-8 border-b border-white/10">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-16">
                <div class="lg:col-span-5 space-y-6">
                    <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-goldLight font-bold block">INTERIORS & LIVING</span>
                    <h2 class="font-serif text-4xl sm:text-5xl font-normal leading-tight">
                        Designed For <br>
                        <span class="italic font-light text-luxury-pale">Comfort & Style</span>
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed font-light">
                        Every sanctuary is an architectural dialogue between human comfort and wild ocean winds. Handcrafted teak furniture, warm linen accents, and brass lighting.
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-4">
                            <span class="text-luxury-pale font-serif text-lg font-bold">01.</span>
                            <div>
                                <h4 class="font-semibold text-sm text-white">Private Butler Service</h4>
                                <p class="text-xs text-slate-300 mt-0.5">Dedicated 24/7 personal butler to cater to your daily itinerary and in-villa dining.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="text-luxury-pale font-serif text-lg font-bold">02.</span>
                            <div>
                                <h4 class="font-semibold text-sm text-white">Organic Architecture</h4>
                                <p class="text-xs text-slate-300 mt-0.5">Constructed with locally quarried coral limestone, deep teak, and floor-to-ceiling glass.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="text-luxury-pale font-serif text-lg font-bold">03.</span>
                            <div>
                                <h4 class="font-semibold text-sm text-white">Curated Wellness</h4>
                                <p class="text-xs text-slate-300 mt-0.5">Complimentary sunrise cliffside yoga and bespoke herbal bath amenities in every room.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-none overflow-hidden shadow-card-depth aspect-[16/10] border border-white/10">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85" 
                             alt="Luxury Living Interior" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Hotel Details At a Glance (User Preferred Clean Specifications Table) -->
            <div class="border-t border-white/10 pt-12">
                <span class="text-[10px] uppercase tracking-[0.25em] text-luxury-goldLight font-bold block mb-4">SPECIFICATIONS</span>
                <h3 class="font-serif text-3xl font-normal mb-8 text-white">Hotel Details At a Glance</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-14 gap-y-3 text-sm border-t border-b border-white/10 py-6">
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Check-In Time:</span>
                        <span class="font-medium text-white">02:00 PM</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Check-Out Time:</span>
                        <span class="font-medium text-white">11:00 AM (Late Check-Out on request)</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Total Residences:</span>
                        <span class="font-medium text-white">5 Private Sanctuaries</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Property Grounds:</span>
                        <span class="font-medium text-white">10 Private Coastal Acres</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Distance to Coral Sanctuary:</span>
                        <span class="font-medium text-white">5 Minutes Coastal Walk</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Infinity Pools:</span>
                        <span class="font-medium text-white">Heated 28°C Mineral Saltwater</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Daily Gourmet Breakfast:</span>
                        <span class="font-medium text-white">07:00 AM — 10:30 AM</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-white/10">
                        <span class="text-slate-300 font-light">Concierge & Front Desk:</span>
                        <span class="font-medium text-white">Open 24 Hours / 7 Days</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION 4.5: CURATED STAY PACKAGES & OFFERS (Coastal Slate Architectural Bento) -->
    <section id="packages" class="bg-[#476072] text-white py-24 sm:py-28 px-5 sm:px-8 border-t border-b border-white/10 relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Centered Header matching Reference Image -->
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16">
                <h2 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-white tracking-wide">
                    Package Discount Offer
                </h2>
                <p class="text-slate-200 text-xs sm:text-sm mt-3 font-light max-w-lg mx-auto leading-relaxed">
                    Curated multi-night escapes blending ocean seclusion, catamaran sailing, and private dining in Hikkaduwa. Reserve with a flexible 30% advance deposit.
                </p>
            </div>

            <!-- Bento Grid with Sharp Corners (rounded-none) matching Reference Image -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
                <!-- LEFT TALL CARD: Exclusive VIP Experience (5 cols on lg) -->
                <div class="lg:col-span-5 relative min-h-[520px] sm:min-h-[580px] lg:min-h-[640px] rounded-none overflow-hidden group border border-white/20 bg-[#101B24] flex flex-col justify-end">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=85" 
                         alt="Exclusive VIP Experience" 
                         class="absolute inset-0 w-full h-full object-cover rounded-none group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-black/15 pointer-events-none"></div>

                    <!-- Content at Bottom -->
                    <div class="relative z-10 p-6 sm:p-8 text-white">
                        <span class="inline-block text-[11px] font-semibold text-[#E8D9C4] uppercase tracking-wider mb-2">
                            Disc 10% Off
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-white leading-tight">
                            Exclusive VIP Experience
                        </h3>
                        <p class="text-xs text-slate-300 font-light leading-relaxed mt-2.5 mb-5 max-w-md">
                            From private transfers to gourmet dining and spa treatments, this package ensures a truly unforgettable getaway tailored just for you.
                        </p>

                        <!-- Inclusions & Current Details -->
                        <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-200 py-3 border-t border-b border-white/15 mb-5">
                            <div class="flex items-center gap-1.5"><span class="text-luxury-gold font-bold">✓</span> 3 Nights Private Ocean Villa</div>
                            <div class="flex items-center gap-1.5"><span class="text-luxury-gold font-bold">✓</span> Sunset Catamaran Reef Cruise</div>
                            <div class="flex items-center gap-1.5"><span class="text-luxury-gold font-bold">✓</span> 4-Course Tasting Dinner</div>
                            <div class="flex items-center gap-1.5"><span class="text-luxury-gold font-bold">✓</span> Roundtrip Mercedes Chauffeur</div>
                        </div>

                        <!-- Price & Reserve Button / Circular Arrow -->
                        <div class="flex items-end justify-between gap-4">
                            <div>
                                <span class="text-[9px] uppercase tracking-wider text-slate-400 block font-medium">TOTAL 3 NIGHTS</span>
                                <div class="flex items-baseline gap-2 mt-0.5">
                                    <span class="font-serif text-3xl sm:text-4xl font-bold text-luxury-pale" id="pkg-price-1">$680</span>
                                    <span class="text-xs text-slate-400 line-through">$890</span>
                                    <span class="text-[10px] text-emerald-300 bg-emerald-950/80 px-2 py-0.5 border border-emerald-500/30 font-semibold">Save $210</span>
                                </div>
                                <span class="text-[11px] text-luxury-goldLight font-medium block mt-1">
                                    💳 30% Deposit: <span id="pkg-adv-1">$204</span> (Pay balance at resort)
                                </span>
                            </div>

                            <button onclick="openPackageBooking('pkg-1')" 
                                    class="w-12 h-12 rounded-full bg-[#E5B582] hover:bg-luxury-gold text-[#1A202C] hover:text-white flex items-center justify-center shrink-0 shadow-lg hover:scale-110 transition duration-300 cursor-pointer"
                                    title="Reserve Exclusive VIP Experience">
                                <span class="text-lg font-bold">→</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- RIGHT SECTION: 3 Cards (Top 2 + Bottom Wide) (7 cols on lg) -->
                <div class="lg:col-span-7 flex flex-col gap-5 sm:gap-6 justify-between">
                    <!-- Top Row: 2 Side-by-Side Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                        <!-- Card 2: Family Fun Vacation -->
                        <div class="relative min-h-[280px] sm:min-h-[300px] rounded-none overflow-hidden group border border-white/20 bg-[#101B24] flex flex-col justify-end">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=700&q=80" 
                                 alt="Family Fun Vacation" 
                                 class="absolute inset-0 w-full h-full object-cover rounded-none group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent pointer-events-none"></div>

                            <div class="relative z-10 p-5 sm:p-6 text-white">
                                <span class="text-[10px] font-semibold text-[#E8D9C4] uppercase tracking-wider block mb-1">
                                    Disc 12% Off
                                </span>
                                <h4 class="font-serif text-xl sm:text-2xl font-normal text-white leading-snug">
                                    Family Fun Vacation
                                </h4>
                                <p class="text-[11px] text-slate-300 font-light mt-1 line-clamp-1">
                                    Ayurveda massage, champagne arrival &amp; beach dining.
                                </p>

                                <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-white/15">
                                    <div>
                                        <span class="text-[9px] text-slate-300 uppercase block">Total 2 Nights</span>
                                        <strong class="font-serif text-xl font-bold text-luxury-pale" id="pkg-price-2">$420</strong>
                                    </div>
                                    <button onclick="openPackageBooking('pkg-2')" 
                                            class="w-10 h-10 rounded-full bg-[#E5B582] hover:bg-luxury-gold text-[#1A202C] hover:text-white flex items-center justify-center shrink-0 transition duration-300 hover:scale-105 cursor-pointer"
                                            title="Reserve Family Fun Vacation (30% Adv)">
                                        <span class="text-sm font-bold">→</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: All-Inclusive Retreat -->
                        <div class="relative min-h-[280px] sm:min-h-[300px] rounded-none overflow-hidden group border border-white/20 bg-[#101B24] flex flex-col justify-end">
                            <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=700&q=80" 
                                 alt="All-Inclusive Retreat" 
                                 class="absolute inset-0 w-full h-full object-cover rounded-none group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent pointer-events-none"></div>

                            <div class="relative z-10 p-5 sm:p-6 text-white">
                                <span class="text-[10px] font-semibold text-[#E8D9C4] uppercase tracking-wider block mb-1">
                                    Disc 12% Off
                                </span>
                                <h4 class="font-serif text-xl sm:text-2xl font-normal text-white leading-snug">
                                    All-Inclusive Retreat
                                </h4>
                                <p class="text-[11px] text-slate-300 font-light mt-1 line-clamp-1">
                                    Doctor consultations, herbal detox &amp; cliff yoga.
                                </p>

                                <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-white/15">
                                    <div>
                                        <span class="text-[9px] text-slate-300 uppercase block">Total 4 Nights</span>
                                        <strong class="font-serif text-xl font-bold text-luxury-pale" id="pkg-price-3">$580</strong>
                                    </div>
                                    <button onclick="openPackageBooking('pkg-3')" 
                                            class="w-10 h-10 rounded-full bg-[#E5B582] hover:bg-luxury-gold text-[#1A202C] hover:text-white flex items-center justify-center shrink-0 transition duration-300 hover:scale-105 cursor-pointer"
                                            title="Reserve All-Inclusive Retreat (30% Adv)">
                                        <span class="text-sm font-bold">→</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Wide Card: Luxury Escape Package -->
                    <div class="relative min-h-[280px] sm:min-h-[310px] rounded-none overflow-hidden group border border-white/20 bg-[#101B24] flex flex-col justify-end">
                        <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80" 
                             alt="Luxury Escape Package" 
                             class="absolute inset-0 w-full h-full object-cover rounded-none group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent pointer-events-none"></div>

                        <div class="relative z-10 p-6 sm:p-7 text-white">
                            <span class="text-[10px] font-semibold text-[#E8D9C4] uppercase tracking-wider block mb-1">
                                Disc 15% Off
                            </span>
                            <h4 class="font-serif text-2xl sm:text-3xl font-normal text-white leading-snug">
                                Luxury Escape Package
                            </h4>
                            <p class="text-xs text-slate-300 font-light mt-1 max-w-xl line-clamp-2">
                                2-Bedroom Private Pool Villa, guided coral reef snorkeling, and sea turtle sanctuary excursion in Hikkaduwa.
                            </p>

                            <div class="flex items-center justify-between mt-4 pt-3 border-t border-white/15">
                                <div>
                                    <span class="text-[9px] text-slate-300 uppercase block">Total 3 Nights</span>
                                    <div class="flex items-baseline gap-2">
                                        <strong class="font-serif text-2xl font-bold text-luxury-pale" id="pkg-price-4">$790</strong>
                                        <span class="text-[11px] text-slate-300 font-light">• 💳 30% Deposit: $237</span>
                                    </div>
                                </div>
                                <button onclick="openPackageBooking('pkg-4')" 
                                        class="px-5 py-2.5 bg-[#E5B582] hover:bg-luxury-gold text-[#1A202C] hover:text-white rounded-none text-xs font-bold uppercase tracking-wider transition flex items-center gap-2 cursor-pointer shadow-md hover:scale-105">
                                    <span>Reserve Package</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. SECTION 5: SCATTERED EDITORIAL GALLERY (Clean White High-Fashion Collage) -->
    <section id="gallery" class="bg-white text-stone-900 py-16 sm:py-24 border-t border-b border-stone-200 relative overflow-hidden">
        <!-- Subtle Architectural Background Grid Guidelines -->
        <div class="absolute inset-0 max-w-7xl mx-auto px-5 sm:px-8 pointer-events-none flex justify-between opacity-30">
            <div class="w-px h-full bg-stone-200"></div>
            <div class="w-px h-full bg-stone-200"></div>
            <div class="w-px h-full bg-stone-200"></div>
            <div class="w-px h-full bg-stone-200"></div>
        </div>

        <!-- DESKTOP / TABLET SCATTERED EDITORIAL COLLAGE (Visible md and up) -->
        <div class="hidden md:block relative w-full max-w-[1440px] mx-auto h-[740px] lg:h-[840px] xl:h-[880px]">
            <!-- Centered Editorial Brand Header -->
            <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none px-4">
                <div class="text-center pointer-events-auto bg-white/70 backdrop-blur-[2px] py-6 px-10 rounded-sm">
                    <h2 class="font-serif text-3xl md:text-5xl lg:text-6xl xl:text-7xl font-normal text-[#1A202C] tracking-wide whitespace-nowrap">
                        FOLLOW @LIORARESORT
                    </h2>
                    <p class="text-[10px] md:text-xs lg:text-sm uppercase tracking-[0.28em] text-stone-500 font-medium mt-3 sm:mt-4">
                        JOIN OUR COMMUNITY TO INSPIRE YOUR DESIRES
                    </p>
                </div>
            </div>

            <!-- 1. Top-Left: Warm Lounge with Yellow Curtain & Blue Sofa -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute top-[5%] left-[10%] lg:left-[13%] w-48 lg:w-60 xl:w-68 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=800&q=80" 
                     alt="Liora Heritage Ocean Suite" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Liora Heritage Ocean Suite</div>
            </div>

            <!-- 2. Mid-Left: Neutral Luxury Living Room Sofa -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute top-[36%] left-[3%] lg:left-[5%] w-36 lg:w-48 xl:w-56 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80" 
                     alt="Private Villa Living Salon" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Private Villa Living Salon</div>
            </div>

            <!-- 3. Bottom-Left: Couple in Bathrobes Beside Indoor/Outdoor Heated Pool -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute bottom-[6%] left-[7%] lg:left-[9%] w-52 lg:w-68 xl:w-80 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80" 
                     alt="Mineral Saltwater Lagoon Pool" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Mineral Saltwater Lagoon Pool</div>
            </div>

            <!-- 4. Top Center-Right: Three Ladies in Bathrobes having Wine on Bed -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute top-[4%] right-[18%] lg:right-[22%] w-56 lg:w-72 xl:w-84 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80" 
                     alt="Morning Wellness &amp; Sanctuary Serenity" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Morning Wellness &amp; Sanctuary Serenity</div>
            </div>

            <!-- 5. Mid-Right: Luxury Marble Table & Sofa Suite -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute top-[28%] right-[2%] lg:right-[4%] w-40 lg:w-52 xl:w-60 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80" 
                     alt="Teak &amp; Marble Architectural Finishes" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Teak &amp; Marble Architectural Finishes</div>
            </div>

            <!-- 6. Bottom-Center: Grand Hotel Archway Staircase -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute bottom-[4%] left-[45%] -translate-x-1/2 w-40 lg:w-52 xl:w-60 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80" 
                     alt="Grand Sanctuary Atrium" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Grand Sanctuary Atrium</div>
            </div>

            <!-- 7. Bottom-Right: Blue Velvet Lounge Suite with Golden Vessel -->
            <div onclick="openLightbox(this)" 
                 class="gallery-item group absolute bottom-[9%] right-[9%] lg:right-[11%] w-44 lg:w-56 xl:w-68 aspect-[4/3] rounded-none overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition duration-500 z-10 hover:z-30 hover:scale-105 bg-stone-100">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80" 
                     alt="Artisanal Crafted Lounge" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-[#050A30]/50 opacity-0 group-hover:opacity-100 transition flex items-end p-3 text-white text-[11px] font-medium">Artisanal Crafted Lounge</div>
            </div>
        </div>

        <!-- MOBILE / SMALL SCREEN CLEAN MASONRY ADAPTATION (Visible < md) -->
        <div class="block md:hidden px-5">
            <div class="text-center mb-8">
                <h2 class="font-serif text-3xl font-normal text-[#1A202C] tracking-wide">
                    FOLLOW @LIORARESORT
                </h2>
                <p class="text-[10px] uppercase tracking-[0.25em] text-stone-500 font-medium mt-2">
                    JOIN OUR COMMUNITY TO INSPIRE YOUR DESIRES
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=600&q=80" alt="Liora Heritage Ocean Suite" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=600&q=80" alt="Morning Wellness &amp; Sanctuary Serenity" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=600&q=80" alt="Private Villa Living Salon" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80" alt="Teak &amp; Marble Architectural Finishes" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm col-span-2">
                    <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80" alt="Mineral Saltwater Lagoon Pool" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80" alt="Grand Sanctuary Atrium" class="w-full h-full object-cover">
                </div>
                <div onclick="openLightbox(this)" class="gallery-item group rounded-none overflow-hidden aspect-[4/3] shadow-sm">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=600&q=80" alt="Artisanal Crafted Lounge" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- LIGHTBOX MODAL WITH ARROW NAVIGATION -->
    <div id="lightbox" class="fixed inset-0 z-50 bg-black/95 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeLightbox()">
        <div class="relative max-w-5xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
            <div class="w-full flex items-center justify-between pb-3 text-white text-xs">
                <span id="lightbox-counter" class="text-luxury-pale font-mono tracking-widest">1 / 8</span>
                <button onclick="closeLightbox()" class="text-white hover:text-luxury-pale text-xs font-bold uppercase tracking-widest flex items-center gap-1">
                    <span>Close</span> ✕
                </button>
            </div>
            <div class="relative w-full flex items-center justify-center">
                <button onclick="prevLightbox(event)" class="absolute left-2 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-luxury-navy/80 hover:bg-luxury-gold text-white transition flex items-center justify-center text-xl font-bold backdrop-blur-md border border-white/20">‹</button>
                <img id="lightbox-img" src="" alt="Preview" class="w-full max-h-[78vh] object-contain rounded-none shadow-2xl border border-white/10">
                <button onclick="nextLightbox(event)" class="absolute right-2 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-luxury-navy/80 hover:bg-luxury-gold text-white transition flex items-center justify-center text-xl font-bold backdrop-blur-md border border-white/20">›</button>
            </div>
            <p id="lightbox-caption" class="text-center font-serif text-xl sm:text-2xl mt-4 text-luxury-pale"></p>
        </div>
    </div>

    <!-- 7. SECTION 6: GUEST TESTIMONIALS SLIDER (Minimalist Editorial Design matching user reference) -->
    <section id="reviews" class="bg-white text-stone-900 py-24 sm:py-32 px-5 sm:px-8 border-t border-b border-stone-100 relative overflow-hidden">
        <div class="max-w-5xl mx-auto">
            <!-- Refined Title -->
            <div class="text-center mb-12 sm:mb-16">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#785D32] font-bold block mb-2">TESTIMONIALS</span>
                <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-normal text-stone-900">
                    Guest Said About <span class="italic font-light text-[#785D32]">Our Hotel</span>
                </h2>
            </div>

            <!-- Centered Minimalist Testimonial Carousel -->
            <div class="relative flex items-center justify-between gap-3 sm:gap-8 max-w-4xl mx-auto">
                <!-- Left Circular Arrow Button -->
                <button type="button" onclick="prevTestimonial()" aria-label="Previous Testimonial" 
                        class="shrink-0 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-stone-300 hover:border-stone-900 text-stone-700 hover:text-black flex items-center justify-center transition hover:scale-105 active:scale-95 bg-white shadow-sm z-10 cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path>
                    </svg>
                </button>

                <!-- Center Quote + Reviewer Info -->
                <div class="flex-1 min-h-[200px] flex flex-col items-center justify-center text-center px-2 sm:px-6">
                    <div id="testimonial-content-wrapper" class="transition-all duration-300 ease-out">
                        <blockquote id="testimonial-quote" class="font-sans text-xl sm:text-2xl md:text-3xl text-stone-900 font-normal leading-relaxed md:leading-normal mb-8 max-w-2xl mx-auto">
                            "They have mastered the sublime art of anticipation. Somehow, they knew exactly what I needed before I did."
                        </blockquote>

                        <div class="flex flex-col items-center justify-center gap-2">
                            <img id="testimonial-avatar" 
                                 src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" 
                                 alt="Guest" 
                                 class="w-12 h-12 rounded-full object-cover border border-stone-200 shadow-sm">
                            <div id="testimonial-author" class="text-xs sm:text-sm font-medium tracking-wide text-stone-800">
                                Sophia L., Madrid
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Circular Arrow Button -->
                <button type="button" onclick="nextTestimonial()" aria-label="Next Testimonial" 
                        class="shrink-0 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-stone-300 hover:border-stone-900 text-stone-700 hover:text-black flex items-center justify-center transition hover:scale-105 active:scale-95 bg-white shadow-sm z-10 cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                    </svg>
                </button>
            </div>

            <!-- Dots Pagination -->
            <div id="testimonial-dots" class="flex items-center justify-center gap-2.5 mt-8 sm:mt-10"></div>

            <!-- Write Review Link -->
            <div class="text-center mt-12 sm:mt-14">
                <button type="button" onclick="openReviewModal()" 
                        class="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.25em] font-bold text-[#785D32] hover:text-stone-900 border-b border-[#785D32]/40 hover:border-stone-900 pb-1 transition cursor-pointer">
                    <span>✦ Share Your Experience at LIORA</span>
                </button>
            </div>
        </div>
    </section>

    <!-- WRITE REVIEW MODAL -->
    <div id="review-modal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto" onclick="closeReviewModal()">
        <div class="bg-white text-stone-900 rounded-none max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-stone-200 my-8" onclick="event.stopPropagation()">
            <button onclick="closeReviewModal()" aria-label="Close Modal" class="absolute top-5 right-5 text-stone-400 hover:text-stone-900 text-sm font-bold w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center transition">✕</button>
            
            <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#785D32] block">LIORA GUEST JOURNAL</span>
            <h3 class="font-serif text-2xl font-normal mt-1 mb-2 text-stone-900">Share Your Experience</h3>
            <p class="text-xs text-stone-500 mb-6 font-light">Your review will be shared in our guest testimonials journal.</p>

            <form id="review-form" class="space-y-4">
                <div>
                    <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Your Name & City / Country</label>
                    <input type="text" id="reviewer-name" required placeholder="e.g. Sophia L., Madrid"
                           class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-4 py-2.5 text-sm text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Stayed In (Optional)</label>
                    <input type="text" id="reviewer-villa" placeholder="e.g. Horizon Cliff Pool Villa"
                           class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-4 py-2.5 text-sm text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Your Quote / Review</label>
                    <textarea id="reviewer-comment" rows="3" required placeholder="They have mastered the sublime art of anticipation..."
                              class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-4 py-2.5 text-sm text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition"></textarea>
                </div>
                <button type="submit" class="w-full bg-luxury-navy hover:bg-[#0B1342] text-luxury-pale hover:text-white text-xs font-bold uppercase tracking-widest py-3.5 rounded-none transition shadow-md cursor-pointer">
                    Post to Guest Journal
                </button>
            </form>
        </div>
    </div>


    

    <!-- 8. SECTION 7: EDITORIAL CONTACT & WHITE ARCHITECTURAL BLUEPRINT MAP -->
    <section id="contact" class="relative bg-white pt-20 sm:pt-28 pb-16 overflow-hidden text-stone-900 border-t border-stone-200">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 text-center relative z-10 mb-10 sm:mb-14">
            <!-- Huge Editorial Serif Title matching Reference Image -->
            <h2 class="font-serif text-6xl sm:text-7xl lg:text-8xl xl:text-9xl font-normal tracking-wide text-[#050A30] uppercase leading-none">
                CONTACT
            </h2>

            <!-- 3-Column Clean Editorial Information Bar -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center max-w-4xl mx-auto mt-10 sm:mt-14">
                <!-- Col 1: Email Us -->
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-stone-400 block mb-2">EMAIL US</span>
                    <a href="mailto:info@lioraresort.com" class="block font-serif text-sm sm:text-base text-[#050A30] hover:text-[#785D32] transition uppercase tracking-wider">INFO@LIORARESORT.COM</a>
                    <a href="mailto:reservations@lioraresort.com" class="block font-serif text-sm sm:text-base text-stone-500 hover:text-[#785D32] transition mt-1 uppercase tracking-wider">RESERVATIONS@LIORARESORT.COM</a>
                </div>

                <!-- Col 2: Location & Direction Button -->
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-stone-400 block mb-2">LOCATION</span>
                    <p class="font-serif text-sm sm:text-base text-[#050A30] leading-snug uppercase tracking-wider">
                        GALLE ROAD, NARIGAMA,<br>HIKKADUWA, SRI LANKA
                    </p>
                    <div class="mt-4 flex justify-center">
                        <a href="https://maps.google.com/?q=Hikkaduwa,Sri+Lanka" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-3 border border-stone-300 bg-white hover:border-[#050A30] px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#050A30] transition rounded-none shadow-sm hover:scale-105">
                            <span class="w-5 h-5 bg-[#D4A373] text-white flex items-center justify-center text-xs font-bold">→</span>
                            <span>GET DIRECTION</span>
                        </a>
                    </div>
                </div>

                <!-- Col 3: Call Us -->
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-stone-400 block mb-2">CALL US</span>
                    <a href="tel:+94912277890" class="block font-serif text-sm sm:text-base text-[#050A30] hover:text-[#785D32] transition tracking-wider">+94 (91) 227 7890</a>
                    <a href="tel:+94771234567" class="block font-serif text-sm sm:text-base text-stone-500 hover:text-[#785D32] transition mt-1 tracking-wider">+94 77 123 4567</a>
                </div>
            </div>
        </div>

        <!-- Architectural Simulated Blueprint Map Container matching Reference Image -->
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="relative w-full h-[540px] sm:h-[620px] lg:h-[680px] rounded-none overflow-hidden border border-stone-200 shadow-xl select-none bg-white">
                <!-- Interactive Map View Mode Toggle -->
                <button id="toggle-map-mode" onclick="toggleMapView()"
                        class="absolute top-5 right-5 z-20 bg-white/95 hover:bg-white text-[#050A30] text-[11px] font-bold uppercase tracking-wider px-5 py-2.5 rounded-none shadow-md transition border border-stone-300 flex items-center gap-2 hover:scale-105 cursor-pointer">
                    <span>🗺️ Switch to Live Google Map</span>
                </button>

                <!-- Detailed Architectural Simulated Blueprint Map (Clean White & Coastal Turquoise) -->
                <div id="stylized-map-view" class="w-full h-full relative bg-white overflow-hidden">
                    <svg viewBox="0 0 1440 680" preserveAspectRatio="xMidYMid slice" class="w-full h-full">
                        <defs>
                            <!-- Turquoise Coastal Water Gradient matching Reference -->
                            <linearGradient id="oceanTurquoiseGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#C5E8EE" stop-opacity="0.9" />
                                <stop offset="45%" stop-color="#A5DAE3" stop-opacity="0.95" />
                                <stop offset="100%" stop-color="#80C7D4" stop-opacity="0.98" />
                            </linearGradient>

                            <!-- Sandy Beach Buffer Gradient -->
                            <linearGradient id="beachSandGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#F7F2EA" />
                                <stop offset="100%" stop-color="#EDE4D5" />
                            </linearGradient>

                            <!-- Subtle Building Pattern -->
                            <pattern id="cityPattern" width="40" height="40" patternUnits="userSpaceOnUse">
                                <rect x="4" y="4" width="8" height="6" fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8" />
                                <rect x="20" y="8" width="12" height="7" fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8" />
                                <rect x="8" y="22" width="10" height="8" fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8" />
                                <rect x="24" y="24" width="9" height="6" fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8" />
                            </pattern>
                        </defs>

                        <!-- Base White Parchment Land -->
                        <rect width="1440" height="680" fill="#FFFFFF" />

                        <!-- Soft Coastal Turquoise Ocean (Bottom Section) -->
                        <path d="M0,520 Q360,475 720,460 T1440,370 L1440,680 L0,680 Z" fill="url(#oceanTurquoiseGrad)" />

                        <!-- Sandy Beach Buffer Contour -->
                        <path d="M0,504 Q360,462 720,446 T1440,358 L1440,375 Q1080,450 720,465 T0,524 Z" fill="url(#beachSandGrad)" stroke="#E0D6C6" stroke-width="1" />

                        <!-- Marina Breakwater & Pier Docks (Ocean Marina extending into sea) -->
                        <!-- Main curved breakwater arm -->
                        <path d="M370,490 C390,540 450,575 465,550 C472,538 440,510 420,480" fill="#E2E8F0" stroke="#94A3B8" stroke-width="2.5" />
                        <!-- Boat slip finger jetties -->
                        <line x1="395" y1="505" x2="430" y2="495" stroke="#94A3B8" stroke-width="2" />
                        <line x1="410" y1="525" x2="445" y2="515" stroke="#94A3B8" stroke-width="2" />
                        <line x1="425" y1="545" x2="460" y2="535" stroke="#94A3B8" stroke-width="2" />
                        <!-- Marina Basin Label Marker Area -->
                        <circle cx="330" cy="530" r="3" fill="#050A30" />

                        <!-- Topographic Natural Terrain Contour Lines (Fine Gray Architectural) -->
                        <path d="M40,90 Q340,160 680,110 T1400,120" fill="none" stroke="#E2E8F0" stroke-width="1.2" stroke-dasharray="4,4" />
                        <path d="M60,150 Q360,240 700,170 T1380,200" fill="none" stroke="#E2E8F0" stroke-width="1.2" />
                        <path d="M50,220 Q320,310 660,240 T1260,260" fill="none" stroke="#E2E8F0" stroke-width="1.2" stroke-dasharray="5,4" />
                        <path d="M40,300 Q280,380 640,310 T1240,320" fill="none" stroke="#E2E8F0" stroke-width="1.2" />

                        <!-- Cartographic Subtle Grid Coordinates -->
                        <line x1="280" y1="0" x2="280" y2="680" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="4,8" />
                        <line x1="720" y1="0" x2="720" y2="680" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="4,8" />
                        <line x1="1160" y1="0" x2="1160" y2="680" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="4,8" />
                        <line x1="0" y1="220" x2="1440" y2="220" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="4,8" />
                        <line x1="0" y1="420" x2="1440" y2="420" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="4,8" />

                        <!-- Dual Coastal Highway Route across the top (Matching Reference) -->
                        <path d="M220,120 Q640,285 1440,305" fill="none" stroke="#94A3B8" stroke-width="8" opacity="0.85" />
                        <path d="M220,120 Q640,285 1440,305" fill="none" stroke="#FFFFFF" stroke-width="3" />
                        <path d="M220,120 Q640,285 1440,305" fill="none" stroke="#94A3B8" stroke-width="1" stroke-dasharray="8,6" />

                        <!-- Highway Interchange Overpass Loops (Matching Reference) -->
                        <circle cx="780" cy="295" r="28" fill="none" stroke="#94A3B8" stroke-width="3" opacity="0.85" />
                        <circle cx="780" cy="295" r="24" fill="none" stroke="#FFFFFF" stroke-width="1.5" />
                        <path d="M752,275 C740,240 820,240 808,275" fill="none" stroke="#94A3B8" stroke-width="2.5" />
                        <path d="M752,315 C740,350 820,350 808,315" fill="none" stroke="#94A3B8" stroke-width="2.5" />
                        <path d="M780,323 Q760,370 720,390" fill="none" stroke="#64748B" stroke-width="3.5" stroke-dasharray="6,4" />

                        <!-- Coastal Galle Road (A2) Running Parallel to Beach (Matching Reference) -->
                        <path d="M40,480 Q420,415 840,372 T1440,285" fill="none" stroke="#64748B" stroke-width="5" opacity="0.9" />
                        <path d="M40,480 Q420,415 840,372 T1440,285" fill="none" stroke="#FFFFFF" stroke-width="2" />

                        <!-- Secondary Feeder Streets & Town Avenue Grid (Fine Architectural Lines) -->
                        <path d="M180,220 Q160,330 180,440" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M180,440 L160,490" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M340,170 Q310,310 350,425" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M350,425 L370,490" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M530,245 Q520,340 550,400" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M550,400 L560,455" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M700,395 L700,455" fill="none" stroke="#64748B" stroke-width="3" stroke-linecap="round" />
                        <path d="M700,455 L700,495" fill="none" stroke="#050A30" stroke-width="2" stroke-linecap="round" />
                        <path d="M960,310 L940,370" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M1160,305 L1180,345" fill="none" stroke="#CBD5E1" stroke-width="2" />
                        <path d="M1300,295 L1320,335" fill="none" stroke="#CBD5E1" stroke-width="2" />

                        <!-- Roundabouts & Junctions (Matching Reference) -->
                        <!-- Old Town Roundabout (Left) -->
                        <circle cx="180" cy="440" r="15" fill="#FFFFFF" stroke="#64748B" stroke-width="2.5" />
                        <circle cx="180" cy="440" r="4.5" fill="#050A30" />

                        <!-- Resort Access Roundabout (Center) -->
                        <circle cx="700" cy="395" r="16" fill="#FFFFFF" stroke="#64748B" stroke-width="3" />
                        <circle cx="700" cy="395" r="5" fill="#050A30" />

                        <!-- East Beach Roundabout (Right) -->
                        <circle cx="1180" cy="345" r="13" fill="#FFFFFF" stroke="#64748B" stroke-width="2.5" />
                        <circle cx="1180" cy="345" r="4" fill="#050A30" />

                        <!-- Architectural Building Footprints Clusters (Fine Gray Rectangles matching Reference) -->
                        <!-- Old Town Cluster -->
                        <g fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8">
                            <rect x="110" y="420" width="18" height="12" rx="1" />
                            <rect x="135" y="415" width="22" height="14" rx="1" />
                            <rect x="120" y="445" width="24" height="16" rx="1" />
                            <rect x="150" y="460" width="16" height="12" rx="1" />
                            <rect x="85" y="440" width="20" height="14" rx="1" />
                            <rect x="100" y="470" width="26" height="16" rx="1" />
                            <rect x="130" y="490" width="18" height="12" rx="1" />
                            <rect x="210" y="430" width="20" height="14" rx="1" />
                            <rect x="235" y="420" width="24" height="16" rx="1" />
                            <rect x="215" y="455" width="18" height="12" rx="1" />
                            <rect x="240" y="450" width="22" height="14" rx="1" />
                        </g>

                        <!-- Coastal Marina & Middle Corridor Cluster -->
                        <g fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8">
                            <rect x="290" y="410" width="22" height="14" rx="1" />
                            <rect x="320" y="400" width="26" height="16" rx="1" />
                            <rect x="300" y="435" width="20" height="12" rx="1" />
                            <rect x="420" y="390" width="24" height="15" rx="1" />
                            <rect x="450" y="380" width="20" height="14" rx="1" />
                            <rect x="480" y="375" width="26" height="16" rx="1" />
                            <rect x="440" y="410" width="22" height="14" rx="1" />
                            <rect x="470" y="405" width="25" height="15" rx="1" />
                            <rect x="580" y="365" width="24" height="16" rx="1" />
                            <rect x="610" y="355" width="28" height="18" rx="1" />
                            <rect x="590" y="390" width="20" height="14" rx="1" />
                            <rect x="625" y="385" width="22" height="15" rx="1" />
                        </g>

                        <!-- Palm Beach & East Shore Cluster -->
                        <g fill="#E2E8F0" stroke="#CBD5E1" stroke-width="0.8">
                            <rect x="880" y="335" width="26" height="16" rx="1" />
                            <rect x="915" y="325" width="30" height="18" rx="1" />
                            <rect x="890" y="360" width="22" height="14" rx="1" />
                            <rect x="925" y="355" width="28" height="16" rx="1" />
                            <rect x="1050" y="310" width="24" height="15" rx="1" />
                            <rect x="1080" y="300" width="26" height="16" rx="1" />
                            <rect x="1060" y="335" width="20" height="14" rx="1" />
                            <rect x="1090" y="325" width="25" height="16" rx="1" />
                            <rect x="1220" y="275" width="28" height="16" rx="1" />
                            <rect x="1255" y="265" width="32" height="18" rx="1" />
                            <rect x="1230" y="300" width="24" height="14" rx="1" />
                        </g>

                        <!-- LIORA SANCTUARY RESORT CAMPUS FOOTPRINTS (Center) -->
                        <rect x="682" y="415" width="36" height="24" rx="1" fill="#050A30" stroke="#785D32" stroke-width="1.5" />
                        <rect x="676" y="445" width="48" height="18" rx="1" fill="#58A4B0" stroke="#050A30" stroke-width="1.2" />
                        <rect x="645" y="425" width="24" height="18" rx="1" fill="#F1ECE1" stroke="#785D32" stroke-width="1" />
                        <rect x="638" y="450" width="26" height="20" rx="1" fill="#F1ECE1" stroke="#785D32" stroke-width="1" />
                        <rect x="730" y="425" width="24" height="18" rx="1" fill="#F1ECE1" stroke="#785D32" stroke-width="1" />
                        <rect x="736" y="450" width="26" height="20" rx="1" fill="#F1ECE1" stroke="#785D32" stroke-width="1" />
                        <rect x="706" y="470" width="30" height="16" rx="1" fill="#F1ECE1" stroke="#785D32" stroke-width="1" />

                        <!-- Tree & Foliage Clusters (Scattered Greenery Dots matching Reference) -->
                        <g fill="#94A3B8" opacity="0.6">
                            <!-- Near highway and hills -->
                            <circle cx="160" cy="180" r="3" /><circle cx="166" cy="176" r="2.5" /><circle cx="172" cy="182" r="3" /><circle cx="164" cy="186" r="2.5" />
                            <circle cx="280" cy="140" r="3" /><circle cx="286" cy="136" r="2.5" /><circle cx="292" cy="142" r="3" />
                            <circle cx="480" cy="190" r="3" /><circle cx="488" cy="186" r="2.5" /><circle cx="494" cy="192" r="3" /><circle cx="484" cy="196" r="2.5" />
                            <circle cx="620" cy="220" r="3" /><circle cx="628" cy="216" r="2.5" /><circle cx="634" cy="222" r="3" />
                            <circle cx="920" cy="250" r="3" /><circle cx="928" cy="245" r="2.5" /><circle cx="934" cy="252" r="3" />
                            <!-- Along coastal roads -->
                            <circle cx="360" cy="380" r="3" /><circle cx="368" cy="376" r="2.5" /><circle cx="374" cy="382" r="3" />
                            <circle cx="520" cy="360" r="3" /><circle cx="528" cy="356" r="2.5" /><circle cx="534" cy="362" r="3" />
                            <circle cx="820" cy="340" r="3" /><circle cx="828" cy="336" r="2.5" /><circle cx="834" cy="342" r="3" />
                            <circle cx="1010" cy="320" r="3" /><circle cx="1018" cy="316" r="2.5" /><circle cx="1024" cy="322" r="3" />
                        </g>

                        <!-- Cartographic Subtle Scale Bar (Bottom-Right) -->
                        <g transform="translate(1240, 620)">
                            <rect x="-10" y="-16" width="160" height="26" rx="0" fill="#FFFFFF" opacity="0.9" stroke="#CBD5E1" />
                            <line x1="0" y1="0" x2="140" y2="0" stroke="#050A30" stroke-width="2" />
                            <line x1="0" y1="-4" x2="0" y2="4" stroke="#050A30" stroke-width="2" />
                            <line x1="70" y1="-3" x2="70" y2="3" stroke="#050A30" stroke-width="1.5" />
                            <line x1="140" y1="-4" x2="140" y2="4" stroke="#050A30" stroke-width="2" />
                            <text x="0" y="-6" font-family="monospace" font-size="8" fill="#050A30">0</text>
                            <text x="60" y="-6" font-family="monospace" font-size="8" fill="#050A30">500m</text>
                            <text x="130" y="-6" font-family="monospace" font-size="8" fill="#050A30">1km</text>
                        </g>

                        <!-- Cartographic North Arrow Compass Rose (Top-Left) -->
                        <g transform="translate(60, 50)">
                            <circle cx="0" cy="0" r="20" fill="#FFFFFF" stroke="#050A30" stroke-width="1.2" opacity="0.9" />
                            <path d="M0,-16 L4,0 L0,-3 L-4,0 Z" fill="#050A30" />
                            <path d="M0,16 L4,0 L0,3 L-4,0 Z" fill="#94A3B8" />
                            <path d="M-16,0 L0,-4 L-3,0 L0,4 Z" fill="#94A3B8" />
                            <path d="M16,0 L0,-4 L3,0 L0,4 Z" fill="#94A3B8" />
                            <circle cx="0" cy="0" r="2.5" fill="#785D32" />
                            <text x="-4" y="-22" font-family="serif" font-size="10" font-weight="bold" fill="#050A30">N</text>
                        </g>
                    </svg>

                    <!-- Dot Labels matching Reference Image Exactly -->
                    <!-- 1. COASTAL HIGHWAY Badge -->
                    <div class="flex items-center gap-2 absolute top-[28%] left-[58%] lg:left-[62%] text-[10px] font-bold tracking-[0.2em] text-[#050A30] uppercase bg-white/95 px-3 py-1.5 rounded-none border border-stone-300 shadow-sm z-10">
                        <span class="w-2 h-2 rounded-full bg-[#050A30]"></span> COASTAL HIGHWAY
                    </div>

                    <!-- 2. OLD TOWN Badge -->
                    <div class="flex items-center gap-2 absolute bottom-[26%] left-[6%] sm:left-[9%] text-[10px] font-bold tracking-[0.2em] text-[#050A30] uppercase bg-white/95 px-3 py-1.5 rounded-none border border-stone-300 shadow-sm z-10">
                        <span class="w-2 h-2 rounded-full bg-[#050A30]"></span> OLD TOWN
                    </div>

                    <!-- 3. OCEAN MARINA Badge (Jetty & Coral Sanctuary) -->
                    <div class="flex items-center gap-2 absolute bottom-[18%] left-[24%] sm:left-[27%] text-[10px] font-bold tracking-[0.2em] text-[#050A30] uppercase bg-white/95 px-3 py-1.5 rounded-none border border-stone-300 shadow-sm z-10">
                        <span class="w-2 h-2 rounded-full bg-[#050A30]"></span> OCEAN MARINA
                    </div>

                    <!-- 4. PALM BEACH Badge -->
                    <div class="flex items-center gap-2 absolute bottom-[32%] right-[14%] sm:right-[18%] text-[10px] font-bold tracking-[0.2em] text-[#050A30] uppercase bg-white/95 px-3 py-1.5 rounded-none border border-stone-300 shadow-sm z-10">
                        <span class="w-2 h-2 rounded-full bg-[#050A30]"></span> PALM BEACH
                    </div>

                    <!-- 5. CENTER RESORT BADGE (Exact Replica of Reference Image) -->
                    <div class="absolute top-[48%] left-[48%] sm:left-[49%] -translate-x-1/2 -translate-y-1/2 z-20">
                        <div class="relative bg-[#050A30] text-white px-7 py-3.5 shadow-2xl flex items-center gap-5 rounded-none border border-white/25 hover:scale-105 transition duration-300">
                            <div>
                                <h4 class="font-serif text-sm sm:text-base font-semibold tracking-[0.22em] uppercase text-white whitespace-nowrap">
                                    LIORA LUXURY RESORT
                                </h4>
                                <p class="text-[9px] tracking-[0.28em] text-[#E8D9C4] uppercase mt-0.5">
                                    OPEN DAILY • 24 HOURS
                                </p>
                            </div>
                            <div class="text-[#E8D9C4] pl-3.5 border-l border-white/20 text-2xl font-serif">
                                <span>✦</span>
                            </div>
                            <!-- Downward Pointer Needle -->
                            <div class="w-3.5 h-3.5 bg-[#050A30] border-r border-b border-white/25 rotate-45 absolute -bottom-1.5 left-1/2 -translate-x-1/2"></div>
                        </div>
                    </div>
                </div>

                <!-- Live Google Map View (Toggled via Button) -->
                <div id="live-google-map" class="hidden w-full h-full">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31742.63297121697!2d80.08587!3d6.13952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae177e685f02f9b%3A0xc391b15132d73351!2sHikkaduwa!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
                            class="w-full h-full border-0" 
                            style="filter: grayscale(40%) contrast(105%) brightness(95%);"
                            allowfullscreen="" loading="lazy"></iframe>
                </div>

                <!-- Floating Location Info Card on Bottom-Left -->
                <div class="absolute bottom-6 left-6 z-20 bg-white/95 backdrop-blur-md text-stone-900 border border-stone-200 p-4 sm:p-5 rounded-none shadow-xl max-w-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-none bg-[#050A30] text-white flex items-center justify-center text-base shrink-0">📍</span>
                        <div>
                            <h4 class="font-serif text-sm sm:text-base font-semibold text-[#050A30]">LIORA Luxury Resort</h4>
                            <p class="text-[11px] text-stone-500 mt-0.5">Galle Road, Narigama, Hikkaduwa</p>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-stone-200 flex items-center justify-between text-[11px]">
                        <span class="text-emerald-600 font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Open 24/7 Daily
                        </span>
                        <a href="https://maps.google.com/?q=Hikkaduwa,Sri+Lanka" target="_blank" rel="noopener" class="text-[#785D32] hover:underline font-semibold flex items-center gap-1">
                            <span>Directions</span> →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. SECTION 8: MINIMALIST LUXURY WHITE & ALABASTER FOOTER -->
    <footer class="bg-white text-stone-700 pt-12 sm:pt-16 border-t border-stone-200">
        <!-- Centered Brand Logo with Horizontal Flanking Rules -->
        <div class="max-w-7xl mx-auto px-5 sm:px-8 mb-12 sm:mb-16">
            <div class="relative flex items-center justify-center">
                <div class="grow border-t border-stone-300"></div>
                <div class="px-6 sm:px-10 text-center bg-white shrink-0">
                    <h3 class="font-serif text-2xl sm:text-3xl lg:text-4xl tracking-[0.25em] text-[#1A202C] font-normal uppercase">LIORA</h3>
                    <p class="text-[9px] sm:text-[10px] tracking-[0.35em] text-stone-500 uppercase font-medium mt-1">HOTEL &amp; RESORT</p>
                </div>
                <div class="grow border-t border-stone-300"></div>
            </div>
        </div>

        <!-- 4-Column Content Grid -->
        <div class="max-w-7xl mx-auto px-5 sm:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-14">
            <!-- Col 1: About LIORA -->
            <div class="lg:col-span-4 space-y-4">
                <h4 class="font-serif text-lg font-semibold text-[#1A202C] tracking-wide">About LIORA</h4>
                <p class="text-xs text-stone-600 leading-relaxed font-light max-w-sm">
                    Welcome to LIORA, a luxury hotel &amp; resort offering an unrivaled experience of comfort, elegance and personal service.
                </p>
                <!-- Social Media Circular Buttons -->
                <div class="flex items-center gap-2.5 pt-2">
                    <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook"
                       class="w-8 h-8 rounded-full bg-[#E2E8F0] hover:bg-[#050A30] text-slate-600 hover:text-white flex items-center justify-center text-xs transition duration-200">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" aria-label="Twitter / X"
                       class="w-8 h-8 rounded-full bg-[#E2E8F0] hover:bg-[#050A30] text-slate-600 hover:text-white flex items-center justify-center text-xs transition duration-200">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn"
                       class="w-8 h-8 rounded-full bg-[#E2E8F0] hover:bg-[#050A30] text-slate-600 hover:text-white flex items-center justify-center text-xs transition duration-200">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram"
                       class="w-8 h-8 rounded-full bg-[#E2E8F0] hover:bg-[#050A30] text-slate-600 hover:text-white flex items-center justify-center text-xs transition duration-200">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Terms -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-serif text-lg font-semibold text-[#1A202C] tracking-wide">Terms</h4>
                <ul class="space-y-3 text-xs text-stone-600 font-light">
                    <li class="flex items-center gap-2 group">
                        <span class="w-3.5 h-[1.5px] bg-[#E8D9C4] group-hover:bg-[#785D32] transition"></span>
                        <a href="#home" class="hover:text-[#785D32] transition">Privacy Policy</a>
                    </li>
                    <li class="flex items-center gap-2 group">
                        <span class="w-3.5 h-[1.5px] bg-[#E8D9C4] group-hover:bg-[#785D32] transition"></span>
                        <a href="#home" class="hover:text-[#785D32] transition">Terms and Conditions</a>
                    </li>
                    <li class="flex items-center gap-2 group">
                        <span class="w-3.5 h-[1.5px] bg-[#E8D9C4] group-hover:bg-[#785D32] transition"></span>
                        <a href="#home" class="hover:text-[#785D32] transition">Refund Policy</a>
                    </li>
                    <li class="flex items-center gap-2 group">
                        <span class="w-3.5 h-[1.5px] bg-[#E8D9C4] group-hover:bg-[#785D32] transition"></span>
                        <a href="#contact" class="hover:text-[#785D32] transition">Support</a>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Useful Links -->
            <div class="lg:col-span-3 space-y-4">
                <h4 class="font-serif text-lg font-semibold text-[#1A202C] tracking-wide">Useful Links</h4>
                <div class="space-y-3.5 text-xs text-stone-600 font-light">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-stone-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        <a href="tel:+94914567890" class="hover:text-[#785D32] transition font-normal text-stone-700">(0123) 456 789 012</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-stone-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        <a href="mailto:info.lioraresort@gmail.com" class="hover:text-[#785D32] transition truncate text-stone-700">info.lioraresort@gmail.com</a>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-stone-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <span class="leading-relaxed">Galle Road, Narigama, Hikkaduwa 80240, Sri Lanka</span>
                    </div>
                </div>
            </div>

            <!-- Col 4: Subscribe Our Newsletter -->
            <div class="lg:col-span-3 space-y-4">
                <h4 class="font-serif text-lg font-semibold text-[#1A202C] tracking-wide">Subscribe Our Newsletter</h4>
                <form onsubmit="handleNewsletter(event)" class="relative flex items-center">
                    <input type="email" required placeholder="Enter your email" 
                           class="w-full bg-[#EBF1F5] border border-slate-300/80 rounded py-2.5 pl-3.5 pr-12 text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:border-stone-500 transition">
                    <button type="submit" aria-label="Subscribe" 
                            class="absolute right-0 top-0 bottom-0 px-3.5 bg-[#6C869B] hover:bg-[#050A30] text-white rounded-r transition flex items-center justify-center cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom Copyright Sub-Footer Bar -->
        <div class="border-t border-stone-200/90 py-5 bg-[#FAFAF8]">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row justify-between items-center text-[11px] sm:text-xs text-stone-500 gap-3">
                <p>LIORA Luxury Hotel &amp; Resort • Powered by LIORA Private Sanctuaries.</p>
                <p>Copyright © 2025. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WEDDING HALL DETAILS MODAL (Horizontal 2-Column Responsive Luxury Layout) -->
    <div id="wedding-hall-modal" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md hidden items-center justify-center p-3 sm:p-6 overflow-y-auto" onclick="closeWeddingHallModal()">
        <div class="relative bg-white text-stone-900 rounded-none max-w-5xl w-full border border-stone-200 shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col lg:flex-row" onclick="event.stopPropagation()">
            <!-- Left Column: Venue Image & Key Specs Overlay -->
            <div class="lg:w-5/12 relative bg-stone-900 flex flex-col shrink-0 min-h-[260px] lg:min-h-full">
                <img id="wh-modal-img" src="" alt="Wedding Hall Preview" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-black/30"></div>
                
                <!-- Mobile Close Button -->
                <button onclick="closeWeddingHallModal()" class="lg:hidden absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-black/60 text-white flex items-center justify-center text-sm transition">✕</button>

                <!-- Left Column Content Overlay -->
                <div class="relative z-10 p-6 mt-auto text-white">
                    <span id="wh-modal-badge" class="bg-[#050A30]/90 backdrop-blur-md text-[#E8D9C4] text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-none border border-[#785D32]/50 inline-block mb-2">VENUE TYPE</span>
                    <h3 id="wh-modal-title" class="font-serif text-2xl sm:text-3xl font-normal text-white leading-tight">Hall Name</h3>
                    <p id="wh-modal-sub" class="text-xs text-[#E8D9C4] mt-1">Capacity & Setting</p>

                    <!-- Quick 4-box Specs Grid embedded on Left -->
                    <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-white/20 text-xs">
                        <div class="bg-black/50 backdrop-blur-sm p-2.5 border border-white/10">
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 font-bold block">Banquet</span>
                            <strong id="wh-modal-cap-banquet" class="text-white font-semibold block text-xs mt-0.5">350 Guests</strong>
                        </div>
                        <div class="bg-black/50 backdrop-blur-sm p-2.5 border border-white/10">
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 font-bold block">Cocktail</span>
                            <strong id="wh-modal-cap-cocktail" class="text-white font-semibold block text-xs mt-0.5">500 Guests</strong>
                        </div>
                        <div class="bg-black/50 backdrop-blur-sm p-2.5 border border-white/10">
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 font-bold block">Floor Area</span>
                            <strong id="wh-modal-area" class="text-white font-semibold block text-xs mt-0.5">650 m²</strong>
                        </div>
                        <div class="bg-black/50 backdrop-blur-sm p-2.5 border border-white/10">
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 font-bold block">Ceiling</span>
                            <strong id="wh-modal-ceiling" class="text-white font-semibold block text-xs mt-0.5">6.0 Meters</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Overview, Privileges, Gourmet Philosophy & Actions -->
            <div class="lg:w-7/12 flex flex-col justify-between overflow-y-auto p-6 sm:p-8 bg-white relative">
                <!-- Desktop Close Button -->
                <button onclick="closeWeddingHallModal()" aria-label="Close Modal" class="hidden lg:flex absolute top-5 right-5 text-stone-400 hover:text-stone-900 text-sm font-bold w-8 h-8 rounded-full bg-stone-100 items-center justify-center transition">✕</button>

                <div class="space-y-5 pr-1">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#785D32] block mb-1">LIORA ARCHITECTURAL VENUE</span>
                        <h4 class="font-serif text-xl sm:text-2xl font-normal text-stone-900">Venue Overview</h4>
                        <p id="wh-modal-desc" class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light mt-2"></p>
                    </div>

                    <!-- Features & Inclusions -->
                    <div>
                        <h5 class="text-xs font-bold uppercase tracking-wider text-stone-800 mb-2">Included Hall Amenities &amp; Privileges</h5>
                        <div id="wh-modal-features" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-stone-700"></div>
                    </div>

                    <!-- Catering & Menu Philosophy -->
                    <div class="p-3.5 bg-[#FAF8F5] border border-stone-200 text-xs">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#785D32] block mb-0.5">GOURMET CATERING PHILOSOPHY</span>
                        <p class="text-[11px] text-stone-600 font-light leading-relaxed">
                            Plated fine dining, traditional Sri Lankan festive banquets, live seafood stations, and international buffets. Custom dietary menus (Halal, Vegetarian, Vegan, Jain) are curated by our executive culinary team.
                        </p>
                    </div>
                </div>

                <!-- Footer with Consultation Notice & Action Buttons -->
                <div class="mt-6 pt-4 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <span class="text-[10px] text-stone-500 font-light italic">
                        ℹ️ No online payment required. Direct bespoke consultation.
                    </span>
                    <div class="flex items-center gap-2.5 w-full sm:w-auto">
                        <button onclick="closeWeddingHallModal()" class="w-1/2 sm:w-auto px-4 py-2.5 border border-stone-300 text-stone-700 hover:bg-stone-100 text-xs font-semibold uppercase tracking-wider rounded-none transition">
                            Close
                        </button>
                        <button id="wh-modal-enquire-btn" onclick="" class="w-1/2 sm:w-auto px-6 py-2.5 bg-[#050A30] hover:bg-[#785D32] text-white text-xs font-bold uppercase tracking-wider rounded-none transition shadow-sm">
                            Enquire Hall →
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WEDDING ENQUIRY MODAL (Zero Payment, Pure Quotation & Consultation Request) -->
    <div id="wedding-enquiry-modal" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md hidden items-center justify-center p-3 sm:p-6 overflow-y-auto" onclick="closeWeddingEnquiryModal()">
        <div class="relative bg-white text-stone-900 rounded-none max-w-xl w-full border border-stone-200 shadow-2xl p-6 sm:p-8 my-8" onclick="event.stopPropagation()">
            <button onclick="closeWeddingEnquiryModal()" class="absolute top-4 right-4 text-stone-400 hover:text-stone-800 text-base font-bold">✕</button>
            
            <div class="mb-6">
                <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#785D32] block mb-1">BESPOKE WEDDING ENQUIRY</span>
                <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-stone-900">Request Wedding Packages</h3>
                <p class="text-xs text-stone-500 font-light mt-1">Our dedicated wedding specialist will review your date, guest count, and curate a tailor-made quotation within 24 hours.</p>
            </div>

            <form onsubmit="handleWeddingEnquiry(event)" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Your Name *</label>
                        <input type="text" id="we-name" required placeholder="e.g. Kasun & Dinithi" 
                               class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3.5 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                    </div>
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Phone / WhatsApp *</label>
                        <input type="tel" id="we-phone" required placeholder="e.g. +94 77 123 4567" 
                               class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3.5 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Email Address *</label>
                        <input type="email" id="we-email" required placeholder="name@domain.com" 
                               class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3.5 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                    </div>
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Preferred Venue / Hall</label>
                        <select id="we-hall" class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3 py-2.5 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                            <option value="The Grand Coral Ballroom">The Grand Coral Ballroom (300-500 Pax)</option>
                            <option value="The Ocean Crest Lawn & Coastal Pavilion">The Ocean Crest Lawn (150-350 Pax)</option>
                            <option value="The Heritage Teak Sanctuary">The Heritage Teak Sanctuary (60-150 Pax)</option>
                            <option value="Need Recommendation">Help Me Choose Best Venue</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Approximate Event Date</label>
                        <input type="date" id="we-date" 
                               class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                    </div>
                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Estimated Guest Count</label>
                        <input type="number" id="we-guests" min="20" max="1000" placeholder="e.g. 250" 
                               class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3.5 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase tracking-widest text-stone-500 mb-1">Special Requirements / Notes</label>
                    <textarea id="we-notes" rows="3" placeholder="Tell us about your wedding style, catering preferences, or questions..." 
                              class="w-full bg-[#FAF8F5] border border-stone-300 rounded-none px-3.5 py-2 text-xs text-stone-900 focus:outline-none focus:border-[#785D32] transition"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 bg-[#050A30] hover:bg-[#785D32] text-white text-xs font-bold uppercase tracking-widest rounded-none transition shadow-md cursor-pointer flex items-center justify-center gap-2">
                        <span>Send Wedding Enquiry (No Payment Required)</span>
                        <span>→</span>
                    </button>
                    <p class="text-[10px] text-stone-500 text-center mt-2 font-light">
                        🔒 Confidential enquiry. No booking fees or online payments taken.
                    </p>
                </div>
            </form>
        </div>
    </div>

    <!-- VIDEO SANCTUARY TOUR MODAL -->
    <div id="video-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeVideoModal()">
        <div class="relative max-w-4xl w-full bg-[#050A30] rounded-3xl overflow-hidden shadow-2xl border border-white/10" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between p-4 px-6 border-b border-white/10 text-white bg-[#0B1342]">
                <div>
                    <span class="text-[9px] uppercase tracking-widest text-luxury-goldLight font-bold">Resort Tour</span>
                    <h3 class="font-serif text-xl font-normal text-white">Liora Sanctuary — Hikkaduwa, Sri Lanka</h3>
                </div>
                <button onclick="closeVideoModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-luxury-gold text-white transition flex items-center justify-center font-bold">✕</button>
            </div>
            <div class="aspect-video w-full bg-black">
                <iframe id="video-iframe" class="w-full h-full" src="" title="Liora Sanctuary Film" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- BOOKING SUMMARY & ADVANCE PAYMENT CHECKOUT DRAWER (Horizontal 2-Column Responsive Luxury Layout) -->
    <div id="booking-drawer" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md hidden items-center justify-center p-3 sm:p-6 overflow-y-auto" onclick="closeBookingDrawer()">
        <div class="bg-white text-stone-900 rounded-none max-w-4xl w-full shadow-2xl relative border border-stone-200 my-auto max-h-[90vh] flex flex-col lg:flex-row overflow-hidden" onclick="event.stopPropagation()">
            <!-- Close Button -->
            <button onclick="closeBookingDrawer()" aria-label="Close" class="absolute top-4 right-4 z-20 text-stone-400 hover:text-stone-900 text-sm font-bold w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center transition">✕</button>

            <!-- Left Column: Reservation Summary & Payment Plan -->
            <div class="lg:w-5/12 bg-[#FAF8F5] p-6 sm:p-7 border-b lg:border-b-0 lg:border-r border-stone-200 overflow-y-auto flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-8 h-8 rounded-none bg-emerald-100 text-emerald-800 inline-flex items-center justify-center text-sm font-bold border border-emerald-300">✓</span>
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#785D32] block">DIRECT RESERVATION</span>
                            <h3 class="font-serif text-xl sm:text-2xl font-normal text-stone-900">Your Sanctuary Stay</h3>
                        </div>
                    </div>

                    <!-- Accommodation & Dates Summary -->
                    <div class="py-3.5 space-y-2 text-xs border-y border-stone-200/80">
                        <div class="flex justify-between py-0.5">
                            <span class="text-stone-500">Accommodation:</span>
                            <strong id="summary-room" class="text-stone-900 font-semibold text-right"></strong>
                        </div>
                        <div class="flex justify-between py-0.5">
                            <span class="text-stone-500">Dates of Stay:</span>
                            <span id="summary-dates" class="text-stone-900 font-medium text-right"></span>
                        </div>
                        <div class="flex justify-between py-0.5">
                            <span class="text-stone-500">Duration &amp; Guests:</span>
                            <span class="text-stone-900 font-medium text-right"><span id="summary-nights"></span> • <span id="summary-guests"></span></span>
                        </div>
                    </div>

                    <!-- Payment Plan Selector -->
                    <div class="pt-4">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-stone-700">Select Payment Plan</label>
                            <span class="text-[9px] text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 border border-emerald-200">Flexible Guarantee</span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="setDepositPercent(30)" id="deposit-btn-30" 
                                    class="deposit-btn p-2.5 rounded-none border-2 border-stone-900 bg-stone-900 text-white text-center transition flex flex-col items-center justify-center shadow-sm">
                                <span class="text-xs font-bold">30% Advance</span>
                                <span class="text-[9px] text-luxury-pale font-medium mt-0.5">Popular</span>
                            </button>
                            <button type="button" onclick="setDepositPercent(50)" id="deposit-btn-50" 
                                    class="deposit-btn p-2.5 rounded-none border-2 border-stone-200 bg-stone-50 text-stone-700 text-center transition flex flex-col items-center justify-center hover:border-stone-400">
                                <span class="text-xs font-bold">50% Half</span>
                                <span class="text-[9px] text-stone-500 font-medium mt-0.5">Equal</span>
                            </button>
                            <button type="button" onclick="setDepositPercent(100)" id="deposit-btn-100" 
                                    class="deposit-btn p-2.5 rounded-none border-2 border-stone-200 bg-stone-50 text-stone-700 text-center transition flex flex-col items-center justify-center hover:border-stone-400">
                                <span class="text-xs font-bold">100% Full</span>
                                <span class="text-[9px] text-stone-500 font-medium mt-0.5">VIP Pass</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Price Breakdown Box -->
                <div class="mt-4 bg-white p-4 border border-stone-200 space-y-2">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-stone-500">Total Stay Price (Taxes & Breakfast):</span>
                        <span id="summary-total" class="font-medium text-stone-800"></span>
                    </div>
                    <div class="flex justify-between items-center text-sm pt-2 border-t border-stone-200 font-semibold">
                        <div>
                            <span class="text-emerald-800 block text-xs">Due Now (<span id="deposit-percent-label">30%</span> Deposit):</span>
                            <span class="text-[10px] text-stone-500 font-normal">Locks your dates instantly</span>
                        </div>
                        <span id="summary-due-now" class="font-serif text-2xl font-bold text-emerald-700"></span>
                    </div>
                    <div class="flex justify-between items-center text-xs pt-1 text-stone-600">
                        <span>Balance Payable on Arrival:</span>
                        <strong id="summary-balance" class="text-stone-900"></strong>
                    </div>
                </div>
            </div>

            <!-- Right Column: Guest Information & Payment Details -->
            <div class="lg:w-7/12 p-6 sm:p-7 overflow-y-auto flex flex-col justify-between bg-white">
                <form id="checkout-form" onsubmit="submitReservationPayment(event)" class="space-y-3.5">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#785D32] block mb-1">GUEST INFORMATION</span>
                        <h4 class="font-serif text-lg font-normal text-stone-900">Enter Your Details</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">Your Full Name *</label>
                            <input type="text" id="guest-name" required placeholder="e.g. Ruwan Wickramasinghe" 
                                   class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-3.5 py-2 text-xs text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">WhatsApp / Phone *</label>
                            <input type="tel" id="guest-phone" required placeholder="e.g. +94 77 123 4567" 
                                   class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-3.5 py-2 text-xs text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">Email for Official Receipt *</label>
                        <input type="email" id="guest-email" required placeholder="e.g. guest@example.com" 
                               class="w-full bg-[#f8f9fa] border border-stone-300 rounded-none px-3.5 py-2 text-xs text-stone-900 focus:outline-none focus:border-stone-900 focus:bg-white transition">
                    </div>

                    <!-- Payment Method Tabs -->
                    <div class="pt-1">
                        <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Advance Payment Method</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="selectPayTab('card')" id="pay-tab-card" class="pay-tab p-2 rounded-none border border-stone-900 bg-stone-900 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition">
                                <span>💳 Card</span>
                            </button>
                            <button type="button" onclick="selectPayTab('bank')" id="pay-tab-bank" class="pay-tab p-2 rounded-none border border-stone-200 bg-stone-50 text-stone-700 text-xs font-semibold flex items-center justify-center gap-1.5 transition hover:border-stone-400">
                                <span>🏦 Bank</span>
                            </button>
                            <button type="button" onclick="selectPayTab('whatsapp')" id="pay-tab-whatsapp" class="pay-tab p-2 rounded-none border border-stone-200 bg-stone-50 text-stone-700 text-xs font-semibold flex items-center justify-center gap-1.5 transition hover:border-stone-400">
                                <span>💬 WhatsApp</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card Details Container -->
                    <div id="pay-panel-card" class="bg-stone-50 p-3.5 rounded-none border border-stone-200 space-y-2">
                        <div>
                            <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">Card Number (Visa / Mastercard / Amex)</label>
                            <input type="text" placeholder="4242 •••• •••• 4242" maxlength="19" class="w-full bg-white border border-stone-300 rounded-none px-3 py-1.5 text-xs text-stone-900 focus:outline-none focus:border-stone-900">
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">Expiry Date</label>
                                <input type="text" placeholder="MM / YY" maxlength="5" class="w-full bg-white border border-stone-300 rounded-none px-3 py-1.5 text-xs text-stone-900 focus:outline-none focus:border-stone-900">
                            </div>
                            <div>
                                <label class="block text-[9px] font-bold uppercase tracking-wider text-stone-500 mb-1">CVV</label>
                                <input type="password" placeholder="•••" maxlength="4" class="w-full bg-white border border-stone-300 rounded-none px-3 py-1.5 text-xs text-stone-900 focus:outline-none focus:border-stone-900">
                            </div>
                        </div>
                        <span class="text-[9px] text-stone-500 flex items-center gap-1">🔒 256-bit SSL encrypted secure payment gateway</span>
                    </div>

                    <!-- Bank Transfer Panel -->
                    <div id="pay-panel-bank" class="hidden bg-[#faf7f0] p-3.5 rounded-none border border-amber-200 space-y-1 text-xs text-stone-800">
                        <span class="text-[9px] uppercase font-bold tracking-wider text-amber-800 block">Bank Account Details (Sri Lanka)</span>
                        <div class="space-y-0.5 text-[11px]">
                            <p><strong>Bank:</strong> Commercial Bank of Ceylon PLC</p>
                            <p><strong>Account Name:</strong> LIORA HOTEL & RESORTS (PVT) LTD</p>
                            <p><strong>Account Number:</strong> <span class="font-mono font-bold text-amber-900">8004 9281 92</span> (Branch: Hikkaduwa)</p>
                            <p><strong>SWIFT:</strong> CCEYLKLX</p>
                        </div>
                        <p class="text-[10px] text-stone-500 pt-1 border-t border-amber-200/60">Transfer the deposit and send receipt on WhatsApp for instant confirmation.</p>
                    </div>

                    <!-- WhatsApp Panel -->
                    <div id="pay-panel-whatsapp" class="hidden bg-emerald-50 p-3.5 rounded-none border border-emerald-200 space-y-1 text-xs text-emerald-950">
                        <p class="font-semibold text-xs">Direct Concierge Booking via WhatsApp:</p>
                        <p class="text-[11px] text-emerald-800">Confirm instantly with our 24/7 dedicated Hikkaduwa Concierge via official WhatsApp.</p>
                    </div>

                    <div class="space-y-2 pt-2">
                        <button type="submit" id="btn-pay-submit" class="w-full bg-luxury-navy hover:bg-[#0B1342] text-luxury-pale hover:text-white text-xs font-bold uppercase tracking-widest py-3.5 rounded-none transition shadow-xl flex items-center justify-center gap-2">
                            <span id="btn-pay-label">Pay 30% Advance Deposit & Confirm Stay →</span>
                        </button>
                        <button type="button" onclick="contactConciergeViaWhatsApp()" class="w-full bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold py-2.5 rounded-none transition flex items-center justify-center gap-2">
                            <span>💬 Inquire or Confirm with Concierge on WhatsApp</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- OFFICIAL RESERVATION CONFIRMATION RECEIPT MODAL -->
    <div id="receipt-modal" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md hidden items-center justify-center p-4 overflow-y-auto" onclick="closeReceiptModal()">
        <div class="bg-white text-stone-900 rounded-[28px] max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-stone-200 my-8" onclick="event.stopPropagation()">
            <button onclick="closeReceiptModal()" class="absolute top-5 right-5 text-stone-400 hover:text-stone-800 text-sm font-bold w-9 h-9 rounded-full bg-stone-100 flex items-center justify-center transition">✕</button>
            
            <div class="text-center pb-5 border-b border-stone-200">
                <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl mx-auto mb-3 font-bold">✓</div>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-emerald-700 block">ADVANCE DEPOSIT PAID • RESERVATION CONFIRMED</span>
                <h3 class="font-serif text-3xl font-semibold text-stone-900 mt-1">Thank You For Booking</h3>
                <p class="text-xs text-stone-500 mt-0.5">Your luxury stay at Liora Sanctuary, Hikkaduwa is guaranteed.</p>
            </div>

            <!-- Receipt Breakdown -->
            <div class="py-5 space-y-3 text-xs sm:text-sm">
                <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-stone-500 block">Reservation Reference Code</span>
                        <strong id="receipt-code" class="font-mono text-base text-stone-900 tracking-wider"></strong>
                    </div>
                    <span class="text-[10px] bg-emerald-600 text-white font-bold px-3 py-1 rounded-full uppercase tracking-wider">Guaranteed</span>
                </div>

                <div class="space-y-2 py-1 text-stone-600">
                    <div class="flex justify-between">
                        <span>Guest Name:</span>
                        <strong id="receipt-guest" class="text-stone-900 font-semibold"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Room / Villa:</span>
                        <strong id="receipt-room" class="text-stone-900 font-semibold"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Dates:</span>
                        <span id="receipt-dates" class="text-stone-900 font-medium"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Guests:</span>
                        <span id="receipt-guests" class="text-stone-900 font-medium"></span>
                    </div>
                </div>

                <div class="bg-[#faf9f6] p-4 rounded-2xl border border-stone-200/90 space-y-2 pt-3">
                    <div class="flex justify-between text-xs text-stone-500">
                        <span>Total Stay Cost:</span>
                        <span id="receipt-total" class="font-medium text-stone-800"></span>
                    </div>
                    <div class="flex justify-between text-sm font-semibold text-emerald-800 pt-2 border-t border-stone-200">
                        <span>Advance Paid Today:</span>
                        <strong id="receipt-paid" class="text-emerald-700 text-lg font-serif"></strong>
                    </div>
                    <div class="flex justify-between text-xs text-stone-600">
                        <span>Balance Payable on Arrival:</span>
                        <strong id="receipt-balance" class="text-stone-900 font-semibold"></strong>
                    </div>
                </div>
            </div>

            <div class="space-y-2.5 pt-2">
                <button onclick="window.print()" class="w-full bg-luxury-navy hover:bg-[#0B1342] text-luxury-pale hover:text-white text-xs font-bold uppercase tracking-wider py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                    <span>🖨️ Print / Save Official Receipt</span>
                </button>
                <button onclick="closeReceiptModal()" class="w-full bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold py-3 rounded-xl transition">
                    Done
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION POPUP -->
    <div id="toast-notification" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-[#050A30] text-luxury-pale px-6 py-3.5 rounded-2xl shadow-2xl border border-luxury-gold/50 text-xs font-medium tracking-wide flex items-center gap-3 transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
        <span id="toast-icon">✨</span>
        <span id="toast-message">Notification message</span>
    </div>

    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/94777888999?text=Hello%20Liora%20Resort,%20I%20would%20like%20to%20inquire%20about%20a%20stay%20in%20Hikkaduwa." target="_blank" rel="noopener" aria-label="WhatsApp Concierge" 
       class="fixed bottom-6 right-6 z-40 bg-emerald-600 hover:bg-emerald-500 text-white w-13 h-13 p-3.5 rounded-full shadow-2xl transition hover:scale-110 flex items-center justify-center border-2 border-luxury-pale">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.586 1.961.92 2.805.92 3.181 0 5.767-2.587 5.767-5.766.001-3.187-2.575-5.77-5.776-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.074-2.184-.542-1.895-.785-3.098-2.723-3.193-2.85-.095-.126-.763-1.015-.763-1.937 0-.92.482-1.371.654-1.558.172-.187.375-.233.5-.233.125 0 .25.002.359.007.115.006.269-.044.421.323.156.376.533 1.302.579 1.397.046.095.077.206.015.331-.061.125-.093.203-.186.311-.093.109-.196.244-.28.328-.094.094-.192.196-.083.383.109.187.483.797 1.037 1.291.713.635 1.314.832 1.501.926.187.094.297.078.406-.047.109-.125.469-.546.594-.734.125-.187.25-.156.422-.094.172.062 1.094.516 1.281.609.187.094.312.141.359.219.046.078.046.452-.098.857z"/>
        </svg>
    </a>

    <!-- ALL INTERACTIVE SCRIPTS -->
    <script>
        // Currency Conversion Engine
        let currentCurrency = 'USD';
        const currencyRates = {
            USD: { symbol: '$', rate: 1 },
            LKR: { symbol: 'Rs. ', rate: 310 },
            EUR: { symbol: '€', rate: 0.92 },
            GBP: { symbol: '£', rate: 0.79 }
        };

        function formatPrice(amountInUSD) {
            const config = currencyRates[currentCurrency];
            const converted = Math.round(amountInUSD * config.rate);
            if (currentCurrency === 'LKR') {
                return `${config.symbol}${converted.toLocaleString()}`;
            }
            return `${config.symbol}${converted.toLocaleString()}`;
        }

        function changeCurrency(newCurr) {
            currentCurrency = newCurr;
            document.querySelectorAll('#currency-selector').forEach(sel => sel.value = newCurr);
            renderStays(currentFilter);
            if (typeof updatePackagesCurrencyDisplay === 'function') {
                updatePackagesCurrencyDisplay();
            }
            showToast(`Currency changed to ${newCurr}`, '💱');
        }

        // Live Clock in Hikkaduwa, Sri Lanka (UTC +5:30)
        function updateHikkaduwaClock() {
            const now = new Date();
            const options = { timeZone: 'Asia/Colombo', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
            const timeStr = now.toLocaleTimeString('en-US', options);
            const el = document.getElementById('local-time-ticker');
            if (el) el.textContent = `Local Time: ${timeStr} IST`;
        }
        setInterval(updateHikkaduwaClock, 1000);
        updateHikkaduwaClock();

        // 1. Rooms & Villas Data
        const staysData = [
            {
                id: 1, type: 'room', badge: 'Luxury Room', title: 'Deluxe Garden Room',
                basePriceUSD: 95, guests: '2 Adults', size: '42 m²', bed: '1 King Teak Bed', view: 'Tropical Garden',
                shortDesc: 'Airy ground-floor boutique room opening onto a private veranda surrounded by lush palms.',
                fullDesc: 'Designed for couples or solo travelers seeking serene comfort. Features handcrafted teak furniture, private garden patio, rainfall shower, and complimentary morning breakfast.',
                amenities: ['Free High-Speed Wi-Fi', 'Air Conditioning', 'Private Patio', 'Breakfast Included', 'Smart TV', 'Organic Amenities'],
                images: [
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=900&q=80'
                ]
            },
            {
                id: 2, type: 'room', badge: 'Luxury Suite', title: 'Ocean Panorama Suite',
                basePriceUSD: 145, guests: '2 Adults + 1 Child', size: '58 m²', bed: '1 King + Daybed', view: 'Ocean & Sunset View',
                shortDesc: 'Upper-level corner suite featuring floor-to-ceiling glass doors and a deep soaking tub.',
                fullDesc: 'Enjoy uninterrupted coastal breezes from your private wrap-around balcony. Includes an indoor-outdoor limestone bathroom with a freestanding bathtub and panoramic sunset vistas.',
                amenities: ['Ocean Balcony', 'Soaking Bathtub', 'Mini Bar', 'Breakfast Included', 'Free Wi-Fi', 'Nespresso Coffee Maker'],
                images: [
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=900&q=80'
                ]
            },
            {
                id: 3, type: 'villa', badge: 'Private Villa', title: 'Forest Canopy Villa',
                basePriceUSD: 220, guests: '2 - 3 Guests', size: '85 m²', bed: '1 Four-Poster King', view: 'Rainforest Canopy',
                shortDesc: 'Secluded timber-and-stone villa perched among treetops with an outdoor rain shower.',
                fullDesc: 'Complete privacy immersed in nature. Wake up to birdsong on your expansive wooden sun deck, complete with a hammock lounge and organic bath amenities.',
                amenities: ['Private Sun Deck', 'Outdoor Rain Shower', '24/7 Butler Call', 'Breakfast Included', 'Espresso Machine', 'Botanical Setting'],
                images: [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80'
                ]
            },
            {
                id: 4, type: 'villa', badge: 'Private Pool Villa', featured: true, title: 'Horizon Cliff Pool Villa',
                basePriceUSD: 290, guests: '2 - 3 Guests', size: '115 m²', bed: '1 Super King Bed', view: 'Infinity Pool & Cliff',
                shortDesc: 'Signature cliffside villa featuring a private heated infinity plunge pool overlooking the horizon.',
                fullDesc: 'Designed for romantic escapes and total seclusion. Step straight from your king bedroom into your private infinity pool with sunset cocktail service.',
                amenities: ['Private Infinity Pool', 'Dedicated Butler', 'Floating Breakfast', 'King Canopy Bed', 'Private Ocean Terrace', 'Sound System'],
                images: [
                    'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1602002418082-a4443e081dd1?auto=format&fit=crop&w=900&q=80'
                ]
            },
            {
                id: 5, type: 'villa', badge: 'Family Pool Villa', title: 'Royal 2-Bedroom Pool Villa',
                basePriceUSD: 420, guests: '4 - 6 Guests', size: '190 m²', bed: '2 King Bedrooms', view: 'Private Courtyard & Pool',
                shortDesc: 'Expansive two-bedroom private residence with full swimming pool, living pavilion, and dining area.',
                fullDesc: 'Ideal for families or two couples traveling together. Offers two en-suite master bedrooms, a private lap pool, and private chef dining upon request.',
                amenities: ['Full Private Pool', '2 En-Suite Bedrooms', 'Living Pavilion', 'Private Chef On-Call', 'Airport Transfer', 'Spacious Garden'],
                images: [
                    'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80'
                ]
            }
        ];

        const slideIndices = {};
        staysData.forEach(item => slideIndices[item.id] = 0);
        let currentFilter = 'all';

        function renderStays(filter = 'all') {
            currentFilter = filter;
            const grid = document.getElementById('stays-grid');
            grid.innerHTML = '';
            const filtered = filter === 'all' ? staysData : staysData.filter(s => s.type === filter);

            filtered.forEach(stay => {
                const priceFormatted = formatPrice(stay.basePriceUSD);
                const advanceDepositFormatted = formatPrice(Math.round(stay.basePriceUSD * 0.3));
                const card = document.createElement('div');
                card.className = `group rounded-none overflow-hidden border border-stone-200/90 bg-white text-stone-900 flex flex-col justify-between transition-all duration-500 hover:shadow-[0_20px_45px_-10px_rgba(5,10,48,0.13)] hover:-translate-y-1.5 shadow-sm`;

                card.innerHTML = `
                    <div class="relative overflow-hidden aspect-[16/11] bg-stone-100 rounded-none">
                        <img id="stay-img-${stay.id}" src="${stay.images[slideIndices[stay.id]]}" alt="${stay.title}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 rounded-none">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 pointer-events-none"></div>
                        <span class="absolute top-3.5 left-3.5 bg-[#050A30]/85 backdrop-blur-md text-[#E8D9C4] border border-[#785D32]/40 text-[9px] font-bold uppercase tracking-[0.2em] px-3.5 py-1.5 rounded-none shadow-md z-10">
                            ✦ ${stay.badge}
                        </span>
                        <div class="absolute top-3.5 right-3.5 bg-white/95 backdrop-blur-md px-3.5 py-1.5 rounded-none shadow-md border border-stone-200/80 text-right z-10">
                            <span class="font-serif text-base font-bold text-stone-900">${priceFormatted}</span> <span class="font-normal text-stone-500 text-[10px]">/ night</span>
                        </div>
                        
                        <!-- Carousel Buttons -->
                        <button onclick="changeCardSlide(${stay.id}, -1, event)" aria-label="Previous Photo" class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-none bg-white/90 hover:bg-white text-stone-800 font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition shadow border border-stone-200 z-10">‹</button>
                        <button onclick="changeCardSlide(${stay.id}, 1, event)" aria-label="Next Photo" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-none bg-white/90 hover:bg-white text-stone-800 font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition shadow border border-stone-200 z-10">›</button>
                        
                        <div class="absolute bottom-3 right-3 bg-white/90 backdrop-blur-md text-stone-700 text-[10px] px-2.5 py-1 rounded-none font-mono border border-stone-200 shadow-sm z-10">
                            📷 <span id="stay-counter-${stay.id}">${slideIndices[stay.id] + 1}</span>/${stay.images.length}
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] uppercase font-bold tracking-[0.22em] text-luxury-gold mb-1.5 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-none bg-luxury-gold"></span>
                                <span>${stay.view} • SANCTUARY SUITE</span>
                            </div>
                            <h3 class="font-serif text-2xl sm:text-[26px] font-normal leading-snug text-stone-900 group-hover:text-luxury-gold transition duration-300">${stay.title}</h3>
                            
                            <div class="flex items-center gap-3 py-2.5 my-3 border-y border-stone-100 text-xs text-stone-600 font-light">
                                <span class="flex items-center gap-1.5">👤 ${stay.guests}</span>
                                <span class="text-stone-300">•</span>
                                <span class="flex items-center gap-1.5">📐 ${stay.size}</span>
                                <span class="text-stone-300">•</span>
                                <span class="flex items-center gap-1.5">🛏️ ${stay.bed}</span>
                            </div>

                            <p class="text-stone-500 text-xs sm:text-sm line-clamp-2 font-light leading-relaxed mb-4">${stay.shortDesc}</p>
                            
                            <!-- Advance Payment Perk Tag -->
                            <div class="bg-[#FAF8F5] border border-stone-200/80 rounded-none px-3.5 py-2 flex items-center justify-between text-[11px] mb-5">
                                <span class="text-stone-600 flex items-center gap-1.5">
                                    <span>💳</span> <span>Pay 30% Deposit Now:</span>
                                </span>
                                <strong class="text-stone-900 font-serif font-bold text-xs">${advanceDepositFormatted}</strong>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-3 border-t border-stone-100">
                            <button onclick="openStayModal(${stay.id})" class="text-xs font-bold uppercase tracking-wider text-stone-700 hover:text-stone-950 transition flex items-center gap-1 group/btn">
                                <span>Details & Photos</span> <span class="group-hover/btn:translate-x-1 transition">→</span>
                            </button>
                            <button onclick="openBookingDirectly('${stay.title}')" class="bg-luxury-gold hover:bg-luxury-goldHover text-white text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-none transition shadow-md hover:scale-[1.02]">
                                Reserve Stay →
                            </button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function changeCardSlide(id, dir, e) {
            e.stopPropagation();
            const stay = staysData.find(s => s.id === id);
            slideIndices[id] = (slideIndices[id] + dir + stay.images.length) % stay.images.length;
            document.getElementById(`stay-img-${id}`).src = stay.images[slideIndices[id]];
            document.getElementById(`stay-counter-${id}`).textContent = slideIndices[id] + 1;
        }

        function filterStays(type, btn) {
            document.querySelectorAll('.stay-tab').forEach(t => {
                t.classList.remove('bg-luxury-navy', 'text-luxury-pale', 'font-bold', 'shadow');
                t.classList.add('text-stone-600');
            });
            btn.classList.remove('text-stone-600');
            btn.classList.add('bg-luxury-navy', 'text-luxury-pale', 'font-bold', 'shadow');
            renderStays(type);
        }

        function openStayModal(id) {
            const stay = staysData.find(s => s.id === id);
            document.getElementById('modal-main-img').src = stay.images[0];
            document.getElementById('modal-badge').textContent = stay.badge;
            document.getElementById('modal-title').textContent = stay.title;
            document.getElementById('modal-subtitle').textContent = stay.view + ' • Complimentary Breakfast & Wi-Fi';
            document.getElementById('modal-price').textContent = `${formatPrice(stay.basePriceUSD)} / night`;
            document.getElementById('modal-guests').textContent = stay.guests;
            document.getElementById('modal-size').textContent = stay.size;
            document.getElementById('modal-bed').textContent = stay.bed;
            document.getElementById('modal-view').textContent = stay.view;
            document.getElementById('modal-desc').textContent = stay.fullDesc;

            const thumbs = document.getElementById('modal-thumbs');
            thumbs.innerHTML = '';
            stay.images.forEach((url, idx) => {
                const img = document.createElement('img');
                img.src = url;
                img.className = `w-16 h-12 object-cover rounded-none cursor-pointer border-2 transition ${idx === 0 ? 'border-luxury-gold ring-1 ring-luxury-gold' : 'border-transparent opacity-60 hover:opacity-100'}`;
                img.onclick = () => {
                    document.getElementById('modal-main-img').src = url;
                    thumbs.querySelectorAll('img').forEach(i => {
                        i.className = 'w-16 h-12 object-cover rounded-none cursor-pointer border-2 border-transparent opacity-60 hover:opacity-100 transition';
                    });
                    img.className = 'w-16 h-12 object-cover rounded-none cursor-pointer border-2 border-luxury-gold ring-1 ring-luxury-gold transition';
                };
                thumbs.appendChild(img);
            });

            document.getElementById('modal-amenities').innerHTML = stay.amenities.map(a =>
                `<span class="bg-[#0B1342] text-luxury-pale text-xs font-medium px-3.5 py-1.5 rounded-full border border-luxury-gold/40 flex items-center gap-1.5"><span class="text-luxury-goldLight font-bold">✓</span> ${a}</span>`
            ).join('');

            document.getElementById('modal-book-btn').onclick = () => {
                closeStayModal();
                openBookingDirectly(stay.title);
            };

            const modal = document.getElementById('stay-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeStayModal() {
            const modal = document.getElementById('stay-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function selectForBooking(title) {
            const select = document.getElementById('book-room-select');
            for (let opt of select.options) {
                if (opt.value === title) { select.value = title; break; }
            }
            document.getElementById('book').scrollIntoView({ behavior: 'smooth' });
            showToast(`Selected "${title}" for reservation`, '🛎️');
        }

        // ==========================================
        // 2. LUXURY DATE PICKER CALENDAR ENGINE
        // ==========================================
        let calCurrentYear = new Date().getFullYear();
        let calCurrentMonth = new Date().getMonth();
        let calCheckin = new Date();
        calCheckin.setDate(calCheckin.getDate() + 1);
        let calCheckout = new Date();
        calCheckout.setDate(calCheckout.getDate() + 4);
        let calActiveStep = 'checkin'; // 'checkin' or 'checkout'

        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        function formatDateISO(d) {
            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function formatDisplayDate(d) {
            return `${dayNames[d.getDay()]}, ${d.getDate()} ${monthNames[d.getMonth()].substring(0, 3)} ${d.getFullYear()}`;
        }

        function updateBookingBarDateDisplay() {
            const d1Str = formatDisplayDate(calCheckin);
            const d2Str = formatDisplayDate(calCheckout);
            const nights = Math.max(1, Math.round((calCheckout - calCheckin) / (1000 * 60 * 60 * 24)));

            const elCheckin = document.getElementById('display-checkin');
            const elCheckout = document.getElementById('display-checkout');
            const elNightsBadge = document.getElementById('display-nights-badge');
            const inputCheckin = document.getElementById('book-checkin');
            const inputCheckout = document.getElementById('book-checkout');

            if (elCheckin) elCheckin.textContent = d1Str;
            if (elCheckout) elCheckout.textContent = d2Str;
            if (elNightsBadge) elNightsBadge.textContent = `${nights} Night${nights > 1 ? 's' : ''}`;
            if (inputCheckin) inputCheckin.value = formatDateISO(calCheckin);
            if (inputCheckout) inputCheckout.value = formatDateISO(calCheckout);

            currentBookingNights = nights;
        }

        function openCalendarModal(target = 'checkin') {
            calActiveStep = target;
            calCurrentYear = calCheckin.getFullYear();
            calCurrentMonth = calCheckin.getMonth();
            renderCalendarDays();
            const modal = document.getElementById('luxury-calendar-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeCalendarModal() {
            const modal = document.getElementById('luxury-calendar-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function navCalendarMonth(dir) {
            calCurrentMonth += dir;
            if (calCurrentMonth < 0) {
                calCurrentMonth = 11;
                calCurrentYear--;
            } else if (calCurrentMonth > 11) {
                calCurrentMonth = 0;
                calCurrentYear++;
            }
            renderCalendarDays();
        }

        function setCalendarPreset(nights) {
            const today = new Date();
            calCheckin = new Date(today);
            calCheckin.setDate(today.getDate() + 1);
            calCheckout = new Date(calCheckin);
            calCheckout.setDate(calCheckin.getDate() + nights);
            calCurrentMonth = calCheckin.getMonth();
            calCurrentYear = calCheckin.getFullYear();
            renderCalendarDays();
        }

        function renderCalendarDays() {
            const grid = document.getElementById('calendar-days-grid');
            const monthTitle = document.getElementById('calendar-month-title');
            if (!grid || !monthTitle) return;

            monthTitle.textContent = `${monthNames[calCurrentMonth]} ${calCurrentYear}`;
            grid.innerHTML = '';

            const firstDayIndex = new Date(calCurrentYear, calCurrentMonth, 1).getDay();
            const daysInMonth = new Date(calCurrentYear, calCurrentMonth + 1, 0).getDate();
            const today = new Date();
            today.setHours(0,0,0,0);

            // Empty cells before first day
            for (let i = 0; i < firstDayIndex; i++) {
                const empty = document.createElement('div');
                empty.className = 'py-2';
                grid.appendChild(empty);
            }

            const checkinTime = new Date(calCheckin).setHours(0,0,0,0);
            const checkoutTime = new Date(calCheckout).setHours(0,0,0,0);

            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(calCurrentYear, calCurrentMonth, day);
                const dateTime = date.getTime();
                const isPast = dateTime < today.getTime();
                const isCheckin = dateTime === checkinTime;
                const isCheckout = dateTime === checkoutTime;
                const isInRange = dateTime > checkinTime && dateTime < checkoutTime;

                const dayCell = document.createElement('button');
                dayCell.type = 'button';
                dayCell.textContent = day;

                let classes = 'w-full py-2 text-xs transition relative font-medium ';
                if (isPast) {
                    classes += 'text-stone-300 cursor-not-allowed';
                    dayCell.disabled = true;
                } else if (isCheckin) {
                    classes += 'bg-luxury-gold text-white font-bold rounded-l-full shadow-md z-10';
                } else if (isCheckout) {
                    classes += 'bg-luxury-gold text-white font-bold rounded-r-full shadow-md z-10';
                } else if (isInRange) {
                    classes += 'bg-[#E8D9C4]/60 text-luxury-navy';
                } else {
                    classes += 'text-stone-700 hover:bg-stone-100 rounded-full';
                }

                if (!isPast) {
                    dayCell.onclick = () => selectCalendarDate(date);
                }

                dayCell.className = classes;
                grid.appendChild(dayCell);
            }

            // Summary text in footer
            const nights = Math.max(1, Math.round((calCheckout - calCheckin) / (1000 * 60 * 60 * 24)));
            const summaryTitle = document.getElementById('calendar-selection-summary');
            const summaryDates = document.getElementById('calendar-dates-summary');
            if (summaryTitle) summaryTitle.textContent = `${nights} Night${nights > 1 ? 's' : ''} Selected`;
            if (summaryDates) summaryDates.textContent = `${formatDisplayDate(calCheckin)} — ${formatDisplayDate(calCheckout)}`;
        }

        function selectCalendarDate(date) {
            if (calActiveStep === 'checkin') {
                calCheckin = new Date(date);
                if (calCheckout <= calCheckin) {
                    calCheckout = new Date(calCheckin);
                    calCheckout.setDate(calCheckin.getDate() + 3);
                }
                calActiveStep = 'checkout';
            } else {
                if (date <= calCheckin) {
                    calCheckin = new Date(date);
                    calCheckout = new Date(calCheckin);
                    calCheckout.setDate(calCheckin.getDate() + 3);
                } else {
                    calCheckout = new Date(date);
                    calActiveStep = 'checkin';
                }
            }
            renderCalendarDays();
        }

        function applyCalendarDates() {
            updateBookingBarDateDisplay();
            closeCalendarModal();
            showToast(`Dates set: ${formatDisplayDate(calCheckin)} (${currentBookingNights} Nights)`, '📅');
        }

        // ==========================================
        // 3. CURATED STAY PACKAGES DATA & BOOKING
        // ==========================================
        const packagesData = [
            {
                id: 'pkg-1',
                title: 'Exclusive Villa Sanctuary Experience',
                badge: 'Save 25% • 3 Nights',
                nights: 3,
                basePriceUSD: 680,
                subtitle: 'Signature all-inclusive retreat with private chef & sunset yacht voyage.',
                inclusions: ['Private 24/7 Butler', 'Sunset Catamaran Cruise', '4-Course Teak Dinner', 'Floating Pool Breakfast']
            },
            {
                id: 'pkg-2',
                title: 'Cliff Haven Couple\'s Escape',
                badge: 'Romance & Honeymoon • 2 Nights',
                nights: 2,
                basePriceUSD: 420,
                subtitle: 'Secluded cliffside plunge pool villa with candlelit beach gastronomy.',
                inclusions: ['Chilled Champagne', 'Flower Petal Bathtub', 'Couple Ayurveda Massage', 'Sunset Beach Dinner']
            },
            {
                id: 'pkg-3',
                title: 'Ayurvedic Nature Immersion',
                badge: 'Holistic Health • 4 Nights',
                nights: 4,
                basePriceUSD: 580,
                subtitle: 'Holistic rejuvenation guided by resident Sri Lankan Ayurvedic physicians.',
                inclusions: ['Resident Doctor Consultation', 'Daily Herbal Oil Body Therapies', 'Sunrise Ocean Yoga', 'Organic Dining']
            },
            {
                id: 'pkg-4',
                title: 'Family Coastal Nature Adventure',
                badge: 'Family Villa • 3 Nights',
                nights: 3,
                basePriceUSD: 790,
                subtitle: 'Two-bedroom private pool villa with guided coral reef marine discovery.',
                inclusions: ['2-Bedroom Residence with Pool', 'Guided Turtle Sanctuary Tour', 'Kids Marine Life Snorkeling Guide', 'Family Barbecue']
            }
        ];

        function updatePackagesCurrencyDisplay() {
            packagesData.forEach((pkg, idx) => {
                const el = document.getElementById(`pkg-price-${idx + 1}`);
                if (el) el.textContent = formatPrice(pkg.basePriceUSD);
            });
            const adv1 = document.getElementById('pkg-adv-1');
            if (adv1 && packagesData[0]) {
                adv1.textContent = formatPrice(Math.round(packagesData[0].basePriceUSD * 0.3));
            }
        }

        function openPackageBooking(pkgId) {
            const pkg = packagesData.find(p => p.id === pkgId);
            if (!pkg) return;

            currentBookingNights = pkg.nights;
            currentBookingStay = {
                title: pkg.title,
                basePriceUSD: Math.round(pkg.basePriceUSD / pkg.nights)
            };

            const d1 = new Date();
            d1.setDate(d1.getDate() + 1);
            const d2 = new Date(d1);
            d2.setDate(d1.getDate() + pkg.nights);

            document.getElementById('summary-room').textContent = `${pkg.title} (${pkg.badge})`;
            document.getElementById('summary-dates').textContent = `${d1.toLocaleDateString()} — ${d2.toLocaleDateString()}`;
            document.getElementById('summary-nights').textContent = `${pkg.nights} Nights Package`;
            document.getElementById('summary-guests').textContent = pkg.id === 'pkg-4' ? '4 Adults (Family)' : '2 Adults';

            setDepositPercent(30);
            selectPayTab('card');

            const drawer = document.getElementById('booking-drawer');
            drawer.classList.remove('hidden');
            drawer.classList.add('flex');
            document.body.style.overflow = 'hidden';

            showToast(`Package selected: ${pkg.title}`, '✨');
        }

        // ADVANCE DEPOSIT & CHECKOUT STATE MANAGEMENT
        let currentBookingStay = null;
        let currentBookingNights = 3;
        let currentDepositPercent = 30; // 30% default advance

        function setDepositPercent(percent) {
            currentDepositPercent = percent;
            [30, 50, 100].forEach(p => {
                const btn = document.getElementById(`deposit-btn-${p}`);
                if (btn) {
                    if (p === percent) {
                        btn.className = "deposit-btn p-3 rounded-2xl border-2 border-stone-900 bg-stone-900 text-white text-center transition flex flex-col items-center justify-center shadow-sm";
                        const sub = btn.querySelector('span:last-child');
                        if (sub) { sub.className = "text-[10px] text-luxury-pale font-medium mt-0.5"; }
                    } else {
                        btn.className = "deposit-btn p-3 rounded-2xl border-2 border-stone-200 bg-stone-50 text-stone-700 text-center transition flex flex-col items-center justify-center hover:border-stone-400";
                        const sub = btn.querySelector('span:last-child');
                        if (sub) { sub.className = "text-[10px] text-stone-500 font-medium mt-0.5"; }
                    }
                }
            });

            const percentLabel = document.getElementById('deposit-percent-label');
            if (percentLabel) percentLabel.textContent = `${percent}%`;

            updateCheckoutPrices();
        }

        function updateCheckoutPrices() {
            if (!currentBookingStay) return;
            const totalUSD = currentBookingStay.basePriceUSD * currentBookingNights;
            const advanceUSD = Math.round(totalUSD * (currentDepositPercent / 100));
            const balanceUSD = totalUSD - advanceUSD;

            document.getElementById('summary-total').textContent = formatPrice(totalUSD);
            document.getElementById('summary-due-now').textContent = formatPrice(advanceUSD);
            document.getElementById('summary-balance').textContent = currentDepositPercent === 100 ? 'Paid in Full (Zero Balance on Arrival)' : formatPrice(balanceUSD);

            const btnLabel = document.getElementById('btn-pay-label');
            if (btnLabel) {
                btnLabel.textContent = currentDepositPercent === 100 
                    ? `Pay Full Amount (${formatPrice(advanceUSD)}) & Confirm Stay →`
                    : `Pay ${currentDepositPercent}% Advance (${formatPrice(advanceUSD)}) & Confirm Stay →`;
            }
        }

        function selectPayTab(tab) {
            ['card', 'bank', 'whatsapp'].forEach(k => {
                const btn = document.getElementById(`pay-tab-${k}`);
                const panel = document.getElementById(`pay-panel-${k}`);
                if (k === tab) {
                    if (btn) btn.className = "pay-tab p-2.5 rounded-xl border border-stone-900 bg-stone-900 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition";
                    if (panel) panel.classList.remove('hidden');
                } else {
                    if (btn) btn.className = "pay-tab p-2.5 rounded-xl border border-stone-200 bg-stone-50 text-stone-700 text-xs font-semibold flex items-center justify-center gap-1.5 transition hover:border-stone-400";
                    if (panel) panel.classList.add('hidden');
                }
            });
        }

        function openBookingDirectly(roomTitle) {
            updateBookingBarDateDisplay();
            const guests = document.getElementById('book-guests')?.value || '2 Adults';
            
            let selectedStay = staysData.find(s => s.title === roomTitle) || staysData[0];
            currentBookingStay = selectedStay;
            
            document.getElementById('summary-room').textContent = selectedStay.title;
            document.getElementById('summary-dates').textContent = `${formatDisplayDate(calCheckin)} — ${formatDisplayDate(calCheckout)}`;
            document.getElementById('summary-nights').textContent = `${currentBookingNights} Night${currentBookingNights > 1 ? 's' : ''}`;
            document.getElementById('summary-guests').textContent = guests;
            
            setDepositPercent(30);
            selectPayTab('card');
            
            const drawer = document.getElementById('booking-drawer');
            drawer.classList.remove('hidden');
            drawer.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function handleBookingSubmit(e) {
            e.preventDefault();
            const roomTitle = document.getElementById('book-room-select').value;
            const guests = document.getElementById('book-guests').value;

            let selectedStay = staysData.find(s => s.title === roomTitle);
            if (!selectedStay) selectedStay = staysData[0];
            currentBookingStay = selectedStay;

            document.getElementById('summary-room').textContent = selectedStay.title;
            document.getElementById('summary-dates').textContent = `${formatDisplayDate(calCheckin)} — ${formatDisplayDate(calCheckout)}`;
            document.getElementById('summary-nights').textContent = `${currentBookingNights} Night${currentBookingNights > 1 ? 's' : ''}`;
            document.getElementById('summary-guests').textContent = guests;

            setDepositPercent(30);
            selectPayTab('card');

            const drawer = document.getElementById('booking-drawer');
            drawer.classList.remove('hidden');
            drawer.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeBookingDrawer() {
            const drawer = document.getElementById('booking-drawer');
            drawer.classList.add('hidden');
            drawer.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function submitReservationPayment(e) {
            e.preventDefault();
            const guestName = document.getElementById('guest-name').value.trim() || 'Distinguished Guest';
            const guestPhone = document.getElementById('guest-phone').value.trim();
            const refCode = 'LIORA-HK-' + Math.floor(100000 + Math.random() * 900000);

            const totalUSD = currentBookingStay.basePriceUSD * currentBookingNights;
            const advanceUSD = Math.round(totalUSD * (currentDepositPercent / 100));
            const balanceUSD = totalUSD - advanceUSD;

            document.getElementById('receipt-code').textContent = refCode;
            document.getElementById('receipt-guest').textContent = guestName;
            document.getElementById('receipt-room').textContent = currentBookingStay.title;
            document.getElementById('receipt-dates').textContent = document.getElementById('summary-dates').textContent + ` (${currentBookingNights} Nights)`;
            document.getElementById('receipt-guests').textContent = document.getElementById('summary-guests').textContent;
            document.getElementById('receipt-total').textContent = formatPrice(totalUSD);
            document.getElementById('receipt-paid').textContent = `${formatPrice(advanceUSD)} (${currentDepositPercent}% Advance)`;
            document.getElementById('receipt-balance').textContent = currentDepositPercent === 100 ? 'Paid in Full (Zero Due)' : formatPrice(balanceUSD);

            closeBookingDrawer();

            const receiptModal = document.getElementById('receipt-modal');
            receiptModal.classList.remove('hidden');
            receiptModal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            showToast(`Advance deposit confirmed! Ref: ${refCode}`, '🎉');
        }

        function closeReceiptModal() {
            const receiptModal = document.getElementById('receipt-modal');
            receiptModal.classList.add('hidden');
            receiptModal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function contactConciergeViaWhatsApp() {
            const room = currentBookingStay ? currentBookingStay.title : (document.getElementById('summary-room')?.textContent || 'Luxury Suite');
            const dates = document.getElementById('summary-dates')?.textContent || 'Upcoming Stay';
            const guests = document.getElementById('summary-guests')?.textContent || '2 Guests';
            const msg = encodeURIComponent(`Hello Liora Resort Concierge, I would like to inquire about reserving ${room} from ${dates} for ${guests} with a 30% advance deposit.`);
            window.open(`https://wa.me/94777888999?text=${msg}`, '_blank');
        }

        updateBookingBarDateDisplay();
        renderStays('all');
        updatePackagesCurrencyDisplay();

        // 2. Interactive Facilities Row Selection
        function selectAmenity(idx) {
            const titles = ['Luxury Spa & Wellness', 'Infinity Saltwater Pool & Ocean Views', 'Coastal Cliffside Dining Experience', 'Private Catamaran & Coral Reef Expeditions'];
            showToast(`Viewing details for ${titles[idx]}`, '🌿');
        }

        // 3. Mobile Navigation Drawer Toggle
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
        document.getElementById('menu-btn').addEventListener('click', toggleMobileMenu);

        // Sticky Navbar Effect on Scroll
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            if (window.scrollY > 80) {
                header.classList.add('bg-[#050A30]/95', 'backdrop-blur-xl', 'shadow-xl', 'border-b', 'border-white/10');
            } else {
                header.classList.remove('bg-[#050A30]/95', 'backdrop-blur-xl', 'shadow-xl');
            }
        });

        // 4. Editorial Scattered Gallery Lightbox
        const galleryItems = [
            { src: 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=1200&q=85', caption: 'Liora Heritage Ocean Suite' },
            { src: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=85', caption: 'Private Villa Living Salon' },
            { src: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=85', caption: 'Mineral Saltwater Lagoon Pool' },
            { src: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=85', caption: 'Morning Wellness & Sanctuary Serenity' },
            { src: 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=85', caption: 'Teak & Marble Architectural Finishes' },
            { src: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=85', caption: 'Grand Sanctuary Atrium' },
            { src: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=85', caption: 'Artisanal Crafted Lounge' }
        ];

        let currentLightboxIndex = 0;

        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('bg-luxury-navy', 'text-luxury-pale', 'font-bold', 'shadow-sm');
                    b.classList.add('bg-white', 'text-stone-700');
                });
                button.classList.remove('bg-white', 'text-stone-700');
                button.classList.add('bg-luxury-navy', 'text-luxury-pale', 'font-bold', 'shadow-sm');

                const filter = button.getAttribute('data-filter');
                document.querySelectorAll('.gallery-item').forEach(item => {
                    item.classList.toggle('hidden', filter !== 'all' && item.getAttribute('data-category') !== filter);
                });
            });
        });

        function openLightbox(el) {
            const img = el.querySelector('img');
            const foundIdx = galleryItems.findIndex(i => i.src.includes(img.src.split('?')[0]) || img.src.includes(i.src.split('?')[0]));
            currentLightboxIndex = foundIdx >= 0 ? foundIdx : 0;
            updateLightboxView();
            const lb = document.getElementById('lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function updateLightboxView() {
            const item = galleryItems[currentLightboxIndex];
            document.getElementById('lightbox-img').src = item.src;
            document.getElementById('lightbox-caption').textContent = item.caption;
            document.getElementById('lightbox-counter').textContent = `${currentLightboxIndex + 1} / ${galleryItems.length}`;
        }

        function prevLightbox(e) {
            if (e) e.stopPropagation();
            currentLightboxIndex = (currentLightboxIndex - 1 + galleryItems.length) % galleryItems.length;
            updateLightboxView();
        }

        function nextLightbox(e) {
            if (e) e.stopPropagation();
            currentLightboxIndex = (currentLightboxIndex + 1) % galleryItems.length;
            updateLightboxView();
        }

        function closeLightbox() {
            const lb = document.getElementById('lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
            document.body.style.overflow = '';
        }

        window.addEventListener('keydown', (e) => {
            const lb = document.getElementById('lightbox');
            if (lb && !lb.classList.contains('hidden')) {
                if (e.key === 'ArrowLeft') prevLightbox();
                if (e.key === 'ArrowRight') nextLightbox();
                if (e.key === 'Escape') closeLightbox();
            }
        });

        // 5. Video Modal Handling
        function openVideoModal() {
            const modal = document.getElementById('video-modal');
            const iframe = document.getElementById('video-iframe');
            iframe.src = "https://www.youtube-nocookie.com/embed/5qap5aO4i9A?autoplay=1&mute=0&rel=0";
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeVideoModal() {
            const modal = document.getElementById('video-modal');
            const iframe = document.getElementById('video-iframe');
            iframe.src = "";
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // 6. Minimalist Guest Testimonials Slider (Matching user reference)
        const defaultTestimonials = [
            {
                quote: "They have mastered the sublime art of anticipation. Somehow, they knew exactly what I needed before I did.",
                author: "Sophia L., Madrid",
                avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80"
            },
            {
                quote: "The architectural calm of Liora is unmatched. Waking up to ocean mist from our private infinity pool felt like a dream.",
                author: "Sarah Jenkins, Melbourne",
                avatar: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80"
            },
            {
                quote: "Booked the Ocean Suite for our 10th anniversary. Impeccable service, delicious coastal tasting menu, and the sunset view was sublime.",
                author: "Kasun & Chamari Perera, Colombo",
                avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80"
            },
            {
                quote: "From the private catamaran expedition to the bespoke candlelit dinner on the reef edge, LIORA redefined luxury hospitality for us.",
                author: "David & Clara K., London",
                avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80"
            },
            {
                quote: "A true sanctuary on the southern coast. Handcrafted teak finishes, soothing ocean waves, and genuine heartfelt attention to every detail.",
                author: "Elena Rossi, Milan",
                avatar: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80"
            }
        ];

        let currentTestimonialIndex = 0;
        let testimonialTimer = null;
        const storedReviewsKey = 'liora_royal_reviews_v3';

        function getActiveTestimonials() {
            try {
                const stored = JSON.parse(localStorage.getItem(storedReviewsKey) || '[]');
                return [...stored, ...defaultTestimonials];
            } catch(e) {
                return defaultTestimonials;
            }
        }

        function renderTestimonial(index, animate = true) {
            const list = getActiveTestimonials();
            if (index < 0) index = list.length - 1;
            if (index >= list.length) index = 0;
            currentTestimonialIndex = index;

            const t = list[index];
            const wrapper = document.getElementById('testimonial-content-wrapper');
            const quoteEl = document.getElementById('testimonial-quote');
            const authorEl = document.getElementById('testimonial-author');
            const avatarEl = document.getElementById('testimonial-avatar');
            const dotsContainer = document.getElementById('testimonial-dots');

            if (!quoteEl || !authorEl || !avatarEl) return;

            if (animate && wrapper) {
                wrapper.classList.remove('opacity-100', 'translate-y-0');
                wrapper.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => {
                    quoteEl.textContent = `"${t.quote.replace(/^[\"“”]|[\"“”]$/g, '').trim()}"`;
                    authorEl.textContent = t.author;
                    avatarEl.src = t.avatar || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80';
                    wrapper.classList.remove('opacity-0', 'translate-y-2');
                    wrapper.classList.add('opacity-100', 'translate-y-0');
                }, 180);
            } else {
                quoteEl.textContent = `"${t.quote.replace(/^[\"“”]|[\"“”]$/g, '').trim()}"`;
                authorEl.textContent = t.author;
                avatarEl.src = t.avatar || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80';
            }

            // Render Dots
            if (dotsContainer) {
                dotsContainer.innerHTML = '';
                list.forEach((_, i) => {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', `Go to review ${i + 1}`);
                    dot.className = i === currentTestimonialIndex 
                        ? 'w-2 h-2 rounded-full bg-stone-900 transition-all scale-110 cursor-pointer' 
                        : 'w-2 h-2 rounded-full bg-stone-300 hover:bg-stone-500 transition-all cursor-pointer';
                    dot.onclick = () => {
                        resetTestimonialTimer();
                        renderTestimonial(i);
                    };
                    dotsContainer.appendChild(dot);
                });
            }
        }

        function nextTestimonial() {
            resetTestimonialTimer();
            renderTestimonial(currentTestimonialIndex + 1);
        }

        function prevTestimonial() {
            resetTestimonialTimer();
            renderTestimonial(currentTestimonialIndex - 1);
        }

        function startTestimonialTimer() {
            stopTestimonialTimer();
            testimonialTimer = setInterval(() => {
                const list = getActiveTestimonials();
                renderTestimonial((currentTestimonialIndex + 1) % list.length);
            }, 7500);
        }

        function stopTestimonialTimer() {
            if (testimonialTimer) {
                clearInterval(testimonialTimer);
                testimonialTimer = null;
            }
        }

        function resetTestimonialTimer() {
            startTestimonialTimer();
        }

        function openReviewModal() {
            const m = document.getElementById('review-modal');
            if (m) {
                m.classList.remove('hidden');
                m.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeReviewModal() {
            const m = document.getElementById('review-modal');
            if (m) {
                m.classList.add('hidden');
                m.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }

        document.getElementById('review-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const author = document.getElementById('reviewer-name').value.trim();
            const quote = document.getElementById('reviewer-comment').value.trim();
            if (!author || !quote) return;

            const newReview = {
                author,
                quote,
                avatar: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=200&q=80'
            };

            try {
                const stored = JSON.parse(localStorage.getItem(storedReviewsKey) || '[]');
                stored.unshift(newReview);
                localStorage.setItem(storedReviewsKey, JSON.stringify(stored.slice(0, 10)));
            } catch(e) {}

            closeReviewModal();
            this.reset();
            renderTestimonial(0);
            resetTestimonialTimer();
            showToast('Thank you! Your words have been added to our guest journal.', '✨');
        });

        // Initialize Testimonial Slider
        renderTestimonial(0, false);
        startTestimonialTimer();

        // 6.5 Interactive Simulated Blueprint & Google Map Toggle
        let isLiveMap = false;
        function toggleMapView() {
            const stylized = document.getElementById('stylized-map-view');
            const live = document.getElementById('live-google-map');
            const btn = document.getElementById('toggle-map-mode');
            if (!stylized || !live || !btn) return;

            isLiveMap = !isLiveMap;
            stylized.classList.toggle('hidden', isLiveMap);
            live.classList.toggle('hidden', !isLiveMap);
            btn.innerHTML = isLiveMap ? '<span>✦ Switch to Simulated Blueprint Map</span>' : '<span>🗺️ Switch to Live Google Map</span>';
            showToast(isLiveMap ? 'Switched to Live Google Satellite Map' : 'Switched to Architectural Coastal Blueprint', '🗺️');
        }

        // 7. Newsletter Handling
        function handleNewsletter(e) {
            e.preventDefault();
            showToast('Welcome to The Sanctuary Gazette. Invitation sent.', '💌');
            e.target.reset();
        }

        // 8. Toast Notification Engine
        let toastTimeout;
        function showToast(message, icon = '✨') {
            const toast = document.getElementById('toast-notification');
            const msgEl = document.getElementById('toast-message');
            const iconEl = document.getElementById('toast-icon');

            msgEl.textContent = message;
            iconEl.textContent = icon;

            toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
            toast.classList.add('opacity-100', 'translate-y-0');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                toast.classList.remove('opacity-100', 'translate-y-0');
            }, 3800);
        }

        // 9. Wedding Halls Specifications & Non-Payment Enquiry
        const weddingHallsData = {
            coral: {
                title: "The Grand Coral Ballroom",
                badge: "INDOOR PILLARLESS BALLROOM",
                sub: "300 – 500 Guests • 650 m² • Pillarless Architecture",
                img: "https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=85",
                banquet: "300 – 500 Guests",
                cocktail: "650 Guests",
                area: "650 m² (7,000 sq.ft)",
                ceiling: "6.0 Meters",
                desc: "The Grand Coral Ballroom is our centerpiece banquet hall in Hikkaduwa. Designed with soaring acoustic ceilings, imported crystal chandeliers, and a completely pillarless configuration ensuring an unobstructed view for all guests. Includes a private VIP bridal dressing salon, state-of-the-art intelligent lighting, and an expansive pre-function foyer with an ocean-view terrace.",
                features: [
                    "✓ Fully air-conditioned with HEPA filtration",
                    "✓ Built-in 4K resolution presentation LED wall",
                    "✓ Concert-grade JBL distributed audio system",
                    "✓ Dedicated bridal dressing suite with en-suite bath",
                    "✓ Pre-function cocktail foyer with private bar",
                    "✓ Valet parking coordination for 150+ cars",
                    "✓ Full heavy-duty backup generator power",
                    "✓ Dedicated event director and banquet team"
                ]
            },
            ocean: {
                title: "The Ocean Crest Lawn & Coastal Pavilion",
                badge: "BEACHFRONT LAWN & GLASS PAVILION",
                sub: "150 – 350 Guests • 1,200 m² Ocean Grounds",
                img: "https://images.unsplash.com/photo-1544077960-604201fe74bc?auto=format&fit=crop&w=1200&q=85",
                banquet: "150 – 300 Guests",
                cocktail: "350 Guests",
                area: "1,200 m² Ocean Grounds",
                ceiling: "Open-Air / Canopy",
                desc: "An idyllic setting for sunset vows and starlit banquets along the Narigama shoreline. The Ocean Crest Lawn provides panoramic views of the Indian Ocean, framed by tall tropical coconut palms. Paired with a sheltered glass-roofed pavilion, couples enjoy the open sea breeze with peace of mind against sudden coastal weather.",
                features: [
                    "✓ Panoramic Indian Ocean sunset view ceremony aisle",
                    "✓ Covered glass pavilion backup facility",
                    "✓ Festoon and fairy-light ambient evening canopy",
                    "✓ Dedicated live seafood BBQ & tropical bar stations",
                    "✓ Direct beach access for sunset couple photography",
                    "✓ Private catamaran yacht photo session included",
                    "✓ Dedicated outdoor acoustic sound reinforcement",
                    "✓ Personalized beach bonfire after-party setup"
                ]
            },
            teak: {
                title: "The Heritage Teak Sanctuary",
                badge: "AUTHENTIC TEAK HERITAGE HALL",
                sub: "60 – 150 Guests • 280 m² Teak Architecture",
                img: "https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1200&q=85",
                banquet: "60 – 120 Guests",
                cocktail: "150 Guests",
                area: "280 m² (3,000 sq.ft)",
                ceiling: "4.5 Meters (Teak Rafters)",
                desc: "Handcrafted using mature southern Sri Lankan teak timber and terracotta roof tiles, this venue celebrates rich cultural heritage and timeless intimacy. Ideally proportioned for traditional Poruwa ceremonies, engagement soirees, and boutique celebratory feasts overlooking quiet water gardens.",
                features: [
                    "✓ Authentic handcarved teak Poruwa setup included",
                    "✓ Traditional brass oil lamp and ceremonial decor",
                    "✓ Natural cross-ventilation plus climate control",
                    "✓ Magul Bera & Jayamangala Gatha cultural coordination",
                    "✓ Open verandahs connecting to tropical water garden",
                    "✓ Intimate acoustics suited for live classical & acoustic sets",
                    "✓ Specialized authentic Sri Lankan festive sweet table",
                    "✓ Private butler service for the couple's parents"
                ]
            }
        };

        function openWeddingHallModal(hallKey) {
            const data = weddingHallsData[hallKey];
            if (!data) return;

            document.getElementById('wh-modal-img').src = data.img;
            document.getElementById('wh-modal-badge').textContent = data.badge;
            document.getElementById('wh-modal-title').textContent = data.title;
            document.getElementById('wh-modal-sub').textContent = data.sub;
            document.getElementById('wh-modal-cap-banquet').textContent = data.banquet;
            document.getElementById('wh-modal-cap-cocktail').textContent = data.cocktail;
            document.getElementById('wh-modal-area').textContent = data.area;
            document.getElementById('wh-modal-ceiling').textContent = data.ceiling;
            document.getElementById('wh-modal-desc').textContent = data.desc;

            const featContainer = document.getElementById('wh-modal-features');
            featContainer.innerHTML = data.features.map(f => `<div class="flex items-center gap-1.5"><span class="text-[#785D32] font-bold">✦</span> ${f.replace('✓ ', '')}</div>`).join('');

            document.getElementById('wh-modal-enquire-btn').onclick = () => {
                closeWeddingHallModal();
                openWeddingEnquiryModal(data.title);
            };

            const modal = document.getElementById('wedding-hall-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeWeddingHallModal() {
            const modal = document.getElementById('wedding-hall-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function openWeddingEnquiryModal(hallTitle = 'General Wedding Enquiry') {
            const selectEl = document.getElementById('we-hall');
            if (selectEl) {
                for (let i = 0; i < selectEl.options.length; i++) {
                    if (selectEl.options[i].text.includes(hallTitle) || selectEl.options[i].value.includes(hallTitle)) {
                        selectEl.selectedIndex = i;
                        break;
                    }
                }
            }
            const modal = document.getElementById('wedding-enquiry-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeWeddingEnquiryModal() {
            const modal = document.getElementById('wedding-enquiry-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function handleWeddingEnquiry(e) {
            e.preventDefault();
            const name = document.getElementById('we-name').value;
            const phone = document.getElementById('we-phone').value;
            const hall = document.getElementById('we-hall').value;
            
            closeWeddingEnquiryModal();
            showToast(`Thank you, ${name}! Wedding enquiry received for ${hall}. Our event specialist will reach out shortly.`, '💍');
            e.target.reset();
        }

    </script>
</body>
</html>