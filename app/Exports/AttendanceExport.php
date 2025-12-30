<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    protected $programId;

    protected $batchId;

    public function __construct($programId, $batchId)
    {
        $this->programId = $programId;
        $this->batchId = $batchId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {

        return Student::where('program_id', $this->programId)
            ->where('batch_id', $this->batchId)
            ->get()
            ->map(function ($student) {
                return [
                    'ID' => $student->id,
                    'Name' => $student->name,
                    'rollno' => $student->roll_no,
                    'status' => '',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'rollno',
            'status',
        ];
    }
}
