<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
      integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    
    <!-- Tailwind CSS (bắt buộc) -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/output/output.css">
    
    <!-- Style.css của theme (nếu cần) -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css">

    <?php wp_head(); ?>  <!-- Giữ lại để plugin, script khác load -->
</head>
<body <?php body_class(); ?>>

<main class="min-h-screen">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_content(); // Nội dung từ Gutenberg
        endwhile;
    else :
        echo '<p class="text-center py-10">Chưa có nội dung nào.</p>';
    endif;
    ?>
</main>

<?php wp_footer(); ?>
</body>
</html>