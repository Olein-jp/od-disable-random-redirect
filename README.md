# OD Disable Random Redirect

WordPress 7.2 で導入されたランダムコンテンツへのリダイレクトを無効化するプラグインです。オレインデザインの受託制作・保守サイトで、ランダムな記事への誘導が不要な場合に使うことを想定しています。

## 動作要件

- WordPress 7.2 以上
- PHP 7.4 以上

## 通常のプラグインとして使う

1. [GitHub Releases](https://github.com/Olein-jp/od-disable-random-redirect/releases) から `od-disable-random-redirect.zip` を取得します。
2. 管理画面の「プラグイン → 新規プラグインを追加 → プラグインのアップロード」で ZIP をアップロードし、有効化します。

有効化すると、`/random/`、カテゴリー・タグ・投稿者・対象のカスタム投稿タイプ別のランダム URL、`?random` によるランダムリダイレクトが無効になります。「設定 → パーマリンク」の「Random base」も表示されなくなります。

有効化と無効化の際に、対象サイトのリライトルールをソフトフラッシュします。無効化後、ほかのプラグインなどが同じ機能を無効にしていなければ、WordPress 標準のランダムリダイレクトが復元されます。

## MU プラグインとして使う

ZIP を展開し、`od-disable-random-redirect.php` を `wp-content/mu-plugins/` の直下に置きます。ディレクトリが存在しない場合は作成してください。

MU プラグインは配置・削除時に通常の有効化・無効化フックが実行されないため、**ファイルを置いた直後と削除した直後**にリライトルールを手動で再生成してください。「設定 → パーマリンク」で「変更を保存」を押すか、WP-CLI で次を実行します。

```sh
wp rewrite flush
```

## マルチサイト

サイトごとに通常のプラグインとして有効化・無効化すると、そのサイトのリライトルールが再生成されます。ネットワーク全体で有効化・無効化する場合や、MU プラグインとして設置・削除する場合は、対象となる各サイトで手動で再生成してください。WP-CLI では `wp rewrite flush --url=<サイトURL>` としてサイトを指定できます。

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
