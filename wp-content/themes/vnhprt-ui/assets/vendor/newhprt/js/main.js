/**
 */
"use strict"; // 通用：弹框关闭

$(document).on('click', '.uc-alert .btn-close,.uc-alert .over-close,.uc-alert .js_cancle', function (event) {
  event.preventDefault();
  $(this).parents(".uc-alert").fadeOut('300', function () {
    $(this).removeClass('uc-show');
  });
}); // PC 项部搜索

$("body").on('click', '.header-pc .btn-search', function (event) {
  event.preventDefault();
  $(".uc-alert-search").fadeIn(300);
}); // PC 顶部语言切换

$("body").on('click', '.btn-language', function (event) {
  event.preventDefault();
  $(".alert-language").fadeIn(300);
}); // 回顶部

$("body").on('click', '.js_btnGoTop', function (event) {
  event.preventDefault();
  $("body,html").animate({
    scrollTop: 0
  }, 700);
}); // 移动菜单

function alertProductMove() {
  var type = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : 'in';

  if (type == 'in') {
    $(".alert-product .box").css("left", "-60%");
    $(".alert-product").css("display", "block");
    $(".alert-product .box").animate({
      'left': '0%'
    }, 200);
    $(".header-phone .btn-product").addClass('on');
  } else {
    $(".alert-product .box").animate({
      'left': '-60%'
    }, 200, function () {
      $(".alert-product").css("display", "none");
    });
    $(".header-phone .btn-product").removeClass('on');
  }
}

function alertMenuMove() {
  var type = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : 'in';

  if (type == 'in') {
    $(".alert-menu .box").css("right", "-60%");
    $(".alert-menu").css("display", "block");
    $(".alert-menu .box").animate({
      'right': '0%'
    }, 200);
    $(".header-phone .btn-menu").addClass('on');
  } else {
    $(".alert-menu .box").animate({
      'right': '-60%'
    }, 200, function () {
      $(".alert-menu").css("display", "none");
    });
    $(".header-phone .btn-menu").removeClass('on');
  }
}

$("body").on('click', '.header-phone .btn-menu', function (event) {
  event.preventDefault();
  alertProductMove('out');
  var type = $(this).hasClass("on") ? 'out' : 'in';
  alertMenuMove(type);
});
$("body").on('click', '.header-phone .btn-product', function (event) {
  event.preventDefault();
  alertMenuMove('out');
  var type = $(this).hasClass("on") ? 'out' : 'in';
  alertProductMove(type);
});
$("body").on('click', '.alert-menu .over-close,.alert-product .over-close', function (event) {
  event.preventDefault();
  alertMenuMove('out');
  alertProductMove('out');
}); // 子菜单

$("body").on('click', '.alert-menu .hasSubMenu>a', function (event) {
  event.preventDefault();

  var _this = $(this).parent();

  if (_this.hasClass('on')) {
    _this.find('.subMenu').slideUp(300);
  } else {
    _this.find('.subMenu').slideDown(300);

    _this.siblings().find('.subMenu').slideUp(300);
  }

  _this.toggleClass('on');
});
$("body").on('click', '.g-form .btn-eye', function (event) {
  event.preventDefault();
  var str = 'text';

  if ($(this).hasClass("on")) {
    str = "password";
  }

  $(this).toggleClass('on').siblings('.input').attr("type", str);
}); // tab切换

$("body").on('click', '.demoTest .filter .item', function (event) {
  event.preventDefault();

  if (!$(this).hasClass('on')) {
    $(this).addClass('on').siblings().removeClass('on');
    $('.demoTest .details .con').css({
      display: 'none'
    }).eq($(this).index()).css({
      display: 'block'
    });
  }
}); // 窗口变换

var oldW = $(window).width();
$(window).resize(function () {
  var newW = $(window).width();
  if (oldW != newW) {
    setTimeout(function () {
      //   location.reload();
      $("body,html").stop().animate({}).animate({
        scrollTop: 0
      }, 'slow');
    }, 30);
  }


}); // PC菜单背景

$(window).scroll(function (event) {
  var scrT = $(document).scrollTop();

  if (scrT > $(window).height()) {
    $(".header-pc").addClass('fixed');
    $(".header-phone").addClass('fixed');
  } else {
    $(".header-pc").removeClass('fixed');
    $(".header-phone").removeClass('fixed');
  }
});

function animateList(cls, timeAdd) {
  $(cls).find('.animate');
  var timer = 0;

  var _timeAdd = timeAdd || 300;

  for (var i = 0; i < $(cls).find('.animate').length; i++) {
    switch (Math.floor(Math.random() * 10) % 4) {
      case 0:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateY: -50
        }, 0).velocity({
          translateY: 0,
          opacity: 1
        }, 500);
        break;

      case 1:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateY: 50
        }, 0).velocity({
          translateY: 0,
          opacity: 1
        }, 500);
        break;

      case 2:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateX: -50
        }, 0).velocity({
          translateX: 0,
          opacity: 1
        }, 500);
        break;

      case 3:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateX: 50
        }, 0).velocity({
          translateX: 0,
          opacity: 1
        }, 500);
        break;

      case 4:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          scale: .5
        }, 0).velocity({
          scale: 1,
          opacity: 1
        }, 500);
        break;

      case 5:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          scale: 2
        }, 0).velocity({
          scale: 1,
          opacity: 1
        }, 500);
        break;

      case 6:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateY: 50,
          rotateY: -180,
          scale: 0.5
        }, 0).velocity({
          translateY: 0,
          opacity: 1,
          rotateY: 0,
          scale: 1
        }, 500);;
        break;

      case 7:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          rotateZ: -180,
          scale: 0.5
        }, 0).velocity({
          opacity: 1,
          rotateZ: 0,
          scale: 1
        }, 500);
        break;

      case 8:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateY: -50
        }, 0).velocity({
          translateY: 0,
          opacity: 1
        }, 500);
        break;

      case 9:
        $(cls).find('.animate').eq(i).delay(timer).velocity({
          translateY: -50
        }, 0).velocity({
          translateY: 0,
          opacity: 1
        }, 500);
        break;
    }

    timer += _timeAdd;
  }
}


/*20231206*/
function hy_SetCookie(name,value,shijian)
{
    var exp = new Date();    //new Date("December 31, 9998");
    exp.setTime(exp.getTime() + shijian);
    document.cookie = name + "="+ escape (value) + ";expires=" + exp.toGMTString();
}
function _hy_getCookie(name)
{
    var arr = document.cookie.match(new RegExp("(^| )"+name+"=([^;]*)(;|$)"));
    if(arr != null) return unescape(arr[2]); return null;
}
function _hy_cun_Cookie(name,value,days)
{
     var d = new Date();
     d.setTime(d.getTime()+(days * 24 * 60 * 60 * 1000));
     var expires = "expires=" + d.toUTCString();
     document.cookie = name + "=" + value + "; " + expires;
}


function hy_cun_Cookie(name, value, days) {
    var d = new Date();
    d.setTime(d.getTime() + (days*24*60*60*1000));
    var expires = "expires=" + d.toUTCString();
    document.cookie = name + "=" + encodeURIComponent(value) + "; " + expires + "; path=/; SameSite=Lax";
}

// 读取 Cookie
function hy_getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for(var i=0; i<ca.length; i++) {
        var c = ca[i].trim();
        if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length));
    }
    return null;
}