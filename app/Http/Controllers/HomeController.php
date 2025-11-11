<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index() {
        return view('welcome', [
            'title' => 'Beranda',
            'featuredProducts' => Product::where('is_available', true)
            ->orderBy('id', 'desc')
            ->take(8)
            ->get()
        ]);
    }

    public function about() {
        return view('about', [
            'title' => 'Tentang Kami'
        ]);
    }
}