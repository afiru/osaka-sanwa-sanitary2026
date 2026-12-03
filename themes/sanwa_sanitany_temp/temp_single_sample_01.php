<?php

/**
 * Template Name: 新着情報用
 * Template Post Type: post
 */
?><?php get_header(); ?>
<script>
    //ベースデータの記入
    home_url = <?php echo wp_json_encode( home_url( '/' ) ); ?>;
    //jsonのベースとなるURL
    bace_json_url = <?php echo wp_json_encode( rest_url( 'wp/v2/' ) ); ?>;

    //画像がない場合に出力する画像のURLを記入
    var no_img_pass = "img/no_img.png";

    //NEWアイコンを出すときの処理
    var dateflug = 7; //何日前までを出すかの指定
    var newicon = '<span class="new">NEW!</span>'; //画像のときは画像タグを挿入。

    //ここから下はいじらない。
    //日付取得
    var formatDate = function(date, format) {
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
    var dateDiff = function(date1, date2, interval) {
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

    //ここ変更
    var base_category_slug = 'news';

    //パンくず取得
    var pankuzu = (function() {
        /*
            <?php if (function_exists('bcn_display')) {
                bcn_display();
            } ?>
            */
    }).toString().match(/[^]*\/\*([^]*)\*\/\}$/)[1].replace(/\n|\r/g, "");

    $("#pankuzu").append(pankuzu).hide().fadeIn(600);

    //カテゴリーデータの取得
    //https://sanwa-sanitani-afiru.c9users.io/wp-json/wp/v2/categories/?slug=products
    get_category_url = bace_json_url + "categories/?slug=" + base_category_slug;
    $.getJSON(get_category_url, function(page_top_date) {
        //カテゴリーの画像とコンテンツ内の画像出力
        $("#category_header_main_thumbs").append('<img class="pc_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_01']) + '"><img class="sp_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_02']) + '">').hide().fadeIn(200);
        $("#main_page_contents #news_title_only").append('<img class="pc_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_03']) + '"><img class="sp_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_04']) + '">').hide().fadeIn(200);
        $("#go_archives").append('<a href="' + page_top_date[0].link + '">一覧へ戻る</a>');
    });

    get_post_url = bace_json_url + "posts/" + <?php echo get_the_ID(); ?> + "/?_embed";
    $.getJSON(get_post_url, function(post_data) {
        post_date = post_data.date.substr(0, 4) + '.' + post_data.date.substr(5, 2) + '.' + post_data.date.substr(8, 2);
        $("#single_date").append('' + post_date + ' UP').hide().fadeIn(200);
        $("#news_title").append('<span class="title">' + post_data.title.rendered + '</span>').hide().fadeIn(200);
        $("#news_contents").append('<span class="title">' + post_data.content.rendered + '</span>').hide().fadeIn(200);
    });
</script>

<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="category_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents" class="news_single_wapper">
            <h2 id="news_title_only"></h2>
            <div id="news_main_box">
                <div id="news_main_box">
                    <p id="single_date"></p>
                    <h3 id="news_title"></h3>
                    <div id="news_contents"></div>
                </div>
                <div class="pager_single_news">
                    <ul id="pagenavi">
                        <li id="prev_single"><?php previous_post_link('%link', '<span class="arrow_back">< 前の記事</span>', true); ?></li>
                        <li id="next_single"><?php next_post_link('%link', '<span class="arrow_next">次の記事 ></span>', true); ?></li>
                    </ul>
                    <div id="go_archives"></div>
                </div>
            </div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>