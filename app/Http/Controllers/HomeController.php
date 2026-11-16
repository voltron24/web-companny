<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil komoditas unggulan yang tersedia
        $featuredCommodities = Commodity::with('category')
            ->featured()
            ->available()
            ->take(8)
            ->get();

        return view('home', compact('featuredCommodities'));
    }
}
