# OD Disable Random Redirect

存在しない URL にアクセスしたときに、WordPress が似た URL を推測してリダイレクトする動作を無効にします。

## インストール

[GitHub Releases](https://github.com/Olein-jp/od-disable-random-redirect/releases/latest) から `od-disable-random-redirect.zip` をダウンロードし、WordPress の「プラグインを追加」でアップロードして有効化します。WordPress 5.9 以上と PHP 7.4 以上が必要です。有効化後は WordPress のプラグイン画面で更新できます。

## リリース

プラグインヘッダーの `Version` を更新してコミットし、そのコミットに同じバージョンのタグを付けて push します。初回のタグは `1.0.0` または `v1.0.0` です。GitHub Actions がアップデーターを同梱した ZIP を作り、GitHub Releases に公開します。
