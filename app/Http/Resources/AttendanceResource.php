<?php

namespace App\Http\Resources;

use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'course' => $this->whenLoaded('course', fn () => [
                'id' => $this->course->id,
                'name' => $this->course->name,
                'code' => $this->course->code,
            ]),
            'date' => $this->date instanceof CarbonInterface
                ? $this->date->toDateString()
                : (string) $this->date,
            'check_in_at' => optional($this->check_in_at)->toDateTimeString(),
            'check_in_lat' => $this->check_in_lat !== null ? (float) $this->check_in_lat : null,
            'check_in_lng' => $this->check_in_lng !== null ? (float) $this->check_in_lng : null,
            'check_in_address' => $this->check_in_address,
            'check_in_status' => $this->check_in_status,
            'check_out_at' => optional($this->check_out_at)->toDateTimeString(),
            'check_out_lat' => $this->check_out_lat !== null ? (float) $this->check_out_lat : null,
            'check_out_lng' => $this->check_out_lng !== null ? (float) $this->check_out_lng : null,
            'check_out_address' => $this->check_out_address,
        ];
    }
}
