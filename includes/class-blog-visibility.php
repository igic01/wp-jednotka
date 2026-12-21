<?php
/** Keeps the blog out of menus and search until it has a real article. */
namespace Jednotka\Elementor;

defined( 'ABSPATH' ) || exit;

final class Blog_Visibility {
	/** Demo posts from the installation and the design phase. */
	const DEMO_POSTS = array( 'ahoj-svet', 'post-about-web' );

	/** True once at least one post other than the demo ones is published. */
	public static function ready() {
		$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => count( self::DEMO_POSTS ) + 1 ) );
		foreach ( $posts as $post ) {
			if ( ! in_array( $post->post_name, self::DEMO_POSTS, true ) ) {
				return true;
			}
		}
		return false;
	}

	/** Whether a menu link leads to the blog while there is nothing to read there. */
	public static function hides( $url ) {
		return 'blog' === trim( (string) wp_parse_url( (string) $url, PHP_URL_PATH ), '/' ) && ! self::ready();
	}
}
