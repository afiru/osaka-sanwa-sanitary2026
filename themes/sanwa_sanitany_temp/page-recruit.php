<?php get_header(); ?>
<?php remove_filter ('the_content', 'wpautop'); ?>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="page_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents"></section>
        <section id="reclute_info">
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<script async>
    var pankuzu = (function() {/*
    <?php if(function_exists('bcn_display')) { bcn_display(); }?>
    */}).toString().match(/[^]*\/\*([^]*)\*\/\}$/)[1].replace(/\n|\r/g, "");
    get_page_url = bace_json_url + "pages/" + <?php echo get_the_ID(); ?> + "/?_embed";
    $.getJSON( get_page_url, function(index_list) {
        cheackslug = '#nav_cheack_'+ index_list.slug;
        $(cheackslug).addClass('active');
        $("#page_header_main_thumbs").append('<img class="pc_only" src="'+ index_list.post_meta['page_top_pc_imglinks'] +'"><img class="sp_only" src="'+ index_list.post_meta['page_top_sp_imglinks'] +'">').hide().fadeIn(600);
        $("#pankuzu").append(pankuzu).hide().fadeIn(600);
        $("#main_page_contents").append(index_list.content.rendered).hide().fadeIn(600);
        $("#main_page_contents").addClass("page_" + index_list.slug );
    });
    
    //採用情報一覧から取得
    get_category_url = bace_json_url + "categories/?slug=recruit_info";
    $.getJSON( get_category_url, function(page_top_date) {       
        //子カテゴリーの抽出とそれぞれの一覧の出力
        get_category_loop_base_cat = bace_json_url + "categories/?orderby=id&order=asc&parent=" + page_top_date[0].id;
        //console.log(get_category_loop_base_cat);
        $.getJSON( get_category_loop_base_cat, function(loop_cat) {
            var ullistid = [];
            var categoriesid = [];
            var category_name = [];
            var link_box_sitei = [];
            for (var i = 0, len = loop_cat.length; i < len; i++) {
                ullistid.push('#category_' + loop_cat[i].slug);
                categoriesid.push(loop_cat[i].id);
                category_name.push(loop_cat[i].name);
                link_box_sitei.push('#entory_box_' + loop_cat[i].slug);
                
                ul_idname= '#category_' + loop_cat[i].slug;
                ul_idname_new= 'category_' + loop_cat[i].slug;
                ul_link_box_id = 'entory_box_' + loop_cat[i].slug;
                
                $("#reclute_info").append(
                        '<div id="" class="recruit_box">\n\
                            <table id="' + ul_idname_new +'"></table>\n\
                            <div id="' + ul_link_box_id +'" class="entry_link_box_base"></div>\n\
                        </div>\n\
                ').hide().fadeIn(50);
            }
            for(var i = 0, len = categoriesid.length; i < len; i++) {
                get_post_list = bace_json_url + "posts/?_embed&categories=" + categoriesid[i];
                get_posts(ullistid[i],get_post_list,category_name[i],link_box_sitei[i]);
            }
        });
    });
    
    //記事ページ
    function get_posts(ullistid,get_post_list,category_name,link_box_sitei) {
        $.getJSON( get_post_list, function(posts) {
            if(posts.length == 0) {
                $(ullistid).append('<tr><th>募集職種</th><td>'+ category_name +'※現在募集は行っておりません。</td></tr>');
            }else {
                $.each(posts, function(i, item) {
                    for(var x = 0, len = item.post_meta['recruit_td'].length; x < len; x++) {
                        $(ullistid).append('<tr><th>'+ item.post_meta['recruit_th'][x] + '</th><td>'+ item.post_meta['recruit_td'][x] +'</td>').hide().fadeIn(100);
                    }                    
                });
                $(link_box_sitei).append('<a href="'+ home_url +'entry/">エントリーはこちら</a>');
            }
        });
    }
    
    
</script>
<style>
    <?php $page = get_post( get_the_ID() ); $slug = $page->post_name; ?>
    #pc_sidemenu #nav_cheack_<?php echo $slug; ?> {
        background: #AEE2FF !important;
        color: #FFF !important;
    }
    #pc_sidemenu #nav_cheack_<?php echo $slug; ?> .icon_arrow::before {
        background: #0066CB !important;
    }
    #sp_main_menu #nav_cheack_<?php echo $slug; ?> {
        background: #AEE2FF !important;
        color: #FFF !important;
    }
    #sp_main_menu #nav_cheack_<?php echo $slug; ?> .icon_arrow::before {
        background: #0066CB !important;
    }
</style>
<?php get_footer(); ?>