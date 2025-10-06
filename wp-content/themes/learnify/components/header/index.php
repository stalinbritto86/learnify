<?php

function header_1()
{

    if (wp_is_mobile()) { ?>
        <header class="header-scroll mobile-header">
            <nav class="container navbar fixed-top">
                <div class="row">
                    <div class="header-logo">
                        <a class="navbar-brand" href="<?php echo home_url(); ?>"><img src="<?php echo get_option('header_logo'); ?>" alt="<?php echo get_bloginfo('name') . ' - ' . get_bloginfo('description') ?>"></a>
                    </div>


                    <a class="menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasLeft" aria-controls="offcanvasLeft"><i class="ri ri-menu-3-line"></i></a>
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasLeft" aria-labelledby="offcanvasLeftLabel">
                        <div class="offcanvas-header">
                            <h5 id="offcanvasLeftLabel">Menu</h5>
                            <button type="button" class="text-reset" data-bs-dismiss="offcanvas" aria-label="Close"><i class="ri ri-arrow-left-line"></i></button>
                        </div>
                        <div class="offcanvas-body">
                            <nav id="navbarNav">
                                <ul class="navbar-nav">
                                    <?php
                                    $menu_items = get_option('header_menu_items', []);

                                    if (is_array($menu_items) && !empty($menu_items)) {
                                        $count = 0;
                                        foreach ($menu_items as $item) {
                                            $count++;
                                            $is_active = ($count === 1) ? 'active' : ''; // first item active
                                            $text = isset($item['text']) ? esc_html($item['text']) : '';
                                            $url  = isset($item['url']) ? esc_url($item['url']) : '#';
                                    ?>
                                            <li class="nav-item">
                                                <a class="nav-link <?php echo $is_active; ?>" href="<?php echo $url; ?>">
                                                    <?php echo $text; ?>
                                                </a>
                                            </li>
                                    <?php
                                        }
                                    }
                                    ?>
                                </ul>
                            </nav>
                        </div>
                    </div>



                </div>
            </nav>
        </header>

    <?php } else { ?>

        <header class="computer-header">

            <div class="top-bar1">
                <div class="left">
                    <?php
                    $topbar_email = get_option('topbar_email', '');
                    $topbar_phone = get_option('topbar_phone', '');

                    if ($topbar_email) : ?>
                        <span><i class="ri-mail-line"></i> <a href="mailto:<?php echo esc_attr($topbar_email); ?>"><?php echo esc_html($topbar_email); ?></a></span>
                    <?php endif; ?>

                    <?php if ($topbar_phone) : ?>
                        <span><i class="ri-phone-line"></i> <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $topbar_phone)); ?>"><?php echo esc_html($topbar_phone); ?></a></span>
                    <?php endif; ?>
                </div>

                <div class="right">
                    <?php
                    $social_links = get_option('topbar_social_links', array());
                    $has_social_links = !empty($social_links['twitter']) || !empty($social_links['facebook']) || !empty($social_links['linkedin']) || !empty($social_links['youtube']);

                    if ($has_social_links) : ?>
                        <span>Follow us :
                            <?php if (!empty($social_links['twitter'])) : ?>
                                <a href="<?php echo esc_url($social_links['twitter']); ?>" target="_blank" rel="noopener"><i class="ri-twitter-x-line"></i></a>
                            <?php endif; ?>

                            <?php if (!empty($social_links['facebook'])) : ?>
                                <a href="<?php echo esc_url($social_links['facebook']); ?>" target="_blank" rel="noopener"><i class="ri-facebook-fill"></i></a>
                            <?php endif; ?>

                            <?php if (!empty($social_links['linkedin'])) : ?>
                                <a href="<?php echo esc_url($social_links['linkedin']); ?>" target="_blank" rel="noopener"><i class="ri-linkedin-fill"></i></a>
                            <?php endif; ?>

                            <?php if (!empty($social_links['youtube'])) : ?>
                                <a href="<?php echo esc_url($social_links['youtube']); ?>" target="_blank" rel="noopener"><i class="ri-youtube-fill"></i></a>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>

                    <?php
                    $login_text = get_option('topbar_login_text', '');
                    $login_url = get_option('topbar_login_url', '');
                    $signup_text = get_option('topbar_signup_text', '');
                    $signup_url = get_option('topbar_signup_url', '');

                    $has_login = $login_text && $login_url;
                    $has_signup = $signup_text && $signup_url;

                    if ($has_login || $has_signup) : ?>
                        <span>
                            <?php if ($has_login) : ?>
                                <a href="<?php echo esc_url($login_url); ?>"><?php echo esc_html($login_text); ?></a>
                            <?php endif; ?>

                            <?php if ($has_login && $has_signup) : ?>
                                /
                            <?php endif; ?>

                            <?php if ($has_signup) : ?>
                                <a href="<?php echo esc_url($signup_url); ?>"><?php echo esc_html($signup_text); ?></a>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <nav class="navbar navbar-expand"><?php //fixed-top 
                                                ?>




                <div class="container-fluid">

                    <a class="navbar-brand" href="<?php echo home_url(); ?>"><img src="<?php echo get_option('header_logo'); ?>" alt="<?php echo get_bloginfo('name') . ' - ' . get_bloginfo('description') ?>"></a>

                    <nav id="navbarNav">
                        <ul class="navbar-nav nav-1">
                            <?php
                            $menu_items = get_option('header_menu_items', []);

                            if (is_array($menu_items) && !empty($menu_items)) {
                                $count = 0;
                                foreach ($menu_items as $item) {
                                    $count++;
                                    $is_active = ($count === 1) ? 'active' : ''; // first item active
                                    $text = isset($item['text']) ? esc_html($item['text']) : '';
                                    $url  = isset($item['url']) ? esc_url($item['url']) : '#';
                            ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?php echo $is_active; ?>" href="<?php echo $url; ?>">
                                            <?php echo $text; ?>
                                        </a>
                                    </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </nav>


                </div>
            </nav>
        </header>

<?php }
}
