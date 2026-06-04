<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $transactions = Transaction::with(['customer.user', 'service', 'admin'])
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $transactions,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'weight' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $proofPath = null;

        if ($request->payment_method === 'transfer' && $request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price * $request->weight;

        $lastTransaction = Transaction::latest('id')->first();
        $nextNumber = $lastTransaction ? $lastTransaction->id + 1 : 1;
        $invoiceCode = 'LND-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $adminId = auth()->id();

        if (!$adminId) {
            $firstAdmin = \App\Models\User::where('role', 'admin')->first();
            $adminId = $firstAdmin?->id;
        }

        $transaction = Transaction::create([
            'invoice_code' => $invoiceCode,
            'admin_id' => $adminId,
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'service_unit' => $request->weight,
            'total_price' => $totalPrice,
            'status' => 'antrian',
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cash' ? 'paid' : 'pending',
            'payment_proof' => $proofPath,
            'paid_at' => $request->payment_method === 'cash' ? now() : null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction created successfully',
            'data' => $transaction->load(['customer.user', 'service', 'admin']),
        ], 201);
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer.user', 'service', 'admin'])->find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $transaction,
        ]);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'weight' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,transfer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price * $request->weight;

        $transaction->update([
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'service_unit' => $request->weight,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction updated successfully',
            'data' => $transaction->load(['customer.user', 'service', 'admin']),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $transaction->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction status updated successfully',
            'data' => $transaction->load(['customer.user', 'service', 'admin']),
        ]);
    }

    public function confirmPayment($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        $transaction->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment confirmed successfully',
            'data' => $transaction->load(['customer.user', 'service', 'admin']),
        ]);
    }

    public function uploadProof(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        $user = auth()->user();
        if ($user->role !== 'admin') {
            $customer = $user->customer;
            if (!$customer || $transaction->customer_id !== $customer->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi bukti pembayaran gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        if ($transaction->payment_proof) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($transaction->payment_proof);
        }

        $transaction->update([
            'payment_proof' => $proofPath,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Bukti pembayaran berhasil diunggah',
            'data' => $transaction->load(['customer.user', 'service', 'admin']),
        ]);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction deleted successfully',
        ]);
    }
}