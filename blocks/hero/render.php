 <?php
$logo = get_field('logo');
$default_logo = get_stylesheet_directory_uri() . '/images/header/se-logo-2025-white-yellow 1.png';
?>
   <section class="hero  relative">

      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/images/bannner/906d95b3-643f-4eec-bc6d-a0bcd7f68b14.jpg"
        alt="Background"
        class="absolute inset-0 w-full h-full object-cover z-0"
      />
      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/images/bannner/Vertical Line Pattern.png"
        alt="Vertical lines"
        class="absolute inset-0 w-full h-full object-cover z-10"
      />
      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/images/bannner/Diagonal Line Pattern.png"
        alt="Diagonal lines"
        class="absolute inset-0 w-full h-full object-cover z-20"
      />
      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/images/bannner/Data + Intelligence Lines.png"
        alt="Data lines"
        class="absolute inset-0 w-full h-full object-cover z-30"
      />

      <!-- Dark overlay -->
      <div class="absolute inset-0 bg-black/20 z-40"></div>

      <div class="mx-auto max-w-[1440px] px-6 z-50 relative">
        <!-- Top nav -->
        <header class="flex items-center justify-between py-5">
          <div class="flex items-center gap-3">
        <img 
        src="<?= esc_url($logo ?: $default_logo); ?>"
        alt="SiliconExpert Logo"
        class="h-10"
      />
       </div>
        <nav class="hidden items-center gap-6 text-xs text-white/80 lg:flex">
          <?php if (have_rows('menu')): ?>
            <?php while (have_rows('menu')): the_row(); ?>
              <a
                href="<?= esc_url(get_sub_field('url')); ?>"
                class="hover:text-white flex items-center gap-1"
              >
                <?= esc_html(get_sub_field('label')); ?>
                <?php if (get_sub_field('has_dropdown')): ?>
                  <i class="fa-solid fa-chevron-down text-[10px]"></i>
                <?php endif; ?>
              </a>
            <?php endwhile; ?>

          <?php else: ?>
            <a href="#" class="hover:text-white">
              Solutions &amp; Products <i class="fa-solid fa-chevron-down"></i>
            </a>
            <a href="#" class="hover:text-white">
              Partner Integration <i class="fa-solid fa-chevron-down"></i>
            </a>
            <a href="#" class="hover:text-white">
              Resources <i class="fa-solid fa-chevron-down"></i>
            </a>
            <a href="#" class="hover:text-white">
              Company <i class="fa-solid fa-chevron-down"></i>
            </a>
          <?php endif; ?>
        </nav>


          <div class="flex items-center gap-3">
            <div class="search text-white cursor-pointer cursor-pointer">
              <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <button
              class="hidden items-center gap-2 rounded-md px-3 py-2 text-xs text-white/80 hover:bg-white/5 lg:flex"
            >
              <span>EN</span>
              <i class="fa-solid fa-chevron-down"></i>
            </button>
            <button
              class="border border-secondary rounded text-white hover:bg-white hover:text-primary transition w-[83px] h-[48px]"
            >
              Login
            </button>
           <button
              class="bg-secondary text-primary h-[48px] w-[158px] rounded flex items-center justify-center gap-2 hover:bg-yellow-400 transition font-medium"
            >
              <span>Get Started</span>
            <div class="w-[40px] h-[40px] bg-darkBlue border border-darkBlue rounded-[4px] flex items-center justify-center text-white">
               <i class="fa-solid fa-arrow-down rotate-[235deg]"></i>
            </div>

            </button>

            </button>
          </div>
        </header>

        <!-- Hero content -->
        <div class="pb-16 pt-10 lg:pb-24 lg:pt-16">
         <p class="text-xs font-semibold tracking-widest text-white/60">
          <?= esc_html(get_field('trusted_text') ?: 'TRUSTED INTELLIGENCE'); ?>
        </p>

          <div class="mt-4 max-w-3xl">
           <h1 class="text-white text-6xl leading-[1.1] tracking-tight max-w-[654px] mb-6">
                <?= esc_html(get_field('hero_title') ?: 'Unleashing innovation and resiliency'); ?>
              </h1>

              <p class="mt-5 max-w-xl text-sm leading-6 text-white/70">
                <?= esc_html(get_field('hero_desc') ?: 'Lorem ipsum dolor sit amet consectetur. Interdum nam facilisi blandit tristique sed etiam sem a nan.'); ?>
              </p>


            <div class="mt-28 flex flex-wrap items-center gap-3">
              <button
                class="border border-secondary w-[177px] h-[56px] rounded text-primary bg-secondary transition font-medium"
              >
                Primary CTA
              </button>
              <button
                class="rounded-md border border-secondary w-[177px] h-[56px] text-xs font-semibold text-white/90 hover:bg-white/5"
              >
                Secondary CTA
              </button>
            </div>

            <!-- Ranked stats -->
            <div class="mt-28 flex items-center justify-center gap-12">
              <div class="backdrop-blur-sm rounded-lg w-[298px]">
                <h4 class="text-white text-2xl font-bold">Ranked</h4>
                <span class="text-white text-2xl font-bold">#1</span>
                <p class="text-white text-sm leading-relaxed">
                  Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit
                  amet consectetur.
                </p>
              </div>
              <div class="backdrop-blur-sm rounded-lg w-[298px]">
                <h4 class="text-white text-2xl font-bold">Ranked</h4>
                <span class="text-white text-2xl font-bold">#1</span>
                <p class="text-white text-sm leading-relaxed">
                  Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit
                  amet consectetur.
                </p>
              </div>
              <div class="backdrop-blur-sm rounded-lg w-[298px]">
                <h4 class="text-white text-2xl font-bold">Ranked</h4>
                <span class="text-white text-2xl font-bold">#1</span>
                <p class="text-white text-sm leading-relaxed">
                  Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit
                  amet consectetur.
                </p>
              </div>
              <div class="backdrop-blur-sm rounded-lg w-[298px]">
                <h4 class="text-white text-2xl font-bold">Ranked</h4>
                <span class="text-white text-2xl font-bold">#1</span>
                <p class="text-white text-sm leading-relaxed">
                  Lorem ipsum dolor sit amet consectetur. Lorem ipsum dolor sit
                  amet consectetur.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- subtle bottom fade -->
      <div
        class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-b from-transparent to-slate-950"
      ></div>
    </section>