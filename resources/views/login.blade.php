<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 bg-gradient-to-r from-green-500/20 to-emerald-500/20 border-l-4 border-green-500 text-green-300 px-6 py-4 rounded-xl shadow-lg backdrop-blur-sm flex items-center gap-3">
            <i class="fas fa-check-circle text-green-400 text-xl"></i>
            <span class="font-bold">{{ session('status') }}</span>
        </div>
    @endif

    <form wire:submit="login" class="space-y-6">
        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wider">
                <i class="fas fa-envelope mr-2 text-blue-400"></i>Email
            </label>
            <input wire:model="form.email" 
                   id="email" 
                   type="email" 
                   name="email" 
                   required 
                   autofocus 
                   autocomplete="username"
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                   placeholder="your@email.com" />
            @error('form.email')
                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wider">
                <i class="fas fa-lock mr-2 text-purple-400"></i>Password
            </label>
            <input wire:model="form.password" 
                   id="password" 
                   type="password" 
                   name="password" 
                   required 
                   autocomplete="current-password"
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" 
                   placeholder="••••••••" />
            @error('form.password')
                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input wire:model="form.remember" 
                   id="remember" 
                   type="checkbox" 
                   name="remember"
                   class="w-4 h-4 rounded border-white/10 bg-white/5 text-blue-600 focus:ring-blue-500 focus:ring-offset-0 transition" />
            <label for="remember" class="ml-3 text-sm text-gray-300 font-medium">
                Remember me
            </label>
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i>
                <span>Sign In</span>
            </button>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" 
                   wire:navigate
                   class="block text-center text-sm text-blue-400 hover:text-blue-300 font-medium transition">
                    Forgot your password?
                </a>
            @endif
        </div>
    </form>
</div>