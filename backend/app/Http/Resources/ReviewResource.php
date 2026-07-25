<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'rating'     => $this->rating,
            'comment'    => $this->comment,
            'created_at' => $this->created_at->diffForHumans(),
            'user'       => $this->whenLoaded('user', fn()=>['name'=>$this->user->full_name,'avatar_url'=>$this->user->avatar_url]),
        ];
    }
}
