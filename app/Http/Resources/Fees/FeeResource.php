<?php

namespace App\Http\Resources\Fees;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeeResource extends JsonResource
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
            'student_id' => $this->student_id,
            'receipt_no' => $this->receipt_no,
            'fees' => $this->fees,
            'fees_type' => $this->fees_type,
            'part' => $this->part,
            'semester' => $this->semester,
            'date' => $this->date,

        ];
    }
}
