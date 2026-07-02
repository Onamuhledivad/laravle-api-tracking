<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'name' => $this->name,

            'last_name' => $this->last_name,

            'full_name' => trim($this->name . ' ' . $this->last_name),

            'username' => $this->username,

            'email' => $this->email,

            'phone' => $this->phone,

            'role' => [
                'value' => $this->role?->value,
                'label' => $this->role?->label(),
            ],

            'is_active' => $this->is_active,

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),

            'is_deleted' => $this->trashed(),
            
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),

        ];
    }
}
