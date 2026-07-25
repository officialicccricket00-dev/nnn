<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'slug'             => $this->slug,
            'price'            => $this->price,
            'compare_at_price' => $this->compare_at_price,
            'discount_percent' => $this->discount_percent,
            'is_on_sale'       => $this->is_on_sale,
            'tag'              => $this->tag,
            'gender'           => $this->gender,
            'age_min'          => $this->age_min,
            'age_max'          => $this->age_max,
            'rating_avg'       => $this->rating_avg,
            'rating_count'     => $this->rating_count,
            'is_featured'      => $this->is_featured,
            'in_stock'         => $this->stock_quantity > 0,
            'image_url'        => $this->image_url,
            'image2_url'       => $this->image2_url,
            'category'         => $this->whenLoaded('category', fn()=>['id'=>$this->category->id,'name'=>$this->category->name,'slug'=>$this->category->slug]),
            'sizes'            => SizeResource::collection($this->whenLoaded('sizes')),
        ];
    }
}
