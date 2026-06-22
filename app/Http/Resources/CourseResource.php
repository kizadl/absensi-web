<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'lecturer' => $this->lecturer,
            'check_in_start' => Carbon::parse($this->check_in_start)->format('H:i'),
            'late_after' => Carbon::parse($this->late_after)->format('H:i'),
            'check_out_start' => Carbon::parse($this->check_out_start)->format('H:i'),
        ];
    }
}
