<?php get_header(); ?>
<?php
    //※カテゴリーのスラッグを記入
    $cat_slug ="";
    
    //カテゴリーidを取得
    if(!empty($cat_slug)) {
        $cat_data = get_category_by_slug("sulg_name");
        $cat_id = $cat_data->cat_ID;
    }else {
        $cat_id = 0;
    }
    //カテゴリー編集画面でカスタマイズしたデータの取得
    $catdate = get_cat_tax_img('category',$cat_id);
?>
<nav class="pankuzu">
    <?php if(function_exists('bcn_display')) { bcn_display(); }?>
</nav>
<main class="main_page_<?php echo $cat_slug; ?>_contener" id="main_page_<?php echo $cat_slug; ?>_contener">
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