<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="keywords"
        content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, Matrix lite admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, Matrix admin lite design, Matrix admin lite dashboard bootstrap 5 dashboard template" />
    <meta name="description"
        content="Matrix Admin Lite Free Version is powerful and clean admin dashboard template, inpired from Bootstrap Framework" />
    <meta name="robots" content="noindex,nofollow" />
    <title>Admin Page for Online Book Shop</title>

    <!-- Custom CSS -->
    <link href="{{ asset('Admin/assets/libs/flot/css/float-chart.css') }}" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="{{ asset('Admin/dist/css/style.min.css') }}" rel="stylesheet" />
    {{-- Cdn js font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- bootstrap cdn link --}}
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css"
        integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
</head>

<body>

    <!-- Preloader - style you can find in spinners.css -->

    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <!-- Main wrapper - style you can find in pages.scss -->

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">

        <!-- Topbar header - style you can find in pages.scss -->

        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">

                    <!-- Logo -->

                    <a class="navbar-brand" href="#">
                        <!-- Logo icon -->
                        <b class="logo-icon ps-2">
                            <img src="{{ asset('Admin/master/book_store_logo.png') }}" alt="homepage"
                                class="mt-1 light-logo" width="75" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span class="logo-text ms-2">
                            <!-- dark Logo text -->
                            <h5>Book Store Here</h5>
                        </span>
                    </a>
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                </div>
                <!-- End Logo -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">

                    <!-- toggle and nav items -->

                    <ul class="navbar-nav float-start me-auto">
                        <li class="nav-item d-none d-lg-block">
                            <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)"
                                data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a>
                        </li>

                    </ul>

                    <!-- Right side toggle and nav items -->

                    <ul class="navbar-nav float-end">

                        <!-- User profile and search -->

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic "
                                href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="{{ asset(Auth::user()->profile == null ? 'Admin/assets/images/users/1.jpg' : 'profile/' . Auth::user()->profile) }}"
                                    alt="user" class="rounded-circle" width="31" />
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end user-dd animated"
                                aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('profile#view') }}"><i
                                        class="fa-solid fa-user-tie"></i> My Profile</a>
                                @if (Auth::user()->role == "superadmin")
                                <a class="dropdown-item" href="{{ route('create#admin#view') }}"><i
                                    class="fa-solid fa-user-tie"></i> Create New Admin</a>

                                @endif
                                <a class="dropdown-item" href="{{ route('change#password#view') }}"><i
                                        class="fa-solid fa-lock"></i> Change Password</a>

                                <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button class="mt-4 btn-sm ms-4 bg-dark"><i class="text-white fa fa-power-off"></i></button> Logout
                                </form>
                                <div class="dropdown-divider"></div>
                            </ul>
                        </li>

                        <!-- User profile and search -->

                    </ul>
                </div>
            </nav>
        </header>

        <!-- End Topbar header -->


        <!-- Left Sidebar - style you can find in sidebar.scss  -->

        <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="pt-4">
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark"
                                href="{{ route('admin#home') }}" aria-expanded="false"><i
                                    class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span></a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark"
                                href="{{ route('category#list') }}" aria-expanded="false"><i
                                    class="fa-solid fa-list"></i><span class="hide-menu">Create Category</span></a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark"
                                href="{{ route('create#product#view') }}" aria-expanded="false"><i
                                    class="fa-solid fa-book"></i><span class="hide-menu"> Create Book</span></a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('product#list') }}"
                                aria-expanded="false"><i class="fa-solid fa-book"></i><span
                                    class="hide-menu">Stocks</span></a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('orderList#page') }}"
                                aria-expanded="false"><i class="fa-solid fa-bag-shopping"></i><span
                                    class="hide-menu">Orders</span></a>
                        </li>

                        @if (Auth::user()->role == "superadmin")
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{route('payment')}}"
                                aria-expanded="false"><i class="fa-solid fa-money-check-dollar"></i><span
                                    class="hide-menu">Payments</span></a>
                        </li>

                        @endif
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{route('saleInformation')}}"
                                aria-expanded="false"><i class="fa-solid fa-comments"></i><span
                                    class="hide-menu">Sale Information</span></a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{route('contactList')}}"
                                aria-expanded="false"><i class="fa-solid fa-address-book"></i><span
                                    class="hide-menu">Contact List</span></a>
                        </li>
                        <li class="sidebar-item">
                            <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="mt-4 btn-sm ms-4"><i class="fa fa-power-off"></i></button>
                            </form>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>

        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- Page wrapper  -->

        <div class="page-wrapper">
            @yield('content')
            @include('sweetalert::alert')
        </div>

        <!-- End Page wrapper  -->

    </div>
    <!-- All Jquery -->

    <script src="{{ asset('Admin/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('Admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('Admin/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('Admin/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('Admin/dist/js/custom.min.js') }}"></script>
    <!--This page JavaScript -->
    <!-- <script src="../dist/js/pages/dashboards/dashboard1.js"></script> -->
    <!-- Charts js Files -->
    <script src="{{ asset('Admin/assets/libs/flot/excanvas.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('Admin/assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    {{-- <script src="{{ asset('Admin/dist/js/pages/chart/chart-page-init.js') }}"></script> --}}

    {{-- script sourct --}}
    @yield('scriptSource')
    {{-- javascript for image change onload --}}
    <script>
        function loadFile(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById("output");
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);

        }
    </script>
</body>

</html>
