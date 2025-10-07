<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CategoryMenus;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\TransactionResource;
use App\Helpers\Response;

class DashboardController extends Controller
{
    public function index() : JsonResponse
    {
        $lastOrderToday         = Transaction::whereDate('created_at', date('Y-m-d'))->where('status', 'process')->orderBy('created_at', 'desc')->first() ?? null;
        $transactionQueue       = Transaction::whereDate('created_at', date('Y-m-d'))->where('status', 'process')->count();
        $transactionDone        = Transaction::whereDate('created_at', date('Y-m-d'))->where('status', 'done')->count();
        $transactionCountToday  = Transaction::whereDate('created_at', date('Y-m-d'))->count();
        $transactionCountMonth  = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();

        return Response::handler(
            200,
            'Dashboard data fetched successfully',
            [
                'last_order' => $lastOrderToday ? TransactionResource::collection([$lastOrderToday]) : null,
                'count_transaction_queue' => $transactionQueue,
                'count_transaction_done' => $transactionDone,
                'count_transaction_today' => $transactionCountToday,
                'count_transaction_month' => $transactionCountMonth
            ]
        );
    }

    public function tableBooked() : JsonResponse
    {
        $tableBooked = Transaction::select('number_table')->whereDate('created_at', date('Y-m-d'))->where('status', 'process')->get();

        return Response::handler(
            200,
            'Table booked data fetched successfully',
            $tableBooked
        );
    }
}
