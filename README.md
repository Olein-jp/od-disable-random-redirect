# OD Disable Random Redirect

WordPress 7.2 で導入されたランダムコンテンツへのリダイレクトを無効化するプラグインです。オレインデザインの受託制作・保守サイトで、ランダムな記事への誘導が不要な場合に使うことを想定しています。

## 主な機能

- `/random/`、カテゴリー・タグ・投稿者・対象のカスタム投稿タイプ別のランダム URL、`?random` によるランダムリダイレクトを無効化します。
- 管理画面の「設定 → パーマリンク」から Random base の設定欄を非表示にします。

## 動作要件

- WordPress 7.2 以上
- PHP 7.4 以上

## インストール

1. GitHub Releases の配布用 ZIP をダウンロードします。 [od-disable-random-redirect.zip](https://github.com/Olein-jp/od-disable-random-redirect/releases/latest/download/od-disable-random-redirect.zip)
2. WordPress 管理画面の「プラグイン → 新規プラグインを追加 → プラグインのアップロード」を開きます。
3. ZIP を選び、「今すぐインストール」を押してからプラグインを有効化します。

サイト単位で有効化・無効化すると、そのサイトのリライトルールが自動で再生成されます。無効化後、ほかのプラグインなどが同じ機能を無効にしていなければ、WordPress 標準のランダムリダイレクトが復元されます。

## MU プラグインとして使う

1. 配布用 ZIP を展開します。
2. `od-disable-random-redirect.php` を `wp-content/mu-plugins/` の直下に置きます。ディレクトリが存在しない場合は作成してください。
3. 以下の手順でリライトルールを再生成します。

### リライトルールの再生成

MU プラグインではリライトルールの再生成が自動で行われないため、**ファイルを置いた直後と削除した直後**に、次のいずれかの方法で再生成します。

- 管理画面の「設定 → パーマリンク」を開き、設定値を変更せずに「変更を保存」を押します。
- WP-CLI で、WordPress のインストール先から次のコマンドを実行します。

  ```sh
  wp rewrite flush
  ```

## マルチサイト

ネットワーク全体で有効化・無効化する場合や、MU プラグインとして設置・削除する場合は、対象サイトごとに手動で再生成します。WP-CLI では `wp rewrite flush --url=https://example.com/site/` のようにサイトの URL を指定します。

## WordPress の既存機能への影響

公式フィルター `wp_enable_random_content_redirect` を使います。通常のパーマリンク、URL の推測による 404 リダイレクト、`WP_Query` の `orderby => 'rand'` は引き続き WordPress の標準どおりに動作します。`random` スラッグを持つ既存の固定ページは通常のルーティングで表示されます。

## 検証済み環境

WordPress 7.2 正式版、PHP 8.3.37、MariaDB のローカル環境で検証しました。

- ブロックテーマの Twenty Twenty-Five とクラシックテーマの Twenty Twenty-One
- 基本、投稿名、カスタムの各パーマリンク形式と、独自の Random base
- 通常プラグインでの有効化・無効化・再有効化と、MU プラグインでの配置・削除後の手動再生成
- ランダムリダイレクト、保存済みリライトルール、パーマリンク設定画面の Random base 項目の切り替え
- 通常の投稿・固定ページ・アーカイブ・カスタム投稿タイプ、REST API、`orderby => 'rand'`、`random` スラッグの固定ページ
- マルチサイトの2サイトで、サイト単位の切り替えと、ネットワーク切り替え後の手動再生成

WordPress Playground では、WordPress 7.2 と PHP 7.4.33 の組み合わせで MU プラグインの読み込み、リダイレクト機能の無効化、ランダム用リライトルールの生成停止を確認しました。

## リリース

プラグインヘッダーの `Version` と `readme.txt` の `Stable tag` をそろえ、コミットに同じバージョンのタグを付けて push すると、GitHub Actions が配布用 ZIP を作成します。

## 参考資料

- [WordPress 7.2 の Random Content Redirect の開発者向けノート](https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/)
- [wp_enable_random_content_redirect](https://developer.wordpress.org/reference/hooks/wp_enable_random_content_redirect/)
- [wp_is_random_content_redirect_enabled()](https://developer.wordpress.org/reference/functions/wp_is_random_content_redirect_enabled/)
- [flush_rewrite_rules()](https://developer.wordpress.org/reference/functions/flush_rewrite_rules/)
- [プラグインの有効化・無効化フック](https://developer.wordpress.org/plugins/plugin-basics/activation-deactivation-hooks/)
- [MU プラグイン](https://developer.wordpress.org/advanced-administration/plugins/mu-plugins/)
- [WordPress 7.2 のリライトルール生成コード](https://github.com/WordPress/WordPress/blob/7.2/wp-includes/class-wp-rewrite.php)

## ライセンス

[GPL-2.0-or-later](LICENSE)
