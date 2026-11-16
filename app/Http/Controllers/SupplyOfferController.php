<?php

namespace App\Http\Controllers;

use App\Models\SupplyOffer;
use Illuminate\Http\Request;

class SupplyOfferController extends Controller
{
    public function index(Request $request)
    {
        // TIDAK load supplier untuk keamanan - info supplier hanya untuk admin
        $query = SupplyOffer::with(['commodity'])
            ->public()
            ->available()
            ->latest();

        // Filter by commodity name
        if ($request->filled('search')) {
            $query->where('commodity_name', 'like', '%' . $request->search . '%');
        }

        // Filter by area
        if ($request->filled('area')) {
            $query->where('area', 'like', '%' . $request->area . '%');
        }

        $supplyOffers = $query->paginate(12);

        return view('supply-offers.index', compact('supplyOffers'));
    }

    public function show($id)
    {
        // TIDAK load supplier untuk keamanan - info supplier hanya untuk admin
        $offer = SupplyOffer::with(['commodity'])
            ->where('id', $id)
            ->public()
            ->firstOrFail();

        return view('supply-offers.show', compact('offer'));
    }
}
