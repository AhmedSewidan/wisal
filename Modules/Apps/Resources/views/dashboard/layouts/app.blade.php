<!DOCTYPE html>

<html lang="{{ locale() }}" dir="{{ is_rtl() }}"
    lang="{{ locale() }}"
    class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
    dir="{{ is_rtl() }}"
    data-theme="theme-default"
    data-assets-path="/admin/assets/"
    data-template="vertical-menu-template">

    <x-layout-head/>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
        
            <x-layout-menu/>
            

            <!-- Layout container -->
            <div class="layout-page">

                <x-layout-header/>
                <!-- Content wrapper -->
                <div class="content-wrapper">
                

                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        
                        @if(!empty($breadcrumb) && count($breadcrumb))
                            <x-layout-breadcrumb :breadcrumb="$breadcrumb"/>
                        @endif

                        @yield('content')
                        
                    </div>
                    <!--/ Content -->

                    <x-layout-footer/>

                </div>
                <!--/ Content wrapper -->
            </div>
        <!--/ Layout container -->
        </div>
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>

    <x-layout-scripts/>
</body>
</html>