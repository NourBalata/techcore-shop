<x-app-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h5, .italic {
            font-family: 'Orbitron', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }

        [aria-current="true"] {
            background-color: #3b82f6 !important;
            width: 3.5rem !important;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.8);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#020617] via-[#0f172a] to-[#020617] min-h-screen text-white overflow-x-hidden">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20">
        
        <!-- Hero Carousel -->
        <div id="default-carousel" class="relative w-full overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl mb-12 animate__animated animate__fadeIn" data-carousel="slide">
            <div class="relative h-[450px] md:h-[600px] overflow-hidden">
                
                <!-- Slide 1 -->
                <div class="hidden duration-1000 ease-in-out" data-carousel-item>
                    <img src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?q=80&w=1600&auto=format&fit=crop" class="absolute block w-full h-full object-cover brightness-[0.35]" alt="Laptops">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#020617] via-transparent to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 z-20">
                        <span class="px-4 py-2 bg-blue-500/20 text-blue-400 rounded-full text-sm font-black mb-6 border border-blue-500/30 animate__animated animate__fadeInDown">NEW 2026 ARRIVAL</span>
                        <h2 class="text-5xl md:text-7xl font-black text-white mb-6 animate__animated animate__fadeInDown italic tracking-tight">The Future of <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Technology</span></h2>
                        <p class="text-gray-300 max-w-2xl mb-10 text-lg md:text-xl leading-relaxed">Discover the power of performance with the latest laptops and cutting-edge tech at unbeatable prices</p>
                        <div class="flex gap-4 animate__animated animate__fadeInUp">
                            <a href="#products" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black rounded-2xl transition-all shadow-lg shadow-blue-500/30 hover:scale-105 flex items-center gap-2">
                                <i class="fas fa-rocket"></i>
                                Shop Now
                            </a>
                            <a href="{{ route('products') }}" wire:navigate class="px-8 py-4 bg-white/5 backdrop-blur-md text-white font-bold rounded-2xl border border-white/10 hover:bg-white/10 transition-all">Explore Deals</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="hidden duration-1000 ease-in-out" data-carousel-item>
                    <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=1600&auto=format&fit=crop" class="absolute block w-full h-full object-cover brightness-[0.35]" alt="Gaming">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#020617] via-transparent to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 z-20">
                        <h2 class="text-5xl md:text-7xl font-black text-white mb-6 italic tracking-tight">Ultimate <span class="bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">Gaming</span> Power</h2>
                        <p class="text-gray-300 max-w-2xl mb-10 text-lg">Professional builds designed to give you the edge in every battle you fight</p>
                        <a href="{{ route('products') }}" wire:navigate class="px-10 py-4 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 text-white font-black rounded-2xl hover:scale-105 transition-all shadow-lg shadow-cyan-500/30">Build Your Setup</a>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="hidden duration-1000 ease-in-out" data-carousel-item>
                    <img src="https://images.unsplash.com/photo-1588508065123-287b28e013da?q=80&w=1600&auto=format&fit=crop" class="absolute block w-full h-full object-cover brightness-[0.35]" alt="Workspace">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#020617] via-transparent to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 z-20">
                        <h2 class="text-5xl md:text-7xl font-black text-white mb-6 italic tracking-tight">Elevate Your <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Workspace</span></h2>
                        <p class="text-gray-300 max-w-2xl mb-10 text-lg">Premium peripherals and accessories for the modern professional</p>
                        <a href="{{ route('products') }}" wire:navigate class="px-10 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white font-black rounded-2xl hover:scale-105 transition-all shadow-lg shadow-purple-500/30">Shop Accessories</a>
                    </div>
                </div>
            </div>

            <!-- Carousel Indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-10 left-1/2 space-x-3">
                <button type="button" class="w-8 h-1.5 rounded-full transition-all bg-white/30" aria-current="true" data-carousel-slide-to="0"></button>
                <button type="button" class="w-8 h-1.5 rounded-full transition-all bg-white/30" data-carousel-slide-to="1"></button>
                <button type="button" class="w-8 h-1.5 rounded-full transition-all bg-white/30" data-carousel-slide-to="2"></button>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <div class="p-6 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl border border-white/10 hover:border-blue-500/30 transition-all group backdrop-blur-sm shadow-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500/30 to-blue-600/10 rounded-2xl flex items-center justify-center text-blue-400 text-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-blue-500/20 mb-4">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h4 class="font-black uppercase tracking-wide text-base text-white mb-2">Fast Shipping</h4>
                <p class="text-sm text-gray-400">Delivered in 24 hours</p>
            </div>

            <div class="p-6 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl border border-white/10 hover:border-green-500/30 transition-all group backdrop-blur-sm shadow-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500/30 to-green-600/10 rounded-2xl flex items-center justify-center text-green-400 text-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-green-500/20 mb-4">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4 class="font-black uppercase tracking-wide text-base text-white mb-2">2-Year Warranty</h4>
                <p class="text-sm text-gray-400">Full replacement guarantee</p>
            </div>

            <div class="p-6 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl border border-white/10 hover:border-purple-500/30 transition-all group backdrop-blur-sm shadow-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500/30 to-purple-600/10 rounded-2xl flex items-center justify-center text-purple-400 text-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-purple-500/20 mb-4">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="font-black uppercase tracking-wide text-base text-white mb-2">24/7 Support</h4>
                <p class="text-sm text-gray-400">Expert help anytime</p>
            </div>

            <div class="p-6 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl border border-white/10 hover:border-amber-500/30 transition-all group backdrop-blur-sm shadow-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-amber-500/30 to-amber-600/10 rounded-2xl flex items-center justify-center text-amber-400 text-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-amber-500/20 mb-4">
                    <i class="fas fa-lock"></i>
                </div>
                <h4 class="font-black uppercase tracking-wide text-base text-white mb-2">Secure Checkout</h4>
                <p class="text-sm text-gray-400">Encrypted payments</p>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="mb-16">
            <div class="mb-10">
                <h3 class="text-3xl lg:text-4xl font-black italic uppercase tracking-tight mb-3">
                    Browse by <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Category</span>
                </h3>
                <div class="h-2 w-24 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full shadow-lg shadow-blue-500/50"></div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('products') }}" wire:navigate class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-blue-500/50 transition-all duration-500 shadow-2xl hover:shadow-blue-500/20">
                    <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="Laptops">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="w-8 h-1 bg-blue-500 rounded-full mb-2"></div>
                        <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-white transform group-hover:translate-y-[-4px] transition-transform duration-300">Laptops</h5>
                        <p class="text-xs text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Premium performance</p>
                    </div>
                </a>

                <a href="{{ route('products') }}" wire:navigate class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-purple-500/50 transition-all duration-500 shadow-2xl hover:shadow-purple-500/20">
                    <img src="https://images.unsplash.com/photo-1547082299-de196ea013d6?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="PC Parts">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="w-8 h-1 bg-purple-500 rounded-full mb-2"></div>
                        <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-white transform group-hover:translate-y-[-4px] transition-transform duration-300">PC Parts</h5>
                        <p class="text-xs text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Build your dream</p>
                    </div>
                </a>

                <a href="{{ route('products') }}" wire:navigate class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border-2 border-cyan-500/40 hover:border-cyan-400/70 transition-all duration-500 shadow-2xl shadow-cyan-500/30 hover:shadow-cyan-500/50">
                    <img src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="Monitors">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 bg-cyan-500/20 border border-cyan-400/40 rounded-full text-xs font-black text-cyan-400 backdrop-blur-sm">TRENDING</span>
                    </div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="w-8 h-1 bg-cyan-400 rounded-full mb-2"></div>
                        <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-cyan-400 transform group-hover:translate-y-[-4px] transition-transform duration-300">Monitors</h5>
                        <p class="text-xs text-cyan-300/80 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Crystal clear vision</p>
                    </div>
                </a>

                <a href="{{ route('products') }}" wire:navigate class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-pink-500/50 transition-all duration-500 shadow-2xl hover:shadow-pink-500/20">
                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="Accessories">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="w-8 h-1 bg-pink-500 rounded-full mb-2"></div>
                        <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-white transform group-hover:translate-y-[-4px] transition-transform duration-300">Accessories</h5>
                        <p class="text-xs text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Complete your setup</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center animate__animated animate__fadeInUp">
            <a href="{{ route('products') }}" wire:navigate class="group relative inline-flex items-center justify-center gap-6 px-12 py-6 bg-gradient-to-r from-blue-900/50 via-blue-800/30 to-blue-900/50 border-2 border-blue-500/40 rounded-[2.5rem] backdrop-blur-xl hover:border-blue-400/60 transition-all duration-500 hover:scale-[1.02] shadow-2xl shadow-blue-900/30 hover:shadow-blue-500/40 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-blue-400/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                
                <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-500 text-white rounded-2xl flex items-center justify-center group-hover:-translate-x-2 transition-all duration-300 shadow-lg shadow-blue-600/50 relative z-10">
                    <i class="fas fa-arrow-right text-xl group-hover:scale-110 transition-transform"></i>
                </div>

                <div class="text-left relative z-10">
                    <p class="text-xs text-blue-400 font-black uppercase tracking-[0.2em] mb-1.5 flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                        Explore the Full Store
                    </p>
                    <h4 class="text-2xl lg:text-3xl font-black text-white italic tracking-tight">View All Products</h4>
                </div>

                <span class="flex h-5 w-5 relative z-10">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-5 w-5 bg-blue-500 shadow-[0_0_15px_#3b82f6]"></span>
                </span>
            </a>
            
            <p class="mt-8 text-gray-500 text-xs font-bold uppercase tracking-[0.15em] flex items-center justify-center gap-3">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
                Welcome, {{ auth()->user()->name }} | All Systems Operational
            </p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
</x-app-layout>