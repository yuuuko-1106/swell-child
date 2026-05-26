<?php
////////////////////////////////////////////////////////////
// カスタム投稿関連追加
//　post_type:cases
//　label:実務案件
////////////////////////////////////////////////////////////
//==============================
// カスタム投稿タイプの登録
//==============================
function create_cases_post_types() {
    // 実務案件 カスタム投稿タイプを登録
    register_post_type(
        "cases",           // 投稿タイプ名（スラッグになる）
      array(
        'public' => true,               // 管理画面、サイトに実務案件を表示する
        'label' => '実務案件',               // 管理画面上のカスタム投稿タイプの名前
        'description' => '実務案件の投稿に使用します。',  //説明文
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
        'menu_position' => 5,           // 管理画面のサイドバー［投稿］の下に［実務案件］を追加する
        'taxonomies' => array('cases-category', 'cases-tag'),  // 使用するタクソノミー（"cases-category"と"cases-tag" を使用）
      )
    );

    //==============================
    // タクソノミ登録
    //==============================
    // カテゴリー
    register_taxonomy(
        'cases-category',
        'cases',
        array(
            'description' => '',
            'hierarchical' => true,
            'update_count_callback' => '_update_post_term_count',
            'label' => '案件カテゴリー',
            'singular_label' => '案件カテゴリー',
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            // 'rewrite' => array('slug' => 'cases-category','with_front' => true)
        )
    );

    // タグ
    register_taxonomy(
        'cases-tag',
        'cases',
        array(
            'description' => '',
            'hierarchical' => false,
            'update_count_callback' => '_update_post_term_count', 
            'label' => '案件タグ',
            'singular_label' => '案件タグ',
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            // 'rewrite' => array('slug' => 'cases-tag','with_front' => true)
        )
    );

  }
//init アクションフックで登録
add_action('init', 'create_cases_post_types');