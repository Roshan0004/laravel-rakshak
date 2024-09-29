<?php

namespace App\Http\Resources\Api\V1\Users;

use App\Http\Resources\Api\V1\Designations\DesignationListResource;
use App\Http\Resources\Api\V1\Roles\RoleListResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDetailResource extends JsonResource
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
            'designation' => DesignationListResource::make($this->designation),
            'roles' => RoleListResource::collection($this->roles),
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'status' => $this->status ? true : false,
        ];
    }
}
