<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h4>トチサーチにて以下のユーザーが新規登録されました。</h4>
    <p>Email : {{$content['email']}}</p>
    <p>担当法人 :{{!empty($content['company_id']) && !empty($content['user_company']) ? $content['company_id'] . ':' . $content['user_company']  : '-' }}</p>
    <p>担当者指定 : {{ !empty($content['person_in_charge']) ? $content['person_in_charge'] : '-'}}</p>
    <br>
    <p>※ 必要に応じて管理画面にログインし、担当者を設定してください。</p>
    <a href="{{route('login')}}">{{route('login')}}</a>
</body>
</html>
