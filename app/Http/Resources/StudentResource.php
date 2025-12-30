<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $this->load('batch', 'program');

        return [
            'id' => $this->id,
            'photos' => url('storage/'.$this->photos),
            'image_url' => url('storage/'.$this->photos),
            'image_name' => $this->photos,
            'name' => $this->name,
            'father_name' => $this->father_name,
            'cnic' => $this->cnic,
            'roll_no' => $this->roll_no,
            'mobile' => $this->mobile,
            'parent_mobile' => $this->parent_mobile,
            'email' => $this->email,
            'date_of_birth' => $this->date_of_birth,
            'admission_date' => $this->admission_date,
            'admission_fees' => $this->admission_fees,
            'semester_fees' => $this->semester_fees,
            'program' => [
                'id' => $this->program?->id,
                'name' => $this->program?->program,
            ],
            'batch' => [
                'id' => $this->batch?->id,
                'name' => $this->batch?->batch_name,
            ],
            'admission_fees_reason' => $this->admission_fees_reason,

            'semester_fees_reason' => $this->semester_fees_reason,

            'createdAt' => $this->created_at->format('D, M Y'),
            'createdAtHumanReadable' => $this->created_at->diffForHumans(),
            'updatedAt' => $this->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
