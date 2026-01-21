<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <form wire:submit="register" class="space-y-6">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wider">
                <i class="fas fa-user mr-2 text-blue-400"></i>Name
            </label>
            <input wire:model="name" 
                   id="name" 
                   type="text" 
                   required 
                   autofocus 
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                   placeholder="John Doe" />
            @error('name')
                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wider">
                <i class="fas fa-envelope mr-2 text-cyan-400"></i>Email
            </label>
            <input wire:model="email" 
                   id="email" 
                   type="email" 
                   required 
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition" 
                   placeholder="your@email.com" />
            @error('email')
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
            <input wire:model="password" 
                   id="password" 
                   type="password" 
                   required 
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" 
                   placeholder="••••••••" />
            @error('password')
                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-300 mb-2 uppercase tracking-wider">
                <i class="fas fa-shield-alt mr-2 text-green-400"></i>Confirm Password
            </label>
            <input wire:model="password_confirmation" 
                   id="password_confirmation" 
                   type="password" 
                   required 
                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition" 
                   placeholder="••••••••" />
            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-black py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-user-plus"></i>
                <span>Create Account</span>
            </button>

            <a href="{{ route('login') }}" 
               wire:navigate
               class="block text-center text-sm text-blue-400 hover:text-blue-300 font-medium transition">
                Already registered? Sign in here
            </a>
        </div>
    </form>
</div>

