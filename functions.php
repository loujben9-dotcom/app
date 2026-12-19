<?php
/**
 * SaverTrail theme setup.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('SAVERTRAIL_CONTACT_EMAIL')) {
    define('SAVERTRAIL_CONTACT_EMAIL', 'savetrailer@gmail.com');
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

function savertrail_navigation_active_state() {
    if (is_admin()) {
        return;
    }

    echo <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
  var header = document.querySelector('.sm-header');
  if (!header) return;

  var currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
  var links = header.querySelectorAll('.wp-block-navigation-item__content');

  links.forEach(function (link) {
    var item = link.closest('.wp-block-navigation-item');
    if (!item) return;

    var linkPath = '/';
    try {
      linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
    } catch (error) {
      return;
    }

    var isActive = currentPath === linkPath;
    if (linkPath !== '/' && currentPath.indexOf(linkPath + '/') === 0) {
      isActive = true;
    }

    if (isActive) {
      item.classList.add('current-menu-item');
      link.setAttribute('aria-current', 'page');
    }
  });
});
</script>
HTML;
}
add_action('wp_footer', 'savertrail_navigation_active_state');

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

function savertrail_contact_form_markup() {
    $status = isset($_GET['contact_status']) && is_string($_GET['contact_status'])
        ? sanitize_key(wp_unslash($_GET['contact_status']))
        : '';
    $output = '<section class="sm-contact-form-section" aria-labelledby="sm-contact-form-title">';
    $output .= '<h2 id="sm-contact-form-title">Send us a message</h2>';
    $output .= '<p>Share a question or suggestion and we will reply by email. We use your details only to respond; please do not include sensitive information.</p>';

    if ('sent' === $status) {
        $output .= '<p class="sm-contact-form-notice sm-contact-form-notice--success" role="status">Thanks for reaching out. Your message has been submitted.</p>';
    } elseif ('failed' === $status) {
        $output .= '<p class="sm-contact-form-notice sm-contact-form-notice--error" role="alert">We could not send your message. Please email us directly at <a href="' . esc_url('mailto:' . SAVERTRAIL_CONTACT_EMAIL) . '">' . esc_html(SAVERTRAIL_CONTACT_EMAIL) . '</a>.</p>';
    } elseif ('invalid' === $status) {
        $output .= '<p class="sm-contact-form-notice sm-contact-form-notice--error" role="alert">Please check your details and try again.</p>';
    }

    $output .= '<form class="sm-contact-form" action="' . esc_url(admin_url('admin-post.php')) . '" method="post">';
    $output .= '<input type="hidden" name="action" value="savertrail_contact">';
    $output .= wp_nonce_field('savertrail_contact_form', 'savertrail_contact_nonce', false, false);
    $output .= '<div class="sm-contact-form__honeypot" aria-hidden="true"><label for="savertrail-contact-website">Leave this field empty</label><input id="savertrail-contact-website" type="text" name="savertrail_contact_website" tabindex="-1" autocomplete="off"></div>';
    $output .= '<label for="savertrail-contact-name">Your name</label>';
    $output .= '<input id="savertrail-contact-name" type="text" name="savertrail_contact_name" autocomplete="name" maxlength="120" required>';
    $output .= '<label for="savertrail-contact-email">Email address</label>';
    $output .= '<input id="savertrail-contact-email" type="email" name="savertrail_contact_sender" autocomplete="email" maxlength="254" required>';
    $output .= '<label for="savertrail-contact-message">Message</label>';
    $output .= '<textarea id="savertrail-contact-message" name="savertrail_contact_message" rows="6" maxlength="5000" required></textarea>';
    $output .= '<button class="sm-button" type="submit">Send message</button>';
    $output .= '</form></section>';

    return $output;
}

function savertrail_add_contact_form($content) {
    if (is_admin() || !is_page('contact') || !is_main_query()) {
        return $content;
    }

    $disabled_notice = 'The contact form is not accepting submissions while WordPress email delivery is being configured. We will enable it once messages can be routed to the SaverTrail inbox.';
    $replacement_notice = 'Use the form below to send us a message. If email delivery is unavailable, the page will provide a direct contact option.';
    $form = savertrail_contact_form_markup();
    $pattern = '~<p\b[^>]*>\s*' . preg_quote($disabled_notice, '~') . '\s*</p>~';
    $updated_content = preg_replace($pattern, '<p>' . $replacement_notice . '</p>' . $form, $content, 1, $replacements);

    if (1 === $replacements && null !== $updated_content) {
        return $updated_content;
    }

    return str_replace($disabled_notice, $replacement_notice, $content) . $form;
}
add_filter('the_content', 'savertrail_add_contact_form', 20);

function savertrail_contact_redirect($status) {
    $contact_page = get_page_by_path('contact');
    $contact_url = $contact_page ? get_permalink($contact_page) : home_url('/contact/');

    wp_safe_redirect(add_query_arg('contact_status', $status, $contact_url));
    exit;
}

function savertrail_handle_contact_form() {
    $request_method = isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD'])
        ? strtoupper(wp_unslash($_SERVER['REQUEST_METHOD']))
        : '';

    if ('POST' !== $request_method) {
        wp_die('Invalid request method.', '', array('response' => 405));
    }

    $nonce = isset($_POST['savertrail_contact_nonce']) && is_string($_POST['savertrail_contact_nonce'])
        ? wp_unslash($_POST['savertrail_contact_nonce'])
        : '';

    if (!wp_verify_nonce($nonce, 'savertrail_contact_form')) {
        wp_die('Your form session expired. Please return to the contact page and try again.', '', array('response' => 403));
    }

    $name = isset($_POST['savertrail_contact_name']) && is_string($_POST['savertrail_contact_name'])
        ? sanitize_text_field(wp_unslash($_POST['savertrail_contact_name']))
        : '';
    $sender = isset($_POST['savertrail_contact_sender']) && is_string($_POST['savertrail_contact_sender'])
        ? sanitize_email(wp_unslash($_POST['savertrail_contact_sender']))
        : '';
    $message = isset($_POST['savertrail_contact_message']) && is_string($_POST['savertrail_contact_message'])
        ? sanitize_textarea_field(wp_unslash($_POST['savertrail_contact_message']))
        : '';
    $honeypot = isset($_POST['savertrail_contact_website']) && is_string($_POST['savertrail_contact_website'])
        ? sanitize_text_field(wp_unslash($_POST['savertrail_contact_website']))
        : '';

    if ('' !== $honeypot || '' === $name || strlen($name) > 480 || !is_email($sender) || '' === $message || strlen($message) > 20000) {
        savertrail_contact_redirect('invalid');
    }

    $body = "Name: {$name}\nEmail: {$sender}\n\n{$message}";
    $sent = wp_mail(
        SAVERTRAIL_CONTACT_EMAIL,
        'New message from the SaverTrail contact form',
        $body,
        array('Reply-To: ' . $sender)
    );

    savertrail_contact_redirect($sent ? 'sent' : 'failed');
}
add_action('admin_post_nopriv_savertrail_contact', 'savertrail_handle_contact_form');
add_action('admin_post_savertrail_contact', 'savertrail_handle_contact_form');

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
