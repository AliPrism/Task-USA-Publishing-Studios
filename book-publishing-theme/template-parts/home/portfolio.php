<?php

$books = [

    [
        'image'  => get_template_directory_uri() . '/assets/images/book1.webp',
        'title'  => 'The Emerald Manuscript',
        'genre'  => 'Literary Fiction',
        'author' => 'H. Vale',
        'note'   => '#1 Amazon Debut'
    ],

    [
        'image'  => get_template_directory_uri() . '/assets/images/book2.webp',
        'title'  => 'Ledger of Silence',
        'genre'  => 'Thriller',
        'author' => 'M. Aster',
        'note'   => '45k Copies Sold'
    ],

    [
        'image'  => get_template_directory_uri() . '/assets/images/book3.webp',
        'title'  => 'Pages of Gold',
        'genre'  => 'Memoir',
        'author' => 'R. Winters',
        'note'   => 'USA Today Bestseller'
    ]

];

?>

<section id="portfolio" class="portfolio-section py-5">

    <div class="container">

        <!-- Heading -->

        <div class="text-center mb-5">

            <span class="section-subtitle">
                Featured Library
            </span>

            <h2 class="display-5 fw-bold mt-3">

                Books We're
                <span class="text-warning fst-italic">
                    Proud
                </span>
                To Have Built.

            </h2>

        </div>

        <div class="row g-4">

            <?php foreach($books as $book): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="portfolio-card h-100">

                        <div class="portfolio-image">

                            <img
                                src="<?= esc_url($book['image']); ?>"
                                alt="<?= esc_attr($book['title']); ?>">

                            <span class="portfolio-badge">

                                <?= esc_html($book['genre']); ?>

                            </span>

                        </div>

                        <div class="portfolio-content">

                            <h3>

                                <?= esc_html($book['title']); ?>

                            </h3>

                            <p class="author">

                                by <?= esc_html($book['author']); ?>

                            </p>

                            <div class="portfolio-note">

                                ⭐ <?= esc_html($book['note']); ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>