<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShipmentController;

// 🌟 トップページ（/）にアクセスしたら、一覧画面（indexメソッド）を走らせる
Route::get('/', [ShipmentController::class, 'index'])->name('shipments.index');

// インポート画面を表示するルート
Route::get('/import', [ShipmentController::class, 'showImportForm'])->name('import.form');
// ファイルがアップロードされたときに処理を走らせるルート
Route::post('/import', [ShipmentController::class, 'import'])->name('import.process');

// ステータス更新用のルート（データの更新なので PATCH を使用）
Route::patch('/shipments/{id}/status', [ShipmentController::class, 'updateStatus'])->name('shipments.updateStatus');

//全データ削除
Route::delete('/shipments/destroy-all', [ShipmentController::class, 'destroyAll'])->name('shipments.destroyAll');