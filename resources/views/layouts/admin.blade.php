<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="description" content="Ecommerce Application">
    <meta name="robots" content="all,follow">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">

    <title>Dashboard</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="{{ asset('backend/css/rtl/sb-admin-2-rtl.min.css') }}" rel="stylesheet">
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('backend/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/css/custom.css') }}?v={{ filemtime(public_path('backend/css/custom.css')) }}">
    @yield('style')
</head>

<body id="page-top">
    <div id="app">

        <div id="wrapper">
            @include('partial.backend.sidebar')
            <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
            <script>
                (function () {
                    if (window.innerWidth < 768) {
                        var sb = document.getElementById('accordionSidebar');
                        if (sb) sb.classList.add('toggled');
                        document.body.classList.add('sidebar-toggled');
                    }
                })();
            </script>
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content">

                    <!-- Topbar -->
                    @include('partial.backend.navbar')
                    <div class="container-fluid">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @yield('content')
                    </div>
                </div>

                @include('partial.backend.footer')
            </div>
        </div>


        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Logout Modal-->
        @include('partial.backend.modal')

    </div>


    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('backend/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('backend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('backend/js/sb-admin-2.min.js') }}?v={{ filemtime(public_path('backend/js/sb-admin-2.min.js')) }}"></script>

    <script>
        (function ($) {
            var MOBILE_BP = 768;
            var $sidebar = $('.sidebar');
            var $backdrop = $('#sidebarBackdrop');

            function syncBackdrop() {
                if ($(window).width() < MOBILE_BP && !$sidebar.hasClass('toggled')) {
                    $backdrop.addClass('active');
                    $('body').addClass('sidebar-mobile-open');
                } else {
                    $backdrop.removeClass('active');
                    $('body').removeClass('sidebar-mobile-open');
                }
            }

            function closeMobileSidebar() {
                if ($(window).width() < MOBILE_BP && !$sidebar.hasClass('toggled')) {
                    $('body').addClass('sidebar-toggled');
                    $sidebar.addClass('toggled');
                    $('.sidebar .collapse').collapse('hide');
                    syncBackdrop();
                }
            }

            $('#sidebarToggle, #sidebarToggleTop').on('click', function () {
                setTimeout(syncBackdrop, 0);
            });

            $backdrop.on('click', closeMobileSidebar);
            $('#sidebarCloseMobile').on('click', closeMobileSidebar);

            var wasMobile = $(window).width() < MOBILE_BP;
            $(window).on('resize', function () {
                var isMobile = $(window).width() < MOBILE_BP;
                if (isMobile && !wasMobile) {
                    $('body').addClass('sidebar-toggled');
                    $sidebar.addClass('toggled');
                    $('.sidebar .collapse').collapse('hide');
                } else if (!isMobile && wasMobile) {
                    $('body').removeClass('sidebar-toggled');
                    $sidebar.removeClass('toggled');
                }
                wasMobile = isMobile;
                syncBackdrop();
            });

            syncBackdrop();
        })(jQuery);
    </script>

    @yield('script')

</body>

</html>
