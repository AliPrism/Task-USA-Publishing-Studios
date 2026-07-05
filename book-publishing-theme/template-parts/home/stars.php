<?php

$stats = [

    [
        'icon'  => 'book.svg',
        'number'=> 500,
        'suffix'=> '+',
        'label' => 'Books Published'
    ],

    [
        'icon'  => 'users.svg',
        'number'=> 300,
        'suffix'=> '+',
        'label' => 'Happy Authors'
    ],

    [
        'icon'  => 'award.svg',
        'number'=> 98,
        'suffix'=> '%',
        'label' => 'Success Rate'
    ],

    [
        'icon'  => 'feather.svg',
        'number'=> 15,
        'suffix'=> '+',
        'label' => 'Publishing Experts'
    ]

];

?>

<section class="stats-section">

    <div class="container">

        <div class="row g-4">

            <?php foreach($stats as $stat): ?>

                <div class="col-6 col-lg-3">

                    <div class="stat-card text-center">

                        <div class="stat-icon">

                            <?php

                            echo file_get_contents(
                                get_template_directory() .
                                '/assets/images/' .
                                $stat['icon']
                            );

                            ?>

                        </div>

                        <h2>

                            <span
                                class="purecounter"
                                data-purecounter-start="5"
                                data-purecounter-end="<?= $stat['number']; ?>"
                                data-purecounter-duration="2">
                            </span> 

                            <?= $stat['suffix']; ?>

                        </h2>

                        <p>

                            <?= esc_html($stat['label']); ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>