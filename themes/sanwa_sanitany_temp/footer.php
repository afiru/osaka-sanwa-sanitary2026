<div class="go_page_top">
    <a href="#site_top"><span class="icon">Page Top</span></a>
</div>
    <footer>
        <div class="footer_logo">
            <div class="log_area">
                <a id="footer_log" href="/"></a>
                <div class="pref_box" id="copo_footer_info"></div>
            </div>
        </div>            
        <nav id="footer_nav"></nav>
    </footer>
    <address id="custom_address_pref"></address>
</div>
<?php wp_footer(); ?>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&amp;display=swap" id="gwebfont" />
<link href="//fonts.googleapis.com/earlyaccess/sawarabimincho.css" id="mwebfont" />
<link href="<?php echo get_bloginfo('template_url'); ?>/css/basestyle.css" id="main_css" />
<link href="/wp-content/themes/sanwa_sanitany_temp/css/jquery.bxslider.min.css" id="bxslider" />
<script type="text/javascript" src='/wp-content/themes/sanwa_sanitany_temp/js/js_lib.js'></script>
<script>
(function () {
    var n = document.getElementById('main_css');
    n.rel = 'stylesheet';
})();
(function () {
    var n = document.getElementById('bxslider');
    n.rel = 'stylesheet';
})();
(function () {
var webfonts = document.getElementById('gwebfont');
webfonts.rel = 'stylesheet';
})();
(function () {
var webfonts = document.getElementById('mwebfont');
webfonts.rel = 'stylesheet';
})();
</script>
</body>
</html>
