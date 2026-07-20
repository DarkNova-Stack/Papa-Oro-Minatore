<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;

class AdminPromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::orderBy('created_at', 'desc')->get();

        return view('dashboard.dashboard-promo-code', compact('promoCodes'));
    }

    public function create()
    {
        return view('dashboard.dashboard-promo-code-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promo_codes,code|max:50',
            'discount' => 'required|numeric|min:0|max:100',
            'max_usage' => 'required|integer|min:0',
            'expires_at' => 'required|date|after:today',
        ]);

        PromoCode::create([
            'code' => strtoupper($validated['code']),
            'discount' => $validated['discount'],
            'max_usage' => $validated['max_usage'] == 0 ? null : $validated['max_usage'],
            'expires_at' => $validated['expires_at'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code created successfully.');
    }

    public function edit(PromoCode $promoCode)
    {
        return view('dashboard.dashboard-promo-code-edit', compact('promoCode'));
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promo_codes,code,'.$promoCode->id,
            'discount' => 'required|numeric|min:0|max:100',
            'max_usage' => 'required|integer|min:0',
            'expires_at' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $promoCode->update([
            'code' => strtoupper($validated['code']),
            'discount' => $validated['discount'],
            'max_usage' => $validated['max_usage'] == 0 ? null : $validated['max_usage'],
            'expires_at' => $validated['expires_at'],
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code updated.');
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();

        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code deleted.');
    }
}
