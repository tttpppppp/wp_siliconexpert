    <section class="bg-darkBlue relative overflow-hidden">
      <div class="py-16 lg:py-20">
        <div class="flex items-center justify-between px-10">
          <p class="text-xs text-white/60">Subhead scroll animated module</p>
          <div class="flex items-center gap-2 text-xs text-white/50">
            <span class="h-[2px] w-10 bg-white/15"></span>
            <span>2 / 3</span>
          </div>
        </div>

        <div class="mt-10 grid items-center gap-10 lg:grid-cols-2">
          <div class="px-10">
            <div
              class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/15 bg-white/5"
            >
              <div>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Vector.png" />
              </div>
            </div>

            <h2 class="mt-6 text-2xl font-semibold tracking-tight">
              <?= esc_html(get_field('feature_title') ?: 'Feature call-out headline 2'); ?>
            </h2>

            <p class="mt-3 max-w-md text-sm leading-6 text-white/65">
              <?= esc_html(get_field('feature_desc') ?: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'); ?>
            </p>


            <div class="mt-6">
              <button
                class="border border-secondary w-[145px] h-[48px] rounded text-white hover:bg-secondary/10 transition font-medium mt-10"
              >
                Primary CTA
              </button>
            </div>
          </div>

          <div class="relative">
          <?php
            $image = get_field('device_image');
            $default = get_stylesheet_directory_uri() . '/images/Device 1.png';
            ?>

            <div>
              <img
                src="<?= esc_url($image['url'] ?? $default); ?>"
                alt="<?= esc_attr($image['alt'] ?? 'Device'); ?>"
              />
            </div>

          </div>
        </div>

        <!-- Logo row -->
        <div class="mt-14 border-t border-white/10 pt-10">
          <p class="text-xs text-white px-10">
            Trusted by companies around the world
          </p>
          <div
            class="mt-6 flex flex-wrap items-center gap-x-10 gap-y-4 text-white/35"
          >
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/images/./group-slider/Mailchimp (1).png"
              alt="Mailchimp"
              width="260"
              height="62px"
            />
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/images/group-slider/Slack (1).png"
              alt="Slack"
              width="260"
              height="62px"
            />
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/images/group-slider/Medium.png"
              alt="Slack"
              width="260"
              height="62px"
            />
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/images/group-slider/Microsoft.png"
              alt="Slack"
              width="260"
              height="62px"
            />
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/images/./group-slider/Mailchimp (1).png"
              alt="Mailchimp"
              width="260"
              height="62px"
            />
          </div>
        </div>
      </div>
    </section>