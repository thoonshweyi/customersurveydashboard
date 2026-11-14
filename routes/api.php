<?php

use App\Http\Controllers\Api\BranchesController;
use App\Http\Controllers\Api\FormsController;
use App\Http\Controllers\Api\RespondersController;
use App\Http\Controllers\Api\SurveyResponsesController;
use App\Http\Controllers\Api\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource("forms",FormsController::class,["as"=>"api"]);
Route::get("/formsreport/{id}",[FormsController::class,"report"]);
Route::apiResource("surveyresponses",SurveyResponsesController::class,["as"=>"api"]);
Route::get("/surveyresponsesdashboard/{form_id}",[SurveyResponsesController::class,"dashboard"]);
Route::get("/branchesdashboard",[BranchesController::class,"dashboard"]);

Route::get("/branches",[BranchesController::class,"index"]);

Route::get("/usersdashboard",[UsersController::class,"dashboard"]);
Route::get("/formsdashboard",[FormsController::class,"dashboard"]);
Route::get("/formsmaindashboard",[FormsController::class,"maindashboard"]);
Route::get("/respondersdashboard",[RespondersController::class,"dashboard"]);
Route::get("/surveyresponsesgetdashboarddata",[SurveyResponsesController::class,"getdashboarddata"]);



