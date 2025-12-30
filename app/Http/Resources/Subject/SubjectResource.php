<?php

namespace App\Http\Resources\Subject;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'title' => $this?->subject_title ?? null,
            'creditHour' => $this?->credit_hour ?? 0,
            'createdAt' => $this?->created_at?->format('d M Y') ?? null,
            'updatedAt' => $this?->updated_at?->format('d M Y') ?? null,

        ];

    }
}
