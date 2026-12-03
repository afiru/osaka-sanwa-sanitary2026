//■メニュー表示アクション
$(function(){	
    $('#open_sp').on('click', function () {
        $("#sp_main_menu").slideToggle();
    });
});
//■menu画像の変更アクション
$(function(){
    $('#open_sp').on('click', function () {
        if($('#open_sp').hasClass('off')) {
            $(this).removeClass('off').addClass('on');
        }else {
            $(this).removeClass('on').addClass('off');;
        }
    });
});

var _ua = (function(u){
  return {
    Tablet:(u.indexOf("windows") != -1 && u.indexOf("touch") != -1 && u.indexOf("tablet pc") == -1) 
      || u.indexOf("ipad") != -1
      || (u.indexOf("android") != -1 && u.indexOf("mobile") == -1)
      || (u.indexOf("firefox") != -1 && u.indexOf("tablet") != -1)
      || u.indexOf("kindle") != -1
      || u.indexOf("silk") != -1
      || u.indexOf("playbook") != -1,
    Mobile:(u.indexOf("windows") != -1 && u.indexOf("phone") != -1)
      || u.indexOf("iphone") != -1
      || u.indexOf("ipod") != -1
      || (u.indexOf("android") != -1 && u.indexOf("mobile") != -1)
      || (u.indexOf("firefox") != -1 && u.indexOf("mobile") != -1)
      || u.indexOf("blackberry") != -1
  }
})(window.navigator.userAgent.toLowerCase());
if(_ua.Mobile){//繧ｹ繝槭�譎�    
    $(function(){
        $('a img').bind('touchstart', function() {
            $(this).attr('src', $(this).attr('src').replace('_off', '_on')).stop().fadeTo("slow", 1);
        });
        $('a img').bind('touchend', function() {
            $(this).attr('src', $(this).attr('src').replace('_on', '_off')).stop().fadeTo("slow", 1);
        });    
    });
}else {//笆�PC逕ｻ蜒上�繝帙ヰ繝ｼ繝√ぉ繝ｳ繧ｸ
    $(function(){
	$(function(){
            $('a img').hover(function(){
                $(this).attr('src', $(this).attr('src').replace('_off', '_on'));
                     }, function(){
                     if (!$(this).hasClass('currentPage')) {
                     $(this).attr('src', $(this).attr('src').replace('_on', '_off'));
                }
            });
	});
    });
    $(function(){
	$(function(){
            $('a span img').hover(function(){
                $(this).attr('src', $(this).attr('src').replace('_off', '_on'));
                     }, function(){
                     if (!$(this).hasClass('currentPage')) {
                     $(this).attr('src', $(this).attr('src').replace('_on', '_off'));
                }
            });
	});
    });
}

$(function(){
    $('a[href^="#"]').click(function(){
        var speed = 500;
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top;
        $("html, body").animate({scrollTop:position}, speed, "swing");
        return false;
    });
});
