<?php

namespace App\Http\Controllers;

use App\Services\BudgetSummary;
use Illuminate\Http\Request;

class SpendingController extends Controller
{
    public function index(Request $request)
    {
        $budget = $request->user()->currentBudget();
        $summary = $budget ? BudgetSummary::for($budget) : null;

        // Barang yang baru saja dicek. Hanya diingat sekali, tidak disimpan sebagai transaksi.
        $purchase = session('purchase');
        $result = $summary && $purchase ? $summary->checkPurchase($purchase['price']) : null;

        return view('spending-control', compact('summary', 'purchase', 'result'));
    }

    public function check(Request $request)
    {
        $this->plainAmount($request, 'price');

        $data = $request->validate([
            'item' => 'required|string|max:100',
            'price' => 'bail|required|integer|min:1|max:999999999999',
        ]);
        $data['price'] = (int) $data['price'];

        return redirect()->route('spending-control')->withInput()->with('purchase', $data);
    }
}
