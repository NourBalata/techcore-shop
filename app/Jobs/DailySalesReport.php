<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\OrderItem;
use App\Models\User;
use App\Mail\DailySalesReportMail;
use Illuminate\Support\Facades\Mail;

class DailySalesReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $today = now()->startOfDay();

        $sales = OrderItem::whereHas('order', function($q) use ($today) {
            $q->whereDate('created_at', $today);
        })->with('product')->get();

        $admin = User::where('email', 'admin@ecom.test')->first();

        if ($admin && $sales->isNotEmpty()) {
            Mail::to($admin)->send(new DailySalesReportMail($sales));
        }
    }
}