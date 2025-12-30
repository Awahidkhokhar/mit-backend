<?php

namespace App\Http\Resources\Batches;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BatchResource extends JsonResource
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
            'program_id' => $this->program_id,
            'batch_name' => $this->batch_name,
            'batch_year' => $this->batch_year,
            'shift' => $this->shift,
            'createdAt' => $this->created_at->format('D, M Y'),
            'createdAtHumanReadable' => $this->created_at->diffForHumans(),
            'updatedAt' => $this->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
