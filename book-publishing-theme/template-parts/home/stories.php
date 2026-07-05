<?php

$stories = [

    [
        'name' => 'Elena Marsh',
        'book' => 'Whispers in Havana',
        'challenge' => 'First-time author with a lifetime story and no publishing roadmap.',
        'solution' => '18-week ghostwriting sprint, boutique cover design, and a targeted launch.',
        'result' => 'Top 50 Amazon Memoir for six consecutive weeks. Sold 22,000 copies in the first year.'
    ],

    [
        'name' => 'Dr. Ari Solomon',
        'book' => 'The Quiet Discipline',
        'challenge' => 'Needed a book to establish authority and support a keynote speaking career.',
        'solution' => 'Framework-first manuscript development and thought-leadership PR campaign.',
        'result' => '$480K in inbound speaking opportunities within the first 90 days.'
    ]

];

?>

<section id="success-stories" class="success-section py-5">

    <div class="container">

        <!-- Section Heading -->

        <div class="text-center mb-5">

            <span class="section-subtitle">
                Success Stories
            </span>

            <h2 class="display-5 fw-bold mt-3">

                Outcomes Over

                <span class="text-warning fst-italic">
                    Promises.
                </span>

            </h2>

        </div>

        <div class="row g-4">

            <?php foreach($stories as $story):

                $initials = '';

                foreach(explode(' ', $story['name']) as $word){
                    $initials .= strtoupper($word[0]);
                }

            ?>

                <div class="col-lg-6">

                    <div class="story-card h-100">

                        <!-- Header -->

                        <div class="d-flex align-items-center mb-4">

                            <div class="story-avatar">

                                <?= esc_html($initials); ?>

                            </div>

                            <div class="ms-3">

                                <h4 class="mb-1">

                                    <?= esc_html($story['name']); ?>

                                </h4>

                                <p class="text-muted mb-0">

                                    Author of
                                    <em><?= esc_html($story['book']); ?></em>

                                </p>

                            </div>

                        </div>

                        <!-- Challenge -->

                        <div class="story-row">

                            <div class="story-label">

                                Challenge

                            </div>

                            <div class="story-text">

                                <?= esc_html($story['challenge']); ?>

                            </div>

                        </div>

                        <!-- Solution -->

                        <div class="story-row">

                            <div class="story-label">

                                Solution

                            </div>

                            <div class="story-text">

                                <?= esc_html($story['solution']); ?>

                            </div>

                        </div>

                        <!-- Result -->

                        <div class="story-row">

                            <div class="story-label">

                                Result

                            </div>

                            <div class="story-result">

                                <?= esc_html($story['result']); ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>