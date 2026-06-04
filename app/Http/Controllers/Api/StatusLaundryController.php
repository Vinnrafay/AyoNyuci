<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class StatusLaundryController extends Controller
{
  public function index()
{
    $customer = auth()->user()->customer;

    if (!$customer) {
        return response()->json([
            'message' => 'Customer tidak ditemukan',
            'data' => [],
        ], 404);
    }

    $transactions = Transaction::with('service')
        ->where('customer_id', $customer->id)
        ->latest()
        ->get();

    return response()->json([
        'message' => 'Data berhasil diambil',
        'data' => $transactions,
    ]);
}
}