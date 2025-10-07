<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Response;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\DetailTransaction;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DetailTransactionAdd;
use App\Http\Requests\DetailTransactionUpdate;
use App\Http\Resources\DetailTransactionResource;

class DetailTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            $detailTransaction = DetailTransaction::all();

            if ($detailTransaction->isEmpty()) {
                return Response::handler(
                    200,
                    'No detail transactions found',
                    []
                );
            }

            return Response::handler(
                200,
                'Detail transactions retrieved successfully',
                DetailTransactionResource::collection($detailTransaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving detail transactions',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $query = DetailTransaction::query();

            $query->with(['transaction', 'menu']);

            $transactionCode = $request->input('transaction_id');

            if (!empty($transactionCode)) {
                $query->whereHas('transaction', function ($q) use ($transactionCode) {
                    $q->where('id_transaction', 'like', '%' . $transactionCode . '%');
                });
            }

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
                DetailTransactionResource::collection($detailTransactions)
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


    public function store(DetailTransactionAdd $request): JsonResponse
    {
        try {
            $check = Transaction::where('id_transaction', $request->transaction_id)->first();

            if(!$check) {
                return Response::handler(
                    404,
                    'Transaction not found',
                    []
                );
            }

            $detailTransaction = DetailTransaction::create($request->all());

            return Response::handler(
                201,
                'Detail transaction created successfully',
                new DetailTransactionResource($detailTransaction)
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error creating detail transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function show(string $id): JsonResponse
    {
        try{
            $detailTransaction = DetailTransaction::findOrFail($id);

            if(!$detailTransaction) {
                return Response::handler(
                    404,
                    'Detail transaction not found',
                    []
                );
            }

            return Response::handler(
                200,
                'Detail transaction retrieved successfully',
                new DetailTransactionResource($detailTransaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving detail transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function update(DetailTransactionUpdate $request, string $id): JsonResponse
    {
        try{
            $detailTransaction = DetailTransaction::findOrFail($id);

            if(!$detailTransaction) {
                return Response::handler(
                    404,
                    'Detail transaction not found',
                    []
                );
            }

            $data = $request->only(
                'transaction_id',
                'menu_id',
                'quantity',
                'total_price'
            );

            $detailTransaction->update($data);

            return Response::handler(
                200,
                'Detail transaction updated successfully',
                new DetailTransactionResource($detailTransaction)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error updating detail transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try{
            $detailTransaction = DetailTransaction::findOrFail($id);

            if(!$detailTransaction) {
                return Response::handler(
                    404,
                    'Detail transaction not found',
                    []
                );
            }

            $detailTransaction->delete();

            return Response::handler(
                200,
                'Detail transaction deleted successfully',
                []
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error deleting detail transaction',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }
}
