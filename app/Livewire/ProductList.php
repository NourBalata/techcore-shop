<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;

class ProductList extends Component
{
    public function addToCart($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $product = Product::find($productId);

        if ($product->stock_quantity < 1) {
            session()->flash('error', 'Product is out of stock!');
            return;
        }

        CartItem::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $productId
            ],
            [
                'quantity' => DB::raw('LEAST(quantity + 1, ' . $product->stock_quantity . ')')
            ]
        );

        session()->flash('message', 'Product added to cart!');
        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        return view('livewire.product-list', [
            'products' => Product::where('stock_quantity', '>', 0)->get()
        ]);
    }
}