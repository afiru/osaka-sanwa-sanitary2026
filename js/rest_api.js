home_url = "http://sanwa-sanitary.sunplads-staging2.com/";
bace_json_url = home_url + "wp-json/wp/v2/";

//画像がない場合に出力する画像のURLを記入
var no_img_pass = "img/no_img.png";

//NEWアイコンを出すときの処理
var dateflug = 7; //何日前までを出すかの指定
var newicon = '<span class="new">NEW!</span>'; //画像のときは画像タグを挿入。
//
//ここから下はいじらない。
//日付取得
var formatDate = function (date, format) {
    if (!format) format = 'YYYY-MM-DD hh:mm:ss.SSS';
    format = format.replace(/YYYY/g, date.getFullYear());
    format = format.replace(/MM/g, ('0' + (date.getMonth() + 1)).slice(-2));
    format = format.replace(/DD/g, ('0' + date.getDate()).slice(-2));
    format = format.replace(/hh/g, ('0' + date.getHours()).slice(-2));
    format = format.replace(/mm/g, ('0' + date.getMinutes()).slice(-2));
    format = format.replace(/ss/g, ('0' + date.getSeconds()).slice(-2));
    if (format.match(/S/g)) {
        var milliSeconds = ('00' + date.getMilliseconds()).slice(-3);
        var length = format.match(/S/g).length;
        for (var i = 0; i < length; i++) format = format.replace(/S/, milliSeconds.substring(i, i + 1));
    }
    return format;
};
//日付加算
var dateDiff = function (date1, date2, interval) {
    var diff = date2.getTime() - date1.getTime();
    switch (interval) {
        case 'YYYY':
            var d1 = new Date(date1.getTime());
            var d2 = new Date(date2.getTime());
            d1.setYear(0);
            d2.setYear(0);
            var i;
            if (diff >= 0) {
                i = d2.getTime() < d1.getTime() ? -1 : 0;
            } else {
                i = d2.getTime() <= d1.getTime() ? 0 : 1;
            }
            return date2.getYear() - date1.getYear() + i;
            break;
        case 'MM':
            var d1 = new Date(date1.getTime());
            var d2 = new Date(date2.getTime());
            d1.setYear(0);
            d1.setMonth(0);
            d2.setYear(0);
            d2.setMonth(0);
            var i;
            if (diff >= 0) {
                i = d2.getTime() < d1.getTime() ? -1 : 0;
            } else {
                i = d2.getTime() <= d1.getTime() ? 0 : 1;
            }
            return ((date2.getYear() * 12) + date2.getMonth()) - ((date1.getYear() * 12) + date1.getMonth()) + i;
            break;
        case 'hh':
            return ~~(diff / (60 * 60 * 1000));
            break;
        case 'mm':
            return ~~(diff / (60 * 1000));
            break;
        case 'ss':
            return ~~(diff / 1000);
            break;
        default:
            return ~~(diff / (24 * 60 * 60 * 1000));
    }
};


//要素を送り、値があれば出力する
function output_tag(starttag, obj, closetag) {
    if (!obj) {
        list = "";
    } else {
        list = starttag + obj + closetag;
    }
    return list;
}

//単純に画像があれば出力、
function img_output(obj) {
    if (!obj) {
        list = "";
    } else {
        list = '<img src="' + obj + '">';
    }
    return list;
}

function img_output_type_none_tag(obj) {
    if (!obj) {
        list = "";
    } else {
        list = obj;
    }
    return list;
}


//画像があるかないかを判定し、なければノーイメージを出力する。(ブログのサムネイルなどで使用するといい。
function img_empty_thumbs(obj) {
    if (!obj) {
        list = '<img src="' + no_img_pass + '">';
    } else {
        list = '<img src="' + obj + '">';
    }
    return list;
}

//改行挿入
function nl2br(strings) {
    var res = strings.replace(/\r\n/g, "<br>");
    res = res.replace(/(\n|\r)/g, "<br>");
    return res;
}

//タグ削除
function req_tag(storing) {
    var storings = storing.replace(/<("[^"]*"|'[^']*'|[^'">])*>/g, '');
    return storings;
}

//ここから基本情報登録
//カスタマイザーのデータ登録
get_category_url = bace_json_url + "customizers/date/";
$.getJSON(get_category_url, function (custom_data) {
    //header
    $("#pc_logo_settings").append('<img src="' + custom_data['logo_image_url'] + '">');
    $("#open_sp").append(
        '<img id="off" class="" src="' + custom_data['sp_menu_open_image_url'] + '">\n\
        <img id="on" class="" src="' + custom_data['sp_menu_close_image_url'] + '">\n\
    ');
    $("#sp_logo_settings").append('<img src="' + custom_data['logo_image_url'] + '">');

    //footer
    $("#footer_log").append('<img src="' + custom_data['logo_image_url'] + '">');
    $("#copo_footer_info").append(custom_data['footer_txt']);
    $("#custom_address_pref").append(custom_data['address_setting']);
    //index
    $("#index_news_title").append(
        '<img class="pc_only" src="' + custom_data['index_pc_news_image_url'] + '">\n\
        <img class="sp_only" src="' + custom_data['index_sp_news_image_url'] + '">\n\
    ');
    $("#index_voice_title").append(
        '<img class="pc_only" src="' + custom_data['index_pc_voice_image_url'] + '">\n\
        <img class="sp_only" src="' + custom_data['index_sp_voice_image_url'] + '">\n\
    ');
});

//ナビなどの取得
get_nav_url = bace_json_url + "nav_data/";
$.getJSON(get_nav_url, function (nav_data) {
    $("#header-nav").append(nav_data['header_pc_top_01']);
    $("#sp_main_menu").append('<h2>Main Contents</h2>' + nav_data['min_contents_mene']);
    $("#pc_sidemenu").append('<h2>Main Contents</h2>' + nav_data['min_contents_mene']);
    $("#pc_bunner_menu").append(nav_data['min_contents_mene_bunner']);
    $("#footer_nav").append(nav_data['footer_last_menu']);
});



//slider用
get_slider_url = bace_json_url + "slider/?_embed";
$.getJSON(get_slider_url, function (slaid_date) {
    $.when(
        $.each(slaid_date, function (i, item) {
            img_thumbs = img_output(item._embedded['wp:featuredmedia'][0]['source_url']);
            $("#index_main_contents_slaider ul").append('<li>' + img_thumbs + '</li>');
        })).done(function () {
        $('#index_main_contents_slaider ul').bxSlider({
            auto: true,
            pause: 5000,
            speed: 1000,
            mode: 'horizontal',
            pager: true
        })
    });
});

//indexニュースフィード設定
get_post_news_url = bace_json_url + "posts/?categories=2&_embed&orderby=date&order=desc&per_page=5";
$.getJSON(get_post_news_url, function (news_posts_date) {
    $.each(news_posts_date, function (i, item) {
        var date = item.date;
        //本日の取得
        var dateObj = new Date();
        nowdate = formatDate(dateObj, 'YYYY/MM/DD');
        //投稿日の取得
        var post_date_dot = date.substr(0, 4) + '.' + date.substr(5, 2) + '.' + date.substr(8, 2);
        post_date = date.substr(0, 4) + '/' + date.substr(5, 2) + '/' + date.substr(8, 2);

        flugdate = dateDiff(new Date(post_date), new Date(nowdate));
        if (flugdate <= dateflug) {
            datelist = newicon + post_date_dot;
        } else {
            datelist = post_date_dot;
        }
        $("#index_news_list ul").append('<li><span class="date">' + datelist + '</span><a href="' + item.link + '"><span class="title">' + item.title.rendered + '</span></a></li>');
    });
});
//トピックスmore
get_news_cat = bace_json_url + "categories/?slug=news";
$.getJSON(get_news_cat, function (news_cat) {
    $("#index_news_list_link").append('<a href="' + news_cat[0].link + '">more…</a>');
});


//社員の声出力
get_posts_voice_url = bace_json_url + "posts/?categories=4&_embed&orderby=date&order=desc&per_page=3";
$.getJSON(get_posts_voice_url, function (voice_posts_date) {
    $.each(voice_posts_date, function (i, item) {
        img_thumbs = img_output(item._embedded['wp:featuredmedia'][0]['source_url']);
        $("#index_voice_list ul").append(
            '<li><a href="/category/voice/#voice_' + item.id + '" style="text-decoration:none;">' +
            output_tag('<div class="thumbs">', img_thumbs, '</div>') +
            output_tag('<div class="pref_box"><p class="yakusyoku">', item.post_meta['yakusyoku'], '</p>') +
            output_tag('<p class="">', item.excerpt.rendered, '</p></div>') + '</a></li>'
        );
    });
});
//社員の声more
get_voice_cat = bace_json_url + "categories/?slug=voice";
$.getJSON(get_voice_cat, function (voice_cat) {
    $("#index_voice_list_link").append('<a href="' + voice_cat[0].link + '">more…</a>');
});