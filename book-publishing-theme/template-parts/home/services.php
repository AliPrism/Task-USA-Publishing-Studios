<?php

$services = [
    [
        'icon' => 'bi-pencil-square.svg',
        'title' => 'Ghostwriting',
        'description' => 'Voice-matched writing from award-winning ghostwriters under strict NDA.'
    ],
    [
        'icon' => 'bi-journal-text.svg',
        'title' => 'Book Writing',
        'description' => 'Structured coaching and full-manuscript development for first-time authors.'
    ],
    [
        'icon' => 'bi-vector-pen.svg',
        'title' => 'Editing & Proofreading',
        'description' => 'Developmental, line, and copy editing that sharpens every page.'
    ],
    [
        'icon' => 'bi-tablet.svg',
        'title' => 'eBook Publishing',
        'description' => 'Kindle, Apple Books, Google Play—professionally formatted and globally published.'
    ],
    [
        'icon' => 'bi-book.svg',
        'title' => 'Print Publishing',
        'description' => 'Hardcover, paperback, and premium collector editions.'
    ],
    [
        'icon' => 'bi-megaphone.svg',
        'title' => 'Book Marketing',
        'description' => 'Launch campaigns, PR, Amazon optimization, and bestseller strategies.'
    ],
    [
        'icon' => 'bi-person-badge.svg',
        'title' => 'Author Branding',
        'description' => 'Professional branding, author websites, media kits, and online presence.'
    ],
    [
        'icon' => 'bi-palette.svg',
        'title' => 'Cover Design',
        'description' => 'Beautiful, genre-specific covers that grab attention instantly.'
    ],
    [
        'icon' => 'bi-layout-text-window.svg',
        'title' => 'Book Formatting',
        'description' => 'Professional interior layouts for print and digital publishing.'
    ],
    [
        'icon' => 'bi-globe.svg',
        'title' => 'ISBN & Distribution',
        'description' => 'Worldwide distribution to 40,000+ bookstores and libraries.'
    ]
];

?>

<section id="services" class="services-section py-5">

    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">

            <span class="section-subtitle">
                What We Do
            </span>

            <h2 class="display-5 fw-bold mt-3">
                End-to-End Publishing,
                <span class="text-warning fst-italic">
                    Handled.
                </span>
            </h2>

        </div>

        <div class="row g-4">

            <?php foreach($services as $service): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="service-card h-100">

                        <div class="service-icon">
 <?php
    $icon = get_template_directory() . '/assets/images/' . $service['icon'];

    if (file_exists($icon)) {   
        echo file_get_contents($icon);
    }
    ?>
                            <i class="bi <?= esc_attr($service['icon']); ?>"></i>
                            

                        </div>

                        <h3>
                            <?= esc_html($service['title']); ?>
                        </h3>

                        <p>
                            <?= esc_html($service['description']); ?>
                        </p>

                        <a href="#contact" class="service-link">

                            Learn More
                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>