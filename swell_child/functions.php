<?php

/* ※ 子テーマのfunctions.phpは、親テーマのfunctions.phpより先に読み込まれることに注意してください。 */


/**
 * 親テーマのfunctions.phpのあとで読み込みたいコードはこの中に。
 */
add_filter('after_setup_theme', function(){
    
}, 11);


/**
 * ページ別 head メタ情報
 *
 * @param string $page ページ識別子（例: career）
 * @return array<string, string>
 */
function okuyuko_get_head_meta( $page = 'career' ) {
	$all = [
		'career' => [
			'charset'          => 'utf-8',
			'robots'           => 'noindex, nofollow', // キャリアページは検索エンジンに表示しない
			'format_detection' => 'telephone=no',
			'x_ua_compatible'  => 'IE=edge',
			'viewport'         => 'width=device-width, viewport-fit=cover',
			'title'            => "ポートフォリオ | 奥祐子",
			'description'      => "Webフロントエンジニアの奥祐子のポートフォリオサイト。WordPressサイトの制作・運用・改善業務を中心に担当している更新・コーディング業務に加え、不具合調査、UI改善、保守運用など幅広く対応しています。",
			'keywords'         => '奥祐子, WordPress, Web, Design, Development, Front-end, Developer',
			'author'           => '奥祐子',
			'og_title'         => "ポートフォリオ | 奥祐子",
			'og_description'   => "Webフロントエンジニアの奥祐子のポートフォリオサイト。WordPressサイトの制作・運用・改善業務を中心に担当している更新・コーディング業務に加え、不具合調査、UI改善、保守運用など幅広く対応しています。",
			'og_type'          => 'website',
			'og_url'           => 'https://oku-yuko.com/career/',
			'og_image'         => 'https://oku-yuko.com/wp-content/uploads/2026/05/ogp.png',
		],
	];

	$meta = $all[ $page ] ?? $all['career'];

	return apply_filters( 'okuyuko_head_meta', $meta, $page );
}


/**
 * 子テーマでのファイルの読み込み関数
 *   $query : 各ファイルに付与するクエリ文字列。
 */
add_action('wp_enqueue_scripts', function() {
    
    //$query = '1.0';
    $query = date('Ymdgis');  /*子テーマのstyle.cssのブラウザキャッシュを無効にする。 */

    /* 子テーマのstyle.css読み込み */
    wp_enqueue_style( 'child_style', get_stylesheet_directory_uri() .'/style.css', [], $query );

    /* その他の読み込みファイルはこの下に記述 */
	if ( is_page_template( 'page-career.php' ) ) {
		wp_enqueue_script(
			'nav-career',
			get_stylesheet_directory_uri() . '/assets/js/nav-career.js',
			[],
			$query,
			true
		);
	}

}, 11);

//////////////////////////////////////////////////////////////
// カスタム投稿タイプ
//////////////////////////////////////////////////////////////
/* カスタム投稿タイプ：スキル */
include( get_stylesheet_directory().'/functions-site-post-skills.php' );
/* カスタム投稿タイプ：実務案件 */
include( get_stylesheet_directory().'/functions-site-post-cases.php' );
