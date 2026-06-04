<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Service;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // Chart: last 7 days — transactions count + revenue per day
        $chartDays = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo)->toDateString();
            return [
                'date'    => $date,
                'label'   => now()->subDays($daysAgo)->locale('id')->isoFormat('D MMM'),
                'count'   => Transaction::whereDate('created_at', $date)->count(),
                'revenue' => (int) Transaction::whereDate('created_at', $date)
                    ->where('payment_status', 'paid')->sum('total_price'),
            ];
        });

        return view('admin.dashboard', [
            'totalLaundryMasuk'  => Transaction::count(),
            'totalPendapatan'    => Transaction::where('payment_status', 'paid')->sum('total_price'),
            'totalCustomer'      => Customer::count(),
            'totalService'       => Service::count(),
            'transactions'       => Transaction::with(['customer.user', 'service'])
                ->latest()
                ->take(5)
                ->get(),
            'statusStats' => [
                'antrian'      => Transaction::where('status', 'antrian')->count(),
                'dicuci'       => Transaction::where('status', 'dicuci')->count(),
                'disetrika'    => Transaction::where('status', 'disetrika')->count(),
                'siap diambil' => Transaction::where('status', 'siap diambil')->count(),
                'diambil'      => Transaction::where('status', 'diambil')->count(),
            ],
            // Today's metrics
            'todayTransactions'  => Transaction::whereDate('created_at', $today)->count(),
            'todayRevenue'       => Transaction::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total_price'),
            // Pending / belum bayar
            'pendingPayment'     => Transaction::where('payment_status', 'unpaid')->count(),
            'pendingRevenue'     => Transaction::where('payment_status', 'unpaid')->sum('total_price'),
            // Active (still being processed)
            'activeCount'        => Transaction::whereIn('status', ['antrian', 'dicuci', 'disetrika', 'siap diambil'])->count(),
            // Chart data
            'chartDays'          => $chartDays,
        ]);
    }
}
