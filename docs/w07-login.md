W7 ログイン機能仕様書
1. 対象画面・URL・HTTPメソッド
機能	メソッド	URL
ユーザー登録画面	GET	/register
ユーザー登録処理	POST	/register
ログイン画面	GET	/login
ログイン処理	POST	/login
ログアウト処理	POST	/logout
2. 入力項目とバリデーション
ユーザー登録
name：必須、文字列、255文字以内
email：必須、メールアドレス形式、255文字以内、重複不可
password：必須、8文字以上、確認用パスワードと一致
ログイン
email：必須、メールアドレス形式
password：必須
3. エラーメッセージ
名前未入力：The name field is required.
メール未入力：The email field is required.
メール形式不正：The email field must be a valid email address.
メール重複：The email has already been taken.
パスワード未入力：The password field is required.
パスワード文字数不足：The password field must be at least 8 characters.
パスワード確認不一致：The password field confirmation does not match.
ログイン失敗：These credentials do not match our records.

※授業資料の仕様表に指定された文言がある場合は、そちらを優先する。

4. 処理成功時のリダイレクト先
ユーザー登録成功後：自動ログインして /entries へ移動する。
ログイン成功後：/entries へ移動する。
ログアウト成功後：/login へ移動する。
5. 未ログイン時のアクセス制御

未ログインユーザーが以下にアクセスした場合、/login にリダイレクトする。

GET /entries
POST /entries
GET /courses

ユーザーIDはフォームから送信せず、サーバー側の認証情報から取得する。

6. 受入テスト用チェックリスト
ユーザー登録
/registerを開くと登録画面が表示される。
正しい情報で登録するとユーザーが作成される。
登録後、自動ログインして/entriesに移動する。
usersテーブルにユーザーが保存される。
passwordがハッシュ化されて保存される。
名前を空欄にするとエラーになる。
不正なメールアドレスでは登録できない。
登録済みメールアドレスでは登録できない。
8文字未満のパスワードでは登録できない。
確認用パスワードが一致しないと登録できない。
ログイン
/loginを開くとログイン画面が表示される。
正しい情報でログインできる。
ログイン後、/entriesに移動する。
間違ったパスワードではログインできない。
未登録のメールアドレスではログインできない。
ログイン成功時にセッションが再生成される。
ログアウト・アクセス制御
ログアウトすると/loginに移動する。
ログアウト後に/entriesを開くと/loginに移動する。
未ログイン状態で/coursesを開くと/loginに移動する。
マルチユーザー
1人目のユーザーで授業を登録する。
2人目のユーザーで登録すると時間割が空で表示される。
2人目も1人目と同じ曜日・時限の授業を登録できる。
2人目の同じ曜日・時限に別の授業を登録するとエラーになる。
1人目で再ログインすると1人目の時間割だけが表示される。
usersテーブルでパスワードがハッシュ化されていることを確認する。
JOINを使ってユーザー名・曜日・時限・授業名を確認する。