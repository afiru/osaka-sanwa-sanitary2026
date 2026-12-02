<?php

//手動で完全無効化する
add_filter( 'wp_sitemaps_enabled', '__return_false' );

add_filter('the_content', 'wpautop_filter', 9);
function wpautop_filter($content) {
    global $post;
    $remove_filter = false;
     
    $arr_types = array('post','page'); //autopを無効にする投稿タイプを配列として用意する
    $post_type = get_post_type( $post->ID );
    if (in_array($post_type, $arr_types)) $remove_filter = true;
     
    if ( $remove_filter ) {
        remove_filter('the_content', 'wpautop');
        remove_filter('the_excerpt', 'wpautop');
    }
     
    return $content;
}




//jetpackで読まれているCSSを削除
add_filter('jetpack_implode_frontend_css','__return_false' );

/* インラインスタイル削除 */
function remove_recent_comments_style() {
    global $wp_widget_factory;
    remove_action( 'wp_head', array( $wp_widget_factory->widgets['WP_Widget_Recent_Comments'], 'recent_comments_style' ) );
}
add_action( 'widgets_init', 'remove_recent_comments_style' );
add_theme_support( 'post-thumbnails' ); //サムネイルをサポートさせる。


//勝手に読み込まれるJSを削除
remove_action('wp_head','rest_output_link_wp_head');
remove_action('wp_head','wp_oembed_add_discovery_links');
remove_action('wp_head','wp_oembed_add_host_js');


if(is_admin()) {    
}
else {
//ベースのjqureyをCDN化
    function new_deregister_script() {
        if ( !is_admin() ) {
            wp_deregister_script('jquery');
            wp_enqueue_script('jquery', '//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js', array(), '3.2.1');
            }
        }
    add_action('init', 'new_deregister_script');
}

//レンダリングをブロックするのを止めましょう。
if (!(is_admin() )) {
function add_defer_to_enqueue_script( $url ) {
    if ( FALSE === strpos( $url, '.js' ) ) return $url;
    if ( strpos( $url, 'jquery.min.js' ) ) return $url;
    return "$url' defer charset='UTF-8";
}
add_filter( 'clean_url', 'add_defer_to_enqueue_script', 11, 1 );
}

remove_action('wp_head','rest_output_link_wp_head');
remove_action('wp_head','wp_oembed_add_discovery_links');
remove_action('wp_head','wp_oembed_add_host_js');

//子カテゴリーも親カテゴリーと同様の設定を行う
add_filter( 'category_template', 'my_category_template' );
function my_category_template( $template ) {
    $category = get_queried_object();
    if ( $category->parent != 0 &&
        ( $template == "" || strpos( $template, "category.php" ) !== false ) ) {
        $templates = array();
        while ( $category->parent ) {
                $category = get_category( $category->parent );
                if ( !isset( $category->slug ) ) break;
                $templates[] = "category-{$category->slug}.php";
                $templates[] = "category-{$category->term_id}.php";
        }
        $templates[] = "category.php";
        $template = locate_template( $templates );
    }
    return $template;
}


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * サイトロゴを入れる枠
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */

define('LOGO_SECTION', 'logo_section'); //セクションIDの定数化
define('LOGO_IMAGE_URL', 'logo_image_url'); //セッティングIDの定数化
define('address_setting', 'address_setting'); //セッティングIDの定数化
function themename_theme_customizer( $wp_customize ) {
    $wp_customize->add_section( LOGO_SECTION , array(
    'title' => 'ロゴ画像', //セクション名
    'priority' => 30, //カスタマイザー項目の表示順
    'description' => 'サイトロゴ。', //セクションの説明
    ) );

    $wp_customize->add_setting( LOGO_IMAGE_URL );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, LOGO_IMAGE_URL, array(
    'label' => 'ロゴ', //設定ラベル
    'section' => LOGO_SECTION, //セクションID
    'settings' => LOGO_IMAGE_URL, //セッティングID
    'description' => 'ロゴをアップロードして変えましょう。',
    ) ) );
 
    $wp_customize->add_setting( address_setting );
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, address_setting, array(
        'label'	=> 'アドレス',
        'section'	=> LOGO_SECTION,
        'settings'	=> address_setting,
        'description' => 'アドレス',
    ) ) );
    
}
add_action( 'customize_register', 'themename_theme_customizer' );//カスタマイザーに登録
 
//ロゴイメージURLの取得
function get_the_logo_image_url(){
 return esc_url( get_theme_mod( LOGO_IMAGE_URL ) );
}

/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * index用のロゴを作成
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
define('index_img_settings', 'index_img_settings'); //セクションIDの定数化
define('index_pc_news_image_url', 'index_pc_news_image_url'); //セッティングIDの定数化
define('index_sp_news_image_url', 'index_sp_news_image_url'); //セッティングIDの定数化
define('index_sp_voice_image_url', 'index_sp_voice_image_url'); //セッティングIDの定数化
define('index_pc_voice_image_url', 'index_pc_voice_image_url'); //セッティングIDの定数化
function themename_theme_customizer_index( $wp_customize ) {
    $wp_customize->add_section( index_img_settings , array(
        'title' => 'indexの設定', //セクション名
        'priority' => 30, //カスタマイザー項目の表示順
        'description' => 'indexの設定。', //セクションの説明
    ) );

    $wp_customize->add_setting( index_pc_news_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, index_pc_news_image_url, array(
        'label' => 'ニュースタイトル画像（PC)', //設定ラベル
        'section' => index_img_settings, //セクションID
        'settings' => index_pc_news_image_url, //セッティングID
        'description' => 'ニュースタイトル画像（PC)をアップロードして変えましょう。',
    ) ) );
 
    $wp_customize->add_setting( index_sp_news_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, index_sp_news_image_url, array(
        'label' => 'ニュースタイトル画像（SP)', //設定ラベル
        'section' => index_img_settings, //セクションID
        'settings' => index_sp_news_image_url, //セッティングID
        'description' => 'ニュースタイトル画像（SP)をアップロードして変えましょう。',
    ) ) );

    $wp_customize->add_setting( index_pc_voice_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, index_pc_voice_image_url, array(
        'label' => 'スタッフの声タイトル画像（PC)', //設定ラベル
        'section' => index_img_settings, //セクションID
        'settings' => index_pc_voice_image_url, //セッティングID
        'description' => 'スタッフの声タイトル画像（PC)をアップロードして変えましょう。',
    ) ) );  
    
    $wp_customize->add_setting( index_sp_voice_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, index_sp_voice_image_url, array(
        'label' => 'スタッフの声タイトル画像（SP)', //設定ラベル
        'section' => index_img_settings, //セクションID
        'settings' => index_sp_voice_image_url, //セッティングID
        'description' => 'スタッフの声タイトル画像（SP)をアップロードして変えましょう。',
    ) ) );    
    
}
add_action( 'customize_register', 'themename_theme_customizer_index' );//カスタマイザーに登録


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * フッター用のロゴを作成
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
define('footer_logo_section', 'footer_logo_section'); //セクションIDの定数化
define('footer_logo_image_url', 'footer_logo_image_url'); //セッティングIDの定数化
define('footer_txt', 'footer_txt'); //セッティングIDの定数化
function themename_theme_customizer_footer( $wp_customize ) {
 $wp_customize->add_section( footer_logo_section , array(
 'title' => 'フッターロゴ画像', //セクション名
 'priority' => 30, //カスタマイザー項目の表示順
 'description' => 'フッターロゴ。', //セクションの説明
 ) );
 
 $wp_customize->add_setting( footer_logo_image_url );
 $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, footer_logo_image_url, array(
 'label' => 'フッターロゴ', //設定ラベル
 'section' => footer_logo_section, //セクションID
 'settings' => footer_logo_image_url, //セッティングID
 'description' => 'フッターロゴをアップロードして変えましょう。',
 ) ) );

    $wp_customize->add_setting( footer_txt );
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, footer_txt, array(
        'label'	=> 'フッター文言',
        'section'	=> footer_logo_section,
        'settings'	=> footer_txt,
        'description' => 'フッター文言',
    ) ) );
}
add_action( 'customize_register', 'themename_theme_customizer_footer' );//カスタマイザーに登録
 
//ロゴイメージURLの取得
function get_the_footer_logo_image_url(){
 return esc_url( get_theme_mod( footer_logo_image_url ) );
}

/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * スマホメニュー用の画像を設定
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
define('sp_menu_open', 'sp_menu_open'); //セクションIDの定数化
define('sp_menu_open_image_url', 'sp_menu_open_image_url'); //セッティングIDの定数化
define('sp_menu_close_image_url', 'sp_menu_close_image_url'); //セッティングIDの定数化
function themename_theme_customizer_sp_menu_open( $wp_customize ) {
    $wp_customize->add_section( sp_menu_open , array(
        'title' => 'メニューボタン画像', //セクション名
        'priority' => 30, //カスタマイザー項目の表示順
        'description' => 'メニュー画像（ボタン）の設定をしましょう。', //セクションの説明
    ) );

    $wp_customize->add_setting( sp_menu_open_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, sp_menu_open_image_url, array(
        'label' => 'メニュー画像（通常）', //設定ラベル
        'section' => sp_menu_open, //セクションID
        'settings' => sp_menu_open_image_url, //セッティングID
        'description' => 'メニュー画像（通常）をアップロードして変更して下さい。',
    ) ) );

    $wp_customize->add_setting( sp_menu_close_image_url );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, sp_menu_close_image_url, array(
        'label' => 'メニュー画像（アクティブ時）', //設定ラベル
        'section' => sp_menu_open, //セクションID
        'settings' => sp_menu_close_image_url, //セッティングID
        'description' => 'メニュー画像（通常）をアップロードして変更して下さい。',
    ) ) );
}
add_action( 'customize_register', 'themename_theme_customizer_sp_menu_open' );//カスタマイザーに登録
 
//ロゴイメージURLの取得
function get_the_sp_menu_open_image_url(){
 return esc_url( get_theme_mod( sp_menu_open_image_url ) );
}

function get_the_sp_menu_close_image_url(){
 return esc_url( get_theme_mod( sp_menu_close_image_url ) );
}

/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * 全データrest-apiに出力
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
    $index_info[0] = "logo_image_url";
    $index_info[1] = "footer_logo_image_url";
    $index_info[2] = "sp_logo_url";
    $index_info[3] = "sp_menu_open_image_url";
    $index_info[4] = "sp_menu_close_image_url";
    $index_info[5] = "index_pc_news_image_url";
    $index_info[6] = "index_sp_news_image_url";
    $index_info[7] = "index_sp_voice_image_url";
    $index_info[8] = "index_pc_voice_image_url";
    $index_info[9] = "address_setting";
    $index_info[10] = "footer_txt";
    
    add_action( 'rest_api_init', 'customizers_index_hooks' );
    function customizers_index_hooks() {
        register_rest_route( 'wp/v2/customizers', '/date/', array(
            'methods' => 'GET',
            'callback' => 'get_the_index_customizer',
        ) );
    }
    function get_the_index_customizer() {    
        global $index_info;
        $outputlist =array();
        foreach($index_info as $key => $val){
            $outputlist[$val] = get_theindex_customizer_check($val);
        }
        return $outputlist;
    }

    function get_theindex_customizer_check($date) {
        if(strpos($date,'thumbs') !== false){
           $customdate = esc_url( get_theme_mod($date));
        }
        if(strpos($date,'image') !== false){
            $customdate = esc_url( get_theme_mod($date));
        }
        if(strpos($date,'img') !== false){
            $customdate = esc_url( get_theme_mod($date));
        }
        if(strpos($date,'logo') !== false){
            $customdate = esc_url( get_theme_mod($date));
        }
        if(strpos($date,'LOGO') !== false){
            $customdate = esc_url( get_theme_mod($date));
        }
        $customdate = get_theme_mod( $date);
        if ( empty( $customdate ) ) {
            return null;
        }
        return $customdate;
    }


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * メニュー設定用
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
//メニューを適応
add_theme_support( 'menus' );
register_nav_menu( 'haader_menu', 'ヘッダー用のナビゲーションメニュー' );

//メニューの設定
add_action( 'after_setup_theme', 'register_my_menu' );
function register_my_menu() {
  register_nav_menu( 'haader_menu', __( 'ヘッダー用', 'theme-slug' ) );
  register_nav_menu( 'side_menu', __( 'サイドバー用', 'theme-slug' ) );
  register_nav_menu( 'footer_menu', __( 'フッター用', 'theme-slug' ) );
  register_nav_menu( 'social_menu', __( 'SNSリンク用', 'theme-slug' ) );
  register_nav_menu( 'haader_sp_menu', __( 'スマホ用メニュー', 'theme-slug' ) );  
}

//メニューのクラスを削除していく
add_filter('nav_menu_css_class', 'my_css_attributes_filter', 100, 1);
add_filter('nav_menu_item_id', 'my_css_attributes_filter', 100, 1);
add_filter('menu_id', 'my_css_attributes_filter', 100, 1);
add_filter('menu', 'my_css_attributes_filter', 100, 1);
function my_css_attributes_filter($var) { 
   return is_array($var) ? array_intersect($var, array(
   'current-menu-item',
   'menu-item-home'
    )) : '';
}
    /*
    ■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
     * RestAPIに関する文言(ナビ項目)
    ■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
     */
    $nav_list[0] = 'header_pc_top_01';
    $nav_list[1] = 'min_contents_mene';
    $nav_list[2] = 'min_contents_mene_bunner';
    $nav_list[3] = 'footer_last_menu';
    
    add_action( 'rest_api_init', 'nav_hooks' );
    function nav_hooks() {
        register_rest_route( 'wp/v2/', '/nav_data/', array(
            'methods' => 'GET',
            'callback' => 'get_the_nav_customizer',
        ) );
    }
    function get_the_nav_customizer() {    
        global $nav_list;
        $outputlist =array();
        foreach($nav_list as $key => $val){
            $menuid = wp_get_nav_menu_object( $val );
            $menu_items = wp_get_nav_menu_items($menuid->term_id);
            if(!empty($menu_items)) {
                $outputlist[$val] = '<ul id="menu-' . $val . '">';
                $count = 0;
                $submenu = false;
                foreach( $menu_items as $menu_item ) {
                    $link = $menu_item->url;
                    $title = $menu_item->title;
                    if ( !$menu_item->menu_item_parent ) {
                        $parent_id = $menu_item->ID;
                        if($menu_item->object=="category") {
                            $cat = get_category($menu_item->object_id);
                            $cat_slug = $cat->slug;
                        }elseif($menu_item->object=="page"){
                            $cat_slug = get_page_uri($menu_item->object_id);
                        }else {
                            $cat_slug = "";
                        }
                        if(strpos($_SERVER["REQUEST_URI"],$cat_slug) !== false){
                            $addclass = "active";
                        }else{
                            $addclass = "";
                        }
                        $outputlist[$val] .= '<li id="nav_cheack_'. $cat_slug .'" class="'.$addclass.'"><a id="page_chenge" href="'.$link.'" data-pagetype="'.$menu_item->object.'" data-slug="'. $cat_slug .'" data-number="'.$menu_item->object_id.'"><span class="icon_arrow">' ."\n";
                        $outputlist[$val] .= ''.$title.'' ."</a></span>\n";
                    }
                    if ( $parent_id == $menu_item->menu_item_parent ) {
                        if ( !$submenu ) {
                            $submenu = true;
                            $outputlist[$val] .= '<ul class="sub-menu">' ."\n";
                        }
                        if($menu_item->object=="category") {
                            $cat = get_category($menu_item->object_id);
                            $cat = get_category($cat->category_parent);
                            $cat_slug = $cat->slug;
                        }elseif($menu_item->object=="page"){
                            $cat_slug = get_page_uri($menu_item->object_id);
                        }else {
                            $cat_slug = "";
                        }
                        $outputlist[$val] .= '<li id="nav_cheack_'. $cat_slug .'" class="'.$addclass.'"><a href="'.$link.'" id="page_chenge" data-pagetype="'.$menu_item->object.'" data-slug="'. $cat_slug .'" data-number="'.$menu_item->object_id.'"><span class="icon_arrow">' ."\n";
                        $outputlist[$val] .= ''.$title.'' ."</a></span></li>\n";
                        if ( $menu_items[ $count + 1 ]->menu_item_parent != $parent_id && $submenu ){
                            $outputlist[$val] .= '</ul></li>' ."\n";
                            $submenu = false;
                        }
                    }
                    if ( $menu_items[ $count + 1 ]->menu_item_parent != $parent_id ) { 
                        $menu_list .= '</li>' ."\n";      
                        $submenu = false;
                    }
                    $count++;
                }         
                $outputlist[$val] .= '</ul>';
            }
        }
        return $outputlist;
    }


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * ウィジット設定用
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */

// サイドバー上部のウィジェットエリアを定義
register_sidebar( array(
    'name' => __( 'sidebar_01' ),
    'id' => 'top',
    'description' => __( 'サイドバーの一番上に表示されるウィジェットエリアです' ),
    'before_widget' => '<div id="side_top">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="widget-title">',
    'after_title' => '</h3>',
) );
// サイドバー中央のウィジェットエリアを定義
register_sidebar( array(
    'name' => __( 'sidebar_02' ),
    'id' => 'middle',
    'description' => __( 'サイドバーの真ん中に表示されるウィジェットエリアです' ),
    'before_widget' => '<div id="side_middle">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="widget-title">',
    'after_title' => '</h3>',
) );

// サイドバー下部のウィジェットエリアを定義
register_sidebar( array(
    'name' => __( 'sidebar_03' ),
    'id' => 'bottom',
    'description' => __( 'サイドバーの最下部に表示されるウィジェットエリアです' ),
    'before_widget' => '<div id="side_bottom">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="widget-title">',
    'after_title' => '</h3>',
) );

// フッター用のwidgetエリア
register_sidebar( array(
    'name' => __( 'footer_01' ),
    'id' => 'footer_no_01',
    'description' => __( 'フッターに使用する（1つ目）ウィジットです。' ),
    'before_widget' => '<div id="footer_no_01">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="footer_no_01">',
    'after_title' => '</h3>',
) );
// フッター用のwidgetエリア
register_sidebar( array(
    'name' => __( 'footer_02' ),
    'id' => 'footer_no_02',
    'description' => __( 'フッターに使用する（2つ目）ウィジットです。' ),
    'before_widget' => '<div id="footer_no_02" class="footer_widget_base">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="footer_no_02" class="footer_widget_base_h3">',
    'after_title' => '</h3>',
) );
// フッター用のwidgetエリア
register_sidebar( array(
    'name' => __( 'footer_03' ),
    'id' => 'footer_no_03',
    'description' => __( 'フッターに使用する（2つ目）ウィジットです。' ),
    'before_widget' => '<div id="footer_no_03" class="footer_widget_base">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="footer_no_03" class="footer_widget_base_h3">',
    'after_title' => '</h3>',
) );
// フッター用のwidgetエリア
register_sidebar( array(
    'name' => __( 'footer_04' ),
    'id' => 'footer_no_04',
    'description' => __( 'フッターに使用する（4つ目）ウィジットです。' ),
    'before_widget' => '<div id="footer_no_04" class="footer_widget_base">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="footer_no_04" class="footer_widget_base_h3">',
    'after_title' => '</h3>',
) );



/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * カスタム投稿用
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
add_action( 'init', 'slider_init' );
function slider_init() {
    $labels = array(
        'name'               => _x( 'slider', 'post type general name', 'your-plugin-textdomain' ),
        'singular_name'      => _x( 'slider', 'post type singular name', 'your-plugin-textdomain' ),
        'menu_name'          => _x( 'slider', 'your-plugin-textdomain' ),
        'name_admin_bar'     => _x( 'slider', 'add new on admin bar', 'your-plugin-textdomain' ),
        'add_new'            => _x( 'sliderを新規登録', 'blog', 'your-plugin-textdomain' ),
        'add_new_item'       => __( 'sliderを新規登録', 'your-plugin-textdomain' ),
        'new_item'           => __( 'sliderを新規登録', 'your-plugin-textdomain' ),
        'edit_item'          => __( 'sliderを編集', 'your-plugin-textdomain' ),
        'view_item'          => __( 'sliderを見る', 'your-plugin-textdomain' ),
        'all_items'          => __( 'すべてのslider', 'your-plugin-textdomain' ),
        'search_items'       => __( 'sliderを探す', 'your-plugin-textdomain' ),
        'parent_item_colon'  => __( 'Parent slider:', 'your-plugin-textdomain' ),
        'not_found'          => __( 'No books found.', 'your-plugin-textdomain' ),
        'not_found_in_trash' => __( 'No books found in Trash.', 'your-plugin-textdomain' )
    );
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'slider' ),
        'capability_type'    => 'post',
        'show_in_rest' => true,
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 4,
        'supports'           => array( 'title','thumbnail' )
    );  
    register_post_type( 'slider', $args );
}



/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * スターターコンテンツ用
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
add_action('after_setup_theme', function () {
    add_theme_support('starter-content', [
        // 今回はフロントページとしてhomeという固定ページを使用して、ブログのフィードを設置する。
        'options' => [
        	'show_on_front' => 'page', 'page_on_front' => '{{home}}', 'page_for_posts' => '{{blog}}',
        ],
        // 固定ページの設定「home（トップページ）」「about（コンセプト）」「contact（お問い合わせ）」「blog（ブログ）」
        'posts' => [
        	'home', 'about', 'contact', 'blog'
        ],
        // メニューを新たに追加（トップ・コンセプト・お問い合わせ・ブログ　それぞれのリンク）
        'nav_menus' => [
        	'haader_menu' => [
            	'name' => __('ナビゲーションメニュー', 'id'),
            	'items' => [
                    'home_link','page_about','page_blog','page_contact',
            	],
        	]
        ],
        // ウィジットの追加
        'widgets' => [
        	'sidebar-footer' => [
            	'text_business_info', 'search'
        	]
        ]
    ]);
});


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * カスタム投稿用
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */



/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * 各種機能について
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
//読み込みのCSSの指定
function get_css_pass($pageslug=0) {
    if(is_home()){
        $title = 'index.css';
    }elseif(is_page()) {
        if(is_page(array($pageslug))) {
            $title = $pageslug[0].'.css';
        }else {
            $pagedate = get_post(get_the_ID()); 
            $title = $pagedate->post_name.'.css';
        }        
    }elseif(is_single()) {
        if(is_singular( 'post' )) {
            $title = 'single.css';
        }else {
            $title = get_post_type_object(get_post_type())->name.'.css';
        }
    }elseif (is_category()) {
        $title = 'single.css';
    }elseif(is_tag()){
        $title = 'tag.css';
    }elseif(is_tax()) {
        $title =  get_post_type_object(get_post_type())->name.'.css';
    }elseif(is_404()) {
        $title = '404.css';
    }elseif(is_archive()){
        $posttype = get_query_var('post_type');
        if($posttype=='post') {
            $title = 'single.css';
        }else {
           $post_type = get_query_var('post_type');
           $title =  $post_type.'.css';
        }        
    }elseif(is_search()) {
        $title = 'search.css';
    }else {
    }
    return $title;
}


/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * SEO基準設定
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
//タイトル指定
function get_the_site_title() {    
    if(is_home()){
        $title = get_bloginfo('name');
    }elseif(is_page()) {
        $title = get_the_title(get_the_ID()).'|'.get_bloginfo('name');
    }elseif(is_single()) {
        if(is_singular( 'post' )) {
            $title = get_the_title(get_the_ID()).'|'.get_bloginfo('name');
        }else {
            $title = get_the_title(get_the_ID()).'|'.get_post_type_object(get_post_type())->name.'|'.get_bloginfo('name');
        }
    }elseif (is_category()) {
        $title = single_cat_title("", false).'|'.get_bloginfo('name');
    }elseif(is_tag()){
        $title = single_tag_title("", false).'|'.get_bloginfo('name');
    }elseif(is_archive()){
           $post_type = get_query_var('post_type');
           if($post_type=='post'){
               $title = '記事一覧|'.get_bloginfo('name');
           }else {
               $posttypeoj = get_post_type_object($post_type);
               $title = $posttypeoj->label.'一覧|'.get_bloginfo('name');
           }           
    }elseif(is_tax()) {
        $title = single_term_title("", false).'|'.get_bloginfo('name');
    }elseif(is_404()) {
        $title = '404エラーページ|'.get_bloginfo('name');
    }elseif(is_search()) {
        $title = get_search_query().'での検索ページ|'.get_bloginfo('name');
    }else {
        $title = get_bloginfo('name');
    }
    return $title;
}

//h1
function get_the_h1_name($defaultname) {    
    if(is_home()){
        $title = $defaultname;
    }elseif(is_page()) {
        $title = get_the_title(get_the_ID()).'|'.$defaultname;
    }elseif(is_single()) {
        if(is_singular( 'post' )) {
            $title = get_the_title(get_the_ID()).' | '.$defaultname;
        }else {
            $title = get_the_title(get_the_ID()).' | '.get_post_type_object(get_post_type())->name.'|'.$defaultname;
        }
    }elseif (is_category()) {
        $title = single_cat_title("", false).' | '.$defaultname;
    }elseif(is_tag()){
        $title = single_tag_title("", false).' | '.$defaultname;
    }elseif(is_archive()){
           $post_type = get_query_var('post_type');
           if($post_type=='post'){
               $title = '記事一覧 | '.$defaultname;
           }else {
               $posttypeoj = get_post_type_object($post_type);
               $title = $posttypeoj->label.'一覧 | '.$defaultname;
           }           
    }elseif(is_tax()) {
        $title = single_term_title("", false).' | '.$defaultname;
    }elseif(is_404()) {
        $title = '404エラーページ|'.get_bloginfo('name');
    }elseif(is_search()) {
        $title = get_search_query().'での検索ページ | '.$defaultname;
    }else {
        $title = $defaultname;
    }
    return $title;
}

/*
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 * その他機能について
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
 */
//URLを叩き出すもの
function home_url_page() {
    return home_url();
}
add_shortcode('home_url', 'home_url_page');

//スラッグからcategory名を取得
function get_page_links_fc($atts) {
    extract(shortcode_atts(array(
        'type' => 0,
        'slug' => 0,
    ), $atts));
    //固定ページから
    if($type == 'page') {
        $get_page_id = get_page_by_path($slug);
        $get_page_id = $get_page_id->ID;
        $link_about = get_the_permalink($get_page_id);
    }
    if($type == 'post') {
        $post_id = get_posts("name=$slug");
        $link_about = get_the_permalink($post_id[0]->ID);
    }
    if($type == 'category') {
        $cat_id = get_category_by_slug($slug);
        $cat_id = $cat_id->cat_ID;
        $link_about = get_category_link($cat_id->cat_ID);
    }
    return $link_about;
}
add_shortcode('get_page_links', 'get_page_links_fc');

function get_the_link_parmalinks($type = 'page',$slub = 'slug'){
    //固定ページから
    if($type == 'page') {
        $get_page_id = get_page_by_path($slub);
        $link_about = get_the_permalink($get_page_id->ID);
    }
    if($type == 'post') {
        $post_id = get_posts("name=$slub");
        $link_about = get_the_permalink($post_id[0]->ID);
    }
    if($type == 'category') {
        $cat_id = get_category_by_slug($slub);
        $cat_id = $cat_id->cat_ID;
        $link_about = get_category_link($cat_id->cat_ID);
    }
    return $link_about;
}


//画像のリンク先を探す
function theme_img_page() {
    return get_bloginfo('template_url').'/img';
}
add_shortcode('theme_img', 'theme_img_page');

//スラッグからカテゴリーのidを導く
function get_cat_id_in_single($atts) {
    extract(shortcode_atts(array(
        'slug' => 0,
    ), $atts));
    $cat_id = get_category_by_slug($slug);
    return $cat_id->cat_ID;
}
add_shortcode('get_cat_id_in_single_sc', 'get_cat_id_in_single');

//ニュースフィード
function list_box_topics($postnum=0,$category="") {
    $cat = get_category_by_slug($category);
    $catid =  $cat->term_id;
    $posts = get_posts("numberposts=$postnum&post_type=post&category=$catid&orderby=post_date&order=DESC");
    $posts_bu = backupposts();
    if(!empty($posts)):
        ?><ul class="topics_loop"><?php
        foreach($posts as $post): 
            $costomdate = get_custom_field_template($post->ID);
            ?>
            <li>
                <a href="<?php echo get_the_permalink( $post->ID); ?>">
                    <span class="date"><?php echo get_the_date( 'Y.m.d',$post->ID); ?></span>
                    <span class="title"><?php echo titletagnasi($post->ID,60); ?></span>
                </a>
            </li>
            <?php
        endforeach;
        ?></ul><?php
    endif;
    backupposts($posts_bu);
}

//ニュースフィード
function get_voice($postnum=0,$category="") {
    $cat = get_category_by_slug($category);
    $catid =  $cat->term_id;
    $posts = get_posts("numberposts=$postnum&post_type=post&category=$catid&orderby=post_date&order=DESC");
    $posts_bu = backupposts();
    if(!empty($posts)):
        ?><ul class="topics_loop"><?php
        foreach($posts as $post): 
            $costomdate = get_custom_field_template($post->ID);
            ?>
            <li>
                <a href="<?php echo get_the_permalink( $post->ID); ?>">
                    <div class="thumbs">
                        <?php echo get_the_post_thumbnail( $post->ID, 'thumbnail' ); ?>
                    </div>
                    <?php if(function_exists('get_custom_field_template')) { $costomdate = get_custom_field_template($post->ID); } ?>
                    <p><?php echo $costomdate['yakusyoku']; ?></p>
                    <p><?php echo honbuntagnasi($post->ID,20); ?></p>
                </a>
            </li>
            <?php
        endforeach;
        ?></ul><?php
    endif;
    backupposts($posts_bu);
}


//投稿日比較
$TODAY = strtotime(date('Y-m-d'));
function check_new_post($date) {
    global $TODAY;
    $date = strtotime($date);
    $dayDiff = abs($TODAY - $date) / 86400; //(60 * 60 * 24)
    return ($dayDiff < 7);
}
function get_new_flug($date) {
    if(check_new_post( get_post_time('Y-m-d') )) {
        echo '<span class="new">NEW!</span>';
    }
}