<?php

$why_us = [
    [
        'title' => 'Experienced Experts',
        'description' => 'A senior bench of editors, designers, and marketers with decades of publishing experience.'
    ],
    [
        'title' => 'Personalized Strategy',
        'description' => 'No templates. Your genre, goals, and voice shape every decision.'
    ],
    [
        'title' => '100% Original',
        'description' => 'Human-written, plagiarism-checked, AI-assisted only where you approve.'
    ],
    [
        'title' => 'End-to-End',
        'description' => 'One team from blank page to bestseller list.'
    ],
    [
        'title' => 'Transparent Pricing',
        'description' => 'Fixed milestones, no surprises, and no hidden royalty grabs.'
    ],
    [
        'title' => 'Dedicated Project Manager',
        'description' => 'A single point of contact who knows your book inside and out.'
    ],
    [
        'title' => 'Worldwide Distribution',
        'description' => 'Reach over 40,000 retailers, libraries, and publishing platforms worldwide.'
    ],
    [
        'title' => 'Marketing Firepower',
        'description' => 'Launch strategies engineered for reviews, rankings, and revenue.'
    ]
];

?>

<section id="why-us" class="why-us-section py-5">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5">

            <span class="section-subtitle">
                Why Authors Choose Us
            </span>

            <h2 class="display-5 fw-bold mt-3">
                The
                <span class="text-warning fst-italic">
                    Standard,
                </span>
                Refined.
            </h2>

        </div>

        <div class="row g-4">

            <?php foreach ($why_us as $index => $item): ?>

                <div class="col-md-6 col-lg-3">

                    <div class="why-card h-100">

                        <div class="why-number">
                            <?= sprintf('%02d', $index + 1); ?>
                        </div>

                        <h4>
                            <?= esc_html($item['title']); ?>
                        </h4>

                        <p>
                            <?= esc_html($item['description']); ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>