<?php
include_once 'functions/enqueue_gsap.php';
//include_once 'functions/tools.php';
include_once 'functions/enqueue-theme-scripts.php';
//include_once 'functions/enqueue-gsap-scripts.php';
include_once 'functions/enqueue-parse-block.php';
include_once 'functions/enqueue-selected-style-js-admin.php';

include_once 'functions/load-patterns-json.php';
include_once 'functions/load-shortcodes.php';
include_once 'functions/no-cache.php';
include_once 'functions/enqueue-variations.php';
include_once 'functions/enqueue_js.php';
include_once 'functions/cards-loop-render.php';
include_once 'functions/bindings.php';  
//include_once 'functions/empty-meta-default-value.php';
include_once get_template_directory() . '/functions/gutenberg-custom-categories.php';
include_once get_template_directory() . '/functions/taxonomy-image-field.php';

add_action( 'after_setup_theme', function() {
    remove_theme_support( 'core-block-patterns' );

} );
add_filter( 'should_load_remote_block_patterns', '__return_false' );

