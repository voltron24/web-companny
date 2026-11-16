<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function create(Request $request)
    {
        $commodity = null;
        
        // Jika ada parameter commodity_id, pre-fill form
        if ($request->filled('commodity_id')) {
            $commodity = Commodity::find($request->commodity_id);
        }

        return view('quotes.create', compact('commodity'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'commodity_id' => 'nullable|exists:commodities,id',
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'commodity_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:50',
            'message' => 'nullable|string',
            'expected_delivery_date' => 'nullable|date|after:today',
        ], [
            'company_name.required' => 'Nama perusahaan wajib diisi',
            'contact_person.required' => 'Nama kontak person wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'phone.required' => 'Nomor telepon wajib diisi',
            'commodity_name.required' => 'Nama komoditas wajib diisi',
            'quantity.required' => 'Jumlah wajib diisi',
            'quantity.numeric' => 'Jumlah harus berupa angka',
            'quantity.min' => 'Jumlah minimal 0.01',
            'unit.required' => 'Satuan wajib diisi',
            'expected_delivery_date.after' => 'Tanggal pengiriman harus setelah hari ini',
        ]);

        QuoteRequest::create($validated);

        return redirect()->route('quotes.success')
            ->with('success', 'Permintaan penawaran Anda telah dikirim. Kami akan segera menghubungi Anda.');
    }

    public function success()
    {
        return view('quotes.success');
    }
}
