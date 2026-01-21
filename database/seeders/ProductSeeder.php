<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
    [
        'name' => 'Dell XPS 13 Laptop',
        'description' => 'Powerful ultrabook with Intel i7 processor, 16GB RAM, and 512GB SSD',
        'price' => 1299.99,
        'stock_quantity' => 15,
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'MacBook Pro 14"',
        'description' => 'Apple M3 Pro chip, 18GB unified memory, 512GB SSD',
        'price' => 1999.99,
        'stock_quantity' => 8,
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Logitech MX Master 3S',
        'description' => 'Wireless performance mouse with ultra-fast scrolling',
        'price' => 99.99,
        'stock_quantity' => 50,
        'low_stock_threshold' => 10,
        'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Wireless Gaming Mouse',
        'description' => 'RGB gaming mouse with 16000 DPI sensor',
        'price' => 49.99,
        'stock_quantity' => 3, 
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Mechanical Keyboard RGB',
        'description' => 'Cherry MX switches, RGB backlight, aluminum frame',
        'price' => 129.99,
        'stock_quantity' => 4, 
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'USB-C Hub 7-in-1',
        'description' => '7 ports: HDMI, USB 3.0, SD card reader, and more',
        'price' => 39.99,
        'stock_quantity' => 25,
        'low_stock_threshold' => 10,
        'image' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Wireless Headphones',
        'description' => 'Active noise cancellation, 30-hour battery life',
        'price' => 249.99,
        'stock_quantity' => 12,
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => '27" 4K Monitor',
        'description' => '4K UHD resolution, IPS panel, 99% sRGB color gamut',
        'price' => 399.99,
        'stock_quantity' => 2, 
        'low_stock_threshold' => 5,
        'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Webcam 1080p',
        'description' => 'Full HD webcam with auto-focus and built-in microphone',
        'price' => 79.99,
        'stock_quantity' => 20,
        'low_stock_threshold' => 8,
        'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Phone Stand Adjustable',
        'description' => 'Aluminum desktop phone holder with cable management',
        'price' => 24.99,
        'stock_quantity' => 100,
        'low_stock_threshold' => 15,
        'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'External SSD 1TB',
        'description' => 'Portable SSD with 1050MB/s read speed, USB-C',
        'price' => 159.99,
        'stock_quantity' => 30,
        'low_stock_threshold' => 10,
        'image' => 'https://images.unsplash.com/photo-1597740985671-2a8a3b80502e?q=80&w=800&auto=format&fit=crop',
    ],
    [
        'name' => 'Gaming Chair Ergonomic',
        'description' => 'Racing-style chair with lumbar support and adjustable armrests',
        'price' => 299.99,
        'stock_quantity' => 1, 
        'low_stock_threshold' => 3,
        'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?q=80&w=800&auto=format&fit=crop',
    ],
];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}