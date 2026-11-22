<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DiscountSaveRequest;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::withCount('usages')->latest()->paginate(10);
        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(DiscountSaveRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        if ($data['code']) {
            $data['code'] = strtoupper(trim($data['code']));
        }

        Discount::create($data);

        return redirect()->route('admin.discounts.index')->with('success', 'Promo / Diskon berhasil ditambahkan.');
    }

    public function edit(Discount $discount)
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(DiscountSaveRequest $request, Discount $discount)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        if ($data['code']) {
            $data['code'] = strtoupper(trim($data['code']));
        }

        $discount->update($data);

        return redirect()->route('admin.discounts.index')->with('success', 'Promo / Diskon berhasil diperbarui.');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();
        return redirect()->route('admin.discounts.index')->with('success', 'Promo berhasil dihapus.');
    }
}
