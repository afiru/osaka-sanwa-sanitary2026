<?php get_header(); ?>
<script>
    
    
    //ここ変更
    var base_category_slug = 'news';
    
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
        $("#category_header_main_thumbs").append('<img class="pc_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_01']) +'"><img class="sp_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_02']) +'">').hide().fadeIn(200);
        $("#main_page_contents h2").append('<img class="pc_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_03']) +'"><img class="sp_only" src="'+ img_output_type_none_tag(page_top_date[0].cat_meta['upload_image_04']) +'">').hide().fadeIn(200);       
        $("#go_archives").append('<a href="'+ page_top_date[0].link +'">一覧へ戻る</a>');
    });
    
    

</script>

<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="category_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents" class="news_cat_wapper">
            <h2></h2>
            <div id="news_main_box">
                <div id="news_main_box">
                    <h3 id="news_title"></h3>
                    <div id="news_contents"></div>
                </div>
                <div class="pager_single_news">
                    <div id="test_single"></div>
                    <ul id="pagenavi">
                        <li class="prev"><?php previous_post_link('%link','前の記事へ'); ?></li>
                        <li class="next"><?php next_post_link('%link','次の記事へ'); ?></li>
                    </ul>
                    <div id="go_archives"></div>
                </div>
            </div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>