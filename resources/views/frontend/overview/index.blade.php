@extends('frontend._base.app')
@section('title', 'トチサーチとは？')
@section('description', '')
@section('page')
<main class="overview">
    <div class="top">
        <div id="parallax-01" class="right">
        </div>
        <div class="left">
            <img class="img_logo" src="{{asset('static/overview/images/overview/overview_logo.svg')}}" alt="トチサーチ">
            <p>他社では非公開の情報も多数掲載。<br>宮城県に特化した土地検索サービス。</p>
            <img class="img_system" src="{{asset('static/overview/images/overview/system_image.png')}}" alt="トチサーチ検索画像">
            @if (Auth::guard('user')->user() == null)
            <a href="{{route('signup')}}" class="btn_entry">新規登録</a>
            <a href="{{route('frontend.map')}}" class="btn_entry use">会員登録せずに利用</a>
            @endif
        </div>
    </div>

    <div id="feature" class="feature">
      <h2 class="title">トチサーチの特徴</h2>
      <div class="inner">

        <div class="panel_test is-surface pc">
          <img class="img_panel card1" src="{{asset('static/overview/images/overview/feature_item1.png')}}" alt="検索イメージ1">
          <img class="img_panel card2" src="{{asset('static/overview/images/overview/feature_item2.png')}}" alt="検索イメージ2">
          <img class="img_panel card3" src="{{asset('static/overview/images/overview/feature_item3.png')}}" alt="検索イメージ3">
        </div>

        <div id="content1" class="content">
          <div class="content_image">
            <div class="img_pc pc"></div>
            <img class="sp" src="{{asset('static/overview/images/overview/feature_content1_sp.jpg')}}" alt="ユーザーイメージ1">
            <div class="content_panel sp">
              <img class="img_panel" src="{{asset('static/overview/images/overview/feature_item1.png')}}" alt="検索イメージ1">
            </div>
          </div>
          <div class="content_text">
            <div class="sub_title">宮城特化だからできる掲載件数<br>⾮公開の⼟地情報も多数</div>
            <p class="text">
              地元不動産の情報を網羅し、宮城県内の土地情報を多数掲載中。<br>また、独自ルートから非公開情報を入手し、どこよりも早く情報をお届けしています。
            </p>
          </div>
        </div>
        <div id="content2" class="content">
          <div class="content_image">
            <div class="img_pc pc"></div>
            <img class="sp" src="{{asset('static/overview/images/overview/feature_content2_sp.jpg')}}" alt="ユーザーイメージ2">
            <div class="content_panel content_panel2 sp">
              <img class="img_panel" src="{{asset('static/overview/images/overview/feature_item2.png')}}" alt="検索イメージ2">
            </div>
          </div>
          <div class="content_text">
            <div class="sub_title">シンプルかつわかりやすい画⾯<br>地図上から⼟地情報が見られる</div>
            <p class="text">
              ポータルサイトのような重複物件の表示がなく、物件情報がひと目でわかります。<br>また、詳細住所まで確認出来るため、問い合わせの手間がなく、効率的な物件探しが可能です。
            </p>
          </div>
        </div>
        <div id="content3" class="content">
          <div class="content_image">
            <div class="img_pc pc"></div>
            <img class="sp" src="{{asset('static/overview/images/overview/feature_content3_sp.jpg')}}" alt="ユーザーイメージ1">
            <div class="content_panel sp">
              <img class="img_panel" src="{{asset('static/overview/images/overview/feature_item3.png')}}" alt="検索イメージ3">
            </div>
          </div>
          <div class="content_text">
            <div class="sub_title">気になる市町村を登録しておく<br>だけで新着の⼟地をお知らせ</div>
            <p class="text">
              気になるエリアは事前に登録しておき、あとは待つだけ。<br>新着情報をお客様にタイムリーにお届けします。
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="move_block">
      <div id="overview_func" class="function">
        <div class="bg_function">
          <div class="function_box">
            <div class="inner">
              <h2 class="title">トチサーチの機能一覧</h2>
              <div class="list">
                <div class="item">
                  <div class="sub_title">
                    <img src="{{asset('static/overview/images/overview/num_1.svg') }}" alt="01">
                    <p class="title_text">お気に入り機能</p>
                  </div>
                  <p class="text">
                    気になる物件をとりあえず登録しておき、あとでいつでも見ることが出来る便利機能です。<br>
                    あとでじっくり比較・検討出来ます。
                  </p>
                </div>
                <div class="item">
                  <div class="sub_title">
                    <img src="{{asset('static/overview/images/overview/num_2.svg') }}" alt="02">
                    <p class="title_text">検索条件の保存</p>
                  </div>
                  <p class="text">
                    一度検索した条件を保存しておき、次に検索するときは、保存した検索条件を利用するだけ。再入力の手間を省くことが出来ます。
                  </p>
                </div>
                <div class="item">
                  <div class="sub_title">
                    <img src="{{asset('static/overview/images/overview/num_3.svg') }}" alt="03">
                    <p class="title_text">閲覧履歴</p>
                  </div>
                  <p class="text">
                    以前に閲覧した物件をチェックできる機能。「前に見たあの物件がもう一度見たい」というときもすぐに確認でき、探す手間が省けます。
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="pictures" class="pictures">
        <ul class="list_picture pc">
          <li class="toLeft"></li>
          <li class="toRight"></li>
          <li class="toLeft2"></li>
        </ul>
        <div class="image_pc sp">
          <img src="{{asset('static/overview/images/overview/image_pc.png') }}" alt="検索イメージ画像">
        </div>
      </div>
    </div>
    
    <div class="voices">
        <h2 class="title">お客様の声</h2>
        <div class="inner">
            <div class="list">
                <div class="voice">
                    <img class="img_voice" src="{{asset('static/overview/images/overview/voice1.png') }}" alt="イメージ画像1">
                    <div class="title">子育てや仕事で時間がなくても<br>効率的な物件探しが可能に</div>
                    <p class="text">
                        普段忙しく物件探しに時間をさけないため、エリア登録機能を使っています。他には出ていない情報がいち早く自動的に届くため、効率的に物件探しが出来ています。
                    </p>
                </div>
                <div class="voice">
                    <img class="img_voice" src="{{asset('static/overview/images/overview/voice2.png') }}" alt="イメージ画像2">
                    <div class="title">充実の物件情報量<br>なのにシンプルで使いやすい</div>
                    <p class="text">
                        宮城県内の情報かつポータルサイトのような重複物件の表示がないため、検索の手間が省けて使いやすいです。県内特化で情報が充実しているのもありがたいです。
                    </p>
                </div>
                <div class="voice">
                    <img class="img_voice" src="{{asset('static/overview/images/overview/voice3.png') }}" alt="イメージ画像3">
                    <div class="title">非公開物件数が豊富<br>一般公開前の土地が探せる</div>
                    <p class="text">
                        ポータルサイトで気になる土地を問い合わせても、申込がはいっているものばかり…。トチサーチの情報は未公開情報の数が多く、複数の中から気に入った土地を見つけることが出来ました。
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="overview_entry" class="entry sp_display">
        <div class="bg_entry">
            <div class="left">
                <div class="title">宮城の土地を探してみよう</div>
                <div class="sub_title">1分でかんたん無料登録！</div>
                <img class="img_system" src="{{asset('static/overview/images/overview/entry_image.png') }}" alt="トチサーチ検索画像">
                <a href="" class="btn_entry">新規登録</a>
            </div>
            <div class="right">
            </div>
        </div>
    </div>

    <div class="links">
        <a href="https://house-rank.jp/miyagi/" class="btn_link" target="_blank" rel="noopener">
            <img class="logo" src="{{asset('static/overview/images/overview/tateru_logo1.svg')}}" alt="建てるジャーナル">
            <img class="pic1" src="{{asset('static/overview/images/overview/tateru_image1.png')}}" alt="">
        </a>
        <a href="https://tateru.info/" class="btn_link" target="_blank" rel="noopener">
            <img class="logo" src="{{asset('static/overview/images/overview/tateru_logo2.svg')}}" alt="建てる窓口">
            <img class="pic2" src="{{asset('static/overview/images/overview/tateru_image2.jpg')}}" alt="">
        </a>
    </div>

</main>
@endsection

@push('css')
    <link rel="stylesheet" href="{{asset('static/overview/css/reset.css')}}">
    <link rel="stylesheet" href="{{asset('static/overview/css/style.css')}}">
@endpush

@push('js')
    <script src="{{asset('static/overview/js/index.js')}}"></script>
@endpush
