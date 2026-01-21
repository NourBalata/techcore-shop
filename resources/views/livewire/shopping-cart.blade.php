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
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/30">
                        <i class="fas fa-shopping-cart text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl md:text-4xl font-black italic text-white tracking-tight">Shopping <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Cart</span></h2>
                        <p class="text-gray-400 text-sm mt-1">Review your items before checkout</p>
                    </div>
                </div>
                <div class="h-2 w-32 bg-gradient-to-r from-purple-600 to-pink-500 rounded-full shadow-lg shadow-purple-500/50"></div>
            </div>

            <!-- Success Messages -->
            @if (session()->has('message'))
                <div class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-2xl shadow-lg shadow-green-500/10 backdrop-blur-sm animate__animated animate__fadeInDown">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check text-green-400 text-lg"></i>
                        </div>
                        <span class="text-green-400 font-bold">{{ session('message') }}</span>
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-6 p-4 bg-gradient-to-r from-red-500/20 to-rose-500/20 border border-red-500/30 rounded-2xl shadow-lg shadow-red-500/10 backdrop-blur-sm animate__animated animate__fadeInDown">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-400 text-lg"></i>
                        </div>
                        <span class="text-red-400 font-bold">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if (session()->has('success'))
                <div class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-2xl shadow-lg shadow-green-500/10 backdrop-blur-sm animate__animated animate__fadeInDown">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-400 text-lg"></i>
                        </div>
                        <span class="text-green-400 font-bold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Cart Content -->
            @if($cartItems->isEmpty())
                <div class="bg-gradient-to-br from-white/10 to-white/5 p-16 rounded-3xl shadow-2xl text-center border border-white/10 backdrop-blur-sm">
                    <div class="w-24 h-24 bg-gray-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shopping-cart text-gray-400 text-5xl"></i>
                    </div>
                    <p class="text-gray-400 text-2xl font-bold mb-2">Your cart is empty</p>
                    <p class="text-gray-500 text-sm mb-8">Start adding some amazing products!</p>
                    <a href="{{ route('products') }}" wire:navigate class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black rounded-2xl transition-all shadow-lg shadow-blue-500/30 hover:scale-105">
                        <i class="fas fa-arrow-left"></i>
                        Continue Shopping
                    </a>
                </div>
            @else
                <div class="bg-gradient-to-br from-white/10 to-white/5 rounded-3xl shadow-2xl overflow-hidden border border-white/10 backdrop-blur-sm">
                    <div class="divide-y divide-white/10">
                        @foreach($cartItems as $item)
                            <div class="p-6 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 hover:bg-white/5 transition-all">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xl font-black text-white italic mb-2">{{ $item->product->name }}</h3>
                                    
                                    @if($item->product->stock_quantity <= $item->product->low_stock_threshold)
                                        <span class="inline-flex items-center gap-1 text-xs font-black text-red-400 bg-red-500/20 px-3 py-1 rounded-full border border-red-500/30 mb-2">
                                            <i class="fas fa-exclamation-circle"></i>
                                            Low Stock: Only {{ $item->product->stock_quantity }} left
                                        </span>
                                    @endif
                                    
                                    <p class="text-gray-400 mt-2 flex items-center gap-2">
                                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">${{ number_format($item->product->price, 2) }}</span>
                                        <span class="text-sm">each</span>
                                    </p>
                                </div>
                                
                                <div class="flex items-center gap-6 w-full lg:w-auto">
                                    <!-- Quantity Controls -->
                                    <div class="flex items-center gap-3 bg-white/5 rounded-2xl px-4 py-3 border border-white/10">
                                        <button 
                                            wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                            class="w-10 h-10 bg-gradient-to-br from-red-500/30 to-red-600/20 hover:from-red-500/50 hover:to-red-600/30 text-red-400 font-black rounded-xl transition-all hover:scale-110 flex items-center justify-center border border-red-500/30 shadow-lg shadow-red-500/20"
                                        >
                                            <i class="fas fa-minus text-sm"></i>
                                        </button>
                                        <span class="w-12 text-center font-black text-white text-lg">{{ $item->quantity }}</span>
                                        <button 
                                            wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                            class="w-10 h-10 bg-gradient-to-br from-green-500/30 to-green-600/20 hover:from-green-500/50 hover:to-green-600/30 text-green-400 font-black rounded-xl transition-all hover:scale-110 flex items-center justify-center border border-green-500/30 shadow-lg shadow-green-500/20"
                                        >
                                            <i class="fas fa-plus text-sm"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Item Total -->
                                    <p class="font-black text-white text-2xl w-32 text-right bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                        ${{ number_format($item->quantity * $item->product->price, 2) }}
                                    </p>
                                    
                                    <!-- Remove Button -->
                                    <button 
                                        wire:click="removeItem({{ $item->id }})"
                                        class="w-12 h-12 bg-gradient-to-br from-red-500/30 to-red-600/20 hover:from-red-500/50 hover:to-red-600/30 text-red-400 rounded-xl transition-all hover:scale-110 flex items-center justify-center border border-red-500/30 shadow-lg shadow-red-500/20"
                                        title="Remove item"
                                    >
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Cart Summary -->
                    <div class="p-8 bg-gradient-to-br from-white/5 to-transparent border-t border-white/10">
                        <div class="flex justify-between items-center mb-8">
                            <span class="text-2xl font-black text-white">Total Amount:</span>
                            <span class="text-4xl font-black bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>

                        <!-- Checkout Button -->
                        <button 
                            wire:click="checkout" 
                            wire:loading.attr="disabled"
                            class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-500 hover:to-emerald-500 disabled:opacity-50 disabled:cursor-not-allowed text-white font-black py-5 px-8 rounded-2xl shadow-2xl shadow-green-500/30 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex justify-center items-center gap-3 text-xl relative overflow-hidden group"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                            
                            <span wire:loading.remove wire:target="checkout" class="flex items-center justify-center gap-3 relative z-10">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-xl"></i>
                                </div>
                                <span>Confirm Purchase & Send Email</span>
                            </span>

                            <span wire:loading wire:target="checkout" class="flex items-center justify-center gap-3 relative z-10">
                                <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="font-black text-xl">Processing...</span>
                            </span>
                        </button>

                        <a href="{{ route('products') }}" wire:navigate class="block text-center mt-6 text-blue-400 hover:text-blue-300 font-bold text-lg transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>