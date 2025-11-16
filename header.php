<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>

    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "カナダ留学の費用はどのくらいですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "語学学校は月15万円前後、カレッジは年間150〜250万円程度が目安です。ただこの費用は為替レートや留学期間、学校、都市によって変わってきます。ワーホリの場合は生活費を働きながら補うことができます。留学相談を進めながらお見積りももちろんご案内していきますのでご安心ください！"
      }
    },
    {
      "@type": "Question",
      "name": "カルガリーやケロウナ以外の都市でもサポート可能ですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "はい、GO AND SEEはカナダ全土の学校情報を提供しており、全国対応でサポートしています。カルガリーやケロウナ以外でも、トロントやバンクーバー、またその他カナダの田舎町でも、学校と一緒にサポートしていきます！"
      }
    },
    {
      "@type": "Question",
      "name": "無料相談ではどんなことができますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "学校選び、費用の見積もり、ビザ準備、生活に関する不安解消など、留学に必要な情報を現地から直接ご案内します。「こういう質問はできません」というものはありません！"
      }
    },
    {
      "@type": "Question",
      "name": "ワーホリと留学の違いは何ですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "留学は学校に通って学ぶことが中心ですが、ワーホリは働きながら学べる制度で、より実践的な経験が可能です。ワーホリの場合でも英語力をしっかり身につけておくことでワーホリの生活の充実度が変わってくるので、最初に高い英語力を身につけることを目指すのはおすすめの計画の仕方です！"
      }
    }
  ]
}
</head>
<body <?php body_class(); ?> data-post-id="<?php echo is_singular() ? get_the_ID() : ''; ?>">
<div id="preloader">
    <div class="loader-logo">
        
    </div>
</div>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <!-- Material Design Sidebar Navigation -->
    <aside id="sidebar-nav" class="material-sidebar">
        <div class="sidebar-header">
            <?php if (has_custom_logo()) : ?>
                <div class="site-logo">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <h1 class="site-title visually-hidden">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                </h1>
            <?php endif; ?>
        </div>
        
        <nav class="sidebar-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => false,
            ));
            ?>
        </nav>
        
        <?php if (is_active_sidebar('sidebar-main')) : ?>
            <div class="sidebar-widgets">
                <?php dynamic_sidebar('sidebar-main'); ?>
            </div>
        <?php endif; ?>
    </aside>

    <!-- Mobile Header -->
    <div class="mobile-menu-toggle-wrapper">
        <button class="mobile-menu-toggle" aria-label="Toggle Menu">
            <span class="hamburger-icon"></span>
        </button>
    </div>

    <div class="mobile-logo-wrapper">
        <div class="mobile-logo">
            <?php if (has_custom_logo()) : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay"></div>

    <!-- Desktop Search Toggle -->
    <div class="search-toggle-wrapper">
        <button class="search-toggle" aria-label="Toggle Search">
            <span class="material-icons">search</span>
        </button>
    </div>

    <!-- Desktop TOC Toggle -->
    <div class="toc-toggle-wrapper">
        <button class="toc-toggle" aria-label="Toggle Table of Contents">
            <span class="material-icons">list</span>
        </button>
    </div>

    <!-- Search Overlay -->
    <div class="search-overlay">
        <button class="search-overlay-close" aria-label="Close Search">
            <span class="material-icons">close</span>
        </button>
        <div class="search-overlay-content">
            <?php get_search_form(); ?>
        </div>
    </div>

    <!-- TOC Overlay -->
    <div class="toc-overlay">
        <button class="toc-overlay-close" aria-label="Close Table of Contents">
            <span class="material-icons">close</span>
        </button>
        <div class="toc-overlay-content">
            <h2>Table of Contents</h2>
            <!-- TOC content will be loaded here -->
        </div>
    </div>
    
    <!-- TOC Background Overlay -->
    <div class="toc-background-overlay"></div>

    <!-- Main Content Wrapper -->
    <div id="content-wrapper" class="site-content">
        <main id="main" class="site-main">
