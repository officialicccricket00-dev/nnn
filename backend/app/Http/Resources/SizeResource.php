<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class SizeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'size_label'       => $this->size_label,
            'price_adjustment' => $this->price_adjustment,
            'effective_price'  => $this->effective_price,
            'stock_quantity'   => $this->stock_quantity,
            'in_stock'         => $this->stock_quantity > 0,
        ];
    }
}
