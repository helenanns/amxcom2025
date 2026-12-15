<?php
global $theme_uri;
$theme_uri = get_template_directory_uri();


include 'includes/functions/set-head-content.php';
include 'includes/functions/scripts.php';
include 'includes/functions/acf.php';
include 'includes/functions/image-size.php';
include 'includes/functions/likes.php';

// Utils
include 'includes/functions/utils.php';

// Menu
include 'includes/functions/menu.php';
