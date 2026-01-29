<?php
/*
Plugin Name: Projects CPT 
Author: You
Version: 1.0
*/


add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    );


    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        ['jquery'],
        null,
        true
    );

    wp_enqueue_script(
        'sweetalert',
        'https://cdn.jsdelivr.net/npm/sweetalert2@11',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'contact-ajax',
        plugin_dir_url(__FILE__) . 'js/ajax.js',

        ['jquery', 'sweetalert'],
        null,
        true
    );

    wp_localize_script('contact-ajax', 'ajaxObj', [
        'ajax_url' => admin_url('admin-ajax.php')
    ]);
});


add_action('init', function () {

    register_post_type('project', [
        'labels' => [
            'name' => 'Projects',
            'singular_name' => 'Project'
        ],
        'public' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail']
    ]);
});



add_shortcode('latest_posts', 'show_latest_posts');

function show_latest_posts()
{
    ob_start();
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 5,
        'order' => 'DESC',
        'orderby' => 'post_date',
    );
    $my_query = new WP_Query($args);
    if ($my_query->have_posts()) :
        echo '<ul>';
        while ($my_query->have_posts()) : $my_query->the_post();
            echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
        endwhile;
        echo '</ul>';
    endif;
    wp_reset_postdata();
    return ob_get_clean();
}


add_shortcode('projects_list', function () {

    $query = new WP_Query([
        'post_type' => 'project',
        'posts_per_page' => -1
    ]);

    $output = '<div class="projects">';

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $output .= '<h3>' . get_the_title() . '</h3>';
            $output .= get_the_post_thumbnail(get_the_ID(), 'medium');
            $output .= '<p>' . get_the_content() . '</p>';
        }
        wp_reset_postdata();
    } else {
        $output .= '<p>No projects found</p>';
    }

    $output .= '</div>';
    return $output;
});

add_shortcode('contact_form', function () {

    return '
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-3 text-center">Contact Us</h4>

                        <form id="contactForm">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" id="cf_name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" id="cf_email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea id="cf_message" class="form-control" rows="4"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Submit
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    ';
});



add_action('wp_ajax_submit_contact_form', 'submit_contact_form_ajax');


function submit_contact_form_ajax()
{
    global $wpdb;
    $table = $wpdb->prefix . 'contact_form';

    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    if (empty($name) || empty($email)) {
        wp_send_json_error('Name and Email are required');
    }


    $wpdb->insert($table, [
        'name'    => $name,
        'email'   => $email,
        'message' => $message
    ]);


    wp_send_json_success('Form submitted successfully');
}


add_action('rest_api_init', function () {


    register_rest_route('custom/v1', '/projects', [
        'methods'  => 'GET',
        'callback' => 'get_projects_api',
    ]);


    register_rest_route('custom/v1', '/add-project', [
        'methods'             => 'POST',
        'callback'            => 'add_project_api',
        'permission_callback' => '__return_true'
    ]);


    register_rest_route('custom/v1', '/delete-project', [
        'methods'             => 'POST',
        'callback'            => 'delete_project_api',
        'permission_callback' => '__return_true'
    ]);
});

function get_projects_api()
{
    return get_posts([
        'post_type' => 'project',
        'numberposts' => -1
    ]);
}

function add_project_api($request)
{

    $title   = $request->get_param('title');
    $content = $request->get_param('content');
    $image   = $request->get_param('image');

    if (empty($title)) {
        return new WP_Error(
            'no_title',
            'Project title is required',
            ['status' => 400]
        );
    }

    $post_id = wp_insert_post([
        'post_type'    => 'project',
        'post_title'   => $title,
        'post_content' => $content,
        'post_status'  => 'publish'
    ]);

    if (is_wp_error($post_id)) {
        return new WP_Error(
            'insert_failed',
            'Project not created',
            ['status' => 500]
        );
    }

    if (!empty($image)) {
        set_post_thumbnail($post_id, (int) $image);
    }

    return [
        'success' => true,
        'message' => 'Project created successfully',
        'data' => [
            'id'    => $post_id,
            'title' => get_the_title($post_id),
            'image' => get_the_post_thumbnail_url($post_id, 'medium')
        ]
    ];
}
function delete_project_api($request)
{
    $post_id = (int) $request->get_param('id');

    if (!$post_id) {
        return new WP_Error(
            'no_id',
            'Project ID is required',
            ['status' => 400]
        );
    }

    if (get_post_type($post_id) !== 'project') {
        return new WP_Error(
            'invalid_post',
            'This is not a project post',
            ['status' => 400]
        );
    }

    wp_delete_post($post_id, true);

    return [
        'success' => true,
        'message' => 'Project deleted successfully',
        'post_id' => $post_id
    ];
}
