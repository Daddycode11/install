<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RaffleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'prize_amount' => $this->prize_amount,
            'winners_count'=> $this->winners_count,
            'is_active'    => $this->is_active,
            'image' => $this->image,
            'end_date'     => $this->end_date,
        ];
    }
}
