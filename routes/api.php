<?php

use App\Http\Controllers\Api\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Api\Admin\CompetitionController as AdminCompetitionController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CandidateController;
use App\Http\Controllers\Api\CompetitionController;
use App\Http\Controllers\Api\Organizer\CandidateController as OrganizerCandidateController;
use App\Http\Controllers\Api\Organizer\CompetitionController as OrganizerCompetitionController;
use App\Http\Controllers\Api\VoteController;
use App\Http\Middleware\SystemAdminMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', function (Request $request) {
   return response()->json(['error' => 'Non authentifié'], 401);
})->name("login");


Route::post('/login', [AuthController::class, 'login']);
Route::post('/twofactorcode-verify', [AuthController::class, 'verifyTwoFactorCode']);

Route::post('/vote/init', [VoteController::class, 'initPayment']);
Route::post('/fedapay/callback', [VoteController::class, 'fedapayCallback'])->name('fedapay.callback');

Route::get('/competitions/index', [CompetitionController::class, 'index']);
Route::get('/competitions/{id}/show', [CompetitionController::class, 'show']);

Route::get('/candidates/index', [CandidateController::class, 'index']);
Route::get('/candidates/{id}/show', [CandidateController::class, 'show']);


Route::middleware("auth:sanctum")->group(function () {
   
   Route::post('/logout', [AuthController::class, 'logout']);
   
   Route::apiResource('/organizer/competitions', OrganizerCompetitionController::class);
   Route::apiResource('/organizer/candidates', OrganizerCandidateController::class);
   
   Route::middleware([SystemAdminMiddleware::class])->group(function () {
      Route::apiResource('/admin/competitions', AdminCompetitionController::class);
      Route::apiResource('/admin/candidates', AdminCandidateController::class);
      Route::apiResource("/admin/users", UserController::class);
      Route::get("/admin/users/trashed", [UserController::class, 'trash']);
   });
});
