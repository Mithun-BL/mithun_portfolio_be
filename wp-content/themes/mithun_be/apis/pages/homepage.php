<?php
function all_pages_data($request)
{
    // Get slug from URL
    $slug = sanitize_text_field($request['slug']);

    // Fetch page by slug
    $args = array(
        'name'        => $slug,
        'post_type'   => 'page',
        'post_status' => 'publish',
        'numberposts' => 1,
    );

    $pages = get_posts($args);

    if (empty($pages)) {
        return new WP_Error(
            'page_not_found',
            'Page not found: ' . $slug,
            array('status' => 404)
        );
    }

    $page = $pages[0];

    // Flexible Content
    if (have_rows('global_components', $page->ID)) {
        while (have_rows('global_components', $page->ID)) {
            the_row();

            switch (get_row_layout()) {

                case 'home_hero_banner':

                    $data['home_page_banner'] = array(
                        'layout' => 'home_banner',
                        'label' =>get_sub_field('home_banner_label'),
                        'heading' =>get_sub_field('home_banner_heading'),
                        'cta_text' =>get_sub_field('home_banner_cta_text'),
                        'cta_link' =>get_sub_field('home_banner_cta_link'),
                    );

                    break;

                    case 'home_coding-journey':

                    $data['coding-journey'] = array(
                        'layout' => 'coding-journey',
                        'label' =>get_sub_field('home_banner_label'),
                        'heading' =>get_sub_field('home_banner_heading'),
                        'cta_text' =>get_sub_field('home_banner_cta_text'),
                        'cta_link' =>get_sub_field('home_banner_cta_link'),
                    );

                    break;
            }
        }
    }

    return array(
        'status'  => true,
        'message' => 'success',
        'data'    => $data,
    );
}

// Register API Route
add_action('rest_api_init', function () {
    register_rest_route('api', '/pages/(?P<slug>[a-zA-Z0-9-]+)', array(
        'methods'  => array('POST'),
        'callback' => 'all_pages_data',
    ));
});


?>