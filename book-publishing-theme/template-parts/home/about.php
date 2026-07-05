<?php

$about_image = get_template_directory_uri() . '/assets/images/about-author.webp';
// Or from ACF:
// $about_image = get_field('about_image');

$about_items = [
    [
        'title' => 'Our Mission',
        'description' => 'Elevate every voice we work with through world-class craft.'
    ],
    [
        'title' => 'Our Vision',
        'description' => 'Redefine what a modern publisher looks and feels like.'
    ],
    [
        'title' => 'Our Promise',
        'description' => 'Transparent process, dedicated experts, unforgettable books.'
    ]
];

?>

<section id="about" class="about-section py-5">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5">

            <span class="section-subtitle">
                About the Studio
            </span>

            <h2 class="display-5 fw-bold mt-3">
                Where craft meets
                <span class="text-warning fst-italic">
                    commerce.
                </span>
            </h2>

        </div>

        <div class="row align-items-center gy-5">

            <!-- Image -->
            <div class="col-lg-6 position-relative">

                <div class="about-image">

                    <img
                        src="<?= esc_url($about_image); ?>"
                        alt="Author writing at a desk"
                        class="img-fluid rounded-4 shadow-lg">

                </div>

                <!-- Floating Card -->
                <div class="experience-card shadow d-none d-md-block">

                    <h2 class="fw-bold text-warning mb-1">
                        10+
                    </h2>

                    <small class="text-muted text-uppercase">
                        Years Shaping Voices
                    </small>

                </div>

            </div>

            <!-- Content -->
            <div class="col-lg-6">

                <p class="lead text-secondary mb-5">

                    USA Publishing Studios is a boutique publishing house built for serious authors.
                    We combine editorial rigor, cinematic design, and modern marketing to launch
                    books that stand out on every shelf—and every algorithm.

                </p>

                <?php foreach($about_items as $item): ?>

                    <div class="d-flex mb-4">

                        <div class="icon-box me-4">

                            ✓

                        </div>

                        <div>

                            <h4 class="fw-bold">
                                <?= esc_html($item['title']); ?>
                            </h4>

                            <p class="text-muted mb-0">
                                <?= esc_html($item['description']); ?>
                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>