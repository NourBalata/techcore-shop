<a href="{{ route('cart') }}" class="relative inline-flex items-center group" wire:navigate>
    <div class="relative w-10 h-10 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl flex items-center justify-center border border-purple-500/30 group-hover:border-purple-400/50 transition-all duration-300 group-hover:scale-110 shadow-lg shadow-purple-500/10 group-hover:shadow-purple-500/30">
        <svg class="w-5 h-5 text-gray-300 group-hover:text-purple-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        
        @if($count > 0)
            <span class="absolute -top-2 -right-2 bg-gradient-to-r from-red-600 to-pink-600 text-white text-xs font-black rounded-full h-6 w-6 flex items-center justify-center shadow-lg shadow-red-500/50 animate-pulse border-2 border-[#020617]">
                {{ $count }}
            </span>
        @endif
    </div>
</a>