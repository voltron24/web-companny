<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commodity;
use Illuminate\Http\Request;

class CommodityController extends Controller
{
    public function index(Request $request)
    {
        $query = Commodity::with('category')->available();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Sort
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
        }

        $commodities = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();

        return view('commodities.index', compact('commodities', 'categories'));
    }

    public function show($slug)
    {
        $commodity = Commodity::with('category')
            ->where('slug', $slug)
            ->where('is_available', true)
            ->firstOrFail();

        // Increment view count
        $commodity->increment('view_count');

        // Related commodities from same category
        $relatedCommodities = Commodity::where('category_id', $commodity->category_id)
            ->where('id', '!=', $commodity->id)
            ->available()
            ->take(4)
            ->get();

        return view('commodities.show', compact('commodity', 'relatedCommodities'));
    }
}
