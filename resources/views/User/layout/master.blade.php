<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>E Store - eCommerce HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="eCommerce HTML Template Free Download" name="keywords">
    <meta content="eCommerce HTML Template Free Download" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400|Source+Code+Pro:700,900&display=swap"
        rel="stylesheet">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('Client/bootstrap/dist/css/bootstrap.min.css') }}">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('User/lib/slick/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('User/lib/slick/slick-theme.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('User/css/style.css') }}" rel="stylesheet">
    {{-- Custtom rating css --}}
    <link rel="stylesheet" href="{{ asset('User/css/custom.css') }}">
</head>

<body>
    <!-- Top bar Start -->
    <div class="top-bar">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <i class="fa fa-envelope"></i> pyaesoneaung@email.com
                </div>
                <div class="col-sm-6">
                    <i class="fa fa-phone-alt"></i> +959-786-001-123
                </div>
            </div>
        </div>
    </div>
    <!-- Top bar End -->

    <!-- Nav Bar Start -->
    <div class="nav">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-md bg-dark navbar-dark">
                <a href="#" class="navbar-brand">MENU</a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="mr-auto navbar-nav">
                        <a href="{{ route('user#home') }}" class="nav-item nav-link @if (Request::route()->getName() == 'category#list#user' )

                       active @endif">Home</a>
                        <a href="{{ route('product#list#user') }}" class="nav-item nav-link @if (Request::route()->getName() == 'product#list#user' )

                       active @endif">Products</a>

                        <a href="{{ route('product#cart') }}" class="nav-item nav-link @if (Request::route()->getName() == 'product#cart' )

                       active @endif">Cart</a>
                       <a href="{{ route('order#list') }}" class="nav-item nav-link @if (Request::route()->getName() == 'order#list' )

                        active @endif">Order</a>

                        <a href="{{ route('contact#user') }}" class="nav-item nav-link @if (Request::route()->getName() == 'contact#user' )

                        active @endif">Contacts</a>

                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic "
                                href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="{{ asset(Auth::user()->profile == null ? 'Admin/assets/images/users/1.jpg' : 'profile/' . Auth::user()->profile) }}"
                                    alt="user" class="rounded-circle" width="31" />
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('profile#Page') }}"><i
                                        class="fa fa-user"></i> My Profile</a>

                                <a class="dropdown-item" href="{{ route('passwordChange#Page') }}"><i
                                        class="fa fa-lock"></i> Change Password</a>
                                <a class="dropdown-item" href=""><i class="fa fa-power-off me-1 ms-1"></i>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <input type="submit" value="Logout">
                                    </form>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </nav>
        </div>
    </div>


   @yield('content')
   @include('sweetalert::alert')
   <!-- Back to Top -->
<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>


</body>
<!-- JavaScript Libraries -->
<script src="{{ asset('Client/Jquery/jquery-3.7.1.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="{{ asset('Client/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('User/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('User/lib/slick/slick.min.js') }}"></script>

<!-- Template Javascript -->
<script src="{{ asset('User/js/main.js') }}"></script>
@yield('jquery-section')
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

 </html>
