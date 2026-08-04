<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Chat\KnowledgeController;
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
//TechtinicChat用のページ
Route::get('/chat', function () {
    return view('techtinic.chat');
});
Route::get('/knowledge', function () {
    return view('knowledge.knowledge');
});
// 知識登録フォーム。ビューが $existingTags / $categories を参照するため、
// クロージャではなくコントローラ経由で表示する。
Route::get('/teach', [KnowledgeController::class, 'create']);
Route::post('/teach', [KnowledgeController::class, 'store']);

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
// 画像生成（/generate-icon, /generate-icon-page）は現在の構成では動作しないため
// 一旦ルートごと外している。復活させるには次が必要:
//   1. compose.yml で ./python_scripts をコンテナにマウントする
//      （現在は ./src しかマウントしておらず、スクリプトに到達できない）
//   2. php の Dockerfile に python3 と Pillow を追加する
//   3. PythonScriptController のパスを実際の配置に合わせる
//      （base_path('scripts/generate_icon.py') は存在しない）
