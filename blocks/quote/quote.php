<?php
$quote = get_field('testimonial_quote') ?: 'This is a great product!';
$name = get_field('testimonial_name') ?: 'John Doe';
$role = get_field('testimonial_role') ?: 'IT Manager';
$photo = get_field('testimonial_photo');
$logo = get_field('testimonial_company_logo');
$bg_id = get_field('testimonial_bg');



?>

<section class="testimonial" aria-labelledby="testimonial-heading" >
  <div class="container">
    <div class="testimonial__inner">
      <div class="testimonial__content">
        <?php if($logo): ?>
          <div class="testimonial__company">
            <img src = "<?php echo $logo ?>" >
          </div>
        <?php endif; ?>
        <blockquote class="testimonial__quote">"<?php echo esc_html($quote); ?>"</blockquote>
        <div class="testimonial__author">
         <img src = "<?php echo $photo ?>" >
          <div>
            <strong class="testimonial__name"><?php echo esc_html($name); ?></strong>
            <span class="testimonial__role"><?php echo esc_html($role); ?></span>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</section>
