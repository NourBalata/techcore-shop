<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <nav x-data="{ open: false }" class="bg-gradient-to-r from-[#020617] via-[#0f172a] to-[#020617] border-b border-white/10 shadow-2xl backdrop-blur-xl sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center group">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-bolt text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-black italic text-white tracking-tight hidden sm:block">TechCore</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-4 py-2 text-sm font-bold {{ request()->routeIs('dashboard') ? 'text-blue-400 border-b-2 border-blue-500' : 'text-gray-400 hover:text-white' }} transition-all duration-200" 
                       wire:navigate>
                        <i class="fas fa-home mr-2"></i>
                        {{ __('Dashboard') }}
                    </a>
                    
                    <a href="{{ route('products') }}" 
                       class="inline-flex items-center px-4 py-2 text-sm font-bold {{ request()->routeIs('products') ? 'text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white' }} transition-all duration-200" 
                       wire:navigate>
                        <i class="fas fa-laptop mr-2"></i>
                        {{ __('Products') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <!-- Cart Icon -->
                <div class="relative">
                    <livewire:cart-icon />
                </div>
                
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="group inline-flex items-center gap-2 px-4 py-2 border border-white/10 text-sm font-bold rounded-xl text-gray-300 bg-white/5 hover:bg-white/10 hover:border-blue-500/30 focus:outline-none transition-all duration-300 backdrop-blur-sm shadow-lg">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white text-xs font-black shadow-lg">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name" class="hidden lg:block"></div>
                            <svg class="fill-current h-4 w-4 group-hover:rotate-180 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#0f172a] border border-white/10 rounded-xl shadow-2xl overflow-hidden backdrop-blur-xl">
                            <a href="{{ route('profile') }}" 
                               class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-all duration-200" 
                               wire:navigate>
                                <i class="fas fa-user-circle text-blue-400"></i>
                                {{ __('Profile') }}
                            </a>

                            <button wire:click="logout" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-red-500/10 hover:text-red-400 transition-all duration-200 border-t border-white/5">
                                <i class="fas fa-sign-out-alt text-red-400"></i>
                                {{ __('Log Out') }}
                            </button>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 focus:text-white transition-all duration-200 border border-white/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0f172a]/95 backdrop-blur-xl border-t border-white/10">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition-all duration-200" 
               wire:navigate>
                <i class="fas fa-home"></i>
                {{ __('Dashboard') }}
            </a>
            
            <a href="{{ route('products') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('products') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition-all duration-200" 
               wire:navigate>
                <i class="fas fa-laptop"></i>
                {{ __('Products') }}
            </a>
            
            <a href="{{ route('cart') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('cart') ? 'bg-purple-500/20 text-purple-400 border border-purple-500/30' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition-all duration-200" 
               wire:navigate>
                <i class="fas fa-shopping-cart"></i>
                {{ __('Cart') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-white/10">
            <div class="px-4 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-lg font-black shadow-lg shadow-blue-500/30">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-black text-base text-white" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                        <div class="font-medium text-sm text-gray-400">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-1 px-2">
                <a href="{{ route('profile') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-400 hover:bg-white/5 hover:text-white transition-all duration-200" 
                   wire:navigate>
                    <i class="fas fa-user-circle text-blue-400"></i>
                    {{ __('Profile') }}
                </a>

                <button wire:click="logout" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition-all duration-200">
                    <i class="fas fa-sign-out-alt text-red-400"></i>
                    {{ __('Log Out') }}
                </button>
            </div>
        </div>
    </div>
</nav>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap');
    
    nav {
        font-family: 'Inter', sans-serif;
    }
    
    nav .italic {
        font-family: 'Orbitron', 'Inter', sans-serif;
    }
</style>