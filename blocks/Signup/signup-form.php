<?php

    $title = get_field('title');
    $description = get_field('description');
    $shortcode = get_field('form_shortcode');

?>


<section class="signup" aria-labelledby="signup-heading">
  <div class="container">
    <header class="signup__header">
      <h2 id="signup-heading"><?php echo $title; ?></h2>
      <p><?php echo $title; ?></p>
    </header>
    <div class="signup__form">
        <?php echo do_shortcode( $shortcode ); ?>
    </div>
  </div>
</section>
