<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <p>トチサーチのご利用ありがとうございます。<br>
        SNSログインがなされましたので、SNSの情報を反映し以下の通り登録致しました。<br>
        以下の情報でもログインが可能です。
    </p>
    <br>
    <p>メールアドレス: {{$content->user->email }}</p>
    <p>パスワード: {{$content->password }}</p>
    <p>ログインURL: <a href="https://tochi-s.net/login">https://tochi-s.net/login</a></p>
    <br>
    <p>※なお万が一身に覚えのない場合は、お手数ですが運営事務局までご連絡をお願いたします。<br>
        →お問い合わせ <br>
        info@tochi-s.net
    </p>
    <p>———————————————————————</p>
    <p>サイトURL：<a href="https://tochi-s.net">https://tochi-s.net</a></p>
    <p> 【会社情報】<br>
        株式会社Beyond ets <br>
        〒984-0001 宮城県仙台市若林区鶴代町3-15 <br>
        TEL:050-3615-1795 <br>
        営業時間：平日 9時～18時 <br>
        ———————————————————————
    </p>

</body>

</html>
