<!-- スタイル読み込み -->
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/page-career.css?<?php echo time(); ?>">

<?php
////////////////////////////////////////////////////////////
//
//  page-career.php - キャリアページ用のページ
//  Template Name: キャリアページ
//
////////////////////////////////////////////////////////////
if ( ! defined( 'ABSPATH' ) ) exit;

// Careerページ用のヘッダーを読み込み
get_header( 'career' );

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		if ( post_password_required() ) :
			?>
			<main id="main_content" class="l-mainContent l-article l-article--career">
				<div class="l-section__inner">
					<div class="post_content">
						<?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</main>
			<?php
			get_footer( 'career' );
			return;
		endif;
	endwhile;
endif;
?>
<main id="main_content" class="l-mainContent l-article l-article--career">
	<?php // セクション：メインビジュアル ?>
	<section id="main-visual" class="l-section l-section--main-visual">
		<div class="l-section__inner">
			<div class="l-section__content">
				<div class="l-section__image">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/common/img-oku-yuko.png" alt="Oku Yuko" width="240" height="240">
				</div>
				<div class="l-section__text">
					<h2 class="l-section__title">
						Oku Yuko
						<span class="sub-title">Web Frontend Engineer</span>
						<span class="sub-title sub-title--small">WordPress / UI Improvement / Site Maintenance</span>
					</h2>
					<p class="l-section__catch">
						保守・改善経験を土台に、<br>より良いフロントエンドエンジニアへ。
					</p>
				</div>
			</div>
		</div>
	</section>

	<?php // セクション：About ?>
	<section id="about" class="l-section l-section--about">
		<div class="l-section__inner">
			<div class="l-section__content">
				<h2 class="l-section__title">
					About
					<span class="sub-title">自己紹介</span>
				</h2>
				<div class="l-section__cols l-section__cols--image-left">
					<div class="l-section__image">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/career/img-about.png" alt="Oku Yuko" width="360" height="450">
					</div>
					<div class="l-section__text">
						<h3 class="l-section__title">Oku Yuko<span class="sub-title">奥 祐子</span>
						</h3>
						<p class="l-section__intro">
							在宅勤務にてWebフロントエンドエンジニアとして活動しております。<br>
							現在はWordPressを中心としたWebサイト制作のコーディング業務を軸に、サイトの不具合調査、UI/UX改善、保守運用まで幅広く担当しています。<br>
							ただコードを書くだけでなく、リリース後の安定運用やユーザー体験の向上を見据えた、柔軟で責任感のある開発を強みとしています。<br><br>
							私生活では、中学生と小学生の2児の母です。<br>
							家庭菜園やヨガでリフレッシュしながら、限られた時間の中で日々の業務に取り組んでいます。
						</p>
						<div class="l-section__btn-wrap">
							<div class="l-section__btn-cols">
								<a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/docs/okuyuko_resume_20260526.pdf" target="_blank" class="l-section__btn">履歴書を見る</a>
								<a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/docs/okuyuko_work-history_20260501.pdf" target="_blank" class="l-section__btn">職務経歴書を見る</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php // セクション：Skills ?>
	<section id="skills" class="l-section l-section--skills">
		<div class="l-section__inner">
			<div class="l-section__content">
				<h2 class="l-section__title">
					Skills
					<span class="sub-title">得意な技術と習熟度</span>
				</h2>
				<!-- スキル一覧 -->
				<?php get_template_part( 'parts/skills/skill-list' ); ?>
			</div>
		</div>
	</section>

	<?php // セクション：Cases ?>
	<section id="cases" class="l-section l-section--cases">
		<div class="l-section__inner">
			<div class="l-section__content">
				<h2 class="l-section__title">
					Cases
					<span class="sub-title">実務案件で経験してきたこと</span>
				</h2>
				<!-- 実務案件一覧 -->
				<?php get_template_part( 'parts/cases/case-list' ); ?>
			</div>
		</div>
	</section>

	<?php // セクション：Future ?>
	<section id="future" class="l-section l-section--future">
		<div class="l-section__inner">
			<div class="l-section__content">
				<h2 class="l-section__title">
					Future
					<span class="sub-title">将来の目標</span>
				</h2>
				<p class="l-section__catch">「制作の視野を広げ、価値が持続するサイト設計を追求する」</p>
				<p class="l-section__text">WordPressを中心とした実務経験をベースに、今後はコーディング技術の向上はもちろん、デザイン領域への理解も深めることで制作における視野を広げ、「一度作って終わり」ではない、変化に強いサイト設計を追求します。一つひとつの工程において、意図を汲み取った精度の高いアウトプットを積み重ね、クライアントやユーザーにとって真に価値のあるサイトを提供していきたいと考えています。<br>また、4年後にはライフステージの変化に合わせ、正社員として腰を据えてチームに貢献できる存在になることを目標とし、現在は一つひとつの案件で着実な信頼を積み上げていくことを大切にしています。</p>
			</div>
		</div>
	</section>

</main>
<?php get_footer('career'); ?>