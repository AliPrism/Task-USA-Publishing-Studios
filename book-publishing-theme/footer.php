
<?php

$services = [

    'Ghostwriting',
    'Book Writing',
    'Editing & Proofreading',
    'eBook Publishing',
    'Print Publishing',
    'Book Marketing'

];

?>

<footer class="footer">

    <div class="container">

        <div class="row gy-5">

            <!-- Company -->

            <div class="col-lg-3 col-md-6">

                <div class="footer-logo">

                    <!-- <?php
                    echo file_get_contents(get_template_directory().'/assets/images/book.svg');
                    ?> -->

                    <!-- <span>

                        USA Publishing Studios

                    </span> -->
                    <?php
if (has_custom_logo()) {
    the_custom_logo();
} else {
    bloginfo('name');
}
?>

                </div>

                <p class="footer-text">

                    Turning ideas into bestselling books since 2014.

                </p>

                <div class="footer-social">

                    <a href="#">

                        <?php echo file_get_contents(get_template_directory().'/assets/images/facebook.svg'); ?>

                    </a>

                    <a href="#">

                        <?php echo file_get_contents(get_template_directory().'/assets/images/instagram.svg'); ?>

                    </a>

                    <a href="#">

                        <?php echo file_get_contents(get_template_directory().'/assets/images/twitter.svg'); ?>

                    </a>

                    <a href="#">

                        <?php echo file_get_contents(get_template_directory().'/assets/images/linkedin.svg'); ?>

                    </a>

                </div>

            </div>

            <!-- Navigation -->

            <div class="col-lg-3 col-md-6">

                <h5>

                    Navigate

                </h5>

                <?php

                wp_nav_menu(

                    [

                        'theme_location' => 'footer',

                        'container' => false,

                        'menu_class' => 'footer-menu'

                    ]

                );

                ?>

            </div>

            <!-- Services -->

            <div class="col-lg-3 col-md-6">

                <h5>

                    Services

                </h5>

                <ul class="footer-menu">

                    <?php foreach($services as $service): ?>

                        <li>

                            <a href="#services">

                                <?= esc_html($service); ?>

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

            <!-- Contact -->

            <div class="col-lg-3 col-md-6">

                <h5>

                    Contact

                </h5>

                <ul class="footer-contact">

                    <li>

                        <?php echo file_get_contents(get_template_directory().'/assets/images/mail.svg'); ?>

                        hello@usapublishingstudios.com

                    </li>

                    <li>

                        <?php echo file_get_contents(get_template_directory().'/assets/images/phone.svg'); ?>

                        +1 (800) 555-0123

                    </li>

                    <li>

                        <?php echo file_get_contents(get_template_directory().'/assets/images/location.svg'); ?>

                        500 Fifth Avenue, New York, NY

                    </li>

                </ul>

                <div class="newsletter mt-4">

                    <h6>

                        Newsletter

                    </h6>

                    <?php echo do_shortcode('[contact-form-7 id="555b630" title="Newsletter"]'); ?>

                </div>

            </div>

        </div>

        <hr>

        <div class="footer-bottom">

            <p>

                &copy; <?= date('Y'); ?>

                <?php bloginfo('name'); ?>

                All Rights Reserved.

            </p>

            <div>

                <a href="#">

                    Privacy Policy

                </a>

                <a href="#">

                    Terms & Conditions

                </a>

            </div>

        </div>

    </div>

</footer>

<?php wp_footer(); ?>

</body>

</html>