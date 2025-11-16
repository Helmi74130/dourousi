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

<article id="post-<?php the_ID(); ?>" <?php post_class('dourousi-course dourousi-mobile-layout'); ?>>

  <!-- App Header (Fixed) -->
  <div class="mobile-header">
    <div class="mobile-header-content">
      <button class="mobile-back-btn" onclick="history.back()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
      </button>
      <div class="mobile-header-title">
        <span>Cours</span>
      </div>
      <button class="mobile-share-btn">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
          <path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- Main Content (Scrollable) -->
  <div class="mobile-content">

    <!-- Course Hero Card -->
    <div class="mobile-card mobile-hero-card">
      <?php if (has_post_thumbnail()) : ?>
        <div class="mobile-cover-image">
          <?php the_post_thumbnail('large'); ?>
          <div class="mobile-cover-overlay"></div>
        </div>
      <?php endif; ?>

      <div class="mobile-card-body">
        <div class="mobile-status-bar">
          <?php if ($difficulty) : ?>
            <?php foreach ($difficulty as $term) : ?>
              <span class="mobile-chip mobile-chip-primary"><?php echo esc_html($term); ?></span>
            <?php endforeach; ?>
          <?php endif; ?>
          <span class="mobile-chip <?php echo $is_complete ? 'mobile-chip-success' : 'mobile-chip-warning'; ?>">
            <?php echo $is_complete ? '✓ Terminé' : '⏳ En cours'; ?>
          </span>
        </div>

        <h1 class="mobile-title"><?php the_title(); ?></h1>

        <?php if (get_the_excerpt()) : ?>
          <p class="mobile-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>

        <div class="mobile-meta-list">
          <?php if ($commentateur) : ?>
            <div class="mobile-meta-item">
              <span class="mobile-meta-icon">🎤</span>
              <div class="mobile-meta-text">
                <span class="mobile-meta-label">Commentateur</span>
                <span class="mobile-meta-value"><?php echo esc_html($commentateur); ?></span>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($auteur_list) : ?>
            <div class="mobile-meta-item">
              <span class="mobile-meta-icon">✍️</span>
              <div class="mobile-meta-text">
                <span class="mobile-meta-label">Auteur</span>
                <span class="mobile-meta-value"><?php echo esc_html($auteur_list); ?></span>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($nom_livre) : ?>
            <div class="mobile-meta-item">
              <span class="mobile-meta-icon">📚</span>
              <div class="mobile-meta-text">
                <span class="mobile-meta-label">Livre</span>
                <span class="mobile-meta-value"><?php echo esc_html($nom_livre); ?></span>
              </div>
            </div>
          <?php endif; ?>

          <div class="mobile-meta-item">
            <span class="mobile-meta-icon">⏱️</span>
            <div class="mobile-meta-text">
              <span class="mobile-meta-label">Durée totale</span>
              <span class="mobile-meta-value"><?php echo $durations ? dourousi_format_duration($durations['total']) : 'N/A'; ?></span>
            </div>
          </div>
        </div>

        <?php if ($pdf_id || $external) : ?>
          <div class="mobile-actions">
            <?php if ($pdf_id) : $pdf_url = wp_get_attachment_url($pdf_id); ?>
              <a href="<?php echo esc_url($pdf_url); ?>" download class="mobile-btn mobile-btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                <span>PDF</span>
              </a>
            <?php endif; ?>

            <?php if ($external) : ?>
              <a href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer" class="mobile-btn mobile-btn-outline">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/>
                </svg>
                <span>Ressources</span>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Progress Card -->
    <?php
    $chapters = get_post_meta(get_the_ID(), '_dourousi_chapters', true);
    if (is_array($chapters) && !empty($chapters)) :
      $first_chapter = $chapters[0];
      $first_audio_id = isset($first_chapter['audio_id']) ? intval($first_chapter['audio_id']) : 0;
      $first_audio_url = $first_audio_id ? wp_get_attachment_url($first_audio_id) : '';
    ?>

    <div class="mobile-card">
      <div class="mobile-card-header">
        <h2>📊 Progression</h2>
        <span class="mobile-progress-ratio"><span class="progress-count">0</span>/<?php echo count($chapters); ?></span>
      </div>
      <div class="mobile-card-body">
        <div class="progress-bar mobile-progress-bar">
          <div class="progress-fill" style="width:0%"></div>
        </div>
      </div>
    </div>

    <!-- Player Card (Sticky when playing) -->
    <div class="mobile-card mobile-player-card">
      <div class="mobile-card-header">
        <h2>🎵 Lecteur audio</h2>
      </div>
      <div class="mobile-card-body">
        <div class="mobile-now-playing">
          <div class="mobile-track-info">
            <span class="mobile-track-label">En lecture</span>
            <h3 id="current-title-display"><?php echo esc_html($first_chapter['title']); ?></h3>
          </div>
          <div class="mobile-equalizer">
            <span></span><span></span><span></span><span></span>
          </div>
        </div>
        <div class="mobile-player-wrapper">
          <audio id="main-audio-player" class="dourousi-audio-player" controls preload="none"
            src="<?php echo esc_url($first_audio_url); ?>" data-post-id="<?php echo get_the_ID(); ?>">
            <?php esc_html_e('Votre navigateur ne supporte pas le lecteur audio.', 'dourousi'); ?>
          </audio>
        </div>
      </div>
    </div>

    <!-- Chapters List -->
    <div class="mobile-card">
      <div class="mobile-card-header">
        <h2>📚 Chapitres</h2>
        <span class="mobile-chip mobile-chip-neutral"><?php echo count($chapters); ?></span>
      </div>
      <div class="mobile-card-body mobile-chapters-container">
        <?php foreach ($chapters as $index => $chapter) :
          $title = isset($chapter['title']) ? $chapter['title'] : 'Chapitre ' . ($index + 1);
          $audio_id = isset($chapter['audio_id']) ? intval($chapter['audio_id']) : 0;
          $audio_url = $audio_id ? wp_get_attachment_url($audio_id) : '';

          if ($audio_url) : ?>
            <div class="mobile-chapter-item dourousi-chapter" data-audio="<?php echo esc_url($audio_url); ?>" data-id="<?php echo $index; ?>">
              <div class="mobile-chapter-left">
                <div class="mobile-chapter-number"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
                <div class="mobile-chapter-details">
                  <h4 class="chapter-title"><?php echo esc_html($title); ?></h4>
                </div>
              </div>
              <div class="mobile-chapter-right">
                <label class="mobile-checkbox chapter-complete-label">
                  <input type="checkbox" class="chapter-done" data-id="<?php echo $index; ?>">
                  <span class="mobile-checkmark">
                    <svg width="14" height="11" viewBox="0 0 14 11" fill="none">
                      <path d="M1 5.5L5 9.5L13 1.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </span>
                </label>
              </div>
            </div>
          <?php endif;
        endforeach; ?>
      </div>
    </div>

    <?php endif; ?>

    <!-- Description Card -->
    <?php if (get_the_content()) : ?>
      <div class="mobile-card">
        <div class="mobile-card-header">
          <h2>📝 Description</h2>
        </div>
        <div class="mobile-card-body mobile-content-text">
          <?php the_content(); ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Categories -->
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
        <div class="mobile-card">
          <div class="mobile-card-header">
            <h2>🔍 Découvrir plus</h2>
          </div>
          <div class="mobile-card-body">
            <div class="mobile-categories-list">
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
                <a href="<?php echo esc_url(get_term_link($term)); ?>" class="mobile-category-item">
                  <div class="mobile-category-content">
                    <h3><?php echo esc_html($term->name); ?></h3>
                    <p><?php echo intval($cours_count); ?> cours</p>
                  </div>
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                  </svg>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif;
    endif;
    ?>

    <!-- Bottom Spacing -->
    <div class="mobile-bottom-spacer"></div>

  </div>

  <!-- Bottom Navigation (Fixed) -->
  <div class="mobile-bottom-nav">
    <button class="mobile-nav-item">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
      </svg>
      <span>Accueil</span>
    </button>
    <button class="mobile-nav-item mobile-nav-item-active">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
      </svg>
      <span>Cours</span>
    </button>
    <button class="mobile-nav-item">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
      </svg>
      <span>Historique</span>
    </button>
  </div>

</article>

<?php
  endwhile;
endif;

get_footer();
