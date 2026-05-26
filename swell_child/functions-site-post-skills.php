<?php
////////////////////////////////////////////////////////////
// カスタム投稿関連追加
//　post_type:skills
//　label:スキル
////////////////////////////////////////////////////////////
//==============================
// カスタム投稿タイプの登録
//==============================
function create_skills_post_types() {
    // スキル カスタム投稿タイプを登録
    register_post_type(
        "skills",           // 投稿タイプ名（スラッグになる）
      array(
        'public' => true,               // 管理画面、サイトにスキルを表示する
        'label' => 'スキル',               // 管理画面上のカスタム投稿タイプの名前
        'description' => 'スキルの投稿に使用します。',  //説明文
        'has_archive' => false,          // アーカイブページを生成しない
        'show_in_rest' => true,         // ブロックエディタを有効化
        'supports' => array(            // 編集画面に表示する項目
          'title',                      // タイトル
          'editor',                     // 本文の編集機能
          'thumbnail',                  // アイキャッチ画像
          'excerpt',                    // 抜粋
          'custom-fields',              // カスタムフィールド
          'revisions'                   // リビジョンを保存
        ),
        'menu_position' => 5,           // 管理画面のサイドバー［投稿］の下に［スキル］を追加する
        'taxonomies' => array('skills-category', 'skills-tag'),  // 使用するタクソノミー（"skills-category"と"skills-tag" を使用）
      )
    );
    //==============================
    // タクソノミ登録
    //==============================
    // カテゴリー
    register_taxonomy(
        'skills-category',
        'skills',
        array(
            'description' => '',
            'hierarchical' => true,
            'update_count_callback' => '_update_post_term_count',
            'label' => 'スキルカテゴリー',
            'singular_label' => 'スキルカテゴリー',
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            // 'rewrite' => array('slug' => 'skills-category','with_front' => true)
        )
    );

    // タグ
    register_taxonomy(
        'skills-tag',
        'skills',
        array(
            'description' => '',
            'hierarchical' => false,
            'update_count_callback' => '_update_post_term_count', 
            'label' => 'スキルタグ',
            'singular_label' => 'スキルタグ',
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            // 'rewrite' => array('slug' => 'skills-tag','with_front' => true)
        )
    );

  }
//init アクションフックで登録
add_action('init', 'create_skills_post_types');