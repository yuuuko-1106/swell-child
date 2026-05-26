# SWELL Child Theme（ポートフォリオ参考用）

WordPress テーマ [SWELL](https://swell-theme.com/) の子テーマです。キャリア（ポートフォリオ）ページのテンプレート・カスタム投稿・フロント実装の参考用として公開しています。

## 前提

- WordPress + 親テーマ **SWELL**（有料テーマ・本リポジトリには含めません）
- プラグイン例: Advanced Custom Fields（スキル・案件のカスタムフィールド）
- 本番ではテーマフォルダ名を `swell_child` にして配置してください（`style.css` の `Template: swell` に合わせるため）

## 構成

| パス | 内容 |
|------|------|
| `page-career.php` | 固定ページテンプレート「キャリアページ」 |
| `header-career.php` / `footer-career.php` | キャリアページ専用ヘッダー・フッター |
| `functions.php` | アセット読み込み、head メタ |
| `functions-site-post-*.php` | カスタム投稿 `skills` / `cases` |
| `parts/` | スキル一覧・案件一覧・ナビ・メタ |
| `assets/css/` `assets/js/` | キャリアページ用スタイル・JS |
| `assets/img/` | ページ用画像（サンプル） |

## 意図的に含めていないもの

- 親テーマ `swell/`（ライセンス・容量の都合）
- `assets/docs/` 配下の PDF（履歴書・職務経歴書）
- WordPress 本体・`wp-config.php`・DB・メディアライブラリの実データ

`page-career.php` 内の PDF リンクは本番用のパス例です。クローンしただけでは PDF は表示されません。

## ローカルでの確認

1. ローカル WordPress に SWELL をインストール
2. このリポジトリを `wp-content/themes/swell_child/` に配置
3. 外観 → テーマで子テーマを有効化
4. 固定ページを作成し、テンプレート「キャリアページ」を指定

## ライセンス

子テーマの PHP/CSS/JS は作者の実装です。親テーマ SWELL の利用・再配布条件は SWELL 公式の規約に従ってください。
