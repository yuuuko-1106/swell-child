<?php
////////////////////////////////////////////////////////////
//
//  header-career.php - キャリアページ用のヘッダー
//
////////////////////////////////////////////////////////////
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php SWELL_Theme::root_attrs(); ?>>
<head>
<?php SWELL_Theme::get_parts( 'parts/head/meta', okuyuko_get_head_meta( 'career' ) ); ?>
<?php
	wp_head();
?>
<!-- フォント読み込み -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">



</head>
<body id="page-career" class="l-page l-page--career">

<header id="header" class="l-header l-header--career">
	<div class="l-header__inner">
		<div class="l-container l-header__container">
			<div class="l-header__head">
				<a href="<?php echo home_url(); ?>/career/">
					<h1 class="l-header__title">Oku Yuko<span class="sub-title">フロントエンドエンジニア</span></h1>
				</a>
			</div>
			<button type="button" class="nav-career__toggle" aria-expanded="false" aria-controls="nav-career-panel" aria-label="メニューを開く">
				<span class="nav-career__toggle-bar" aria-hidden="true"></span>
				<span class="nav-career__toggle-bar" aria-hidden="true"></span>
				<span class="nav-career__toggle-bar" aria-hidden="true"></span>
			</button>
			<?php get_template_part( 'parts/head/nav-career' ); ?>
		</div>
	</div>
</header>
<div id="content" class="l-content">

