$(function(){

  var breakpoint = 991;

  $(window).on('scroll', function () {
    if (window.innerWidth > breakpoint) {

      var scrollH = document.documentElement.scrollHeight || document.body.scrollHeight; //ドキュメントの長さ
      var scrollV = scrollH　- window.innerHeight; //ウィンドウの高さを引くことで実際にスクロールする量を取得
      var windowY = window.pageYOffset;
      
      //   $('#pictures').style.backgroundPosition = (windowY / scrollV) * 100 +　"% 0";
      $('#pictures .list_picture li.toLeft').css('background-position', (windowY / scrollV) * 200 +　"% 0");
      $('#pictures .list_picture li.toRight').css('background-position', -(windowY / scrollV) * 200 +　"% 0");
      $('#pictures .list_picture li.toLeft2').css('background-position', ((windowY / scrollV) * 200 + 60) +　"% 0");

        // 高さ設定
      var h_feature = ($('#content1').outerHeight()) * 3 + 600;
      var h_inner = h_feature - ($('#content1').outerHeight()) - 200;
      var h_panel = $('.panel_test img').outerHeight();
      h_inner = $('#content1').outerHeight() * 2 + 300 + ($('#content1').outerHeight() - h_panel)/2 + 145;
      $('#feature').css('height', h_feature);
      $('#feature').find('.inner').css('height', h_inner);
      
      // スクロール位置を取得
      var scroll = $(window).scrollTop();
      var wh = $(window).height()
      
      var position_content1 = $('#content1').offset().top - 68;
      var position_content2 = $('#content2').offset().top - 68;
      var position_content3 = $('#content3').offset().top - 68;

      if (scroll + wh/2 > position_content3) {
        $('.panel_test').addClass('is-reverse2');
        $('.panel_test').removeClass('is-reverse');
      } else {
        $('.panel_test').addClass('is-reverse');
        $('.panel_test').removeClass('is-reverse2');
      }

      if (scroll + wh/2 > position_content2) {
        $('.panel_test').addClass('is-reverse');
        $('.panel_test').removeClass('is-surface');
      } else {
        $('.panel_test').addClass('is-surface');
        $('.panel_test').removeClass('is-reverse');
      }

      if (scroll + wh/2 > position_content1 + ($('#content1').outerHeight()/2)) {
        $('.panel_test').css('position', '-webkit-sticky');
        $('.panel_test').css('position', 'sticky');
        $('.panel_test').css('top', (window.innerHeight + 68 - $('.panel_test img').outerHeight())/2);
        $('.panel_test').css('transition', 'all 0.05s linear');
      } else {
        $('.panel_test').css('transition', 'none');
        $('.panel_test').css('position', 'sticky');
        $('.panel_test').css('top', '0');
      }

      ($('#content1').outerHeight() + $('.panel_test img').outerHeight())/2

      var position_pic = $('#pictures').offset().top;

      var obj = $('#overview_func');
      var bg_obj = $('#overview_func .bg_function');
      var pic_obj = $('#pictures ul');
      var tmp_h;

      obj.getBackgroundSize(function(arg){
        // arg.width と arg.heightに背景サイズが入ってくる
        tmp_h = ($('#pictures').outerHeight() - arg.height)/2 - 20;
        obj.css('height', 'calc(200vh - ' + tmp_h + 'px)');
      });


      if (scroll > position_pic - 68) {
        obj.css('background-position', 'center bottom');
        obj.css('background-attachment', 'scroll');
        // obj.css('transition', 'none');

      } else if (scroll > position_pic - 500) {
        obj.css('transition', 'all 1s ease');
        obj.css('transition', 'none');
        obj.css('background-attachment', 'fixed');
        // obj.addClass('isSmall');
        obj.css('background-size', (170 - (1 - (position_pic - scroll) / 500) * 110) + "%");
        bg_obj.addClass('clear')
        pic_obj.addClass('active');
        obj.css('background-position', 'center calc(50% + 68px)');
      } else {
        // obj.css('transition', 'all 3s linear');
        obj.css('background-attachment', 'fixed');
        obj.css('background-size', '170%');
        // obj.removeClass('isSmall');
        bg_obj.removeClass('clear')
        pic_obj.removeClass('active');
        obj.css('background-position', 'center calc(50% + 68px)');
      }

      // 背景画像のパララックス
      var target1 = $("#parallax-01");
      var targetPosOT1 = target1.offset().top;
      var target2 = $("#content1 .content_image .img_pc");
      var targetPosOT2 = target2.offset().top;
      var target3 = $("#content2 .content_image .img_pc");
      var targetPosOT3 = target3.offset().top;
      var target4 = $("#content3 .content_image .img_pc");
      var targetPosOT4 = target4.offset().top;
      var target5 = $("#overview_entry");
      var targetPosOT5 = target5.offset().top;
      var targetFactor = 0.4;
      var windowH = $(window).height();
      var scrollYStart1 = targetPosOT1 - windowH;
      var scrollYStart2 = targetPosOT2 - windowH;
      var scrollYStart3 = targetPosOT3 - windowH;
      var scrollYStart4 = targetPosOT4 - windowH;
      var scrollYStart5 = targetPosOT5 - windowH;

      var scrollY = $(this).scrollTop();
      if (scrollY > scrollYStart1) {
        target1.css('background-position-y', (scrollY - targetPosOT1) * targetFactor + 'px');
      } 
      if (scrollY > scrollYStart2) {
        target2.css('background-position-y', (scrollY - targetPosOT2) * targetFactor + 'px');
      } 
      if (scrollY > scrollYStart3) {
        target3.css('background-position-y', (scrollY - targetPosOT3) * targetFactor + 'px');
      }
      if (scrollY > scrollYStart4) {
        target4.css('background-position-y', (scrollY - targetPosOT4) * targetFactor + 'px');
      }
      if (scrollY > scrollYStart5) {
        target5.css('background-position-y', (scrollY - targetPosOT5) * targetFactor + 'px');
      }
    }
  });




  (function (factory) {
    if (typeof module === "object" && typeof module.exports === "object") {
      module.exports = factory(require("jquery"), window, document);
    }
    else {
      factory(jQuery, window, document);
    }
  }(function ($, window, document, undefined) {
    // CSSの各幅表記に対する正規表現
    var urlRegex = /url\(['"]*(.*?)['"]*\)/g;
  
    /**
     * コンストラクタ
     * @param element
     * @param optionsArg
     * @constructor
     */
    var GetBackgroundSize = function(element, callback){
      this.$element = $(element);
      this.backgroundSize = this.$element.css('background-size').split(' ');
      this.img = new Image();
      this.callback = callback.bind(element);
    };
  
    /**
     * サイズ最適化
     * @param origin
     * @param current
     * @param target
     * @returns {number}
     */
    GetBackgroundSize.prototype.size_optimization = function(origin, current, target){
      return target * (current/origin);
    };
  
    /**
     * 要素幅取得
     * @returns {boolean}
     */
    GetBackgroundSize.prototype.getBackgroundWidth = function() {
      var pxRegex = /px/, percentRegex = /%/;
  
      if (pxRegex.test(this.backgroundSize[0])) {
        this.width = parseInt(this.backgroundSize[0])
      }
      if (percentRegex.test(this.backgroundSize[0])) {
        this.width = this.$element.width() * (parseInt(this.backgroundSize[0]) / 100);
      }
      return (typeof this.width != 'undefined');
    };
  
    /**
     * 要素高さ取得
     * @returns {boolean}
     */
    GetBackgroundSize.prototype.getBackgroundHeight = function() {
      var pxRegex = /px/, percentRegex = /%/;
  
      // 背景高さ取得
      if (pxRegex.test(this.backgroundSize[1])) {
        this.height = parseInt(this.backgroundSize[1]);
      }
      if (percentRegex.test(this.backgroundSize[1])) {
        this.height = this.$element.height() * (parseInt(this.backgroundSize[1]) / 100);
      }
      return (typeof this.height != 'undefined');
    };
  
    /**
     * 生画像の情報を入手
     */
    GetBackgroundSize.prototype.getNaturalImageProperties = function(){
      var _this = this;
      this.img.onload = function () {
  
        if (typeof _this.width == 'undefined') {
          if (typeof _this.height != 'undefined') {
            _this.width = _this.size_optimization(this.naturalHeight, _this.height, this.naturalWidth);
          }else{
            _this.width = _this.$element.width();
          }
        }
  
        if (typeof _this.height == 'undefined') {
          if (typeof _this.width != 'undefined') {
            _this.height = _this.size_optimization(this.naturalWidth, _this.width, this.naturalHeight);
          }else {
            _this.height = _this.$element.height();
          }
        }
  
        if(_this.backgroundSize[0] == "cover") {
          /* 縦横比比較 */
          if(_this.$element.width()/_this.$element.height() > _this.width/_this.height){
            _this.width = _this.$element.width();
            _this.height = _this.size_optimization(this.naturalWidth, _this.width, this.naturalHeight);
          }else{
            _this.height = _this.$element.height();
            _this.width = _this.size_optimization(this.naturalHeight, _this.height, this.naturalWidth);
          }
        }
        _this.callback({width: _this.width, height: _this.height});
      };
  
      /* Call img.onload to refer natural size. */
      this.img.src = this.$element.css('background-image').replace(urlRegex, '$1');
    };
  
    /**
     * 初期化処理
     * @returns {{width: *, height: *}}
     */
    GetBackgroundSize.prototype.init = function(){
  
      // 高さおよび幅が両方与えられていたらそのままReturn
      var rst = [this.getBackgroundHeight(), this.getBackgroundWidth()];
  
      if(rst[0] && rst[1]) {
        this.callback({width: this.width, height: this.height});
        return;
      }
      return this.getNaturalImageProperties();
    };
  
    $.fn.getBackgroundSize = function (callback){
      return this.each(function(){
        new GetBackgroundSize(this, callback).init();
      });
    }
  }));
  
});