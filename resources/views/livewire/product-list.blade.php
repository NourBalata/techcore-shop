<div>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap');
        
        
        body {
            font-family: 'Inter', sans-serif;
        }

        h2, h3, h5, .italic {
            font-family: 'Orbitron', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
    </style>

    <div class="py-12 bg-gradient-to-br from-[#020617] via-[#0f172a] to-[#020617] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="mb-12 animate__animated animate__fadeIn">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <i class="fas fa-laptop text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-3xl md:text-4xl font-black italic text-white tracking-tight">Browse Our <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Products</span></h2>
                    <p class="text-gray-400 text-sm mt-1">Discover premium tech at unbeatable prices</p>
                </div>
            </div>
            <div class="h-2 w-32 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-full shadow-lg shadow-blue-500/50"></div>
        </div>

        <!-- Success Message -->
        @if (session()->has('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                 class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-2xl shadow-lg shadow-green-500/10 flex justify-between items-center backdrop-blur-sm animate__animated animate__fadeInDown">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-500/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check text-green-400 text-lg"></i>
                    </div>
                    <span class="text-green-400 font-bold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-green-400 hover:text-green-300 text-2xl font-bold">&times;</button>
            </div>
        @endif

        <!-- Products Grid -->
        @if($products->isEmpty())
            <div class="bg-gradient-to-br from-white/10 to-white/5 p-16 rounded-3xl shadow-2xl text-center border border-white/10 backdrop-blur-sm">
                <div class="w-20 h-20 bg-gray-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-box-open text-gray-400 text-4xl"></i>
                </div>
                <p class="text-gray-400 text-xl font-bold">No products available at the moment</p>
                <p class="text-gray-500 text-sm mt-2">Check back soon for new arrivals!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <div class="group bg-gradient-to-br from-white/10 to-white/5 overflow-hidden shadow-2xl rounded-3xl border border-white/10 hover:border-blue-500/30 transition-all duration-500 transform hover:-translate-y-2 flex flex-col h-full backdrop-blur-sm hover:shadow-blue-500/20">
                        
                        <!-- Product Image -->
                        <div class="relative w-full aspect-video bg-gradient-to-br from-slate-900 to-slate-800 overflow-hidden">
                            @if($product->image)
                                <img src="{{ $product->image }}" 
                                     alt="{{ $product->name }}" 
                                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 brightness-90 group-hover:brightness-100">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-blue-900/20 to-purple-900/20">
                                    <i class="fas fa-box text-6xl text-white/20"></i>
                                </div>
                            @endif
                            
                            <!-- Overlay Badge -->
                            @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                                <div class="absolute top-4 right-4 px-3 py-1 bg-red-500/90 backdrop-blur-sm border border-red-400/50 rounded-full text-xs font-black text-white shadow-lg shadow-red-500/30 animate-pulse">
                                    <i class="fas fa-fire mr-1"></i> LOW STOCK
                                </div>
                            @elseif($product->stock_quantity == 0)
                                <div class="absolute top-4 right-4 px-3 py-1 bg-gray-500/90 backdrop-blur-sm border border-gray-400/50 rounded-full text-xs font-black text-white shadow-lg">
                                    <i class="fas fa-times-circle mr-1"></i> OUT OF STOCK
                                </div>
                            @endif
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="text-xl font-black text-white line-clamp-1 mb-2 italic">{{ $product->name }}</h3>
                            
                            <p class="text-gray-400 text-sm mt-2 h-12 line-clamp-2 leading-relaxed">
                                {{ $product->description }}
                            </p>
                            
                            <div class="mt-auto pt-6">
                                <div class="flex justify-between items-end mb-6">
                                    <div>
                                        <p class="text-4xl font-black bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">${{ number_format($product->price, 2) }}</p>
                                        <div class="flex items-center gap-2 mt-2">
                                            <span class="text-xs text-gray-500 uppercase tracking-wider font-bold">Stock:</span>
                                            <span class="px-2 py-1 rounded-lg text-xs font-black {{ $product->stock_quantity < 5 ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-green-500/20 text-green-400 border border-green-500/30' }}">
                                                {{ $product->stock_quantity }} units
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Add to Cart Button -->
                                <button  
                                    wire:click="addToCart({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="addToCart({{ $product->id }})"
                                    class="w-full flex items-center justify-center gap-3 py-4 px-4 rounded-2xl transition-all shadow-lg font-black text-white relative overflow-hidden group/btn
                                    {{ $product->stock_quantity > 0 ? 'bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-[1.02]' : 'bg-gray-600 cursor-not-allowed opacity-50' }}"
                                    @if($product->stock_quantity < 1) disabled @endif
                                >
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    
                                    <div wire:loading wire:target="addToCart({{ $product->id }})" class="flex items-center gap-2">
                                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Adding to Cart...</span>
                                    </div>

                                    <span wire:loading.remove wire:target="addToCart({{ $product->id }})" class="flex items-center gap-2 relative z-10">
                                        @if($product->stock_quantity > 0)
                                            <i class="fas fa-shopping-cart"></i>
                                            <span>Add to Cart</span>
                                        @else
                                            <i class="fas fa-times-circle"></i>
                                            <span>Out of Stock</span>
                                        @endif
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
</div>