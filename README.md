# Rotate Image Testing (Pygame to PHP/HTML5 移植版)

Pythonのゲーム制作ライブラリ「Pygame」で作成された画像の中心基準回転アニメーションを、Web標準技術（PHP + HTML5 Canvas + JavaScript）へと移植・最適化したWebアプリケーションです。
<img width="680" height="553" alt="スクリーンショット 2026-06-10 074236" src="https://github.com/user-attachments/assets/90747169-3cfd-426d-b4f0-c1801841e86d" />

## 🚀 特徴

- **中心基準の回転（`rot_center` の再現）**: Canvasの座標系を操作し、画像の中心を軸とした正確な回転と拡大縮小（zoom）を再現。
- **ハイパフォーマンス**: `requestAnimationFrame` を採用し、ブラウザの描画レートに合わせた滑らかな60FPSアニメーションを実現。
- **バックエンド連携**: PHPによる画像ファイルの存在チェック機能を搭載し、アセット管理の安全性を向上。

## 🛠️ 開発環境 / 技術スタック

- **Backend**: PHP 7.4+ / 8.x
- **Frontend**: HTML5 Canvas, CSS3, JavaScript (Vanilla JS)
- **動作環境**: XAMPP / Apache 等のローカルWebサーバー環境

## 📂 フォルダ構成

```text
php_code/
├── 3d.php          # メインのプログラムファイル（PHP/HTML/JS一体型）
├── pin0.png        # 回転させる画像アセット
└── README.md       # 本ドキュメント
💻 起動方法 (XAMPPを使用する場合)ファイルの配置XAMPPの公開ディレクトリ（例: C:\xampp\htdocs\php_code）に 3d.php と画像ファイル pin0.png を配置します。サーバーの起動「XAMPP Control Panel」を開き、Apache の 「Start」 ボタンをクリックして起動（緑色にする）します。ブラウザでアクセス以下のURLにアクセスすると、アニメーションが開始されます。http://localhost/php_code/3d.php📝 オリジナル（Pygame版）からの変更・改良点機能元のPygame版移植後のWeb版 (HTML5/JS)描画領域pygame.display.set_mode((500, 400))<canvas width="500" height="400">中心回転pygame.transform.rotozoomctx.translate + ctx.rotate + ctx.scale画面クリアSURFACE.fill((0, 0, 0))ctx.clearRect(0, 0, width, height)ループ制御while True + FPSCLOCK.tick(30)requestAnimationFrame(mainLoop) (可変/60FPS駆動)ファイル検証なし（エラーで強制終了）PHPの file_exists によるエラーハンドリングを追加Created by You in 2026.
