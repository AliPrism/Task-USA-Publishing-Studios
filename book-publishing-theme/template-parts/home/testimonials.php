<?php

$reviews = [

    [
        'name' => 'Sarah Lindqvist',
        'role' => 'Novelist',
        'location' => 'New York, NY',
        'quote' => "They didn't just publish my book—they built the launch of my career. Every detail felt bespoke."
    ],

    [
        'name' => 'Marcus Doyle',
        'role' => 'Executive Coach',
        'location' => 'Austin, TX',
        'quote' => 'The clarity, the process, the finish. USA Publishing Studios is the standard other agencies pretend to be.'
    ],

    [
        'name' => 'Priya Achari',
        'role' => 'Memoirist',
        'location' => 'London, UK',
        'quote' => "My editor understood my voice better than I did. The result is a book I'll be proud of forever."
    ]

];

?>

<section id="testimonials" class="testimonial-section">

    <div class="container">

        <!-- Heading -->

        <div class="text-center mb-5">

            <span class="section-subtitle">
                What Authors Say
            </span>

            <h2 class="display-5 fw-bold mt-3">

                Words From Our

                <span class="text-warning fst-italic">
                    Writers.
                </span>

            </h2>

        </div>

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div id="testimonialCarousel"
                     class="carousel slide"
                     data-bs-ride="carousel"
                     data-bs-interval="6000">

                    <!-- Indicators -->

                    <div class="carousel-indicators">

                        <?php foreach($reviews as $index => $review): ?>

                            <button
                                type="button"
                                data-bs-target="#testimonialCarousel"
                                data-bs-slide-to="<?= $index; ?>"
                                class="<?= $index == 0 ? 'active' : ''; ?>">
                            </button>

                        <?php endforeach; ?>

                    </div>

                    <!-- Slides -->

                    <div class="carousel-inner">

                        <?php foreach($reviews as $index => $review):

                            $initials = '';

                            foreach(explode(' ', $review['name']) as $word){
                                $initials .= strtoupper($word[0]);
                            }

                        ?>

                        <div class="carousel-item <?= $index == 0 ? 'active' : ''; ?>">

                            <div class="testimonial-card text-center">

                                <!-- Stars -->

                                <div class="testimonial-stars mb-4">

                                    ★★★★★

                                </div>

                                <!-- Quote -->

                                <blockquote>

                                    “<?= esc_html($review['quote']); ?>”

                                </blockquote>

                                <!-- Author -->

                                <div class="testimonial-author mt-5">

                                    <div class="testimonial-avatar">

                                        <?= esc_html($initials); ?>

                                    </div>

                                    <div>

                                        <h5>

                                            <?= esc_html($review['name']); ?>

                                        </h5>

                                        <small>

                                            <?= esc_html($review['role']); ?>

                                            •

                                            <?= esc_html($review['location']); ?>

                                        </small>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>