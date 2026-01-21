<?php

namespace App\Livewire;

use Livewire\Component;

class CartIcon extends Component
{
    protected $listeners = ['cartUpdated' => '$refresh'];

    public function render()
    {
        $count = auth()->check() 
            ? auth()->user()->cartItems->sum('quantity') 
            : 0;

        return view('livewire.cart-icon', compact('count'));
    }
}