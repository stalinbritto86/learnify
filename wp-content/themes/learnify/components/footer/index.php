<?php

function footer_1()
{ ?>

    <footer>


        <div class="container">
            <div class="row">

                <div class="col-sm-12 col-lg-12 col-xl-3">

                    <div class="box1">

                        <img src="<?php echo get_option('footer_logo'); ?>" alt="<?php echo get_bloginfo('name') . ' - ' . get_bloginfo('description') ?>">

                        <p><?php echo get_option('footer_brand_text'); ?></p>

                        <ul>
                            <li><a href="<?php echo esc_url(preg_replace('#^https//:#', 'https://', get_option('footer_social_links', [])['twitter'] ?? '')); ?> "><i class="ri-twitter-x-line"></i></a></li>
                            <li><a href="<?php echo esc_url(preg_replace('#^https//:#', 'https://', get_option('footer_social_links', [])['facebook'] ?? '')); ?> "><i class="ri-facebook-fill"></i></a></li>
                            <li><a href="<?php echo esc_url(preg_replace('#^https//:#', 'https://', get_option('footer_social_links', [])['linkedin'] ?? '')); ?> "><i class="ri-linkedin-fill"></i></a></li>
                            <li><a href="<?php echo esc_url(preg_replace('#^https//:#', 'https://', get_option('footer_social_links', [])['youtube'] ?? '')); ?> "><i class="ri-youtube-fill"></i></a></li>
                        </ul>

                    </div>
                </div>


                <?php
                // Helper: normalize common URL mistakes
                function normalize_url_for_output($url)
                {
                    $url = trim((string) $url);

                    if ($url === '') {
                        return '';
                    }

                    // Fix common accidental swaps like "https//:" or "http//:"
                    $url = preg_replace('#^https//:#i', 'https://', $url);
                    $url = preg_replace('#^http//:#i',  'http://',  $url);

                    // Fix swapped colon and slashes e.g. "https:////" -> "https://"
                    $url = preg_replace('#^(https?:)[/\\\]+#i', '$1//', $url);

                    // If someone typed "www.example.com" — add https://
                    if (preg_match('#^www\.#i', $url)) {
                        $url = 'https://' . $url;
                    }

                    // If it's just missing scheme but contains domain (e.g. "example.com/path")
                    if (!preg_match('#^[a-z][a-z0-9+.-]*://#i', $url) && preg_match('#^[\w.-]+\.[a-z]{2,}#i', $url)) {
                        $url = 'https://' . $url;
                    }

                    // Ensure mailto: and tel: remain untouched
                    if (preg_match('#^(mailto:|tel:)#i', $url)) {
                        return $url;
                    }

                    // Final sanitize with esc_url_raw for storage-like normalization, then esc_url on output
                    // Here we return the normalized raw URL (not escaped) — we'll esc_url() later for HTML.
                    return $url;
                }

                // Render footer columns (using normalization)
                $footer_columns = get_option('footer_columns', []);
                if (is_string($footer_columns)) {
                    $decoded = json_decode($footer_columns, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $footer_columns = $decoded;
                    }
                }

                if (is_array($footer_columns) && !empty($footer_columns)) :
                    foreach ($footer_columns as $col) :
                        $title = isset($col['title']) ? $col['title'] : '';
                        $links = isset($col['links']) && is_array($col['links']) ? $col['links'] : [];
                ?>
                        <div class="col-sm-12 col-lg-12 col-xl-3">
                            <div class="box2">
                                <?php if ($title) : ?>
                                    <h3><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>

                                <?php if (!empty($links)) : ?>
                                    <ul>
                                        <?php foreach ($links as $link) :
                                            $text = isset($link['text']) ? $link['text'] : '';
                                            $url_raw = isset($link['url'])  ? $link['url']  : '';

                                            if (trim($text) === '') {
                                                continue;
                                            }

                                            // Normalize & sanitize URL
                                            $url_norm = normalize_url_for_output($url_raw);
                                            $url_out  = $url_norm ? esc_url($url_norm) : '#';
                                        ?>
                                            <li>
                                                <i class="ri-arrow-right-s-line"></i>
                                                <a href="<?php echo $url_out; ?>"><?php echo esc_html($text); ?></a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                <?php
                    endforeach;
                endif;
                ?>


                <div class="col-sm-12 col-lg-12 col-xl-3">
                    <div class="box4">
                        <h3>Contact Us</h3>
                        <ul>
                            <li><i class="ri-map-pin-line"></i><?php echo get_option('footer_address') ?></li>
                            <li><i class="ri-mail-line"></i><?php echo get_option('footer_email'); ?></li>
                            <li><i class="ri-phone-line"></i><?php echo get_option('footer_phone'); ?></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <div class="copyrights">

            <div class="container">
                <div class="row">

                    <p><?php echo get_option('footer_copyright'); ?></p>

                </div>
            </div>
        </div>

    </footer>

<?php }
