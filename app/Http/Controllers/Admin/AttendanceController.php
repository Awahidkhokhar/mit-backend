<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AttendanceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\CreateAttendance;
use App\Http\Requests\Attendance\CreateAttendanceBulk;
use App\Http\Resources\Attendance\AttendanceReportResource;
use App\Imports\AttendanceImport;
use App\Repositories\Contracts\AttendanceRepositoryInterface;
use App\Repositories\Traits\Pagination;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    use Pagination;

    public function __construct(
        private AttendanceRepositoryInterface $attendanceRepository
    ) {}

    public function store(CreateAttendance $request)
    {
        try {
            if ($this->attendanceRepository->exists((int) $request->get('student_id'),
                (int) $request->get('subject_id'),
                (string) $request->get('attendance_date'))
            ) {
                return response()->json([
                    'message' => 'Attendance already exists on '.$request->get('attendance_date'),
                    'data' => [],
                ], 422);
            }

            $attendance = $this->attendanceRepository->create($request->validated());

            return response()->json([
                'message' => 'Attendance saved successfully!',
                'data' => $attendance,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save attendance.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $attendance = $this->attendanceRepository->findByDateRange(
                // (int) $request->get('student_id'),
                (string) $request->get('subject_id'),
                (string) $request->get('from_date'),
                (string) $request->get('to_date'),
                (string) $request->get('part'),
                (string) $request->get('semester'),
                (string) $request->get('lecture_type'),
                (int) $request->get('per_page', 10),
            );

            return response()->json([
                'data' => AttendanceReportResource::collection($attendance),
                'pagination' => $this->pagination($attendance),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve attendances.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    //  bulkAttendance

    public function bulkAttendance(CreateAttendanceBulk $request, AttendanceService $service)
    {

        try {
            $service->createAttendanceInBulk($request->validated());

            if (count($service->getDuplicateAttendance()) > 0) {
                return response()->json([
                    'message' => 'Some attendances were duplicates and were not saved.',
                    'duplicates' => $service->getDuplicateAttendance(),
                ], 422);
            }

            return response()->json([
                'message' => 'Attendance saved successfully!',

            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to save attendance.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request)
    {
        try {
            $attendance = $this->attendanceRepository->findByDateRangeAndStudent(
                (int) $request->get('student_id'),
                (string) $request->get('subject_id'),
                (string) $request->get('from_date'),
                (string) $request->get('to_date'),
                (string) $request->get('part'),
                (string) $request->get('semester'),
                (string) $request->get('lecture_type'),
                (int) $request->get('per_page', 10),
            );

            return response()->json([
                'data' => AttendanceReportResource::collection($attendance),
                'pagination' => $this->pagination($attendance),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve attendances.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function download(Request $request)
    {
        try {
            $programId = $request->query('program_id');
            $batchId = $request->query('batch_id');

            return Excel::download(
                new AttendanceExport($programId, $batchId),
                'attendance_template.xlsx'
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to export attendance.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function import(Request $request, AttendanceService $service)
    {

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid file upload',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {

            $import = new AttendanceImport(
                $service,
                (int) $request->batch_id,
                (int) $request->subject_id,
                $request->attendance_date,
                $request->start_time,
                $request->end_time,
                $request->lecture_type,
                $request->duration
            );

            Excel::import($import, $request->file('file'));

            $duplicates = $service->getDuplicateAttendance();

            if (count($duplicates) > 0) {
                return response()->json([
                    'message' => 'Some attendances were duplicates and were not saved.',
                    'duplicates' => $duplicates,
                ], 422);
            }

            return response()->json([
                'message' => 'All attendance records imported successfully!',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Attendance import failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}