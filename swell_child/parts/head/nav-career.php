<?php
$nav_career_items = [
    [ 'label' => 'About', 'url' => home_url() . '/career/#about' ],
    [ 'label' => 'Cases', 'url' => home_url() . '/career/#cases' ],
    [ 'label' => 'Contact', 'url' => home_url() . '/career/#contact' ],
    [ 'label' => 'GitHub', 'url' => 'https://github.com/yuuuko-1106', 'icon' => 'icon-github-black' ],
];
?>

<div id="nav-career-panel" class="l-header__nav nav-career">
    <button type="button" class="nav-career__overlay" aria-label="メニューを閉じる" tabindex="-1"></button>
    <nav class="nav-career__inner" aria-label="キャリアページ メニュー">
        <ul class="nav-career__list">
            <?php foreach ( $nav_career_items as $item ) : ?>
                <li class="nav-career__item">
                    <a href="<?php echo esc_url( $item['url'] ); ?>"<?php if ( isset( $item['url'] ) && preg_match( '#^https?://#', $item['url'] ) && 0 !== strpos( $item['url'], home_url() ) ) : ?> target="_blank"<?php endif; ?>>
                    <?php if ( isset( $item['icon'] ) ) : ?>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/common/<?php echo esc_attr( $item['icon'] ); ?>.png" alt="<?php echo esc_attr( $item['label'] ); ?>" width="24" height="24">
                    <?php else: ?>
                        <?php echo esc_html( $item['label'] ); ?>
                    <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</div>
