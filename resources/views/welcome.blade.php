<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCore - Premium Gaming & Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h5, .italic {
            font-family: 'Orbitron', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#020617] via-[#0f172a] to-[#020617] min-h-screen text-white overflow-x-hidden">

    <!-- Navigation -->
    <nav class="bg-[#020617]/80 backdrop-blur-xl border-b border-white/10 shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-black italic text-white tracking-tight">TechCore</span>
                </a>

                <!-- Auth Links -->
                <div class="flex items-center gap-4">
                    <a href="/login" class="text-gray-300 hover:text-white font-bold transition-colors flex items-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                    <a href="/register" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black rounded-xl transition-all shadow-lg shadow-blue-500/30 hover:scale-105">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative overflow-hidden py-20">
        <!-- Background Effects -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-transparent to-purple-500/5"></div>
        <div class="absolute top-20 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full filter blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full filter blur-[120px]"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 animate__animated animate__fadeIn">
                <span class="px-4 py-2 bg-blue-500/20 text-blue-400 rounded-full text-sm font-black mb-6 border border-blue-500/30 inline-block">
                    NEW 2026 ARRIVALS
                </span>
                <h1 class="text-5xl md:text-7xl font-black italic mb-6">
                    The Future of <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Technology</span>
                </h1>
                <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-10">
                    Discover the power of performance with the latest laptops and cutting-edge tech at unbeatable prices
                </p>
                <div class="flex gap-4 justify-center">
                    <a href="/register" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black rounded-2xl shadow-lg shadow-blue-500/30 hover:scale-105 transition-all flex items-center gap-2">
                        <i class="fas fa-rocket"></i>
                        Start Shopping
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white/5 backdrop-blur-md text-white font-bold rounded-2xl border border-white/10 hover:bg-white/10 transition-all">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Grid -->
    <div id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
    </div>

    <!-- Categories Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-10">
            <h3 class="text-3xl lg:text-4xl font-black italic uppercase tracking-tight mb-3">
                Browse by <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Category</span>
            </h3>
            <div class="h-2 w-24 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full shadow-lg shadow-blue-500/50"></div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="/register" class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-blue-500/50 transition-all duration-500 shadow-2xl hover:shadow-blue-500/20">
                <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="Laptops">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute inset-0 flex flex-col justify-end p-8">
                    <div class="w-8 h-1 bg-blue-500 rounded-full mb-2"></div>
                    <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-white transform group-hover:translate-y-[-4px] transition-transform duration-300">Laptops</h5>
                    <p class="text-xs text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Premium performance</p>
                </div>
            </a>

            <a href="/register" class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-purple-500/50 transition-all duration-500 shadow-2xl hover:shadow-purple-500/20">
                <img src="https://images.unsplash.com/photo-1547082299-de196ea013d6?q=80&w=800&auto=format&fit=crop" class="absolute w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 brightness-[0.35] group-hover:brightness-[0.45]" alt="PC Parts">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                <div class="absolute inset-0 flex flex-col justify-end p-8">
                    <div class="w-8 h-1 bg-purple-500 rounded-full mb-2"></div>
                    <h5 class="text-xl lg:text-2xl font-black italic uppercase tracking-wider text-white transform group-hover:translate-y-[-4px] transition-transform duration-300">PC Parts</h5>
                    <p class="text-xs text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">Build your dream</p>
                </div>
            </a>

            <a href="/register" class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border-2 border-cyan-500/40 hover:border-cyan-400/70 transition-all duration-500 shadow-2xl shadow-cyan-500/30 hover:shadow-cyan-500/50">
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

            <a href="/register" class="group relative h-64 lg:h-72 overflow-hidden rounded-3xl cursor-pointer border border-white/5 hover:border-pink-500/50 transition-all duration-500 shadow-2xl hover:shadow-pink-500/20">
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

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <a href="/register" class="group relative inline-flex items-center justify-center gap-6 px-12 py-6 bg-gradient-to-r from-blue-900/50 via-blue-800/30 to-blue-900/50 border-2 border-blue-500/40 rounded-[2.5rem] backdrop-blur-xl hover:border-blue-400/60 transition-all duration-500 hover:scale-[1.02] shadow-2xl shadow-blue-900/30 hover:shadow-blue-500/40 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-blue-400/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            
            <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-500 text-white rounded-2xl flex items-center justify-center group-hover:-translate-x-2 transition-all duration-300 shadow-lg shadow-blue-600/50 relative z-10">
                <i class="fas fa-arrow-right text-xl group-hover:scale-110 transition-transform"></i>
            </div>

            <div class="text-left relative z-10">
                <p class="text-xs text-blue-400 font-black uppercase tracking-[0.2em] mb-1.5 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                    Join TechCore Today
                </p>
                <h4 class="text-2xl lg:text-3xl font-black text-white italic tracking-tight">Get Started Now</h4>
            </div>

            <span class="flex h-5 w-5 relative z-10">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-5 w-5 bg-blue-500 shadow-[0_0_15px_#3b82f6]"></span>
            </span>
        </a>
        
        <p class="mt-8 text-gray-500 text-xs font-bold uppercase tracking-[0.15em] flex items-center justify-center gap-3">
            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
            Premium Tech | Unbeatable Prices | Fast Delivery
        </p>
    </div>

    <!-- Footer -->
    <footer class="border-t border-white/10 bg-[#020617]/50 backdrop-blur-xl mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-bolt text-white"></i>
                    </div>
                    <span class="text-sm text-gray-400">© 2026 TechCore. All rights reserved.</span>
                </div>
                <div class="flex gap-6">
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>