<?php
////////////////////////////////////////////////////////////
//  skill-list.php - スキル一覧を表示するテンプレート
////////////////////////////////////////////////////////////
if ( ! defined( 'ABSPATH' ) ) exit;

// カテゴリーの並びはタクソノミー並び替えプラグインに任せる（orderby / order は指定しない）
$skill_categories = get_terms( [
    'taxonomy'   => 'skills-category',
    'hide_empty' => true,
] );

$has_skills = false;
?>
<div class="skill-list">
    <?php if ( ! is_wp_error( $skill_categories ) && ! empty( $skill_categories ) ) : ?>
        <?php foreach ( $skill_categories as $skill_category ) : ?>
            <?php
            // スキル投稿の並びは並び替えプラグインに任せる（orderby / order は指定しない）
            $skills_query = new WP_Query( [
                'post_type'      => 'skills',
                'posts_per_page' => -1,
                'tax_query'      => [
                    [
                        'taxonomy' => 'skills-category',
                        'field'    => 'term_id',
                        'terms'    => $skill_category->term_id,
                    ],
                ],
            ] );

            if ( ! $skills_query->have_posts() ) {
                wp_reset_postdata();
                continue;
            }

            $has_skills = true;
            ?>
            <div class="skill-list__category">
                <h3 class="skill-list__category-title"><?php echo esc_html( $skill_category->name ); ?></h3>
                <ul class="skill-list__list">
                    <?php while ( $skills_query->have_posts() ) : $skills_query->the_post(); ?>
                        <?php
                        $experience_years  = get_field( 'experience_years' );
                        $skill_level         = get_field( 'skill_level' );
                        $skill_icon          = get_field( 'skill_icon' );
                        $skill_description   = get_field( 'skill_description' );
                        ?>
                        <li class="skill-list__item">
                            <div class="skill-list__item-inner">
                                <?php if ( $skill_icon ) : ?>
                                    <div class="skill-list__item-icon">
                                        <img src="<?php echo esc_url( $skill_icon ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="skill-list__item-content">
                                    <h4 class="skill-list__item-title"><?php the_title(); ?></h4>
                                    <p class="skill-list__item--lavel">
                                        <span class="experience-years">使用歴：<?php echo esc_html( $experience_years ); ?>年</span>
                                        <?php if ( $skill_level && ! empty( $skill_level['label'] ) ) : ?>
                                            <span class="skill-level"><?php echo esc_html( $skill_level['label'] ); ?></span>
                                        <?php endif; ?>
                                    </p>
                                    <div class="skill-list__item-description"><?php echo $skill_description; ?></div>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ( ! $has_skills ) : ?>
        <p class="skill-list__empty">公開されているスキルがありません。</p>
    <?php endif; ?>
</div>
