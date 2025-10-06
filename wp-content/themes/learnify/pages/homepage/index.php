<?php

echo header_1(); ?>

<section id="home-carousel">


    <?php
    // Get carousel data from the plugin
    $carousel_data = lf_get_home_section('carousel');
    $carousel_items = isset($carousel_data['items']) ? $carousel_data['items'] : array();
    ?>

    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-pause="false">
        <div class="carousel-inner">
            <?php if (!empty($carousel_items)) : ?>
                <?php foreach ($carousel_items as $index => $item) : ?>
                    <?php
                    $image = isset($item['image']) ? $item['image'] : '';
                    $title = isset($item['title']) ? $item['title'] : '';
                    $subtitle = isset($item['subtitle']) ? $item['subtitle'] : '';
                    $btn1_text = isset($item['btn1_text']) ? $item['btn1_text'] : '';
                    $btn1_url = isset($item['btn1_url']) ? $item['btn1_url'] : '#';
                    $btn2_text = isset($item['btn2_text']) ? $item['btn2_text'] : '';
                    $btn2_url = isset($item['btn2_url']) ? $item['btn2_url'] : '#';
                    ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image); ?>" class="d-block w-100" alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>

                        <div class="content">
                            <div class="container">
                                <div class="row">
                                    <?php if ($title) : ?>
                                        <h2><?php echo esc_html($title); ?></h2>
                                    <?php endif; ?>

                                    <?php if ($subtitle) : ?>
                                        <p><?php echo esc_html($subtitle); ?></p>
                                    <?php endif; ?>

                                    <div class="d-grid gap-2 d-md-block">
                                        <?php if ($btn1_text) : ?>
                                            <a href="<?php echo esc_url($btn1_url); ?>" class="btn btn_1 btn-primary" type="button">
                                                <?php echo esc_html($btn1_text); ?>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($btn2_text) : ?>
                                            <a href="<?php echo esc_url($btn2_url); ?>" class="btn btn_1 btn-primary" type="button">
                                                <?php echo esc_html($btn2_text); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

        <?php if (count($carousel_items) > 1) : ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        <?php endif; ?>
    </div>



</section>


<section id="home-about">

    <div class="container">
        <div class="row align-items-center">

            <?php
            // Get about section data from the plugin
            $about_data = lf_get_home_section('about');
            $section_name = isset($about_data['section_name']) ? $about_data['section_name'] : 'About Us';
            $title = isset($about_data['title']) ? $about_data['title'] : 'Lorem Ipsum simply dummy text.';
            $paragraph = isset($about_data['paragraph']) ? $about_data['paragraph'] : '';
            $btn_text = isset($about_data['btn_text']) ? $about_data['btn_text'] : 'Learn More';
            $btn_url = isset($about_data['btn_url']) ? $about_data['btn_url'] : '#';
            ?>

            <div class="col-sm-12 col-lg-12 col-xl-6 left">
                <div class="sec-head">
                    <h2><?php echo esc_html($section_name); ?></h2>
                    <?php if ($title) : ?>
                        <h5><?php echo esc_html($title); ?></h5>
                    <?php endif; ?>
                </div>

                <div class="content">
                    <?php if ($paragraph) : ?>
                        <?php
                        // Output the HTML content directly
                        echo $paragraph;
                        ?>
                    <?php else : ?>
                    <?php endif; ?>
                </div>

                <?php if ($btn_text) : ?>
                    <a href="<?php echo esc_url($btn_url); ?>" class="btn btn_1 btn-primary" type="button">
                        <?php echo esc_html($btn_text); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="col-sm-12 col-lg-12 col-xl-6 right">

                <div class="box">

                    <h3>Upcoming Events</h3>


                    <?php
                    $events_args = array(
                        'post_type'      => 'upcoming_event',
                        'posts_per_page' => 3,
                        'meta_key'       => '_ue_event_date',
                        'orderby'        => 'meta_value',
                        'order'          => 'DESC',
                        'meta_query'     => array(
                            array(
                                'key'     => '_ue_event_date',
                                'compare' => 'EXISTS'
                            )
                        )
                    );

                    $events_query = new WP_Query($events_args);

                    if ($events_query->have_posts()) {
                        while ($events_query->have_posts()) {
                            $events_query->the_post();

                            $event_date = get_post_meta(get_the_ID(), '_ue_event_date', true);
                            $event_time = get_post_meta(get_the_ID(), '_ue_event_time', true);
                            $location = get_post_meta(get_the_ID(), '_ue_event_location', true);

                            // Format the date for display
                            $formatted_date = date('d F Y', strtotime($event_date));
                    ?>

                            <div class="event">
                                <div class="head">
                                    <h6><i class="ri-calendar-2-line"></i><?php echo esc_html($formatted_date); ?></h6>
                                </div>
                                <div class="body">
                                    <p><?php echo esc_html(get_the_title()); ?></p>
                                </div>
                                <div class="foot">
                                    <?php if ($event_time): ?>
                                        <span><i class="ri-time-line"></i><?php echo esc_html($event_time); ?></span>
                                    <?php endif; ?>
                                    <?php if ($location): ?>
                                        <span><i class="ri-map-pin-line"></i><?php echo esc_html($location); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                    <?php
                        }
                        wp_reset_postdata();
                    } else {
                        echo '<p>No upcoming events found.</p>';
                    }
                    ?>


                </div>

            </div>

        </div>
    </div>

</section>


<section id="home-apply-course">

    <div class="container">

        <div class="row">


            <div class="box">


                <div class="row">
                    <?php
                    // Get the apply courses data
                    $apply_courses = lf_get_home_section('apply_courses');
                    ?>

                    <?php if (!empty($apply_courses['items'])): ?>

                        <?php foreach ($apply_courses['items'] as $index => $item): ?>
                            <div class="col-sm-12 col-lg-12 col-xl-6 <?php echo $index === 0 ? 'left' : 'right'; ?>">
                                <?php if (!empty($item['title'])): ?>
                                    <h5><?php echo esc_html($item['title']); ?></h5>
                                <?php endif; ?>

                                <?php if (!empty($item['subtitle'])): ?>
                                    <p><?php echo esc_html($item['subtitle']); ?></p>
                                <?php endif; ?>

                                <?php if (!empty($item['btn_text']) && !empty($item['btn_url'])): ?>
                                    <a href="<?php echo esc_url($item['btn_url']); ?>" class="btn btn_1 btn-primary">
                                        <?php echo esc_html($item['btn_text']); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </div>


            </div>


        </div>
    </div>

</section>


<section id="home-our-courses">

    <div class="container">
        <div class="row">

            <?php
            // Get our_course section data from the plugin
            $our_course_data = lf_get_home_section('our_course');
            $section_name = isset($our_course_data['section_name']) ? $our_course_data['section_name'] : 'Our Courses';
            $title = isset($our_course_data['title']) ? $our_course_data['title'] : 'Lorem Ipsum simply dummy text.';
            ?>

            <div class="sec-head">
                <h2><?php echo esc_html($section_name); ?></h2>
                <?php if ($title) : ?>
                    <h5><?php echo esc_html($title); ?></h5>
                <?php endif; ?>
            </div>


            <?php
            $courses_args = array(
                'post_type'      => 'course',
                'posts_per_page' => 3, // Change this number to show more/less courses
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            $courses_query = new WP_Query($courses_args);

            if ($courses_query->have_posts()) {
                while ($courses_query->have_posts()) {
                    $courses_query->the_post();

                    $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $author_name = get_post_meta(get_the_ID(), '_course_author_name', true);
                    $author_image_id = get_post_meta(get_the_ID(), '_course_author_image_id', true);
                    $author_image_url = $author_image_id ? wp_get_attachment_image_url($author_image_id, 'thumbnail') : '';

                    // Fallback images if not set
                    $course_image = $featured_image ? $featured_image : home_url('/') . 'media/images/home-course_1.webp';
                    $author_avatar = $author_image_url ? $author_image_url : home_url('/') . 'root/images/home-author_1.webp';
            ?>

                    <div class="col-sm-12 col-lg-12 col-xl-4">
                        <div class="box">
                            <div class="head">
                                <img src="<?php echo esc_url($course_image); ?>" class="d-block w-100" alt="<?php the_title_attribute(); ?>">
                                <div class="type"><span>Free</span></div>
                            </div>

                            <div class="content">
                                <div class="body">
                                    <div class="reviews">
                                        <span><i class="ri-star-s-fill"></i><i class="ri-star-s-fill"></i><i class="ri-star-s-fill"></i><i class="ri-star-s-fill"></i><i class="ri-star-s-fill"></i></span>
                                        <span>( 13 Reviews )</span>
                                    </div>
                                    <p><?php echo esc_html(get_the_title()); ?></p>
                                </div>

                                <div class="foot">
                                    <div class="img-cont">
                                        <img src="<?php echo esc_url($author_avatar); ?>" class="d-block w-100" alt="<?php echo esc_attr($author_name ?: 'Author'); ?>">
                                    </div>
                                    <div class="author">
                                        <span><?php echo esc_html($author_name ?: 'Lorem ipsum'); ?></span>
                                    </div>
                                    <div class="attended"><i class="ri-user-fill"></i>22</div>
                                    <div class="likes"><i class="ri-heart-fill"></i>13</div>
                                </div>
                            </div>
                        </div>
                    </div>

            <?php
                }
                wp_reset_postdata();
            } else {
                echo '<div class="col-12"><p>No courses found.</p></div>';
            }
            ?>


        </div>
    </div>

</section>



<?php
// Get featured_teachers section data from the plugin
$teachers_data = lf_get_home_section('featured_teachers');
$section_name = isset($teachers_data['section_name']) ? $teachers_data['section_name'] : 'Featured Teachers';
$title = isset($teachers_data['title']) ? $teachers_data['title'] : 'Lorem Ipsum simply dummy text.';
$paragraph = isset($teachers_data['paragraph']) ? $teachers_data['paragraph'] : '';
$btn_text = isset($teachers_data['btn_text']) ? $teachers_data['btn_text'] : 'Career with us';
$btn_url = isset($teachers_data['btn_url']) ? $teachers_data['btn_url'] : '#';
$teachers = isset($teachers_data['items']) ? $teachers_data['items'] : array();
?>

<section id="home-featured-teachers">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-12 col-lg-12 col-xl-6 left">
                <div class="sec-head">
                    <h2><?php echo esc_html($section_name); ?></h2>
                    <?php if ($title) : ?>
                        <h5><?php echo esc_html($title); ?></h5>
                    <?php endif; ?>
                </div>

                <?php if ($paragraph) : ?>
                    <div class="content">
                        <?php echo wp_kses_post($paragraph); ?>
                    </div>
                <?php endif; ?>

                <?php if ($btn_text && $btn_url) : ?>
                    <a href="<?php echo esc_url($btn_url); ?>" class="btn btn_1 btn-primary">
                        <?php echo esc_html($btn_text); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="col-sm-12 col-lg-12 col-xl-6 right">
                <?php if (!empty($teachers)) : ?>
                    <div class="row">
                        <?php foreach ($teachers as $teacher) :
                            $image = isset($teacher['image']) ? $teacher['image'] : '';
                            $name = isset($teacher['name']) ? $teacher['name'] : '';
                            $role = isset($teacher['role']) ? $teacher['role'] : '';
                        ?>
                            <div class="col-sm-12 col-lg-12 col-xl-6">
                                <div class="box">
                                    <?php if ($image) : ?>
                                        <img src="<?php echo esc_url($image); ?>" class="d-block w-100" alt="<?php echo esc_attr($name); ?>">
                                    <?php else : ?>
                                    <?php endif; ?>

                                    <div class="content">
                                        <?php if ($name) : ?>
                                            <h5><?php echo esc_html($name); ?></h5>
                                        <?php endif; ?>

                                        <?php if ($role) : ?>
                                            <p><?php echo esc_html($role); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<?php
// Get publications section data
$publications_data = lf_get_home_section('publications');
$section_name = isset($publications_data['section_name']) ? $publications_data['section_name'] : 'Publications';
$title = isset($publications_data['title']) ? $publications_data['title'] : 'Lorem Ipsum simply dummy text.';
$publications = isset($publications_data['items']) ? $publications_data['items'] : array();
?>

<section id="home-publications" style="background-image: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?php echo home_url('/') . 'media/images/home-carousel_1.webp' ?>;">
    <div class="container">
        <div class="row align-items-center">
            <div class="sec-head dark">
                <h2><?php echo esc_html($section_name); ?></h2>
                <?php if ($title) : ?>
                    <h5><?php echo esc_html($title); ?></h5>
                <?php endif; ?>
            </div>

            <?php if (!empty($publications)) : ?>
                <?php foreach ($publications as $publication) : ?>
                    <div class="col-sm-12 col-lg-12 col-xl-6">
                        <div class="box">
                            <div class="img-cont">
                                <div class="img-wrapper">
                                    <img src="<?php echo esc_url($publication['image'] ?? home_url('/') . 'root/images/home-author_1.webp'); ?>"
                                        class="d-block w-100"
                                        alt="<?php echo esc_attr($publication['name'] ?? 'Publication'); ?>">
                                </div>
                                <div class="quote"><i class="ri-double-quotes-r"></i></div>
                            </div>
                            <div class="content">
                                <?php if (!empty($publication['para'])) : ?>
                                    <p><?php echo esc_html($publication['para']); ?></p>
                                <?php endif; ?>

                                <?php if (!empty($publication['name'])) : ?>
                                    <h5><?php echo esc_html($publication['name']); ?></h5>
                                <?php endif; ?>

                                <?php if (!empty($publication['role'])) : ?>
                                    <h6><?php echo esc_html($publication['role']); ?></h6>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>


<section id="home-latest-news">
    <div class="container">
        <div class="row">

            <?php
            // Get latest_news section data
            $news_data = lf_get_home_section('latest_news');
            $section_name = isset($news_data['section_name']) ? $news_data['section_name'] : 'Latest News';
            $title = isset($news_data['title']) ? $news_data['title'] : 'Stay updated with our latest news';
            ?>

            <div class="sec-head">
                <h2><?php echo esc_html($section_name); ?></h2>
                <?php if ($title) : ?>
                    <h5><?php echo esc_html($title); ?></h5>
                <?php endif; ?>
            </div>

            <?php
            $posts_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 4, // Get 4 posts total (1 for left + 3 for right)
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            $posts_query = new WP_Query($posts_args);

            if ($posts_query->have_posts()) {
                $post_count = 0;

                while ($posts_query->have_posts()) {
                    $posts_query->the_post();
                    $post_count++;

                    $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $post_image = $featured_image ? $featured_image : home_url('/') . 'media/images/home-course_1.webp';
                    $post_date = get_the_date('d F Y');
                    $author_name = get_the_author();
                    $excerpt = wp_trim_words(get_the_excerpt(), 15);

                    // First post goes to left column
                    if ($post_count === 1) {
            ?>
                        <div class="col-sm-12 col-lg-12 col-xl-5 left">
                            <div class="box">
                                <div class="img-cont">
                                    <img src="<?php echo esc_url($post_image); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                                <div class="content">
                                    <div class="meta">
                                        <span><i class="ri-calendar-2-line"></i><?php echo esc_html($post_date); ?></span>
                                        <span><i class="ri-user-line"></i><?php echo esc_html($author_name); ?></span>
                                    </div>
                                    <h5><?php echo esc_html(get_the_title()); ?></h5>
                                    <p><?php echo esc_html($excerpt); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-lg-12 col-xl-7 right">
                        <?php
                    }
                    // Next 3 posts go to right column
                    else {
                        ?>
                            <div class="box">
                                <div class="img-cont">
                                    <img src="<?php echo esc_url($post_image); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                                <div class="content">
                                    <div class="meta">
                                        <span><i class="ri-calendar-2-line"></i><?php echo esc_html($post_date); ?></span>
                                        <span><i class="ri-user-line"></i><?php echo esc_html($author_name); ?></span>
                                    </div>
                                    <h5><?php echo esc_html(get_the_title()); ?></h5>
                                    <p><?php echo esc_html($excerpt); ?></p>
                                </div>
                            </div>
                <?php
                    }
                }

                // Close the right column div
                if ($post_count > 0) {
                    echo '</div>'; // Close .right div
                }

                wp_reset_postdata();
            } else {
                echo '<div class="col-12"><p>No posts found.</p></div>';
            }
                ?>

                        </div>
        </div>
</section>



<?php
// Get clients section data
$clients_data = lf_get_home_section('clients');
$client_images = isset($clients_data['images']) ? $clients_data['images'] : array();
?>

<section id="home-clients">
    <div class="container">
        <div class="row">
            <?php if (!empty($client_images)) : ?>
                <?php foreach ($client_images as $client) : ?>
                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="box">
                            <img src="<?php echo esc_url(is_array($client) ? ($client['image'] ?? '') : $client); ?>" alt="">
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
            <?php endif; ?>
        </div>
    </div>
</section>



<?php echo footer_1();
