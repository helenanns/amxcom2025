<?php
global $theme_uri;

$post_url = urlencode(get_permalink());
$post_title = urlencode(get_the_title());
?>

<div class="m-share">
    <span class="m-share__title">Gostou? Compartilhe</span>

    <ul class="m-share__wrapper">
        <li>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $post_url ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= $theme_uri ?>/assets/img/icons/share-facebook.png" width="28" height="28" alt="Facebook">
            </a>
        </li>
        <li>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">
                <img src="<?= $theme_uri ?>/assets/img/icons/share-instagram.png" width="28" height="28" alt="Instagram">
            </a>
        </li>
        <li>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $post_url ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= $theme_uri ?>/assets/img/icons/share-linkedin.png" width="28" height="28" alt="LinkedIn">
            </a>
        </li>
        <li>
            <a href="https://api.whatsapp.com/send?text=<?= $post_title ?>%20<?= $post_url ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= $theme_uri ?>/assets/img/icons/share-wpp.png" width="28" height="28" alt="Whatsapp">
            </a>
        </li>
    </ul>
</div>
