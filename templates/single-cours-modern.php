<?php
if (!defined('ABSPATH')) exit;

get_header();

if (have_posts()) :
  while (have_posts()) : the_post();
    $post_id = get_the_ID();
    $nom_livre = get_post_meta($post_id, '_dourousi_nom_livre', true);
    $pdf_id = intval(get_post_meta($post_id, '_dourousi_pdf_id', true));
    $external = get_post_meta($post_id, '_dourousi_external', true);
    $chapters = get_post_meta($post_id, '_dourousi_chapters', true);
    $commentateur = get_post_meta($post_id, '_dourousi_commentateur', true);

    $durations = function_exists('dourousi_get_course_duration') ? dourousi_get_course_duration(get_the_ID()) : ['total' => 0];

    $auteur = wp_get_post_terms($post_id, 'savant', array('fields' => 'names'));
    $auteur_list = !empty($auteur) ? implode(', ', $auteur) : '';

    $difficulty = wp_get_post_terms($post_id, 'difficulte', array('fields' => 'names'));
    $is_complete = get_post_meta($post_id, '_dourousi_is_complete', true) === '1';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('dourousi-course dourousi-minimal-layout'); ?>>

  <div class="minimal-container">

    <!-- Hero Section -->
    <header class="minimal-hero">

      <!-- Breadcrumb / Meta Top -->
      <div class="minimal-breadcrumb">
        <?php if ($difficulty) : ?>
          <?php foreach ($difficulty as $term) : ?>
            <span class="minimal-meta-tag"><?php echo esc_html($term); ?></span>
          <?php endforeach; ?>
        <?php endif; ?>
        <span class="minimal-separator">•</span>
        <span class="minimal-duration">
          <?php echo $durations ? dourousi_format_duration($durations['total']) : 'N/A'; ?>
        </span>
      </div>

      <!-- Title -->
      <h1 class="minimal-title"><?php the_title(); ?></h1>

      <!-- Excerpt -->
      <?php if (get_the_excerpt()) : ?>
        <p class="minimal-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>

      <!-- Meta Information Grid -->
      <div class="minimal-meta-grid">
        <?php if ($commentateur) : ?>
          <div class="minimal-meta-card">
            <span class="minimal-meta-label">Commentateur</span>
            <span class="minimal-meta-value"><?php echo esc_html($commentateur); ?></span>
          </div>
        <?php endif; ?>

        <?php if ($auteur_list) : ?>
          <div class="minimal-meta-card">
            <span class="minimal-meta-label">Auteur</span>
            <span class="minimal-meta-value"><?php echo esc_html($auteur_list); ?></span>
          </div>
        <?php endif; ?>

        <?php if ($nom_livre) : ?>
          <div class="minimal-meta-card">
            <span class="minimal-meta-label">Livre</span>
            <span class="minimal-meta-value"><?php echo esc_html($nom_livre); ?></span>
          </div>
        <?php endif; ?>

        <div class="minimal-meta-card">
          <span class="minimal-meta-label">Statut</span>
          <span class="minimal-meta-value">
            <?php echo $is_complete ? esc_html__('Terminé', 'dourousi') : esc_html__('En cours', 'dourousi'); ?>
          </span>
        </div>
      </div>

      <!-- Action Buttons -->
      <?php if ($pdf_id || $external) : ?>
        <div class="minimal-actions">
          <?php if ($pdf_id) : $pdf_url = wp_get_attachment_url($pdf_id); ?>
            <a href="<?php echo esc_url($pdf_url); ?>" download class="minimal-btn minimal-btn-primary">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
              </svg>
              <span><?php esc_html_e('Télécharger PDF', 'dourousi'); ?></span>
            </a>
          <?php endif; ?>

          <?php if ($external) : ?>
            <a href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer" class="minimal-btn minimal-btn-secondary">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/>
              </svg>
              <span><?php esc_html_e('Ressources externes', 'dourousi'); ?></span>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </header>

    <!-- Featured Image (Optional) -->
    <?php if (has_post_thumbnail()) : ?>
      <div class="minimal-featured-image">
        <?php the_post_thumbnail('large'); ?>
      </div>
    <?php endif; ?>

    <!-- Audio Player & Chapters -->
    <?php
    $chapters = get_post_meta(get_the_ID(), '_dourousi_chapters', true);
    if (is_array($chapters) && !empty($chapters)) :
      $first_chapter = $chapters[0];
      $first_audio_id = isset($first_chapter['audio_id']) ? intval($first_chapter['audio_id']) : 0;
      $first_audio_url = $first_audio_id ? wp_get_attachment_url($first_audio_id) : '';
    ?>

    <section class="minimal-audio-section">

      <!-- Progress Indicator -->
      <div class="minimal-progress-wrap">
        <div class="minimal-progress-header">
          <span class="minimal-progress-label">Progression</span>
          <span class="minimal-progress-stat"><span class="progress-count">0</span>/<?php echo count($chapters); ?></span>
        </div>
        <div class="progress-bar minimal-progress-bar">
          <div class="progress-fill" style="width:0%"></div>
        </div>
      </div>

      <!-- Audio Player -->
      <div class="minimal-player-card">
        <div class="minimal-player-header">
          <div class="minimal-player-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 18V5l12-2v13M9 18c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3zM21 16c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3z"/>
            </svg>
          </div>
          <div class="minimal-player-info">
            <span class="minimal-player-label">Lecture en cours</span>
            <h3 id="current-title-display"><?php echo esc_html($first_chapter['title']); ?></h3>
          </div>
        </div>
        <div class="minimal-player-wrapper">
          <audio id="main-audio-player" class="dourousi-audio-player" controls preload="none"
            src="<?php echo esc_url($first_audio_url); ?>" data-post-id="<?php echo get_the_ID(); ?>">
            <?php esc_html_e('Votre navigateur ne supporte pas le lecteur audio.', 'dourousi'); ?>
          </audio>
        </div>
      </div>

      <!-- Chapters List -->
      <div class="minimal-chapters-section">
        <h2 class="minimal-section-title">
          Chapitres
          <span class="minimal-chapter-badge"><?php echo count($chapters); ?></span>
        </h2>

        <ul class="minimal-chapters-list">
          <?php foreach ($chapters as $index => $chapter) :
            $title = isset($chapter['title']) ? $chapter['title'] : 'Chapitre ' . ($index + 1);
            $audio_id = isset($chapter['audio_id']) ? intval($chapter['audio_id']) : 0;
            $audio_url = $audio_id ? wp_get_attachment_url($audio_id) : '';

            if ($audio_url) : ?>
              <li class="minimal-chapter-item dourousi-chapter" data-audio="<?php echo esc_url($audio_url); ?>" data-id="<?php echo $index; ?>">
                <div class="minimal-chapter-content">
                  <span class="minimal-chapter-num"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></span>
                  <span class="chapter-title"><?php echo esc_html($title); ?></span>
                </div>
                <label class="minimal-checkbox chapter-complete-label">
                  <input type="checkbox" class="chapter-done" data-id="<?php echo $index; ?>">
                  <span class="minimal-checkmark">
                    <svg width="12" height="10" viewBox="0 0 12 10" fill="none">
                      <path d="M1 5L4.5 8.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </label>
              </li>
            <?php endif;
          endforeach; ?>
        </ul>
      </div>

    </section>

    <?php endif; ?>

    <!-- Description / Content -->
    <?php if (get_the_content()) : ?>
      <section class="minimal-content-section">
        <h2 class="minimal-section-title">Description</h2>
        <div class="minimal-content">
          <?php the_content(); ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Categories Section -->
    <?php
    $options = get_option('dourousi_options');
    $show_categories = isset($options['show_categories_section']) && $options['show_categories_section'];

    if ($show_categories) :
      $categories_query = get_terms(array(
        'taxonomy' => 'categorie_cours',
        'hide_empty' => true,
        'orderby' => 'rand',
        'number' => 3,
        'object_ids' => get_posts(array(
          'post_type' => 'cours',
          'posts_per_page' => -1,
          'fields' => 'ids',
        )),
      ));

      if (!empty($categories_query) && !is_wp_error($categories_query)) : ?>
        <section class="minimal-categories-section">
          <h2 class="minimal-section-title">Explorer d'autres thèmes</h2>

          <div class="minimal-categories-grid">
            <?php foreach ($categories_query as $term) :
              $count = new WP_Query(array(
                'post_type' => 'cours',
                'posts_per_page' => -1,
                'tax_query' => array(
                  array(
                    'taxonomy' => 'categorie_cours',
                    'field' => 'term_id',
                    'terms' => $term->term_id,
                  ),
                ),
              ));
              $cours_count = $count->found_posts;
              wp_reset_postdata();
            ?>
              <a href="<?php echo esc_url(get_term_link($term)); ?>" class="minimal-category-card">
                <h3><?php echo esc_html($term->name); ?></h3>
                <p><?php echo intval($cours_count); ?> <?php esc_html_e('cours', 'dourousi'); ?></p>
                <span class="minimal-category-arrow">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                  </svg>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif;
    endif;
    ?>

    <!-- Navigation -->
    <?php
    $prev_post = get_previous_post(false);
    $next_post = get_next_post(false);
    if ($prev_post || $next_post) :
    ?>
      <nav class="minimal-navigation">
        <?php if ($prev_post) : ?>
          <a href="<?php echo get_permalink($prev_post->ID); ?>" class="minimal-nav-link minimal-nav-prev">
            <span class="minimal-nav-label">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
              </svg>
              Précédent
            </span>
            <span class="minimal-nav-title"><?php echo esc_html(get_the_title($prev_post->ID)); ?></span>
          </a>
        <?php else : ?>
          <div></div>
        <?php endif; ?>

        <?php if ($next_post) : ?>
          <a href="<?php echo get_permalink($next_post->ID); ?>" class="minimal-nav-link minimal-nav-next">
            <span class="minimal-nav-label">
              Suivant
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </span>
            <span class="minimal-nav-title"><?php echo esc_html(get_the_title($next_post->ID)); ?></span>
          </a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

  </div>

</article>

<?php
  endwhile;
endif;

get_footer();
