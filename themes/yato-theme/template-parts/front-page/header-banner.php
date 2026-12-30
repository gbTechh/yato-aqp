<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
    .home-header-slider .title-header,
    .home-header-slider .paragraph,
    .home-header-slider .yato-hero-btn-08a {
        font-family: 'Outfit', sans-serif !important;
    }
    .home-header-slider .title-header {
        font-size: clamp(49px, calc(0.0451388889 * (100vw - 744px) + 49px), 59px) !important;
    }
    .home-header-slider .title-header .yato-title-light,
    .home-header-slider .title-header .yato-title-strong {
        display: block; font-family: Outfit,sans-serif !important;
        overflow: visible;
        font-size: inherit !important; line-height: inherit !important;
        color: #fff !important;
    }
    .home-header-slider .title-header .yato-title-light { font-weight:300 !important; }
    .home-header-slider .title-header .yato-title-strong { font-weight:800 !important; }
    .home-header-slider .swiper-slide-active .title-header > span {
        animation: yatoHeroReveal 1.5s cubic-bezier(.22,1,.36,1) both;
    }
    .home-header-slider .swiper-slide-active .title-header > span:nth-child(2) { animation-delay:.22s; }
    .home-header-slider .swiper-slide-active .title-header > span:nth-child(3) { animation-delay:.44s; }
    @keyframes yatoHeroReveal {
        from { opacity:0; transform:translateY(24px); }
        to { opacity:1; transform:translateY(0); }
    }
    .home-header-slider .yato-hero-outline {
        position: relative;
        border: 0 !important;
        border-radius: 0 !important;
        padding: 10px 0 !important;
    }
    .yato-hero-outline::after {
        content: ''; position: absolute; bottom: 0; left: 0; right: 0;
        height: 2px; background: white; transform-origin: left;
        transition: transform .35s ease; transform: scaleX(.65);
    }
    .home-header-slider .yato-hero-outline svg { display:inline-block !important; width:32px; height:24px; flex:none; color:#fff; filter:none !important; transition:transform .35s ease; }
    .yato-hero-outline:hover::after, .yato-hero-outline:focus-visible::after { transform: scaleX(1); }
    .yato-hero-outline:hover svg, .yato-hero-outline:focus-visible svg { transform: translateX(7px); }
    .yato-hero-progress {
        position: absolute; z-index: 100; right: 8%; bottom: 100px;
        display: flex; align-items: center; gap: 5px; color: white !important; font-size:18px;
        font-family: Outfit,sans-serif; pointer-events: none;
        text-shadow: none !important; background: transparent !important; box-shadow: none !important;
    }
    .home-header-slider .yato-hero-progress span { color: #ffffff !important; font-family: Outfit,sans-serif !important; text-shadow:none !important; box-shadow:none !important; }
    .home-header-slider .yato-hero-progress > span { font-size:18px !important; }
    .home-header-slider .yato-hero-progress > .yato-hero-current { font-size:36px !important; font-weight:600; }
    .home-header-slider .yato-slide-caption {
        position:absolute; z-index:35; right:calc(8% - 6px); top:50%; bottom:auto; transform:translateY(-50%);
        writing-mode:vertical-rl; color:#fff !important;
        font-family:Outfit,sans-serif !important; font-size:13px !important;
        font-weight:400; letter-spacing:2px; text-transform:uppercase;
        text-shadow:none !important; max-height:calc(100% - 250px);
    }
    @media(max-width:767px) {
        .home-header-slider .yato-slide-caption { right:calc(6% - 4px); font-size:10px !important; letter-spacing:1px; max-height:calc(100% - 180px); }
        .yato-hero-progress { bottom: 55px; right: 6%; gap:8px; }
        .home-header-slider .yato-hero-progress > .yato-hero-current { font-size:28px !important; }
    }
    @media(prefers-reduced-motion:reduce) {
        .home-header-slider .title-header, .home-header-slider .title-header > span { animation:none !important; }
        .yato-hero-outline svg, .yato-hero-outline::after { transition:none; }
    }
</style>
<header class="relative h-vh min-h-[600px] ">

  <?php
  if (have_posts()) :
    while (have_posts()) :
      the_post();
      $header_data = get_field('header');
      $yato_slides = array();
      foreach (($header_data['slides'] ?? array()) as $row) {
          if (!empty($row['image']['url'])) {
              $yato_slides[] = array_merge($row['image'], array('yato_caption' => $row['caption'] ?? ''));
          }
      }
      if (!$yato_slides) {
          $yato_slides = $header_data['gallery'] ?? array();
      }
  ?>

      <div class="w-full h-[90svh] swiper home-header-slider ">
        <div class="w-full h-[90svh] swiper-wrapper">
          <?php
          foreach ($yato_slides as $value) { ?>
            <div class="swiper-slide h-full relative">
              <div class="absolute container mx-auto top-0 left-0 z-30 h-full w-full">
                <div class="w-full max-w-[800px] flex flex-col h-full relative justify-end pb-28 hd:pb-32 gap-5 hd:gap-10">
                  <h1 class="text-white title-header" style="max-width: 10.5em; line-height: 1.12; font-weight: 700;"><?php
                    $yato_title_parts = preg_split('/\s+/u', trim(wp_strip_all_tags($header_data['title'])), 3);
                    if (count($yato_title_parts) === 3) {
                        echo '<span class="yato-title-light">' . esc_html($yato_title_parts[0] . ' ' . $yato_title_parts[1]) . '</span>';
                        foreach (preg_split('/\s+/u', $yato_title_parts[2], 2) as $yato_line) {
                            echo '<span class="yato-title-strong">' . esc_html($yato_line) . '</span>';
                        }
                    } else {
                        echo esc_html($header_data['title']);
                    }
                  ?></h1>
                  <a class="yato-hero-outline" style="display:inline-flex; align-items:center; gap:18px; width:fit-content; padding:12px 24px; border:2px solid white; border-radius:999px; background:transparent; color:white; font-family:Outfit,sans-serif; font-size:clamp(18px,calc(0.0069444444 * (100vw - 744px) + 18px),19px); font-weight:500; text-decoration:none;" href="<?= esc_url(home_url('/catalogo/')) ?>">Ver nuestro catálogo <svg aria-hidden="true" viewBox="0 0 32 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h26M20 4l8 8-8 8"/></svg></a>
                </div>
              </div>
              <div class="top-0 left-0 w-full h-full absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
              <img src="<?= esc_url($value['url']) ?>" class=" w-full h-full block object-cover " />
              <?php if (!empty($value['yato_caption'])) : ?>
                <span class="yato-slide-caption"><?= esc_html($value['yato_caption']) ?></span>
              <?php endif; ?>

            </div>
          <?php }
          ?>
        </div>
        <div class="yato-hero-progress" aria-hidden="true">
          <span class="yato-hero-current">01</span>
          <span>/ <?= esc_html(str_pad((string) count($yato_slides), 2, '0', STR_PAD_LEFT)) ?></span>
        </div>
      </div>
  <?php
    endwhile;
  endif;
  ?>
</header>
<script>
window.addEventListener('load', function () {
    const el = document.querySelector('.home-header-slider');
    if (!el || !el.swiper) return;
    const swiper = el.swiper;
    const current = el.querySelector('.yato-hero-current');
    if (!current) return;
    function update() {
        current.textContent = String(swiper.realIndex + 1).padStart(2, '0');
    }
    swiper.on('slideChangeTransitionEnd', update);
    update();
});
</script>