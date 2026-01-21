<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Jobs\LowStockNotification;

class ShoppingCart extends Component
{
    public function updateQuantity($cartItemId, $newQuantity)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        if ($newQuantity > $cartItem->product->stock_quantity) {
            session()->flash('error', 'Not enough stock available!');
            return;
        }

        if ($newQuantity < 1) {
            $this->removeItem($cartItemId);
            return;
        }

        $cartItem->update(['quantity' => $newQuantity]);
        session()->flash('message', 'Quantity updated!');
    }

    public function removeItem($cartItemId)
    {
        CartItem::findOrFail($cartItemId)->delete();
        session()->flash('message', 'Item removed from cart!');
        $this->dispatch('cartUpdated');
    }

public function checkout()
{
    try {
        $cartItems = auth()->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            session()->flash('error', 'Your cart is empty!');
            return;
        }

        // إنشاء الطلب
        $order = \App\Models\Order::create([
            'user_id' => auth()->id(),
            'total' => $cartItems->sum(fn($i) => $i->quantity * $i->product->price),
            'status' => 'completed'
        ]);

        foreach ($cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            $item->product->decrement('stock_quantity', $item->quantity);
            
            // إرسال الإشعار
           LowStockNotification::dispatch($item->product->fresh());
        }

        auth()->user()->cartItems()->delete();
        session()->flash('message', 'Success!');
        
    } catch (\Exception $e) {
        // إذا حدث أي خطأ، سيكتبه في اللوج فوراً لتعرف السبب
        \Illuminate\Support\Facades\Log::error('خطأ في عملية الشراء: ' . $e->getMessage());
        session()->flash('error', 'حدث خطأ: ' . $e->getMessage());
    }
}
    public function render()
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->product->price;
        });

        return view('livewire.shopping-cart', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }
}