<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;
use App\Models\User;
use App\Mail\LowStockMail;
use Illuminate\Support\Facades\Mail;

class LowStockNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Product $product)
    {
        $this->product = $product;
    }

public function handle(): void
{
   
\Illuminate\Support\Facades\Mail::raw(
    "LOW STOCK ALERT\n\n" .
    "Product: {$this->product->name}\n" .
    "SKU: {$this->product->sku}\n" . // إضافة الـ SKU مفيد جداً للمخازن
    "Current Stock: {$this->product->stock_quantity}\n\n" .
    "Please restock soon.", 
    function ($message) {
        $message->to('admin@ecom.test')
                ->subject('⚠️ Low Stock Alert: ' . $this->product->name);
    }
);
}
}