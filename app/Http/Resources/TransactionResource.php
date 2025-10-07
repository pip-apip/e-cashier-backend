<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use App\Http\Resources\DetailTransactionResource;
use App\Models\User;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_transaction' => $this->id_transaction,
            'no_order' => $this->no_order,
            'number_table' => $this->number_table,
            'user_id' => $this->user_id ? $this->user_id : null,
            'name' => $this->user ? $this->user->name : $this->name,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'detail_order' => DetailTransactionResource::collection(
                DetailTransaction::where('transaction_id', $this->id_transaction)->get()
            ),
        ];
    }
}
