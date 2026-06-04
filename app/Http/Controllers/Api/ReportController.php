<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get revenue reports (total, paid, pending).
     */
    public function revenue()
    {
        try {
            $totalRevenuePaid = Transaction::where('payment_status', 'paid')->sum('total_price');
            $totalRevenuePending = Transaction::where('payment_status', 'pending')->sum('total_price');
            
            $todayRevenuePaid = Transaction::where('payment_status', 'paid')
                ->whereDate('paid_at', Carbon::today())
                ->sum('total_price');

            return response()->json([
                'status' => 'success',
                'data' => [
                    'total_revenue_paid' => (float) $totalRevenuePaid,
                    'total_revenue_pending' => (float) $totalRevenuePending,
                    'today_revenue_paid' => (float) $todayRevenuePaid,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to calculate revenue: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get transaction statistics (count and revenue grouped by date).
     */
    public function statistics(Request $request)
    {
        $days = (int) $request->query('days', 30);

        try {
            // Group transactions by date for the last X days
            $startDate = Carbon::today()->subDays($days - 1);

            $statistics = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(CASE WHEN payment_status = "paid" THEN total_price ELSE 0 END) as paid_revenue'),
                DB::raw('SUM(total_price) as total_value')
            )
            ->whereDate('created_at', '>=', $startDate)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();

            return response()->json([
                'status' => 'success',
                'days_range' => $days,
                'data' => $statistics
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve statistics: ' . $e->getMessage()
            ], 500);
        }
    }
}
