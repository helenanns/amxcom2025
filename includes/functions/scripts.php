<?php

function vite_is_dev()
{
	$fp = @fsockopen('127.0.0.1', 5173, $errno, $errstr, 0.2);
	if ($fp) {
		fclose($fp);
		return true;
	}
	return false;
}

function vite_dev_server()
{
	return 'http://127.0.0.1:5173';
}

function vite_manifest()
{
	$path = get_template_directory() . '/dist/.vite/manifest.json';

	return file_exists($path) ? json_decode(file_get_contents($path), true) : null;
}

function vite_enqueue_entry($handle, $entry, $deps = [], $in_footer = true)
{
	if (is_admin()) {
		return;
	}

	if (vite_is_dev()) {
		if (!wp_script_is('vite-client', 'enqueued')) {
			wp_enqueue_script('vite-client', vite_dev_server() . '/@vite/client', [], null, false);
		}

		wp_enqueue_script($handle, vite_dev_server() . '/' . ltrim($entry, '/'), $deps, null, $in_footer);
		return;
	}

	$manifest = vite_manifest();
	if (!$manifest || !isset($manifest[$entry])) {
		return;
	}

	$asset = $manifest[$entry];

	if (!empty($asset['file'])) {
		wp_enqueue_script(
			$handle,
			get_template_directory_uri() . '/dist/' . $asset['file'],
			$deps,
			null,
			$in_footer,
		);
	}

	if (!empty($asset['css']) && is_array($asset['css'])) {
		foreach ($asset['css'] as $i => $css) {
			wp_enqueue_style(
				$handle . '-css-' . $i,
				get_template_directory_uri() . '/dist/' . $css,
				[],
				null,
			);
		}
	}
}

add_action('wp_enqueue_scripts', function () {
	if (is_admin() || $GLOBALS['pagenow'] === 'wp-login.php') {
		return;
	}

	vite_enqueue_entry('theme-main', 'src/js/main.js');

	if (is_page_template('template-homepage.php')) {
		vite_enqueue_entry('theme-home', 'src/js/home.js');
	}

	if (is_home()) {
		vite_enqueue_entry('theme-blog', 'src/js/blog.js');
	}

	if (is_page() && !is_page_template('template-homepage.php')) {
		vite_enqueue_entry('theme-page', 'src/js/page.js');
	}

	if (is_single()) {
		vite_enqueue_entry('theme-single', 'src/js/single.js');
	}

	if (is_404()) {
		vite_enqueue_entry('theme-page404', 'src/js/page404.js');
	}

});

add_filter('script_loader_tag', function ($tag, $handle, $src) {
	$module_handles = [
		'vite-client',
		'theme-main',
		'theme-home',
		'theme-blog',
		'theme-page',
		'theme-single',
		'theme-page404',
	];

	if (in_array($handle, $module_handles, true)) {
		return '<script type="module" src="' . esc_url($src) . '"></script>';
	}

	return $tag;
}, 10, 3);
