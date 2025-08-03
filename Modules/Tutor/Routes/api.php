<?php

use Illuminate\Support\Facades\Route;
use Modules\Tutor\Http\Controllers\StudentTutorWeeklyRoutinesController;
use Modules\Tutor\Http\Controllers\TutorDivisionChargesController;
use Modules\Tutor\Http\Controllers\TutorParentKidSessionController;
use Modules\Tutor\Http\Controllers\TutorProposalController;
use Modules\Tutor\Http\Controllers\{TutorController, TutorInvitationController};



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

Route::group(['prefix' => 'tutor', 'middleware' => ['auth:user']], function () {
    Route::post('/add-class-subject-details', [TutorController::class, 'addClassSubjectDetails']);
    Route::post('/remove-class-subject-details', [TutorController::class, 'removeClassSubjectDetails']);
    Route::post('/get-parent-exam-details', [TutorController::class, 'getParentExamDetails']);

    Route::get('nearby', [TutorController::class, 'findTutorsByPincode']);
    Route::get('/received-invitation', [TutorInvitationController::class, 'getReceivedInvitation']);
    Route::post('/accept-reject-invitation', [TutorInvitationController::class, 'acceptRejectInvitation']);

    Route::post('/division-charges-add', [TutorDivisionChargesController::class, 'store']);
    Route::get('/division-charges-show', [TutorDivisionChargesController::class, 'show']);

    Route::post('/weekly-routines-add', [StudentTutorWeeklyRoutinesController::class, 'store']);
    Route::post('/weekly-routines-update', [StudentTutorWeeklyRoutinesController::class, 'update']);
    Route::post('/weekly-routines-delete', [StudentTutorWeeklyRoutinesController::class, 'destroy']);
    Route::get('/weekly-routines', [StudentTutorWeeklyRoutinesController::class, 'index']);

    Route::post('/tutor-proposals/status-wise-data', [TutorProposalController::class, 'getTutorProposalsByStatus']);

    Route::get('/search', [TutorController::class, 'searchTutors']);

    Route::post('/tutor-parent-kid-session', [TutorParentKidSessionController::class, 'store']);
    Route::post('/get-tutor-parent-kid-session', [TutorParentKidSessionController::class, 'getTutorParentKidSession']);
    Route::post('/get-tutor-by-identification-id', [TutorController::class, 'getTutorByIdentificationId']);
});


