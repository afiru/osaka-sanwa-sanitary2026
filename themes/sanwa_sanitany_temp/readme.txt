■SampleThemeについて
このThemeは、何もないところからテーマファイルを作成するときに使用します。

●推奨環境について
・NetBeans NetBeans 日本語
　url:https://ja.netbeans.org/downloads/

・xammp(windowsの場合)
　url:https://www.apachefriends.org/jp/index.html

・Sassの環境
　Ruby:https://www.ruby-lang.org/ja/downloads/


●各ファイルの役割
    -----------------------------------------------------------------------------
    【css】ファイル規定について
    -----------------------------------------------------------------------------
    CSSファイルは、余り使うことはありません。
    このテーマでは、Sassを主に利用しながら作りますので、
    sassを編集してコンパイルすると自動的にCSSに書き出されるようになっています。


    -----------------------------------------------------------------------------
    【scss】ファイル規定について
    -----------------------------------------------------------------------------
    1.page_sass内に「_スラッグor固定ページ」としてsassファイルを作成
    2.機能として下記コードをコピーして貼り付け
            @charset "utf-8";
            @import '../sass_base/mixin';
            @import '../sass_base/animate';
            @import '../sass_base/icon_arrow';
    3.basestyle.scssに下記のように記載
    //■ページ名
    @import 'page_sass/スラッグor固定ページ';

    HTMLのコードを記載する場合
    基本ゴシックが入る。
    明朝体を使用する場合は、使用したいクラスにid="mintyou"を設定する。
    フォントサイズは基本「rs_font_size()」を使用する。
    詳しくは　https://web-pack.jp/sass_generator/px.vw/　参照。




    -----------------------------------------------------------------------------
    【js】呼び出しと規定について
    -----------------------------------------------------------------------------
    テンプレートで使用するjsファイルを設置している場所です。
    もしテンプレート内で呼び出しをする場合は、
　　「<script type="text/javascript" src="<?php echo get_bloginfo('template_url'); ?>/js/ファイル名"></script>」
    として呼び出しを行って下さい。

　　※また、デフォルトで読み込まれているのはjquery 1.9.1となっています。



    -----------------------------------------------------------------------------
    【PHP】ファイル規定について
    -----------------------------------------------------------------------------
    テンプレートを作成する際には下記のルールがありますので、下記ルールのもとで作成を行って下さい。

    ●トップページ
    トップページを作成する場合は、front-page.php/index.php/home.php　いずれかを作成し、使用して下さい。


    ●アーカイブページ
    年別や月別のアーカイブページを作成する際には、archive.phpを作成し、使用して下さい。


    ●カテゴリー一覧ページ
    カテゴリーの一覧ページの場合は、category.phpを使用して下さい。
    もし、個別にテンプレートを分ける場合はcategory-カテゴリースラッグ.phpを作成し、使用して下さい。


    ●カスタム投稿一覧ページ
    カスタム投稿の一覧ページについては、archive-カスタム投稿スラッグ名.phpを作成し、使用して下さい。


    ●カスタム分類一覧ページ
    カスタム分類の一覧ページの場合は、taxonomy.phpを作成し、使用して下さい。
    もし、個別にテンプレートを分ける場合はtaxonomy-カテゴリースラッグ.phpを作成し、使用して下さい。


    ●検索結果一覧ページ
    検索結果一覧ページについては、search.phpを作成し、使用して下さい。


    ●404ページ
    404ページについては、404.phpを作成し、使用して下さい。


    -----------------------------------------------------------------------------
    【SEO】規定について
    -----------------------------------------------------------------------------
    SEOに関する設定はプラグイン「All in One SEO Pack(url:https://ja.wordpress.org/plugins/all-in-one-seo-pack/)」
    を推奨しています。こちらのプラグインを設定して頂ければ、各ページのキーワードとディスクリプションを設定できます。
    ※h1については、それぞれ変更できるように下記のfunction関数を用意しています。functions.phpに規定しています。
    　使用例：<h1><?php echo get_the_h1_name('afiruのh1'); ?></h1>



    -----------------------------------------------------------------------------
    【推奨】推奨プラグイン
    -----------------------------------------------------------------------------
    作成をスムーズに行う事ができるプラグインのご紹介です。

    ・All in One SEO Pack---SEOの設定が出来ます。
    ・Akismet---スパムと思われるコメントやトラックバックを自動判定して分類し、管理者の運用を助けてくれます。
    ・All In One WP Security & Firewall(AIOWPS)---サイトのセキュリティーを高めてくれます。
    ・Breadcrumb NavXT---<nav class="pankuzu"><?php if(function_exists('bcn_display')) { bcn_display(); }?></nav>でパンくずを自動で生成してくれます。
    ・Duplicate Post---投稿やページを複製します。
    ・Edit Author Slug---投稿者アーカイブに表示される「Author Slug」の値を別の値に変更できます。
    ・get_custom-field-template---カスタムフィールドの値を忠実に取得します。（https://github.com/afiru/get_custom-field-template）
    ・Infinite Scroll---スクロールしてページの最下部まで移動すると、次のページの情報を自動で読み込み、ページの遷移無しで次々とコンテンツを表示してくれます。
    ・Jetpack by WordPress.com---WordPressを利用する上で便利な機能をパックにしたものです。WordPress.comで提供しているブログサービスで利用可能な機能をインストールタイプのWordPressでも利用できるようにしたもので、数多くの便利な機能をまとめてインストールすることができます。
    ・Login LockDown---管理画面にログインするときのIDやパスワードの入力を間違えた場合に、ログイン不能にすることができます。
    ・MW WP Form---簡単にお問い合わせフォームを作ることが出来ます。
    ・PubSubHubbub---記事をいち速くGoogleにインデックスさせるプラグインです。
    ・Remove query strings from static resources---CSSやJSのバージョン表記を一括削除するプラグインです。
    ・Search Everything---カスタムフィールドはもちろん、デフォルトでは対象外のコメントやタクソノミー名等を検索対象に含めることができます。
    ・Show Current Template---現在のテンプレートファイル名をツールバーに表示します。
    ・SiteGuard WP Plugin---SiteGuard WP Pluginは、WordPressにインストールするだけで、セキュリティを向上させることができます。
    ・Table of Contents Plus---記事の目次を自動生成できるプラグインです。投稿や固定ページの記事に記述したH1からH6までの見出し用のHTMLタグを基に目次を自動生成します。
    ・WP Multibyte Patch---WP Multibyte Patch は、本家版、日本語版 WordPress のマルチバイト文字の取り扱いに関する不具合の累積的修正と強化を行うプラグインです。 
    ・WP Remove Category Base---URL から category を取り除くプラグインです。
    ・WP Social Bookmarking Light---ソーシャルボタンを設置するプラグインです。
    ・WP-PageNavi----<nav class="pagenavi"><?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } ?></nav>でページネーションを作成してくれます。
    ・カスタムフィールドテンプレート---カスタムフィールドを簡易的に作成することが出来ます。参照（url:https://afiru.net/custom.pdf）



    -----------------------------------------------------------------------------
    【PHP】ファイルの関数について
    -----------------------------------------------------------------------------
    ●初期設定
    　・header.php内には必ず「<?php wp_head(); ?>」を入れて下さい。
    　・footer.php内には必ず「<?php wp_footer(); ?>」を入れて下さい。

    ●ヘッダーの読込方法
    <?php get_header(); ?>---header.phpで規定した内容が表示されるようになります。


    ●フッターの読込方法
    <?php get_footer(); ?>---header.phpで規定した内容が表示されるようになります。


    ●サイドバーの読込方法
    <?php get_sidebar(); ?>---sidebar.phpで規定した内容が表示されるようになります。


    ●ナビゲーションの読み込み方法
    　スターターコンテンツを利用して、インストール時にナビゲーション「haader_menu」が生成されています。
      その他規定したメニューを呼び込む場合は「haader_menu」を設定したメニューに変更して下さい。
      また、選択されているページには「current-menu-item」というクラス名が付与されるので、画像を変えるなどする際にはこちらを利用して下さい。
      尚、挿入する場所に下記のコードを入れて下さい。
        <?php 
            if( has_nav_menu( 'haader_menu' ) ){ 
                wp_nav_menu ( array (
                     'menu' => 'haader_menu',
                     'theme_location' => 'haader_menu', 
                     'depth' => 2,
                     'container' => 'div',
                     'container_class'  => 'mainmenu',
                     'menu_class' => 'nav navbar-nav collapse navbar-collapse',
                     'fallback_cb' => 'wp_bootstrap_navwalker::fallback',
                     'walker' => new wp_bootstrap_navwalker()
                      ));
            } 
        ?>
    　このナビゲーションの他に、設定できるメニューとして「side_menu」「footer_menu」「social_menu」を用意しています。
      「has_nav_menu( 'haader_menu' )」の部分をそれぞれのメニュー名に変更し、
    　「'menu' => 'haader_menu',」「'theme_location' => 'haader_menu',」をそれぞれ変更して下さい。
      
      ヘッダーで2階層のドロップダウンはheader.scssで設定しています。



    ●一覧ページの作り方。
        <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
            <?php        
                //カスタムフィールドテンプレートと、get_custom_field_templateが有効の場合使用。
                if(function_exists('get_custom_field_template')) { $costomdate = get_custom_field_template($post->ID); } 
                if(function_exists('get_custom_field_like_button')) { get_custom_field_like_button(); } 
            ?>
            <?php echo get_the_title($post->ID); ?> ---タイトルの出力
            <?php echo get_the_excerpt($post->ID); ?>---抜粋の出力
            <?php the_content(); ?>---本文の出力
        <?php endwhile; // end of the loop. ?>



    ●詳細ページの作り方。
        <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
            <?php        
                //カスタムフィールドテンプレートと、get_custom_field_templateが有効の場合使用。
                if(function_exists('get_custom_field_template')) { $costomdate = get_custom_field_template($post->ID); } 
                if(function_exists('get_custom_field_like_button')) { get_custom_field_like_button(); } 
            ?>
            <?php echo get_the_title($post->ID); ?> ---タイトルの出力
            <?php the_content(); ?>---本文の出力
        <?php endwhile; // end of the loop. ?>



    ●新しくテンプレートを作って別ファイルで読み込む時
    "partials" というフォルダがテーマディレクトリ内にあり、"content-page.php" というテンプレートパーツがそのサブフォルダにある場合
    <?php get_template_part( 'partials/content', 'page' ); ?>
    このように使用してます。


    ●fuctions.phpで設定できる関数など
    https://gist.github.com/afiru
    こちらに記載しています。

