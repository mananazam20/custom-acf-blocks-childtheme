<?php

 $main_image = get_field('banner_image');
 $bg_image_url =  $main_image ?  $main_image : 'https://placehold.co/1400x600/png';
 $title = get_field('title');
 $sub_title = get_field('sub_title');
 $para = get_field('description');
 $banner_btn = get_field('banner_button');
 

?>



<section class="main-banner">

    
    <div class="container">
        <div class="content-wrapper">
            <div class="banner-left">
                <h1 class="banner-title"><?php echo esc_html($title); ?></h1>
                <h4 class="banner-sub-title"> <?php echo esc_html($sub_title); ?></h4>
                <span class="divider"></span>
                <div class="banner-desc">
                <p class="banner-text"><?php echo wp_kses_post($para , false); ?></p>
            
                <?php if($banner_btn) :
                    $btn_url = $banner_btn['url'];     
                    $btn_title = $banner_btn['title']; 
                ?>
            
                <div class="banner-btn btn-btn"><a href="<?php echo esc_url($btn_url); ?>"><?php echo esc_html($btn_title); ?></a></div>
                <?php endif; ?>
                </div>
            </div>
            <div class="banner-right">
                <img src="<?php echo $bg_image_url ?>" alt="main banner image">
            </div>
        </div>
    </div>
</section>

