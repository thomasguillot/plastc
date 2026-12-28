<?php
/**
 * Seeds the Plastc demo site. Safe to run more than once.
 *
 * Usage: wp eval-file wp-content/themes/plastc/demo/seed.php [reset-plugins]
 *
 * With reset-plugins, every plugin is switched off except Simple Local Avatars,
 * and WooCommerce once the shop has been seeded.
 *
 * @package Plastc
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once __DIR__ . '/helpers.php';
require_once ABSPATH . 'wp-admin/includes/user.php';

/**
 * Creates or updates a post by its demo key.
 *
 * @param string $key  Demo key.
 * @param array  $data Post data, not slashed.
 * @return int Post ID.
 */
function plastc_demo_upsert( $key, array $data ) {
	$id = plastc_demo_find( $key, $data['post_type'] );
	if ( $id ) {
		$data['ID']        = $id;
		$data['edit_date'] = true;
	}
	if ( isset( $data['post_date'] ) ) {
		$data['post_date_gmt'] = get_gmt_from_date( $data['post_date'] );
	}
	$id = plastc_demo_check( wp_insert_post( wp_slash( $data ), true ) );
	update_post_meta( $id, PLASTC_DEMO_KEY, $key );
	return $id;
}

/**
 * Activates Simple Local Avatars when it is installed.
 *
 * @return Simple_Local_Avatars|null The plugin instance, or null when it is not available.
 */
function plastc_demo_avatar_plugin() {
	global $simple_local_avatars;

	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$plugin = 'simple-local-avatars/simple-local-avatars.php';
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
		WP_CLI::warning( 'Simple Local Avatars is not installed. Skipping avatars.' );
		return null;
	}
	plastc_demo_check( activate_plugin( $plugin ) );
	return $simple_local_avatars;
}

/**
 * Gives a user the photo in media/avatars/ named after their login.
 *
 * @param Simple_Local_Avatars $plugin  Plugin instance.
 * @param int                  $user_id User ID.
 */
function plastc_demo_avatar( $plugin, $user_id ) {
	$user   = get_userdata( $user_id );
	$id     = plastc_demo_media( 'avatars/' . $user->user_login . '.jpg', $user->display_name );
	$avatar = get_user_meta( $user_id, 'simple_local_avatar', true );
	if ( ! isset( $avatar['media_id'] ) || (int) $avatar['media_id'] !== $id ) {
		$plugin->assign_new_user_avatar( $id, $user_id );
	}
}

/**
 * Reads block markup from content/ and fills in the image placeholders.
 *
 * @param string $path  Path below content/.
 * @param array  $media Attachment IDs by file name without extension.
 * @return string Block markup.
 */
function plastc_demo_content( $path, array $media ) {
	$content = trim( file_get_contents( __DIR__ . '/content/' . $path ) );
	$today   = new DateTimeImmutable( 'today', wp_timezone() );
	// {{month:2}} is the month two months from now, {{month:-2}} the one two months
	// ago with its year, and {{day:17}} the day 17 days from now.
	$content = preg_replace_callback(
		'/\{\{(month|day):(-?\d+)\}\}/',
		function ( $matches ) use ( $today ) {
			if ( 'day' === $matches[1] ) {
				return $today->modify( (int) $matches[2] . ' days' )->format( 'M j' );
			}
			$month = $today->modify( 'first day of this month' )->modify( (int) $matches[2] . ' months' );
			return $month->format( (int) $matches[2] < 0 ? 'F Y' : 'F' );
		},
		$content
	);
	return preg_replace_callback(
		'/\{\{(id|url):([a-z0-9-]+)\}\}/',
		function ( $matches ) use ( $media ) {
			if ( ! isset( $media[ $matches[2] ] ) ) {
				WP_CLI::error( 'Unknown image in content: ' . $matches[2] );
			}
			$id = $media[ $matches[2] ];
			return 'id' === $matches[1] ? (string) $id : wp_make_link_relative( wp_get_attachment_image_url( $id, 'large' ) );
		},
		$content
	);
}

$site = json_decode( file_get_contents( __DIR__ . '/content/site.json' ), true );
if ( ! $site ) {
	WP_CLI::error( 'content/site.json is missing or not valid JSON.' );
}

$theme = basename( dirname( __DIR__ ) );
if ( ! wp_get_theme( $theme )->exists() ) {
	WP_CLI::error( 'Link or copy the theme into wp-content/themes first.' );
}
if ( get_stylesheet() !== $theme ) {
	switch_theme( $theme );
}

$admins = get_users(
	array(
		'role'    => 'administrator',
		'orderby' => 'ID',
		'number'  => 1,
	)
);
wp_set_current_user( $admins[0]->ID );

foreach ( $site['options'] as $name => $value ) {
	update_option( $name, $value );
}
update_option( 'default_comment_status', 'open' );
update_option( 'default_ping_status', 'closed' );
update_option( 'default_pingback_flag', 0 );
update_option( 'comments_notify', 0 );
update_option( 'moderation_notify', 0 );
update_option( 'thread_comments', 1 );
update_option( 'show_avatars', 1 );
update_option( 'blog_public', 0 );

$shop_seeded = (bool) get_posts(
	array(
		'post_type'    => 'product',
		'post_status'  => 'publish',
		'meta_key'     => PLASTC_DEMO_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'   => 'product:', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_compare' => 'LIKE',
		'numberposts'  => 1,
		'fields'       => 'ids',
	)
);

if ( in_array( 'reset-plugins', $args, true ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$keep = array( 'simple-local-avatars/simple-local-avatars.php' );
	if ( $shop_seeded ) {
		$keep[] = 'woocommerce/woocommerce.php';
	}
	deactivate_plugins( array_diff( get_option( 'active_plugins', array() ), $keep ) );
}

$defaults = array(
	'post'          => array( 'hello-world' ),
	'page'          => array( 'sample-page', 'privacy-policy' ),
	'wp_navigation' => array( 'navigation' ),
);
foreach ( $defaults as $post_type => $slugs ) {
	$found = get_posts(
		array(
			'post_type'     => $post_type,
			'post_status'   => 'any',
			'post_name__in' => $slugs,
			'numberposts'   => -1,
		)
	);
	foreach ( $found as $item ) {
		if ( ! get_post_meta( $item->ID, PLASTC_DEMO_KEY, true ) ) {
			wp_delete_post( $item->ID, true );
		}
	}
}

$authors = array();
foreach ( $site['authors'] as $key => $author ) {
	$user_id = username_exists( $author['login'] );
	if ( ! $user_id ) {
		$user_id = plastc_demo_check(
			wp_insert_user(
				array(
					'user_login' => $author['login'],
					'user_pass'  => wp_generate_password( 32 ),
					'user_email' => $author['login'] . '@yourgroovydomain.com',
					'role'       => 'author',
				)
			)
		);
	}
	plastc_demo_check(
		wp_update_user(
			array(
				'ID'           => $user_id,
				'display_name' => $author['name'],
				'nickname'     => $author['name'],
				'description'  => $author['bio'],
			)
		)
	);
	$authors[ $key ] = (int) $user_id;
}

$avatar_plugin = plastc_demo_avatar_plugin();
if ( $avatar_plugin ) {
	foreach ( $authors as $user_id ) {
		plastc_demo_avatar( $avatar_plugin, $user_id );
	}
}

$categories = array();
foreach ( $site['categories'] as $name => $description ) {
	$term = term_exists( $name, 'category' );
	if ( ! $term ) {
		$term = plastc_demo_check( wp_insert_term( $name, 'category' ) );
	}
	wp_update_term( (int) $term['term_id'], 'category', array( 'description' => $description ) );
	$categories[ $name ] = (int) $term['term_id'];
}
update_option( 'default_category', $categories[ $site['default_category'] ] );
$uncategorized = get_term_by( 'slug', 'uncategorized', 'category' );
if ( $uncategorized ) {
	wp_delete_term( $uncategorized->term_id, 'category' );
}

$media = array();
foreach ( $site['media'] as $file => $alt ) {
	$media[ pathinfo( $file, PATHINFO_FILENAME ) ] = plastc_demo_media( $file, $alt );
}
$logo = $media[ pathinfo( $site['logo'], PATHINFO_FILENAME ) ];
update_option( 'site_logo', $logo );
update_option( 'site_icon', $logo );

$pages = array();
foreach ( $site['pages'] as $page ) {
	$pages[ $page['slug'] ] = plastc_demo_upsert(
		'page:' . $page['slug'],
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_name'      => $page['slug'],
			'post_title'     => $page['title'],
			'post_content'   => plastc_demo_content( 'pages/' . $page['slug'] . '.html', $media ),
			'post_author'    => $authors['nora'],
			'post_date'      => plastc_demo_date( '2026-03-02 09:00:00' ),
			'menu_order'     => $page['order'],
			'comment_status' => 'closed',
		)
	);
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages[ $site['front_page'] ] );
update_option( 'page_for_posts', $pages[ $site['posts_page'] ] );

$posts = array();
foreach ( $site['posts'] as $item ) {
	$id = plastc_demo_upsert(
		'post:' . $item['slug'],
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_name'      => $item['slug'],
			'post_title'     => $item['title'],
			'post_content'   => plastc_demo_content( 'posts/' . $item['slug'] . '.html', $media ),
			'post_excerpt'   => $item['excerpt'],
			'post_author'    => $authors[ $item['author'] ],
			'post_date'      => plastc_demo_date( $item['date'] ),
			'post_category'  => array( $categories[ $item['category'] ] ),
			'comment_status' => 'open',
		)
	);
	wp_set_post_terms( $id, $item['tags'], 'post_tag' );
	set_post_thumbnail( $id, $media[ pathinfo( $item['image'], PATHINFO_FILENAME ) ] );
	$posts[ $item['slug'] ] = $id;
}

$comments = array();
foreach ( $site['comments'] as $comment ) {
	$existing = get_comments(
		array(
			'meta_key'   => PLASTC_DEMO_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => $comment['key'], // phpcs:ignore WordPress.DB.SlowDBQuery
			'number'     => 1,
			'status'     => 'all',
		)
	);
	$user     = isset( $comment['user'] ) ? get_userdata( $authors[ $comment['user'] ] ) : null;
	$date     = plastc_demo_date( $comment['date'] );
	$data     = array(
		'comment_post_ID'      => $posts[ $comment['post'] ],
		'comment_author'       => $comment['author'],
		'comment_author_email' => $user ? $user->user_email : $comment['email'],
		'comment_content'      => $comment['text'],
		'comment_date'         => $date,
		'comment_date_gmt'     => get_gmt_from_date( $date ),
		'comment_parent'       => isset( $comment['parent'] ) ? $comments[ $comment['parent'] ] : 0,
		'comment_approved'     => 1,
		'user_id'              => $user ? $user->ID : 0,
	);
	if ( $existing ) {
		$comment_id = (int) $existing[0]->comment_ID;
		wp_update_comment( wp_slash( array( 'comment_ID' => $comment_id ) + $data ) );
	} else {
		$comment_id = (int) wp_insert_comment( wp_slash( $data ) );
		add_comment_meta( $comment_id, PLASTC_DEMO_KEY, $comment['key'] );
	}
	$comments[ $comment['key'] ] = $comment_id;
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );

$navigation = array(
	'post_type'   => 'wp_navigation',
	'post_status' => 'publish',
	'post_name'   => 'plastc-primary',
	'post_title'  => 'Primary',
);
$links      = array();
foreach ( $site['navigation'] as $slug ) {
	$links[] = '<!-- wp:navigation-link ' . serialize_block_attributes(
		array(
			'label' => get_the_title( $pages[ $slug ] ),
			'type'  => 'page',
			'id'    => $pages[ $slug ],
			'url'   => wp_make_link_relative( get_permalink( $pages[ $slug ] ) ),
			'kind'  => 'post-type',
		)
	) . ' /-->';
}
$shop_page = $shop_seeded ? (int) get_option( 'woocommerce_shop_page_id' ) : 0;
if ( $shop_seeded ) {
	$shop = json_decode( file_get_contents( __DIR__ . '/content/shop/shop.json' ), true );
	foreach ( array( 'shop', 'cart', 'checkout', 'myaccount', 'refund_returns' ) as $name ) {
		$page_id = (int) get_option( 'woocommerce_' . $name . '_page_id' );
		if ( $page_id && get_post( $page_id ) ) {
			wp_update_post(
				array(
					'ID'          => $page_id,
					'post_author' => username_exists( $shop['page_author'] ),
				)
			);
		}
	}
	if ( $shop_page && 'publish' === get_post_status( $shop_page ) ) {
		$link = '<!-- wp:navigation-link ' . serialize_block_attributes(
			array(
				'label' => get_the_title( $shop_page ),
				'type'  => 'page',
				'id'    => $shop_page,
				'url'   => wp_make_link_relative( get_permalink( $shop_page ) ),
				'kind'  => 'post-type',
			)
		) . ' /-->';
		array_splice( $links, $shop['menu_position'], 0, $link );
	}
}
plastc_demo_upsert( 'navigation:primary', $navigation + array( 'post_content' => implode( "\n", $links ) ) );

// export-static.py needs the switch to leave out the shop or choose a style.
foreach ( array( 'static-export-switch', 'demo-site' ) as $plugin ) {
	if ( ! wp_mkdir_p( WPMU_PLUGIN_DIR ) || ! copy( __DIR__ . '/' . $plugin . '.php', WPMU_PLUGIN_DIR . '/plastc-' . $plugin . '.php' ) ) {
		WP_CLI::warning( 'Could not install ' . $plugin . '.php in ' . WPMU_PLUGIN_DIR );
	}
}

flush_rewrite_rules();
wp_cache_flush();

WP_CLI::success(
	sprintf(
		'Seeded %d pages, %d posts, %d comments, %d images, %d authors, %d categories and 1 menu at %s',
		count( $pages ),
		count( $posts ),
		count( $comments ),
		count( $media ),
		count( $authors ),
		count( $categories ),
		home_url( '/' )
	)
);
