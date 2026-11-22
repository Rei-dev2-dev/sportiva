<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $date = $request->get('date');

        $query = Payment::with(['booking.court', 'user', 'verifier']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($date) {
            $query->whereDate('created_at', $date);
        }

        $payments = $query->latest()->paginate(15);

        return view('cashier.payments.index', compact('payments', 'status', 'date'));
    }
}
