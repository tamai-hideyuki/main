import os
from PIL import Image, ImageDraw, ImageFont

def generate_icon(output_path):
    # 画像のサイズ
    width, height = 192, 192
    # 背景色
    background_color = (255, 255, 255)  # 白色
    # 文字色
    text_color = (0, 0, 0)  # 黒色
    # アイコンに表示するテキスト
    text = "This is MainPage !"

    # 画像作成
    img = Image.new('RGB', (width, height), background_color)
    draw = ImageDraw.Draw(img)

    # フォント設定（サイズを指定したフォント）
    try:
        # ここでフォントとサイズを指定する
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 15)  # サイズ60のフォント
    except IOError:
        # フォントが読み込めない場合、デフォルトフォントを使用
        font = ImageFont.load_default()

    # 文字サイズを計算
    bbox = draw.textbbox((0, 0), text, font=font)
    text_width = bbox[2] - bbox[0]
    text_height = bbox[3] - bbox[1]

    # 文字位置を画像の中央に設定
    text_position = ((width - text_width) // 2, (height - text_height) // 2)

    # テキスト描画
    draw.text(text_position, text, fill=text_color, font=font)

    # 出力ディレクトリが存在しない場合、作成
    os.makedirs(os.path.dirname(output_path), exist_ok=True)

    # 画像保存
    img.save(output_path)

# 出力パス（ディレクトリ部分を修正）
output_path = '/mnt/c/Users/hide2/MyProject\'s/main/src/public/images/icons/icon-192x192.png'
generate_icon(output_path)
