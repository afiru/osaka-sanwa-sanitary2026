<?php get_header(); ?>
<main class="main_index_contener" id="main_contener">
    <div class="main_contenrs">
        <div id="index_main_contents_slaider" class="main_contents_slaider">
            <ul></ul>
        </div>
        <section class="news">
            <h2 id="index_news_title"></h2>
            <div id="index_news_list" class="topics_wapper"><ul></ul></div>
            <div id="index_news_list_link" class="links"></div>
        </section>
        <section class="voice">
            <h2 id="index_voice_title"></h2>
            <div id="index_voice_list" class="topics_wapper"><ul></ul></div>
            <div id="index_voice_list_link" class="links"></div>
        </section>
    </div>
    <?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>