<?php
// render.php
$heading   = get_field('section_heading') ?: 'Why choose Software Asset Management?';
$subhead   = get_field('section_subheading');
$features  = get_field('features');

?>

<section class="as-features" aria-labelledby="as-features-heading" >
  <div class="container">
    <header class="as-features__header">
      <h2 id="as-features-heading"><?php echo esc_html($heading); ?></h2>
      <?php if($subhead): ?>
        <p class="as-features__sub"><?php echo esc_html($subhead); ?></p>
      <?php endif; ?>
    </header>

    <?php if($features && is_array($features)): ?>
      <div class="as-features__grid">
        <?php foreach($features as $f): 
          $icon_id = $f['feature_icon'];
          $title   = $f['feature_title'];
          $desc    = $f['feature_description'];
          $link    = $f['feature_cta'];
          $highlight = !empty($f['feature_highlight']);
        //   $img = $icon_id ? wp_get_attachment_image($icon_id, 'thumbnail', false, ['loading' => 'lazy', 'alt' => $title ? esc_attr($title) : '']) : '';
        ?>
          <article class="as-feature-card <?php echo $highlight ? 'is-highlight' : ''; ?>" role="article">
            <div class="as-feature-card__icon"><img src = "<?php echo $icon_id ?>"></div>
            <h3 class="as-feature-card__title"><?php echo esc_html($title); ?></h3>
            <p class="as-feature-card__desc"><?php echo esc_html($desc); ?></p>
            <?php if($link): 
              $url = $link['url']; $label = $link['title'] ?: 'Learn more'; $target = $link['target'] ? $link['target'] : '_self';
            ?>
              <a class="as-feature-card__link banner-btn btn-btn" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"><?php echo esc_html($label); ?></a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
