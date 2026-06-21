<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role,
            'name' => $this->name,
            'nim' => $this->nim,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'photo' => $this->photo ? Storage::disk('public')->url($this->photo) : null,
        ];
    }
}
