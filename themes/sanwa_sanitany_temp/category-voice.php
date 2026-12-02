<?php get_header(); ?>
<script>
    //ここ変更
    var base_category_slug = 'voice';
    
    var base_moreimg = '<img src="/wp-content/themes/sanwa_sanitany_temp/img/products/more.png">';
    
    
    //パンくず取得
    var pankuzu = (function() {/*
    <?php if(function_exists('bcn_display')) { bcn_display(); }?>
    */}).toString().match(/[^]*\/\*([^]*)\*\/\}$/)[1].replace(/\n|\r/g, "");
    
    $("#pankuzu").append(pankuzu).hide().fadeIn(600);
   
    //カテゴリーデータの取得
    //https://sanwa-sanitani-afiru.c9users.io/wp-json/wp/v2/categories/?slug=products
    get_category_url = bace_json_url + "categories/?slug=" + base_category_slug;
    $.getJSON( get_category_url, function(page_top_date) {
        //カテゴリーの画像とコンテンツ内の画像出力
        $("#category_header_main_thumbs").append('<img class="pc_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_01']) +'"><img class="sp_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_02']) +'">').hide().fadeIn(0);
        $("#main_page_contents h2").append('<img class="pc_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_03']) +'"><img class="sp_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_04']) +'">').hide().fadeIn(0);
    });

    //一覧取得
    get_posts_url = bace_json_url + "posts/?categories=4";
    $.when(        
        $.getJSON( get_posts_url, function(posts_date) {
            $.each(posts_date, function(i, item) {
                //$("#voice_main_box").append('<a id="voice_' + item.id + '" name="voice_' + item.id + '"></a><h3><span class="bottoms">'+ item.post_meta['yakusyoku'] + '</span></h3><section id="voice_contents_wapper" class="contents_' + item.id + '">' + item.content.rendered + '</section>').hide().fadeIn(0);
            });
        })
    ).done(
    );

    


    //文字数チェック
    var cutFigure = '60'; // カットする文字数
    var afterTxt = ' …'; // 文字カット後に表示するテキスト
    //文字数制限解除
    function exstring(string) {
        textLength = string.length;
        textTrim = string.substr(0,(cutFigure));
        textTrim = textTrim + '...';
        return textTrim;
    }
</script>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="category_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents" class="products_cat_wapper">
            <h2></h2>
            <div id="voice_main_box">
                <?php if ( have_posts() ) while ( have_posts() ) : the_post(); if(function_exists('get_custom_field_template')) { $costomdate = get_custom_field_template($post->ID); }  ?>
                <section id="voice_<?php echo $post->ID; ?>">
                    <h3><span class="bottoms"><?php echo $costomdate['yakusyoku']; ?></span></h3>
                    <section id="voice_contents_wapper" class="contents_<?php echo $post->ID; ?>"><?php the_content(); ?></section>
                </section>
                <?php endwhile; // end of the loop. ?>
            </div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<style>
    <?php $page = get_post( get_the_ID() ); $slug = $page->post_name; ?>
    #pc_sidemenu #nav_cheack_voice {
        background: #AEE2FF !important;
        color: #FFF !important;
    }
    #pc_sidemenu #nav_cheack_voice .icon_arrow::before {
        background: #0066CB !important;
    }
    #sp_main_menu #nav_cheack_voice {
        background: #AEE2FF !important;
        color: #FFF !important;
    }
    #sp_main_menu #nav_cheack_voice .icon_arrow::before {
        background: #0066CB !important;
    }
</style>
<?php get_footer(); ?>