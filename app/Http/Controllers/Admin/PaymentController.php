<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'company'])->latest('id')->paginate(25);
        $totalPaid = Payment::where('status', 'paid')->sum('amount');

        return view('admin.payments', compact('payments', 'totalPaid'));
    }
}
