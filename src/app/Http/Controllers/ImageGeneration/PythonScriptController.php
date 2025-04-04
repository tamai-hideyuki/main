<?php

namespace App\Http\Controllers\ImageGeneration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PythonScriptController extends Controller
{
    // 画像生成スクリプトを実行する
    public function generateIcon()
    {
        // 画像生成スクリプトのパス
        $pythonScriptPath = base_path('scripts/generate_icon.py'); // スクリプトのパス
        $command = "python3 $pythonScriptPath";  // Pythonスクリプトを実行するコマンド

        // Pythonスクリプトを実行
        $output = shell_exec($command);

        // 実行結果を返す
        if ($output) {
            return response()->json(['status' => 'success', 'message' => 'Icon generated successfully']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Failed to generate icon']);
        }
    }
}
