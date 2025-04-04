<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Chat\ChatDataController;
use App\Http\Controllers\Tetris\TetrisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| このファイルでは、Webアプリケーションのページ表示やリソース配信のルートを
| 定義しています。各ルートはビューの表示、コントローラーの呼び出し、または
| ファイルの配信を行います。
|
*/

// トップページ
Route::get('/', function () {
    return view('welcome');
});

//-------------------------------------
// メインページ
Route::get('/main', function () {
    return view('main.index');
});

//-------------------------------------
// TechtinicChat 関連のルート
Route::get('/techtinic', function () {
    return view('techtinic.chat');
});

// TechtinicChat 用の JavaScript ファイル配信
Route::get('/techtinic/indexedDBUtil.js', function () {
    $path = resource_path('views/techtinic/indexedDBUtil.js');
    if (!File::exists($path)) {
        abort(404);
    }
    $content = File::get($path);
    return Response::make($content, 200, [
        'Content-Type' => 'application/javascript'
    ]);
});

// TechtinicChat のデータ表示用ページと API
Route::get('/techtinic-data-view', function () {
    return view('techtinic.data');
});
Route::get('/techtinic-data', [ChatDataController::class, 'index']);

//-------------------------------------
// ゲーム関連のルート
// ゲームトップページ
Route::get('/game', function () {
    return view('game.index');
});

// テトリス用ページ（表示とスコア送信）
Route::get('/tetris', [TetrisController::class, 'index']);
Route::post('/tetris/score', [TetrisController::class, 'storeScore']);

//-------------------------------------
// ECサイト関連のルート
Route::get('/ec', function () {
    return view('ec.index');
});

//-------------------------------------
// お気に入り用ページ
Route::get('/url', function () {
    return view('url.index');
});
