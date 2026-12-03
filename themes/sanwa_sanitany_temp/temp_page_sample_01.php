<?php

/**
 * Template Name: エントリーだけに使用する（MV WP フォームのため）
 * Template Post Type: page
 */
?>
<?php get_header(); ?>
<?php remove_filter('the_content', 'wpautop'); ?>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div class="main_thumbs" id="page_header_main_thumbs"></div>
        <nav id="pankuzu"></nav>
        <section id="main_page_contents">
            <?php if (have_posts()) while (have_posts()) : the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; // end of the loop. 
            ?>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<script async>
    home_url = <?php echo wp_json_encode( home_url( '/' ) ); ?>;
    bace_json_url = <?php echo wp_json_encode( rest_url( 'wp/v2/' ) ); ?>;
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
    });
</script>
<style>
    <?php $page = get_post(get_the_ID());
    $slug = $page->post_name; ?>#pc_sidemenu #nav_cheack_entry {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #pc_sidemenu #nav_cheack_entry .icon_arrow::before {
        background: #0066CB !important;
    }

    #sp_main_menu #nav_cheack_entry {
        background: #AEE2FF !important;
        color: #FFF !important;
    }

    #sp_main_menu #nav_cheack_entry .icon_arrow::before {
        background: #0066CB !important;
    }
</style>
<script src="//jpostal-1006.appspot.com/jquery.jpostal.js" type="text/javascript"></script>
<script type="text/javascript">
    jQuery(function($) {
        $(window).ready(function() {
            $('#post_num_01').jpostal({
                postcode: [
                    '#post_num'
                ],
                address: {
                    '#pref_list': '%3',
                    '#address_01': '%4%5'
                }
            });
        });
    });
</script>
<?php get_footer(); ?>