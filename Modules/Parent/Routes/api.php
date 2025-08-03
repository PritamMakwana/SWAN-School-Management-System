<?php

use Illuminate\Support\Facades\Route;
use Modules\Parent\Http\Controllers\TutorProposalController;
use Modules\Parent\Http\Controllers\{ParentController, ParentExamsStudentsSubjectsMarkingController, ParentInvitationController, ParentStudentTutorWeeklyRoutineController};
use Modules\Parent\Http\Controllers\ParentExamApiController;
/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::group(['prefix' => 'parent', 'middleware' => ['auth:user']], function () {
    Route::post('/add-student-details', [ParentController::class, 'addStudentDetails']);
    Route::post('/update-student-details', [ParentController::class, 'updateStudentDetails']);
    Route::get('/remove-student-details/{id}', [ParentController::class, 'removeStudentDetails']);
    Route::post('/tutor-proposals', [ParentController::class, 'tutorProposals']);
    Route::get('/sent-invitation', [ParentInvitationController::class, 'parentSentInvitation']);

    Route::post('/tutor-proposals/update', [TutorProposalController::class, 'updateTutorProposal']);
    Route::post('/tutor-proposals/status-wise-data', [TutorProposalController::class, 'getParentTutorProposalsByStatus']);
    Route::post('/tutor-proposals/unhire', [TutorProposalController::class, 'unhireTutor']);

    Route::get('/weekly-routines', [ParentStudentTutorWeeklyRoutineController::class, 'index']);
});

Route::post('parent/get-children-by-tutor-id', [ParentController::class, 'getChildrenByTutorId']);

Route::group(['prefix' => 'parent-exams', 'middleware' => ['auth:user']], function () {
    Route::get('get', [ParentExamApiController::class, 'index']);
    Route::post('create', [ParentExamApiController::class, 'createOrUpdate']);
    Route::post('update', [ParentExamApiController::class, 'createOrUpdate']);
    Route::post('delete', [ParentExamApiController::class, 'delete']);
});

Route::group(['prefix' => 'parent-exams-students-subjects-marking', 'middleware' => ['auth:user']], function () {
    Route::get('get', [ParentExamsStudentsSubjectsMarkingController::class, 'index']);
    Route::post('store', [ParentExamsStudentsSubjectsMarkingController::class, 'store']);
    Route::post('update', [ParentExamsStudentsSubjectsMarkingController::class, 'update']);
    Route::post('search', [ParentExamsStudentsSubjectsMarkingController::class, 'search']);
});
