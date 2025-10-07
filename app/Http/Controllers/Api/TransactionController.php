<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

use App\Models\Transaction;
use App\Http\Requests\TransactionAdd;
use App\Http\Requests\TransactionUpdate;
use App\Http\Resources\TransactionResource;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try{
            $transaction = Transaction::all();

            if ($transaction->isEmpty()) {
                return Response::handler(
                    200,
                    'No transactions found',
                    []
                );
            }

            return Response::handler(
                200,
                'Transactions retrieved successfully',
                TransactionResource::collection($transaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving transactions',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function indexToday() : JsonResponse
    {
        try{
            $transaction = Transaction::whereDate('created_at', date('Y-m-d'))->get();

            if ($transaction->isEmpty()) {
                return Response::handler(
                    200,
                    'No transactions found',
                    []
                );
            }

            return Response::handler(
                200,
                'Transactions retrieved successfully',
                TransactionResource::collection($transaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving transactions',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function create(): JsonResponse
    {
        try {
            $dateNow = date('Y-m-d');

            $checkNoOrder = Transaction::whereDate('created_at', $dateNow)->orderBy('id', 'desc')->first();

            if ($checkNoOrder) {
                $generateNoOder = str_pad(($checkNoOrder->no_order + 1), 3, '0', STR_PAD_LEFT);
            } else {
                $generateNoOder = "001";
            }

            $dateNow = date('Ymd');

            $generateTransactionId = 'TRX-' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT). '-'. $generateNoOder . '-' . $dateNow;

            return Response::handler(
                200,
                'Transaction ID and No Order created successfully',
                [
                    'transaction_id' => $generateTransactionId,
                    'no_order' => $generateNoOder
                ]
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error creating transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function store(TransactionAdd $request): JsonResponse
    {
        try {
            $transaction = Transaction::create($request->all());

            return Response::handler(
                201,
                'Transaction created successfully',
                new TransactionResource($transaction)
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error creating transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function show(string $id): JsonResponse
    {
        try{
            $transaction = Transaction::findOrFail($id);

            if(!$transaction) {
                return Response::handler(
                    404,
                    'Transaction not found',
                    []
                );
            }

            return Response::handler(
                200,
                'Transaction retrieved successfully',
                new TransactionResource($transaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $query = Transaction::query();

            // $query->with(['transaction', 'menu']);

            $filters = $request->only([
                'created_at', 'id', 'id_transaction',
            ]);

            foreach ($filters as $key => $value) {
                switch ($key) {
                    case 'created_at':
                        if ($value) {
                            $query->whereDate('created_at', $value);
                        }
                        break;
                    case 'id':
                        if ($value) {
                            $query->where('id', $value);
                        }
                        break;
                    case 'id_transaction':
                        if ($value) {
                            $query->where('id_transaction', $value);
                        }
                        break;
                    default:
                        if ($value) {
                            $query->where($key, 'like', '%' . $value . '%');
                        }
                        break;
                }
            }
            $query->orderBy('created_at', 'desc');

            $detailTransactions = $query->get();

            if ($detailTransactions->isEmpty()) {
                return Response::handler(
                    200,
                    'No detail transactions found',
                    []
                );
            }

            return Response::handler(
                200,
                'Detail transactions retrieved successfully',
                TransactionResource::collection($detailTransactions)
            );
        } catch (\Exception $e) {
            \Log::error('Search error', ['exception' => $e]);

            return Response::handler(
                500,
                'Error searching detail transactions',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function update(TransactionUpdate $request, string $id): JsonResponse
    {
        try{
            $transaction = Transaction::findOrFail($id);

            if(!$transaction) {
                return Response::handler(
                    404,
                    'Transaction not found',
                    []
                );
            }

            // if($transaction->id_transaction !== $id) {
            //     return Response::handler(
            //         400,
            //         'Transaction ID cannot be changed',
            //         [],
            //         ['id_transaction' => 'The transaction ID cannot be changed.']
            //     );
            // }

            $data = $request->only(
                'id_transaction',
                'no_order',
                'user_id',
                'total_price',
                'name',
                'number_table',
                'status'
            );

            $transaction->update($data);

            return Response::handler(
                200,
                'Transaction updated successfully',
                new TransactionResource($transaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error updating transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try{
            $transaction = Transaction::findOrFail($id);

            if(!$transaction) {
                return Response::handler(
                    404,
                    'Transaction not found',
                    []
                );
            }

            $transaction->delete();

            return Response::handler(
                200,
                'Transaction deleted successfully',
                []
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error deleting transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function tableBooked(): JsonResponse
    {
        try{
            $transaction = Transaction::select('number_table')->where('status', 'process')->get();

            if ($transaction->isEmpty()) {
                return Response::handler(
                    200,
                    'No table booked found',
                    []
                );
            }

            $tableBooked = [];

            foreach ($transaction as $item) {
                $tableBooked[] = $item->number_table;
            }

            return Response::handler(
                200,
                'Table Booked data fetched successfully',
                $tableBooked
            );
        }catch(\Exception $e) {

        }
    }
}
