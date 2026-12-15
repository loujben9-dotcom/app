<?php
/**
 * SaverTrail theme setup.
 */

if (!defined('ABSPATH')) {
    exit;
}

function savertrail_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'savertrail_setup');

function savertrail_page_meta_description() {
    if (!is_singular('page')) {
        return;
    }

    if (
        defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || defined('THE_SEO_FRAMEWORK_VERSION')
    ) {
        return;
    }

    $page = get_queried_object();
    if (!($page instanceof WP_Post) || '' === trim($page->post_excerpt)) {
        return;
    }

    $description = wp_strip_all_tags($page->post_excerpt);
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
}
add_action('wp_head', 'savertrail_page_meta_description', 1);

function savertrail_enqueue_assets() {
    wp_enqueue_style(
        'savertrail-fonts',
        'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap',
        array(),
        null
    );
    wp_enqueue_style('savertrail-style', get_stylesheet_uri(), array('savertrail-fonts'), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'savertrail_enqueue_assets');

function savertrail_reading_time() {
    $post = get_post();
    if (!$post) {
        return '';
    }

    $content = $post->post_content;
    $content = do_shortcode($content);
    $content = wp_strip_all_tags($content);
    $word_count = str_word_count($content);
    $minutes = max(1, (int) ceil($word_count / 225));

    return sprintf(
        '<span class="sm-article-meta-item sm-reading-time"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 7v5l3 2"></path><circle cx="12" cy="12" r="9"></circle></svg><span>%d min read</span></span>',
        $minutes
    );
}
add_shortcode('savertrail_reading_time', 'savertrail_reading_time');

function savertrail_article_author() {
    $post = get_post();
    if (!$post) {
        return '';
    }

    $author_id = (int) $post->post_author;
    $author_name = $author_id ? get_the_author_meta('display_name', $author_id) : '';
    $author_name = $author_name ? $author_name : 'SaverTrail Editorial Team';

    return sprintf(
        '<span class="sm-article-meta-item sm-article-author"><span>By %s</span></span>',
        esc_html($author_name)
    );
}
add_shortcode('savertrail_article_author', 'savertrail_article_author');

function savertrail_hide_unpublished_post_date($block_content, $block) {
    if (empty($block['blockName']) || $block['blockName'] !== 'core/post-date') {
        return $block_content;
    }

    $post = get_post();
    if (!$post || !in_array($post->post_status, array('publish', 'private'), true)) {
        return '';
    }

    return $block_content;
}
add_filter('render_block_core/post-date', 'savertrail_hide_unpublished_post_date', 10, 2);
