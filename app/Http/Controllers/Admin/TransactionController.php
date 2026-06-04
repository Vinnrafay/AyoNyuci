<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim($request->query('search', ''));

        $transactions = Transaction::with(['customer.user', 'service', 'admin'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_code', 'like', "%{$search}%")
                        ->orWhereHas('customer.user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('customer', fn($c) => $c->where('phone', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions', 'search'));
    }

    public function create()
    {
        return view('admin.transactions.create', [
            'customers' => Customer::with('user')->get(),
            'services' => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'service_unit' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofPath = null;

        if ($request->payment_method === 'transfer' && $request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price * $request->service_unit;

        $lastTransaction = Transaction::latest('id')->first();
        $nextNumber = $lastTransaction ? $lastTransaction->id + 1 : 1;
        $invoiceCode = 'LND-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Transaction::create([
            'invoice_code' => $invoiceCode,
            'admin_id' => auth()->id(),
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'service_unit' => $request->service_unit,
            'total_price' => $totalPrice,
            'status' => 'antrian',
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cash' ? 'paid' : 'pending',
            'payment_proof' => $proofPath,
            'paid_at' => $request->payment_method === 'cash' ? now() : null,
        ]);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil',
        ]);

        $transaction->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status laundry berhasil diperbarui.');
    }

    public function confirmPayment(Transaction $transaction)
    {
        $transaction->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function uploadProof(Request $request, Transaction $transaction)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        if ($transaction->payment_proof) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($transaction->payment_proof);
        }

        $transaction->update([
            'payment_proof' => $proofPath,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function show (Transaction $transaction)
    {
        $transaction->load([
            'customer.user',
            'service',
            'admin',
        ]);
        return view('admin.transactions.show', compact('transaction'));
    }
}