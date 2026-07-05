<?php

$steps = [
    [
        'title' => 'Discovery Call',
        'description' => 'We listen to your vision and audience.'
    ],
    [
        'title' => 'Planning',
        'description' => 'Genre, structure, timeline, and success metrics.'
    ],
    [
        'title' => 'Writing',
        'description' => 'Chapter-by-chapter craft with your voice at the center.'
    ],
    [
        'title' => 'Editing',
        'description' => 'Three-pass editing: developmental, line, and copy.'
    ],
    [
        'title' => 'Design',
        'description' => 'Cover and interior tailored to your genre.'
    ],
    [
        'title' => 'Publishing',
        'description' => 'Kindle, paperback, hardcover—published professionally.'
    ],
    [
        'title' => 'Distribution',
        'description' => 'Worldwide retailers, libraries, and audiobook platforms.'
    ],
    [
        'title' => 'Marketing',
        'description' => 'Launch campaigns, PR, and long-term growth strategies.'
    ]
];

?>

<section id="process" class="process-section py-5">

    <div class="container">

        <!-- Section Header -->
        <div class="text-center mb-5">

            <span class="section-subtitle">
                The Publishing Journey
            </span>

            <h2 class="display-5 fw-bold mt-3">
                Eight Elegant Steps,
                <span class="text-warning fst-italic">
                    One Bestseller.
                </span>
            </h2>

        </div>

        <div class="timeline">

            <?php foreach($steps as $index => $step):

                $left = ($index % 2 == 0);

            ?>

                <div class="timeline-item row align-items-center">

                    <?php if($left): ?>

                        <div class="col-lg-6 text-lg-end">

                            <div class="timeline-content">

                                <span class="timeline-step">
                                    Step <?= sprintf('%02d', $index + 1); ?>
                                </span>

                                <h3>
                                    <?= esc_html($step['title']); ?>
                                </h3>

                                <p>
                                    <?= esc_html($step['description']); ?>
                                </p>

                            </div>

                        </div>

                        <div class="col-lg-6"></div>

                    <?php else: ?>

                        <div class="col-lg-6"></div>

                        <div class="col-lg-6">

                            <div class="timeline-content">

                                <span class="timeline-step">
                                    Step <?= sprintf('%02d', $index + 1); ?>
                                </span>

                                <h3>
                                    <?= esc_html($step['title']); ?>
                                </h3>

                                <p>
                                    <?= esc_html($step['description']); ?>
                                </p>

                            </div>

                        </div>

                    <?php endif; ?>

                    <span class="timeline-dot"></span>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>