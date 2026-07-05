<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">

<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/@srexi/purecounterjs/dist/purecounter_vanilla.js"></script>
<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

<nav class="navbar navbar-expand-lg">

<div class="container">

<!-- <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>"> -->

<?php
if (has_custom_logo()) {
    the_custom_logo();
} else {
    bloginfo('name');
}
?>

</a>

<!-- <button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#mainMenu">

<span class="navbar-toggler-icon"></span>

</button> -->
<button
    class="navbar-toggler"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#mainMenu"
    aria-controls="mainMenu"
    aria-expanded="false"
    aria-label="Toggle navigation">

    <span class="navbar-toggler-icon"></span>

</button>
<div class="collapse navbar-collapse justify-content-end" id="mainMenu">

<?php

wp_nav_menu([
    'theme_location' => 'primary',
    'container'      => false,
    'menu_class'     => 'navbar-nav align-items-lg-center',
    'depth'          => 2,
    'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
]);

?>

</div>

</div>

</nav>

</header>