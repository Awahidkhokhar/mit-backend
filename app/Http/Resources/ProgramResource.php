<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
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
            'program' => $this->program,
            'semester' => $this->semester,
            'createdAt' => $this->created_at->format('D, M Y'),
            'createdAtHumanReadable' => $this->created_at->diffForHumans(),
            'updatedAt' => $this->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
