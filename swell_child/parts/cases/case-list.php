<?php
////////////////////////////////////////////////////////////
//  case-list.php - 実務案件一覧を表示するテンプレート
////////////////////////////////////////////////////////////
if ( ! defined( 'ABSPATH' ) ) exit;

// カテゴリーの並びはタクソノミー並び替えプラグインに任せる（orderby / order は指定しない）
$cases_categories = get_terms( [
    'taxonomy'   => 'cases-category',
    'hide_empty' => true,
] );

$has_cases = false;
?>
<div class="case-list">
    <?php if ( ! is_wp_error( $cases_categories ) && ! empty( $cases_categories ) ) : ?>
        <?php foreach ( $cases_categories as $cases_category ) : ?>
            <?php
            // 実務案件投稿の並びは並び替えプラグインに任せる（orderby / order は指定しない）
            $cases_query = new WP_Query( [
                'post_type'      => 'cases',
                'posts_per_page' => -1,
                'tax_query'      => [
                    [
                        'taxonomy' => 'cases-category',
                        'field'    => 'term_id',
                        'terms'    => $cases_category->term_id,
                    ],
                ],
            ] );

            if ( ! $cases_query->have_posts() ) {
                wp_reset_postdata();
                continue;
            }

            $has_cases = true;
            ?>
            <div class="case-list__category">
                <h3 class="case-list__category-title"><?php echo esc_html( $cases_category->name ); ?></h3>
                <?php while ( $cases_query->have_posts() ) : $cases_query->the_post(); ?>
                    <?php
                    $case_challenge  = get_field( 'case_challenge' );
                    $case_improvement = get_field( 'case_improvement' );
                    $case_responsibility = get_field( 'case_responsibility' );
                    $case_technologies = get_field( 'case_technologies' );
                    $case_results = get_field( 'case_results' );
                    ?>
                    <details class="case-list__details">
                        <summary class="case-list__details-summary"><?php the_title(); ?></summary>
                        <dl class="case-list__details-list">
                            <dt class="case-list__details-term">課題</dt>
                            <dd class="case-list__details-desc"><?php echo $case_challenge; ?></dd>
                            <dt class="case-list__details-term">改善内容</dt>
                            <dd class="case-list__details-desc"><?php echo $case_improvement; ?></dd>
                            <dt class="case-list__details-term">担当範囲</dt>
                            <dd class="case-list__details-desc"><?php echo $case_responsibility; ?></dd>
                            <dt class="case-list__details-term">使用技術</dt>
                            <dd class="case-list__details-desc"><?php echo $case_technologies; ?></dd>
                            <dt class="case-list__details-term">結果・工夫点</dt>
                            <dd class="case-list__details-desc"><?php echo $case_results; ?></dd>
                        </dl>
                    </details>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ( ! $has_cases ) : ?>
        <p class="case-list__empty">現在、転職活動に向けて実務案件を公開準備中です。</p>
    <?php endif; ?>
</div>
