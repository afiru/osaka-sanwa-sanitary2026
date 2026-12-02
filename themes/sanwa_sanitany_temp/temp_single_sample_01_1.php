<?php

/**
 * Template Name: 商品紹介用
 * Template Post Type: post
 */
?>
<?php get_header(); ?>
<script>
    //ベースデータの記入
    home_url = "http://sanwa-sanitary.sunplads-staging2.com/";
    //jsonのベースとなるURL
    bace_json_url = home_url + "wp-json/wp/v2/";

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
    var base_category_slug = 'products';
    var base_moreimg = '<img src="/wp-content/themes/sanwa_sanitany_temp/img/products/more.png">';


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
        $("#main_page_contents #main_title_box").append('<img class="pc_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_03']) + '"><img class="sp_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_04']) + '">').hide().fadeIn(200);
    });

    get_posts = bace_json_url + "posts/<?php echo get_the_ID(); ?>";
    $.getJSON(get_posts, function(post_date) {
        $("#product_title").append('<span>' + post_date.title.rendered + '</span>').hide().fadeIn(50);
        $("#contener").append(post_date.content.rendered).hide().fadeIn(50);
        $("#contentsbox_slaider_box").append('<div id="slider"><div class="bg_img"><ul id="slider2" class="slider"></ul></div><div id="thumbs_box_slaider" class="bx-pager"></div></div>  ').hide().fadeIn(50);
        if (post_date.post_meta['product_thumbs_loop_imglinks'].length === 0) {} else {
            for (var num = 0; num < post_date.post_meta['product_thumbs_loop_imglinks'].length; num++) {
                $('ul#slider2').append('<li><img src="' + post_date.post_meta['product_thumbs_loop_imglinks'][num] + '"></li>');
                if (num == 0) {
                    $('div#thumbs_box_slaider').append('<a data-slide-index="' + num + '" href="" class="thumb-edge"><img src="' + post_date.post_meta['product_thumbs_loop_imglinks'][num] + '"></a>');
                } else {
                    $('div#thumbs_box_slaider').append('<a data-slide-index="' + num + '" href=""><img src="' + post_date.post_meta['product_thumbs_loop_imglinks'][num] + '"></a>');
                }
            }
            var slider = $('#slider2').bxSlider({
                auto: true,
                pause: 5000,
                speed: 1000,
                mode: 'horizontal',
                prevText: '<',
                nextText: '>',
                pager: true,
                pagerCustom: '.bx-pager'
            });
        }
    });
</script>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="category_header_main_thumbs"></div>
        <nav id="pankuzu"><?php if (function_exists('bcn_display')) {
                                bcn_display();
                            } ?></nav>
        <section id="main_page_contents" class="products_single_wapper">
            <h2 id="main_title_box"></h2>
            <div id="product_main_box">
                <h3 id="product_title"></h3>
                <div class="contentsbox">
                    <div id="contentsbox_slaider_box"></div>
                    <section id="contener"></section>
                </div>
            </div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<style>
    #pc_sidemenu #nav_cheack_products {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #pc_sidemenu #nav_cheack_products .icon_arrow::before {
        background: #0066CB !important;
    }

    #sp_main_menu #nav_cheack_products {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #sp_main_menu #nav_cheack_products .icon_arrow::before {
        background: #0066CB !important;
    }
</style>
<?php get_footer(); ?>