<?php

namespace App\Http\Resources\Api\V1\Actions;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
        ];
    }
}
