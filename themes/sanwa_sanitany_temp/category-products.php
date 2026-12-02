<?php get_header(); ?>
<script>
    //ベースデータの記入
    home_url = "http://sanwa-sanitary.co.jp/";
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
        $("#main_page_contents h2").append('<img class="pc_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_03']) + '"><img class="sp_only" src="' + img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_04']) + '">').hide().fadeIn(200);

        //子カテゴリーの抽出とそれぞれの一覧の出力
        get_category_loop_base_cat = bace_json_url + "categories/?orderby=id&order=asc&parent=" + page_top_date[0].id;
        //console.log(get_category_loop_base_cat);
        $.getJSON(get_category_loop_base_cat, function(loop_cat) {
            var ullistid = [];
            var categoriesid = [];
            for (var i = 0, len = loop_cat.length; i < len; i++) {
                ullistid.push('#category_' + loop_cat[i].slug);
                categoriesid.push(loop_cat[i].id);
                ul_idname = '#category_' + loop_cat[i].slug;
                ul_idname_new = 'category_' + loop_cat[i].slug;
                $("#product_main_box").append('<h3><span class="border_bottom">' + loop_cat[i].name + '</span></h3><ul id="' + ul_idname_new + '" class="products_loop_box"></ul>').hide().fadeIn(200);
            }
            for (var i = 0, len = categoriesid.length; i < len; i++) {
                get_post_list = bace_json_url + "posts/?_embed&categories=" + categoriesid[i];
                get_posts(ullistid[i], get_post_list);

            }
        });
    });

    //記事ページ
    function get_posts(ullistid, get_post_list) {
        $.getJSON(get_post_list, function(posts) {
            if (posts.length == 0) {} else {
                $.each(posts, function(i, item) {
                    $(ullistid).append(
                        '<li>\n\
                            <div class="more">\n\
                                <a href="' + item.link + '">' + base_moreimg + '</a>\n\
                            </div>\n\
                            <div class="thumbs"><a href="' + item.link + '">' + img_empty_thumbs(item._embedded['wp:featuredmedia'][0].source_url) + '</a></div>\n\
                            <div class="contents">' + exstring(item.excerpt.rendered) + '</div>\n\
                        </li>'
                    ).hide().fadeIn(100);
                });
            }
        });
    }
    //文字数チェック
    var cutFigure = '60'; // カットする文字数
    var afterTxt = ' …'; // 文字カット後に表示するテキスト
    //文字数制限解除
    function exstring(string) {
        textLength = string.length;
        textTrim = string.substr(0, (cutFigure));
        textTrim = textTrim + '...';
        return textTrim;
    }
</script>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="category_header_main_thumbs"></div>
        <nav id="pankuzu"><?php if (function_exists('bcn_display')) {
                                bcn_display();
                            } ?></nav>
        <section id="main_page_contents" class="products_cat_wapper">
            <h2></h2>
            <div id="product_main_box"></div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<style>
    <?php $page = get_post(get_the_ID());
    $slug = $page->post_name;

    ?>#pc_sidemenu #nav_cheack_products {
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