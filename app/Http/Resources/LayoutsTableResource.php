<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LayoutsTableResource extends JsonResource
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
            'user_id' => $this->user_id,
            'total_floor' => $this->total_floor,
            'total_table' => $this->total_table,
            'grid_x' => $this->grid_x,
            'grid_y' => $this->grid_y,
            'grid_index' => $this->grid_index,
            'additional_layouts' => $this->additional_layouts,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
