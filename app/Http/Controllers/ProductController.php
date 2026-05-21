<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [

            [
                'name' => 'Oversized Y2K Hoodie',
                'brand' => 'Nova',
                'price' => 45,
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab',
                'description' => 'Soft oversized hoodie with vintage Y2K aesthetic.'
            ],

            [
                'name' => 'Baggy Denim Jeans',
                'brand' => 'Void',
                'price' => 60,
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d',
                'description' => 'Loose fit denim jeans inspired by 2000s streetwear.'
            ],

            [
                'name' => 'Cropped Baby Tee',
                'brand' => 'Aura',
                'price' => 28,
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b',
                'description' => 'Minimal cropped tee for casual everyday fit.'
            ],

            [
                'name' => 'Streetwear Jacket',
                'brand' => 'Frost',
                'price' => 80,
                'image' => 'https://images.unsplash.com/photo-1496747611176-843222e1e57c',
                'description' => 'Clean streetwear jacket with modern oversized look.'
            ],

            [
                'name' => 'Vintage Cargo Pants',
                'brand' => 'Zero',
                'price' => 55,
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f',
                'description' => 'Relaxed cargo pants with vintage Y2K vibes.'
            ],

            [
                'name' => 'Layered Long Sleeve',
                'brand' => 'Muse',
                'price' => 35,
                'image' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b',
                'description' => 'Layered long sleeve for trendy Gen Z styling.'
            ],

            [
                'name' => 'Minimal Black Hoodie',
                'brand' => 'Mono',
                'price' => 50,
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c',
                'description' => 'Simple and clean black hoodie.'
            ],

            [
                'name' => 'Oversized Graphic Tee',
                'brand' => 'Pixel',
                'price' => 32,
                'image' => 'https://images.unsplash.com/photo-1506152983158-b4a74a01c721',
                'description' => 'Graphic oversized tee with aesthetic print.'
            ],

            [
                'name' => 'Parachute Pants',
                'brand' => 'Cloud',
                'price' => 58,
                'image' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1',
                'description' => 'Wide parachute pants trending in Gen Z fashion.'
            ],

            [
                'name' => 'Zip Up Sweater',
                'brand' => 'Echo',
                'price' => 47,
                'image' => 'https://images.unsplash.com/photo-1495385794356-15371f348c31',
                'description' => 'Vintage inspired zip sweater with clean aesthetic.'
            ]

        ];

        return view('product', compact('products'));
    }
}