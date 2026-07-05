<?php
$stats = [
    ['500+', 'Books Published'],
    ['300+', 'Happy Authors'],
    ['98%', 'Satisfaction'],
    ['10+', 'Years Experience']
];

$heroImage = get_template_directory_uri() . '/assets/images/hero-book.webp';
?>

<section id="home" class="hero-section position-relative py-12 overflow-hidden">

    <div class="container py-lg-5">

        <div class="row align-items-center gy-5">

            <!-- Left Content -->
            <div class="col-lg-6">

                <!-- Badge -->
                <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning px-3 py-2 mb-4">
                    ⭐ Premier Publishing Studio
                </span>

                <!-- Heading -->
                <h1 class="display-2 fw-bold mb-4 text-white">
                    Turning Ideas Into
                    <span class="text-warning d-block">
                        Bestselling Books.
                    </span>
                </h1>

                <!-- Description -->
                <p class="lead text-secondary mb-5  max-w-xl text-lg leading-relaxed text-foreground/75">
                    From first sentence to global launch, USA Publishing Studios partners with visionary authors to write, publish, and market books the world remembers.
                </p>

                <!-- Buttons -->
                <div class="d-flex flex-wrap gap-3 mb-5">

                    <a href="#contact" class="btn btn-warning btn-lg px-4 rounded-pill">
                        Get a Free Consultation
                    </a>

                    <a href="#services" class="btn btn-outline-warning btn-lg px-4 rounded-pill">
                        View Our Services
                    </a>

                </div>

                <!-- Features -->
                <div class="d-flex flex-wrap gap-4 small text-muted mb-5">

                    <span><?php
                            echo file_get_contents(get_template_directory().'/assets/images/shield.svg');
                            ?> Confidential NDA</span>

                    <span><?php
                            echo file_get_contents(get_template_directory().'/assets/images/point.svg');
                            ?> Award-Winning Editors</span>

                    <span><?php
                            echo file_get_contents(get_template_directory().'/assets/images/bi-globe.svg');
                            ?> Global Distribution</span>

                </div>

                <!-- Stats -->
                <div class="row border-top pt-4 ">

                    <?php foreach($stats as $stat): ?>

                        <div class="col-6 col-md-3 mb-4">

                            <h3 class="fw-bold text-warning mb-1">
                                <?= $stat[0]; ?>
                            </h3>

                            <small class="text-uppercase text-white color-foreground/75">
                                <?= $stat[1]; ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- Right Image -->
            <div class="col-lg-6 position-relative text-center">

                <div class="hero-image-wrapper">

                    <img
                        src="<?= esc_url($heroImage); ?>"
                        class="img-fluid rounded-4 shadow-lg"
                        alt="Hero Book">

                </div>

                <!-- Rating Card -->
                <div class="card shadow border-0 position-absolute top-0 start-0 translate-middle-y d-none d-md-block">

                    <div class="card-body px-3 py-2 text-white">

                        <div class="fw-semibold ">
                            ⭐ 4.9 / 5 Rating
                        </div>

                        <small class="text-muted">
                            Verified Authors
                        </small>

                    </div>

                </div>

                <!-- Releases Card -->
                <div class="card shadow border-0 position-absolute bottom-0 end-0 translate-middle-y d-none d-md-block">

                    <div class="card-body px-3 py-2">

                        <small class="text-uppercase text-muted d-block">
                            Currently on shelves
                        </small>

                        <h5 class="mb-0">
                            27 New Releases
                        </h5>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>