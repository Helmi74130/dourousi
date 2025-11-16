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

    $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('dourousi-course dourousi-gradient-layout'); ?>>

  <!-- Hero Gradient Section -->
  <div class="gradient-hero" <?php if ($thumbnail_url): ?>style="--bg-image: url('<?php echo esc_url($thumbnail_url); ?>')"<?php endif; ?>>
    <div class="gradient-hero-bg"></div>
    <div class="gradient-hero-content">

      <div class="gradient-tags">
        <?php if ($difficulty) : ?>
          <?php foreach ($difficulty as $term) : ?>
            <span class="gradient-tag"><?php echo esc_html($term); ?></span>
          <?php endforeach; ?>
        <?php endif; ?>
        <span class="gradient-badge <?php echo $is_complete ? 'gradient-badge-complete' : 'gradient-badge-progress'; ?>">
          <?php echo $is_complete ? esc_html__('Terminé', 'dourousi') : esc_html__('En cours', 'dourousi'); ?>
        </span>
      </div>

      <h1 class="gradient-hero-title"><?php the_title(); ?></h1>

      <?php if (get_the_excerpt()) : ?>
        <p class="gradient-hero-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>

      <div class="gradient-meta-pills">
        <?php if ($commentateur) : ?>
          <div class="gradient-pill">
            <span class="gradient-pill-icon">🎤</span>
            <span><?php echo esc_html($commentateur); ?></span>
          </div>
        <?php endif; ?>

        <?php if ($auteur_list) : ?>
          <div class="gradient-pill">
            <span class="gradient-pill-icon">✍️</span>
            <span><?php echo esc_html($auteur_list); ?></span>
          </div>
        <?php endif; ?>

        <?php if ($nom_livre) : ?>
          <div class="gradient-pill">
            <span class="gradient-pill-icon">📚</span>
            <span><?php echo esc_html($nom_livre); ?></span>
          </div>
        <?php endif; ?>

        <div class="gradient-pill">
          <span class="gradient-pill-icon">⏱️</span>
          <span><?php echo $durations ? dourousi_format_duration($durations['total']) : 'N/A'; ?></span>
        </div>
      </div>

      <?php if ($pdf_id || $external) : ?>
        <div class="gradient-cta-group">
          <?php if ($pdf_id) : $pdf_url = wp_get_attachment_url($pdf_id); ?>
            <a href="<?php echo esc_url($pdf_url); ?>" download class="gradient-btn gradient-btn-primary">
              <span><?php esc_html_e('Télécharger PDF', 'dourousi'); ?></span>
              <span class="gradient-btn-icon">↓</span>
            </a>
          <?php endif; ?>

          <?php if ($external) : ?>
            <a href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer" class="gradient-btn gradient-btn-secondary">
              <span><?php esc_html_e('Ressources', 'dourousi'); ?></span>
              <span class="gradient-btn-icon">→</span>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="gradient-scroll-indicator">
        <span>Scroll</span>
        <div class="gradient-scroll-arrow"></div>
      </div>

    </div>
  </div>

  <!-- Main Container -->
  <div class="gradient-container">

    <!-- Audio Player Section -->
    <?php
    $chapters = get_post_meta(get_the_ID(), '_dourousi_chapters', true);
    if (is_array($chapters) && !empty($chapters)) :
      $first_chapter = $chapters[0];
      $first_audio_id = isset($first_chapter['audio_id']) ? intval($first_chapter['audio_id']) : 0;
      $first_audio_url = $first_audio_id ? wp_get_attachment_url($first_audio_id) : '';
    ?>

    <section class="gradient-player-section">

      <!-- Progress Card -->
      <div class="gradient-card gradient-card-progress">
        <div class="gradient-card-glow"></div>
        <div class="gradient-card-content">
          <div class="gradient-progress-header">
            <h2>📊 Votre progression</h2>
            <span class="gradient-progress-nums"><span class="progress-count">0</span>/<?php echo count($chapters); ?></span>
          </div>
          <div class="progress-bar gradient-progress-bar">
            <div class="progress-fill" style="width:0%"></div>
            <div class="gradient-progress-shine"></div>
          </div>
        </div>
      </div>

      <!-- Player Card -->
      <div class="gradient-card gradient-card-player">
        <div class="gradient-card-glow"></div>
        <div class="gradient-card-content">
          <div class="gradient-player-header">
            <div class="gradient-player-visual">
              <div class="gradient-player-disc"></div>
              <div class="gradient-player-eq">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
            <div class="gradient-player-meta">
              <span class="gradient-player-label">🎵 En lecture</span>
              <h3 id="current-title-display"><?php echo esc_html($first_chapter['title']); ?></h3>
            </div>
          </div>
          <div class="gradient-player-wrapper">
            <audio id="main-audio-player" class="dourousi-audio-player" controls preload="none"
              src="<?php echo esc_url($first_audio_url); ?>" data-post-id="<?php echo get_the_ID(); ?>">
              <?php esc_html_e('Votre navigateur ne supporte pas le lecteur audio.', 'dourousi'); ?>
            </audio>
          </div>
        </div>
      </div>

      <!-- Chapters Grid -->
      <div class="gradient-chapters-section">
        <h2 class="gradient-section-heading">
          <span class="gradient-heading-text">Tous les chapitres</span>
          <span class="gradient-heading-count"><?php echo count($chapters); ?></span>
        </h2>

        <div class="gradient-chapters-grid">
          <?php foreach ($chapters as $index => $chapter) :
            $title = isset($chapter['title']) ? $chapter['title'] : 'Chapitre ' . ($index + 1);
            $audio_id = isset($chapter['audio_id']) ? intval($chapter['audio_id']) : 0;
            $audio_url = $audio_id ? wp_get_attachment_url($audio_id) : '';

            if ($audio_url) : ?>
              <div class="gradient-chapter-card dourousi-chapter" data-audio="<?php echo esc_url($audio_url); ?>" data-id="<?php echo $index; ?>">
                <div class="gradient-chapter-bg"></div>
                <div class="gradient-chapter-number"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
                <h4 class="chapter-title"><?php echo esc_html($title); ?></h4>
                <label class="gradient-chapter-check chapter-complete-label">
                  <input type="checkbox" class="chapter-done" data-id="<?php echo $index; ?>">
                  <span class="gradient-checkmark">✓</span>
                </label>
              </div>
            <?php endif;
          endforeach; ?>
        </div>
      </div>

    </section>

    <?php endif; ?>

    <!-- Description -->
    <?php if (get_the_content()) : ?>
      <section class="gradient-content-section">
        <h2 class="gradient-section-heading">
          <span class="gradient-heading-text">Description complète</span>
        </h2>
        <div class="gradient-content">
          <?php the_content(); ?>
        </div>
      </section>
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
        <section class="gradient-categories-section">
          <h2 class="gradient-section-heading">
            <span class="gradient-heading-text">Découvrir plus</span>
          </h2>

          <div class="gradient-categories-grid">
            <?php
            $gradient_colors = [
              ['from' => '#FF6B6B', 'to' => '#FFE66D'],
              ['from' => '#4ECDC4', 'to' => '#44A08D'],
              ['from' => '#A770EF', 'to' => '#CF8BF3']
            ];
            $color_index = 0;

            foreach ($categories_query as $term) :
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

              $colors = $gradient_colors[$color_index % 3];
              $color_index++;
            ?>
              <a href="<?php echo esc_url(get_term_link($term)); ?>" class="gradient-category-card" style="--grad-from: <?php echo $colors['from']; ?>; --grad-to: <?php echo $colors['to']; ?>;">
                <div class="gradient-category-bg"></div>
                <div class="gradient-category-content">
                  <h3><?php echo esc_html($term->name); ?></h3>
                  <p><?php echo intval($cours_count); ?> cours</p>
                  <span class="gradient-category-icon">→</span>
                </div>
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
      <nav class="gradient-navigation">
        <?php if ($prev_post) : ?>
          <a href="<?php echo get_permalink($prev_post->ID); ?>" class="gradient-nav-card gradient-nav-prev">
            <span class="gradient-nav-label">← Précédent</span>
            <span class="gradient-nav-title"><?php echo esc_html(get_the_title($prev_post->ID)); ?></span>
          </a>
        <?php else : ?>
          <div></div>
        <?php endif; ?>

        <?php if ($next_post) : ?>
          <a href="<?php echo get_permalink($next_post->ID); ?>" class="gradient-nav-card gradient-nav-next">
            <span class="gradient-nav-label">Suivant →</span>
            <span class="gradient-nav-title"><?php echo esc_html(get_the_title($next_post->ID)); ?></span>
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
