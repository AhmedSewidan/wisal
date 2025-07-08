<!-- saved from url=(0020)https://vip-ksa.com/ -->
<html dir="rtl" lang="ar" prefix="og: https://ogp.me/ns#">
  <head>
    @include('apps::frontend.layout.partials.head')
</head>
  <body
    itemtype="https://schema.org/WebPage"
    itemscope="itemscope"
    class="rtl home page-template-default page page-id-33 wp-custom-logo ast-desktop ast-page-builder-template ast-no-sidebar astra-4.6.9 ast-single-post ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-513 elementor-page elementor-page-33 e--ua-blink e--ua-chrome e--ua-webkit"
    data-elementor-device-mode="desktop"
    style=""
  >
  
  <div class="hfeed site" id="page">
    @include('apps::frontend.layout.partials.header')
    
    <!-- #masthead -->
    <div id="content" class="site-content">
      <div class="ast-container">
        <div id="primary" class="content-area primary">
          <main id="main" class="site-main">
            <article
              class="post-33 page type-page status-publish ast-article-single"
              id="post-33"
              itemtype="https://schema.org/CreativeWork"
              itemscope="itemscope"
            >
              <header
                class="entry-header ast-no-title ast-header-without-markup"
              ></header>
              <!-- .entry-header -->

              <div class="entry-content clear" itemprop="text">
                <div
                  data-elementor-type="wp-page"
                  data-elementor-id="33"
                  class="elementor elementor-33"
                >
                  <section
                    class="elementor-section elementor-top-section elementor-element elementor-element-2374fbd elementor-hidden-tablet elementor-hidden-mobile elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                    data-id="2374fbd"
                    data-element_type="section"
                  >
                    <div
                      class="elementor-container elementor-column-gap-default"
                    >
                      <div
                        class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-69f8141"
                        data-id="69f8141"
                        data-element_type="column"
                      >
                        <div class="elementor-widget-wrap"></div>
                      </div>
                    </div>
                  </section>
                  
                  @yield("content")
                </div>
              </div>
              <!-- .entry-content .clear -->
            </article>
            <!-- #post-## -->
          </main>
          <!-- #main -->
        </div>
        <!-- #primary -->
      </div>
      <!-- ast-container -->
    </div>
    <!-- #content -->
    
    @include('apps::frontend.layout.partials.footer')
    <!-- #colophon -->
  </div>
  <!-- /Main Wrapper -->
  @include('apps::frontend.layout.partials.footer-scripts')
</body>

</html>
