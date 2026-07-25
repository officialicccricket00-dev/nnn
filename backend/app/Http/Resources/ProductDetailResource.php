<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'slug'             => $this->slug,
            'description'      => $this->description,
            'price'            => $this->price,
            'compare_at_price' => $this->compare_at_price,
            'discount_percent' => $this->discount_percent,
            'is_on_sale'       => $this->is_on_sale,
            'tag'              => $this->tag,
            'gender'           => $this->gender,
            'age_min'          => $this->age_min,
            'age_max'          => $this->age_max,
            'sku'              => $this->sku,
            'stock_quantity'   => $this->stock_quantity,
            'in_stock'         => $this->stock_quantity > 0,
            'rating_avg'       => $this->rating_avg,
            'rating_count'     => $this->rating_count,
            'is_featured'      => $this->is_featured,
            'image_url'        => $this->image_url,
            'image2_url'       => $this->image2_url,
            'meta_title'       => $this->meta_title ?? $this->name,
            'meta_description' => $this->meta_description ?? substr($this->description ?? '', 0, 160),
            'category'         => $this->whenLoaded('category', fn()=>['id'=>$this->category->id,'name'=>$this->category->name,'slug'=>$this->category->slug]),
            'sizes'            => SizeResource::collection($this->whenLoaded('sizes')),
            'reviews'          => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
