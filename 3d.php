<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rotate Image Testing (PHP/HTML5)</title>
    <style>
        body {
            background-color: #111;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
            font-family: sans-serif;
        }
        canvas {
            background-color: #000;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>

<?php
// PHP側で画像ファイルの存在チェックなどのバックエンド処理を行う
$image_path = 'pin0.png';

if (!file_exists($image_path)) {
    // 画像がない場合はダミー画像（PHPのGDライブラリ等で作るか、エラー表示）
    echo "<p style='color: red;'>エラー: {$image_path} が見つかりません。同じディレクトリに配置してください。</p>";
    exit;
}
?>

<canvas id="stage" width="500" height="400"></canvas>

<script>
const canvas = document.getElementById('stage');
const ctx = canvas.getContext('2d');

// 画像の読み込み（PHPからパスを渡す）
const ballImage = new Image();
ballImage.src = "<?php echo $image_path; ?>";

// パラメータ設定 (Pygameの変数を移植)
let theta = 0.05;       // 初期角度
const deltaTheta = 0.4; // 1フレームあたりの回転角（度数法）
const zoom = 0.6;       // 拡大縮小率
const posX = 200;       // 回転中心のX座標
const posY = 200;       // 回転中心のY座標

// 画像の中心を基準に回転・描画する関数 (Pygameのrot_centerに相当)
function rotCenter(img, x, y, angleDegree, scale) {
    ctx.save(); // 現在の状態を保存

    // 1. 原点を回転の中心（x, y）に移動
    ctx.translate(x, y);
    
    // 2. JavaScriptの回転はラジアン単位なので変換して回転
    ctx.rotate(angleDegree * Math.PI / 180);
    
    // 3. スケール（拡大・縮小）の適用
    ctx.scale(scale, scale);
    
    // 4. 画像の中心が原点(0,0)にくるようにずらして描画
    ctx.drawImage(img, -img.width / 2, -img.height / 2);

    ctx.restore(); // 状態を元に戻す
}

// メインループ（Pygameの while True + FPSCLOCK に相当）
function mainLoop() {
    // 画面のクリア (Pygameの SURFACE.fill((0,0,0)) に相当)
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // 角度の更新
    theta += deltaTheta;

    // 画像の描画
    if (ballImage.complete) { // 画像の読み込みが完了しているか確認
        rotCenter(ballImage, posX, posY, theta, zoom);
    }

    // ブラウザの描画タイミング（約60FPS、または画面のリフレッシュレート）に合わせてループ
    requestAnimationFrame(mainLoop);
}

// 画像の読み込みが完了したらアニメーションを開始
ballImage.onload = () => {
    requestAnimationFrame(mainLoop);
};
</script>

</body>
</html>
