<?php
////////////////////////////////////////////////////////////
//
//  footer-career.php - キャリアページ用のフッター
//
////////////////////////////////////////////////////////////
if ( ! defined( 'ABSPATH' ) ) exit;
?>
</div>

<footer id="footer" class="l-footer">
	<div class="l-footer__inner">
		<div class="l-container">
			<div class="l-footer__foot">
				<p class="copyright">
					<span lang="en">&copy;</span>
					<?=wp_kses( SWELL_Theme::get_setting( 'copyright' ), SWELL_Theme::$allowed_text_html )?>
				</p>
			</div>
		</div>
	</div>
</footer>
</div><!--/ #all_wrapp-->
<?php
wp_footer();
echo $SETTING['foot_code']; // phpcs:ignore
?>
</body></html>
