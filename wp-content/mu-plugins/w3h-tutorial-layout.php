<?php
/**
 * Plugin Name: W3HTMLSchool Tutorial Layout System
 * Description: Reusable 3-column documentation template applied to all pages except the homepage, with dynamic course header, accordion chapters, top/bottom Previous/Next navigation, and real Right Ad Sidebar integration.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue professional documentation fonts (Plus Jakarta Sans, Inter, JetBrains Mono).
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'w3h-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
        [],
        null
    );
});

/**
 * Map Custom Sidebars IDs to technology metadata, nav menus, and top-nav labels.
 */
function w3h_get_course_context($post_id = 0)
{
    if (!$post_id) {
        $post_id = get_queried_object_id();
    }
    if (!$post_id) {
        return null;
    }

    $map = [
        'cs-13' => ['badge' => 'HTML', 'cardBg' => '#FFF3EB', 'bg' => '#EA580C', 'fg' => '#FFFFFF', 'title' => 'HTML Tutorial', 'sub' => 'Learn HTML Step by Step', 'menu' => 4, 'top' => 'HTML'],
        'cs-2' => ['badge' => 'PHP', 'cardBg' => '#F3EEFF', 'bg' => '#6366F1', 'fg' => '#FFFFFF', 'title' => 'PHP Tutorial', 'sub' => 'Learn PHP Step by Step', 'menu' => 5, 'top' => 'PHP'],
        'cs-3' => ['badge' => 'SQL', 'cardBg' => '#ECFDF5', 'bg' => '#059669', 'fg' => '#FFFFFF', 'title' => 'MySQL Tutorial', 'sub' => 'Learn MySQL Step by Step', 'menu' => 6, 'top' => 'MYSQL'],
        'cs-4' => ['badge' => 'C', 'cardBg' => '#EEF2FF', 'bg' => '#1D4ED8', 'fg' => '#FFFFFF', 'title' => 'C Programming', 'sub' => 'Learn C Step by Step', 'menu' => 11, 'top' => 'C'],
        'cs-7' => ['badge' => 'Re', 'cardBg' => '#E6F9FC', 'bg' => '#0891B2', 'fg' => '#FFFFFF', 'title' => 'React Tutorial', 'sub' => 'Learn React Step by Step', 'menu' => 134, 'top' => 'REACT'],
        'cs-8' => ['badge' => 'Sp', 'cardBg' => '#DCFCE7', 'bg' => '#16A34A', 'fg' => '#FFFFFF', 'title' => 'Spring Tutorial', 'sub' => 'Learn Spring Step by Step', 'menu' => 135, 'top' => 'JAVA'],
        'cs-9' => ['badge' => 'Py', 'cardBg' => '#EFF6FF', 'bg' => '#2563EB', 'fg' => '#FFFFFF', 'title' => 'Python Tutorial', 'sub' => 'Learn Python Step by Step', 'menu' => 136, 'top' => 'PYTHON'],
        'cs-10' => ['badge' => 'Sv', 'cardBg' => '#FEF3C7', 'bg' => '#D97706', 'fg' => '#FFFFFF', 'title' => 'Servlet Tutorial', 'sub' => 'Learn Servlets Step by Step', 'menu' => 137, 'top' => 'SERVLET'],
        'cs-11' => ['badge' => 'DS', 'cardBg' => '#F5F3FF', 'bg' => '#7C3AED', 'fg' => '#FFFFFF', 'title' => 'Data Science', 'sub' => 'Learn Data Science Step by Step', 'menu' => 148, 'top' => 'DATA SCIENCE'],
        'cs-12' => ['badge' => 'Ja', 'cardBg' => '#FFF1F2', 'bg' => '#DC2626', 'fg' => '#FFFFFF', 'title' => 'Java Tutorial', 'sub' => 'Learn Java Step by Step', 'menu' => 149, 'top' => 'JAVA'],
    ];

    $cs_rep = get_post_meta($post_id, '_cs_replacements', true);
    if (is_array($cs_rep) && !empty($cs_rep['sidebar-1']) && isset($map[$cs_rep['sidebar-1']])) {
        return $map[$cs_rep['sidebar-1']];
    }
    return null;
}

/**
 * Apply the 3-column left-sidebar template consistently to all pages except the homepage.
 */
add_filter('astra_page_layout', function ($layout) {
    if (is_page() && !is_front_page()) {
        return 'left-sidebar';
    }
    return $layout;
});

/**
 * Highlight the matching top-nav technology pill on all tutorial sub-pages.
 */
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    if (is_front_page() || empty($args->menu_id)) {
        return $classes;
    }
    $course = w3h_get_course_context();
    if ($course && strcasecmp(trim($item->title), $course['top']) === 0) {
        $classes[] = 'current-menu-item';
    }
    return $classes;
}, 10, 3);

/**
 * Register dedicated Right Ad Sidebar widget area.
 */
add_action('widgets_init', function () {
    register_sidebar([
        'name' => __('Right Ad Sidebar', 'w3htmlschool'),
        'id' => 'w3h-right-ad-sidebar',
        'description' => __('Add your Ad Inserter or AdSense widget here for the tutorial right sidebar.', 'w3htmlschool'),
        'before_widget' => '<div id="%1$s" class="widget w3h-right-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<span class="w3h-ad-caption">',
        'after_title' => '</span>',
    ]);
});

/**
 * Inject Dynamic Course Header at the top of the left sidebar (#secondary).
 */
add_action('dynamic_sidebar_before', function ($index) {
    if (is_front_page() || is_home() || $index !== 'sidebar-1') {
        return;
    }
    $course = w3h_get_course_context();
    if (!$course) {
        return;
    }
    echo '<div class="w3h-course-header" style="background:' . esc_attr($course['cardBg']) . ';">';
    echo '<span class="w3h-course-badge" style="background:' . esc_attr($course['bg']) . ';color:' . esc_attr($course['fg']) . ';">' . esc_html($course['badge']) . '</span>';
    echo '<div class="w3h-course-meta">';
    echo '<div class="w3h-course-title">' . esc_html($course['title']) . '</div>';
    echo '<div class="w3h-course-sub">' . esc_html($course['sub']) . '</div>';
    echo '</div></div>';
});

/**
 * Mobile Course Menu toggle button above main article on inner pages.
 */
add_action('astra_primary_content_top', function () {
    if (is_front_page() || is_home()) {
        return;
    }
    $course = w3h_get_course_context();
    $label = $course ? $course['title'] . ' Menu' : 'Course Menu';
    echo '<div class="w3h-mobile-course-bar">';
    echo '<button type="button" id="w3h-course-toggle" class="w3h-course-toggle-btn" aria-expanded="false" aria-controls="secondary">';
    echo '<span>&#9776;</span> <span>' . esc_html($label) . '</span>';
    echo '</button>';
    echo '</div>';
});

/**
 * Render Previous / Quiz (if available) / Next bar on tutorial pages.
 */
z

/**
 * Right Sidebar: Real Advertisement Plugin Output + Related Tutorials.
 */
add_action('astra_content_bottom', function () {
    if (is_front_page() || is_home()) {
        return;
    }

    echo '<aside id="w3h-right-ad-sidebar" class="w3h-right-rail" aria-label="Sidebar">';

    if (is_active_sidebar('w3h-right-ad-sidebar')) {
        echo '<div class="w3h-ad-wrap"><span class="w3h-ad-caption">ADVERTISEMENT</span>';
        dynamic_sidebar('w3h-right-ad-sidebar');
        echo '</div>';
    }

    $post_id = get_queried_object_id();
    $course = w3h_get_course_context($post_id);
    $related = [];

    if ($course && !empty($course['menu'])) {
        $items = wp_get_nav_menu_items($course['menu']);
        if (is_array($items)) {
            foreach ($items as $item) {
                if (!empty($item->url) && $item->url !== '#' && (int) $item->object_id !== (int) $post_id && !empty($item->title)) {
                    $related[] = ['title' => $item->title, 'url' => $item->url];
                    if (count($related) >= 6) {
                        break;
                    }
                }
            }
        }
    }

    if (empty($related)) {
        $recent = get_posts(['numberposts' => 5, 'post_status' => 'publish', 'exclude' => [$post_id]]);
        foreach ($recent as $rp) {
            $related[] = ['title' => $rp->post_title, 'url' => get_permalink($rp->ID)];
        }
    }

    if (!empty($related)) {
        echo '<div class="w3h-right-widget">';
        echo '<h3 class="w3h-right-title">' . ($course ? esc_html($course['title'] . ' Topics') : 'Related Tutorials') . '</h3>';
        echo '<ul class="w3h-related-list">';
        foreach ($related as $rel) {
            echo '<li><a href="' . esc_url($rel['url']) . '">' . esc_html($rel['title']) . '</a></li>';
        }
        echo '</ul></div>';
    }

    echo '</aside>';
});

/**
 * Output TechArticle + automatic FAQPage JSON-LD schema on tutorial pages for SEO & AI Search.
 */
add_action('wp_head', function () {
    if (is_front_page() || is_home() || !is_singular()) {
        return;
    }
    $post_id = get_queried_object_id();
    $course = w3h_get_course_context($post_id);
    $post = get_post($post_id);
    if (!$post) {
        return;
    }

    if ($course) {
        $desc = get_post_meta($post_id, '_yoast_wpseo_metadesc', true);
        if (!$desc) {
            $desc = wp_trim_words(wp_strip_all_tags($post->post_content), 28, '...');
        }
        $techSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['TechArticle', 'LearningResource'],
            'headline' => wp_strip_all_tags(get_the_title($post_id)),
            'description' => $desc,
            'url' => get_permalink($post_id),
            'datePublished' => get_the_date('c', $post_id),
            'dateModified' => get_the_modified_date('c', $post_id),
            'educationalLevel' => 'Beginner to Intermediate',
            'inLanguage' => 'en',
            'about' => [
                '@type' => 'Thing',
                'name' => $course['title'],
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'W3HTMLSchool',
                'url' => home_url('/'),
            ],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($techSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    }

    // Automatic FAQPage schema if post contains a Frequently Asked Questions section with <h3> + <p> pairs
    if (stripos($post->post_content, 'Frequently Asked Questions') !== false) {
        $faqPart = stristr($post->post_content, 'Frequently Asked Questions');
        if (preg_match_all('/<h3[^>]*>(.*?)<\/h3>\s*<p[^>]*>(.*?)<\/p>/is', $faqPart, $matches, PREG_SET_ORDER)) {
            $entities = [];
            foreach ($matches as $m) {
                $q = trim(wp_strip_all_tags($m[1]));
                $a = trim(wp_strip_all_tags($m[2]));
                if ($q && $a) {
                    $entities[] = [
                        '@type' => 'Question',
                        'name' => $q,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $a,
                        ],
                    ];
                }
            }
            if (!empty($entities)) {
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $entities,
                ];
                echo '<script type="application/ld+json">' . wp_json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
            }
        }
    }
}, 25);

/**
 * Accordion Chapters + Mobile Course Menu Toggle JS.
 */
add_action('wp_footer', function () {
    if (is_front_page() || is_home()) {
        return;
    }
    ?>
    <script>
        (function () {
            var sidebar = document.getElementById('secondary');
            if (sidebar) {
                var chapters = sidebar.querySelectorAll('ul.menu > li.menu-item-has-children');
                var hasActive = false;
                chapters.forEach(function (li) {
                    var sub = li.querySelector('ul.sub-menu');
                    var link = li.querySelector(':scope > a');
                    if (!sub || !link) return;

                    var isCurrent = li.classList.contains('current-menu-ancestor') ||
                        li.classList.contains('current-menu-parent') ||
                        !!li.querySelector('.current-menu-item, .current_page_item');
                    if (isCurrent) {
                        li.classList.add('w3h-open');
                        hasActive = true;
                    }

                    link.setAttribute('role', 'button');
                    link.setAttribute('aria-expanded', isCurrent ? 'true' : 'false');
                    link.addEventListener('click', function (e) {
                        if (link.getAttribute('href') === '#') {
                            e.preventDefault();
                        }
                        var open = li.classList.toggle('w3h-open');
                        link.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });
                });

                if (!hasActive && chapters.length > 0) {
                    chapters[0].classList.add('w3h-open');
                    var firstLink = chapters[0].querySelector(':scope > a');
                    if (firstLink) firstLink.setAttribute('aria-expanded', 'true');
                }
            }

            var toggleBtn = document.getElementById('w3h-course-toggle');
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    var open = sidebar.classList.toggle('w3h-mobile-open');
                    toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>
    <?php
}, 30);
