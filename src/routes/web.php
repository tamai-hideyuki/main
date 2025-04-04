<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Chat\ChatDataController;
use App\Http\Controllers\Tetris\TetrisController;
use App\Http\Controllers\ImageGeneration\PythonScriptController;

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
//TechtinicChat用のページ
Route::get('/chat', function () {
    return view('techtinic.chat');
});
Route::get('/knowledge', function () {
    return view('knowledge.knowledge');
});
Route::get('/teach', function () {
    return view('knowledge.teach');
});


Route::get('/chat-data', [ChatDataController::class, 'index']);
Route::get('/chat-data-view', function(){
    return view('chat.data');
});

//-------------------------------------
// ゲーム関連のルート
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


//----------------------------------------
// 画像生成を実行するルート
Route::get('/generate-icon', [PythonScriptController::class, 'generateIcon']);
// アイコン生成ページを表示するルートを追加
Route::get('/generate-icon-page', function () {
    return view('imagegeneration.generate_icon');
});
