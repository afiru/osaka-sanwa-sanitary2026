<?php get_header(); ?>
<script async>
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

    var pankuzu = (function() {
        /*
            <?php if (function_exists('bcn_display')) {
                bcn_display();
            } ?>
            */
    }).toString().match(/[^]*\/\*([^]*)\*\/\}$/)[1].replace(/\n|\r/g, "");
    get_page_url = bace_json_url + "pages/" + <?php echo get_the_ID(); ?> + "/?_embed";
    $.getJSON(get_page_url, function(index_list) {
        cheackslug = '#nav_cheack_' + index_list.slug;
        console.log(cheackslug);
        $(cheackslug).addClass('active');
        $("#page_header_main_thumbs").append('<img class="pc_only" src="' + index_list.post_meta['page_top_pc_imglinks'] + '"><img class="sp_only" src="' + index_list.post_meta['page_top_sp_imglinks'] + '">').hide().fadeIn(600);
        $("#pankuzu").append(pankuzu).hide().fadeIn(600);
        $("#main_page_contents").append(index_list.content.rendered).hide().fadeIn(600);
        $("#main_page_contents").addClass("page_" + index_list.slug);
    });
</script>
<style>
    <?php $page = get_post(get_the_ID());
    $slug = $page->post_name; ?>#pc_sidemenu #nav_cheack_<?php echo $slug; ?> {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #pc_sidemenu #nav_cheack_<?php echo $slug; ?>.icon_arrow::before {
        background: #0066CB !important;
    }

    #sp_main_menu #nav_cheack_<?php echo $slug; ?> {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #sp_main_menu #nav_cheack_<?php echo $slug; ?>.icon_arrow::before {
        background: #0066CB !important;
    }
</style>
<?php remove_filter('the_content', 'wpautop'); ?>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="page_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents"></section>
    </div>
    <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>