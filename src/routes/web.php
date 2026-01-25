<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// 入力画面
Route::get('/', [ContactController::class, 'index'])->name('contact.index');
Route::post('/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');

// POSTで保存して、GETのthanksへリダイレクトする
Route::post('/thanks', [ContactController::class, 'store'])->name('contact.store');

// thanks表示用
Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::get('/confirm', function () {
    return redirect()->route('contact.index');});

// 管理画面（ログイン必須）
Route::middleware('auth')->prefix('admin')->group(function () {

    // ★ 管理画面
    Route::get('/', [AdminContactController::class, 'index'])
        ->name('admin');

    Route::get('/contacts', [AdminContactController::class, 'index'])
        ->name('admin.contacts.index');

    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])
        ->name('admin.contacts.destroy');
});

// エクスポート
Route::get('/export', [AdminContactController::class, 'export'])
    ->name('admin.export');