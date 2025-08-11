<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::any('billsapi/verifylogin', [BillController::class, 'verifylogin']);

Route::middleware('auth.agent')->group(function () {
    Route::get('billsapi', [BillController::class, 'bill_index']);
    Route::any('billsapi/mytickets', [BillController::class, 'mytickets']);
    Route::any('billsapi/storeticket', [BillController::class, 'storeticket']);
    Route::any('billsapi/getAgentLastRecord', [BillController::class, 'getAgentLastRecord']);
    Route::any('billsapi/getCloseData', [BillController::class, 'getCloseData']);
    Route::post('billsapi/updatemyinsertedticket/{id}', [BillController::class, 'updateticket']);
    Route::post('billsapi/logout', [BillController::class, 'logout']);
});