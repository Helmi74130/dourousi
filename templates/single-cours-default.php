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

<article id="post-<?php the_ID(); ?>" <?php post_class('dourousi-course dourousi-glass-layout'); ?>>

  <!-- Hero Section with Glassmorphism -->
  <div class="glass-hero-wrapper" <?php if ($thumbnail_url): ?>style="background-image: url('<?php echo esc_url($thumbnail_url); ?>')"<?php endif; ?>>
    <div class="glass-hero-overlay"></div>
    <div class="glass-hero-container">

      <div class="glass-hero-content">

        <!-- Meta Tags -->
        <div class="glass-meta-badges">
          <?php if ($difficulty) : ?>
            <div class="glass-badges-row">
              <?php foreach ($difficulty as $term) : ?>
                <span class="glass-badge glass-badge-difficulty">
                  <i class="fa-solid fa-signal"></i>
                  <?php echo esc_html($term); ?>
                </span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <span class="glass-badge <?php echo $is_complete ? 'glass-badge-complete' : 'glass-badge-progress'; ?>">
            <i class="<?php echo $is_complete ? 'fa-solid fa-circle-check' : 'fa-regular fa-clock'; ?>"></i>
            <?php echo $is_complete ? esc_html__('Terminé', 'dourousi') : esc_html__('En cours', 'dourousi'); ?>
          </span>
        </div>

        <!-- Title -->
        <h1 class="glass-title"><?php the_title(); ?></h1>

        <!-- Excerpt -->
        <?php if (get_the_excerpt()) : ?>
          <div class="glass-excerpt">
            <p><?php echo esc_html(get_the_excerpt()); ?></p>
          </div>
        <?php endif; ?>

        <!-- Meta Info -->
        <div class="glass-meta-info">
          <?php if ($commentateur) : ?>
            <div class="glass-meta-item">
              <i class="fa-solid fa-microphone"></i>
              <span><strong><?php esc_html_e('Commentateur', 'dourousi'); ?>:</strong> <?php echo esc_html($commentateur); ?></span>
            </div>
          <?php endif; ?>

          <?php if ($auteur_list) : ?>
            <div class="glass-meta-item">
              <i class="fa-solid fa-user-pen"></i>
              <span><strong><?php esc_html_e('Auteur', 'dourousi'); ?>:</strong> <?php echo esc_html($auteur_list); ?></span>
            </div>
          <?php endif; ?>

          <?php if ($nom_livre) : ?>
            <div class="glass-meta-item">
              <i class="fa-solid fa-book"></i>
              <span><strong><?php esc_html_e('Livre', 'dourousi'); ?>:</strong> <?php echo esc_html($nom_livre); ?></span>
            </div>
          <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="glass-actions">
          <?php if ($pdf_id) : $pdf_url = wp_get_attachment_url($pdf_id); ?>
            <a href="<?php echo esc_url($pdf_url); ?>" download class="glass-btn glass-btn-primary">
              <i class="fa-solid fa-download"></i>
              <span><?php esc_html_e('Télécharger PDF', 'dourousi'); ?></span>
            </a>
          <?php endif; ?>

          <?php if ($external) : ?>
            <a href="<?php echo esc_url($external); ?>" target="_blank" rel="noopener noreferrer" class="glass-btn glass-btn-secondary">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
              <span><?php esc_html_e('Ressources', 'dourousi'); ?></span>
            </a>
          <?php endif; ?>
        </div>

      </div>

      <!-- Thumbnail card (si pas de fond) -->
      <?php if (has_post_thumbnail() && !$thumbnail_url) : ?>
        <div class="glass-hero-image">
          <div class="glass-image-card">
            <?php the_post_thumbnail('large'); ?>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>

  <!-- Main Content Container -->
  <div class="glass-content-wrapper">

    <!-- Audio Player Section -->
    <?php
    $chapters = get_post_meta(get_the_ID(), '_dourousi_chapters', true);
    if (is_array($chapters) && !empty($chapters)) :
      $first_chapter = $chapters[0];
      $first_audio_id = isset($first_chapter['audio_id']) ? intval($first_chapter['audio_id']) : 0;
      $first_audio_url = $first_audio_id ? wp_get_attachment_url($first_audio_id) : '';
    ?>

    <section class="glass-player-section">

      <!-- Progress Card -->
      <div class="glass-card glass-progress-card">
        <div class="glass-card-header">
          <h2>
            <i class="fa-solid fa-chart-line"></i>
            <?php esc_html_e('Votre progression', 'dourousi'); ?>
          </h2>
          <span class="glass-duration">
            <i class="fa-regular fa-clock"></i>
            <?php echo $durations ? dourousi_format_duration($durations['total']) : 'N/A'; ?>
          </span>
        </div>

        <div class="dourousi-progress">
          <div class="progress-bar glass-progress-bar">
            <div class="progress-fill" style="width:0%"></div>
          </div>
          <div class="progress-text">
            <span class="progress-count">0</span> / <?php echo count($chapters); ?>
            <?php esc_html_e('cours terminés', 'dourousi'); ?>
          </div>
        </div>
      </div>

      <!-- Audio Player Card -->
      <div class="glass-card glass-audio-card">
        <div class="glass-audio-header">
          <div class="glass-audio-icon">
            <i class="fa-solid fa-headphones"></i>
          </div>
          <div class="glass-audio-title">
            <span class="glass-audio-label"><?php esc_html_e('En lecture', 'dourousi'); ?></span>
            <h3 id="current-title-display"><?php echo esc_html($first_chapter['title']); ?></h3>
          </div>
        </div>

        <div class="glass-audio-player">
          <audio id="main-audio-player" class="dourousi-audio-player" controls preload="none"
            src="<?php echo esc_url($first_audio_url); ?>" data-post-id="<?php echo get_the_ID(); ?>">
            <?php esc_html_e('Votre navigateur ne supporte pas le lecteur audio.', 'dourousi'); ?>
          </audio>
        </div>
      </div>

      <!-- Chapters List -->
      <div class="glass-card glass-chapters-card">
        <div class="glass-card-header">
          <h2>
            <i class="fa-solid fa-list"></i>
            <?php esc_html_e('Liste des cours', 'dourousi'); ?>
          </h2>
          <span class="glass-chapter-count">
            <?php echo count($chapters); ?> <?php esc_html_e('chapitres', 'dourousi'); ?>
          </span>
        </div>

        <ul class="glass-chapters-list">
          <?php foreach ($chapters as $index => $chapter) :
            $title = isset($chapter['title']) ? $chapter['title'] : 'Chapitre ' . ($index + 1);
            $audio_id = isset($chapter['audio_id']) ? intval($chapter['audio_id']) : 0;
            $audio_url = $audio_id ? wp_get_attachment_url($audio_id) : '';

            if ($audio_url) : ?>
              <li class="glass-chapter-item dourousi-chapter" data-audio="<?php echo esc_url($audio_url); ?>" data-id="<?php echo $index; ?>">
                <div class="glass-chapter-main">
                  <div class="glass-chapter-number">
                    <span><?php echo $index + 1; ?></span>
                  </div>
                  <div class="glass-chapter-info">
                    <span class="chapter-title"><?php echo esc_html($title); ?></span>
                    <button class="glass-play-btn">
                      <i class="fa-solid fa-play"></i>
                      <span><?php esc_html_e('Écouter', 'dourousi'); ?></span>
                    </button>
                  </div>
                </div>
                <label class="glass-checkbox chapter-complete-label">
                  <input type="checkbox" class="chapter-done" data-id="<?php echo $index; ?>">
                  <span class="glass-checkmark"></span>
                </label>
              </li>
            <?php endif;
          endforeach; ?>
        </ul>
      </div>

    </section>

    <?php endif; ?>

    <!-- Description Section -->
    <?php if (get_the_content()) : ?>
      <section class="glass-description-section">
        <div class="glass-card">
          <div class="glass-card-header">
            <h2>
              <i class="fa-solid fa-align-left"></i>
              <?php esc_html_e('Description détaillée', 'dourousi'); ?>
            </h2>
          </div>
          <div class="glass-content">
            <?php the_content(); ?>
          </div>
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
        <section class="glass-categories-section">
          <div class="glass-section-header">
            <h2><?php esc_html_e('Explorer d\'autres thèmes', 'dourousi'); ?></h2>
          </div>

          <div class="glass-categories-grid">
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
              <div class="glass-card glass-category-card">
                <div class="glass-category-icon">
                  <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3><?php echo esc_html($term->name); ?></h3>
                <p class="glass-category-count">
                  <?php echo intval($cours_count); ?> <?php esc_html_e('cours disponibles', 'dourousi'); ?>
                </p>
                <a href="<?php echo esc_url(get_term_link($term)); ?>" class="glass-btn glass-btn-outline">
                  <span><?php esc_html_e('Découvrir', 'dourousi'); ?></span>
                  <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif;
    endif;
    ?>

    <!-- Navigation -->
    <nav class="glass-navigation">
      <?php
      $prev_post = get_previous_post(false);
      if ($prev_post) :
        $prev_thumb = get_the_post_thumbnail_url($prev_post->ID, 'medium');
      ?>
        <a class="glass-nav-card glass-nav-prev" href="<?php echo get_permalink($prev_post->ID); ?>">
          <?php if ($prev_thumb) : ?>
            <div class="glass-nav-thumb" style="background-image: url('<?php echo esc_url($prev_thumb); ?>')"></div>
          <?php endif; ?>
          <div class="glass-nav-content">
            <span class="glass-nav-label">
              <i class="fa-solid fa-arrow-left"></i>
              <?php esc_html_e('Précédent', 'dourousi'); ?>
            </span>
            <span class="glass-nav-title"><?php echo esc_html(get_the_title($prev_post->ID)); ?></span>
          </div>
        </a>
      <?php endif; ?>

      <?php
      $next_post = get_next_post(false);
      if ($next_post) :
        $next_thumb = get_the_post_thumbnail_url($next_post->ID, 'medium');
      ?>
        <a class="glass-nav-card glass-nav-next" href="<?php echo get_permalink($next_post->ID); ?>">
          <div class="glass-nav-content">
            <span class="glass-nav-label">
              <?php esc_html_e('Suivant', 'dourousi'); ?>
              <i class="fa-solid fa-arrow-right"></i>
            </span>
            <span class="glass-nav-title"><?php echo esc_html(get_the_title($next_post->ID)); ?></span>
          </div>
          <?php if ($next_thumb) : ?>
            <div class="glass-nav-thumb" style="background-image: url('<?php echo esc_url($next_thumb); ?>')"></div>
          <?php endif; ?>
        </a>
      <?php endif; ?>
    </nav>

  </div>

</article>

<?php
  endwhile;
endif;

get_footer();
