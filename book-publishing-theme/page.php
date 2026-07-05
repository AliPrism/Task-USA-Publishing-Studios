<?php
get_header();
?>

<main id="primary" class="container py-5">

    <?php
    while (have_posts()) :
        the_post();
    ?>

        <h1><?php the_title(); ?></h1>

        <?php the_content(); ?>

    <?php endwhile; ?>

</main>

<?php
get_footer();