<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\BatchController;

use App\Http\Controllers\Admin\BatchSubjectController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use Dom\Attr;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;


Route::prefix('v1/admin')->group(function () {
    // program routes
    Route::post('/program', [ProgramController::class, 'store']);
    Route::get('/programs', [ProgramController::class, 'index']);
    Route::get('/programs/{id}', [ProgramController::class, 'edit']);
    Route::put('/program/{id}', [ProgramController::class, 'update']);
    Route::delete('/programs', [ProgramController::class, 'delete']);
    // end program

    // batch routes

    Route::get('/program/{program}/batches', [BatchController::class, 'getBatchesByProgramId']);

    Route::post('/batch', [BatchController::class, 'store']);
    Route::get('/batches', [BatchController::class, 'index']);
    Route::get('/batches/{id}', [BatchController::class, 'edit']);
    Route::put('/batch/{id}', [BatchController::class, 'update']);
    Route::delete('/batches', [BatchController::class, 'delete']);

    
    // student 
    Route::post('/student',[StudentController::class,'store']);
    Route::get('/students',[StudentController::class,'index']);
    Route::get('/students/batch/{batchId}',[StudentController::class,'getStudentsByBatchId']);

    Route::get('/students/{id}',[StudentController::class,'edit']);
    Route::put('/student/{id}',[StudentController::class,'update']);
    Route::delete('/students',[StudentController::class,'delete']);
                
    //  Fee
    Route::post('/fee',[FeeController::class,'store']);
    Route::get('/fees',[FeeController::class,'index']);
    Route::delete('/fees',[FeeController::class,'delete']);
    Route::get('/student/fees', [FeeController::class, 'getFeesByStudentRollno']);
    Route::get('/fees/{id}',[FeeController::class,'edit']);
    Route::put('/fee/{id}',[FeeController::class,'update']);
    Route::get('/student/{id}/fees', [FeeController::class, 'getFeesByStudentId']);

    //  Subject 
    Route::post('/subject',[SubjectController::class,'store']);
    Route::get('/select/subjects',[SubjectController::class,'index']);
    Route::get('/subjects',[SubjectController::class,'show']);
    Route::get('/subject/{id}',[SubjectController::class,'edit']);
    Route::put('/subject/{id}',[SubjectController::class,'update']);
    Route::get('/programs/{programId}/batches/{batchId}/subjects', [SubjectController::class, 'assignedSubjects']);

    // batch Subject
    Route::post('/batch/subject',[BatchSubjectController::class,'store']);

    // Attendance
    Route::post("/attendance",[AttendanceController ::class, 'store']);
    Route::get('/attendances',[AttendanceController::class, 'index']);
    Route::get('/attendances/show',[AttendanceController::class, 'show']);
    Route::post('/attendance/bulk',[AttendanceController::class,'bulkAttendance']);

    Route::get('/attendance/download', [AttendanceController::class, 'download']);
    Route::post('/attendance/import', [AttendanceController::class, 'import']);
})->withoutMiddleware([VerifyCsrfToken::class]);