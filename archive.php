<?php get_header(); ?>
<nav class="pankuzu">
    <?php if(function_exists('bcn_display')) { bcn_display(); }?>
</nav>
<main class="main_post_archives_contener" id="main_post_archives_contener">
    <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
        <?php        
            //カスタムフィールドテンプレートと、get_custom_field_templateが有効の場合使用。
            if(function_exists('get_custom_field_template')) { $costomdate = get_custom_field_template($post->ID); } 
            if(function_exists('get_custom_field_like_button')) { get_custom_field_like_button(); } 
        ?>
        <?php the_content(); ?>
    <?php endwhile; // end of the loop. ?>
</main>
<?php get_footer(); ?>