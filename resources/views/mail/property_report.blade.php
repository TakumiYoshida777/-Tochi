ユーザーからの物件報告がありました。<br>
物件ID：{{ $user['propertyID'] }} <br>
報告内容：{{ $user['select'] }} {{ $user['other'] }} <br>
報告者の連絡先：{{ $user['email'] }} <br>
<br>
[対象物件] <br>
住所 : {{ $user['propertyLocation'] }} <br>
価格 : {{ $user['propertyPrice'] }} <br>
土地面積 : {{ $user['propertyLand'] }} <br>
物件URL : {{ $user['propertyUrl'] }} <br>