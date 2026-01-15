@extends('User.layout.master')

@section('content')

<div class="bottom-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-3">
                <div class="logo">
                    <img src="{{ asset('Admin/master/book_store_logo.png') }}" width="100" alt="Book Shop">
                </div>
            </div>
            <div class="col-md-6">
                <div class="search">
                    <form action="{{ route('category#list#user')}}" method="GET">
                        <div class="input-group">
                            <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                                class="form-control" placeholder="Enter book name...">
                            <button type="submit" class="btn "><i
                                    class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </form>
                </div>

            </div>
            <div class="col-md-3">
                <div class="user">
                    <a href="" class="btn wishlist">
                        <i class="fa fa-heart"></i>
                        <span>({{ count($comments) }})</span>
                    </a>
                    <a href="{{ route('order#list') }}" class="btn cart">
                        <i class="fa fa-shopping-cart"></i>
                        <span>({{ count($orders) }})</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Category Start-->

<div class="py-2 container-fluid fruite">
    <div class="container py-1">
        <div class="text-center tab-class">
            <div class="row">
                    <div class="col-lg-12">
                        <ul class="mb-1 text-center nav nav-pills d-inline-flex">
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 rounded-pill text-decoration-none @if (!request('categoryId')) bg-light

                                @endif" href="{{ url('category/list/user')}}">
                                    <span class="text-secondary" style="width: 130px;">All </span>
                                </a>
                            </li>
                            @foreach ($categories as $item)
                            <li class="nav-item">
                                <a class="d-flex py-2 m-2 rounded-pill text-decoration-none @if (request('categoryId') == $item->id) bg-light

                                @endif" href="{{ url('category/list/user?categoryId='.$item->id)}}">
                                    <span class="text-secondary" style="width: 130px;">{{ $item->name}}</span>
                                </a>
                            </li>
                            @endforeach

                        </ul>
                    </div>
                </div>

        </div>
    </div>
</div>

<!-- Category End-->

<!-- Featured Product Start -->
<div class="featured-product product" id="books">
    <div class="container-fluid">
        <div class="section-header">
            <h3>Available</h3>
        </div>
        @if (count($products) != 0)
        <div class="row align-items-center product-slider product-slider-4">
            @foreach ($products as $item)
            <div class="col">
                <div class="product-item">
                    <div class="product-title">
                       <h3 class="text-danger">{{ $item->category_name }}</h3>
                        <a href="" class="h4 text-decoration-none d-block">{{ $item->name }}</a>

                    </div>
                    <div class="product-image" style="height: 200px">
                        <a href="{{ route('product#detail',$item->id) }}">
                            <img src="{{ asset('product/' . $item->photo) }}" alt="Product Image">
                        </a>
                        <div class="product-action">
                            <a href="{{ route('product#detail',$item->id) }}"><i class="fa fa-cart-plus"></i></a>
                            <a href="{{ route('product#detail',$item->id) }}"><i class="fa fa-heart"></i></a>
                            <a href="{{ route('product#detail',$item->id) }}"><i class="fa fa-info"></i></a>
                        </div>
                    </div>
                    <div>
                        <h4>author name</h4>
                    </div>
                    <div class="product-price">
                        <h3>${{ $item->price }}</h3>

                    </div>
                </div>
            </div>
            @endforeach

        </div>
        @else
        <h1 class="text-danger">There is no data!!</h1>

        @endif
    </div>
</div>
<!-- Featured Product End -->
<!-- Footer Start -->
<div class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h2>Get in Touch</h2>
                    <div class="contact-info">
                        <p><i class="fa fa-map-marker"></i>{{ $owner['address'] }}</p>
                        <p><i class="fa fa-envelope"></i>{{ $owner['email'] }}</p>
                        <p><i class="fa fa-phone"></i>{{ $owner['phone'] }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h2>Follow Us</h2>
                    <div class="contact-info">
                        <div class="social">
                            <a href=""><i class="fab fa-twitter"></i></a>
                            <a href=""><i class="fab fa-facebook-f"></i></a>
                            <a href=""><i class="fab fa-linkedin-in"></i></a>
                            <a href=""><i class="fab fa-instagram"></i></a>
                            <a href=""><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h2>Company Info</h2>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Condition</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h2>Purchase Info</h2>
                    <ul>
                        <li><a href="#">Pyament Policy</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Return Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row payment align-items-center">
            <div class="col-md-6">
                <div class="payment-method">
                    <h2>We Accept:</h2>
                    <img src="{{ asset('User/img/payment-method.png') }}" alt="Payment Method" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="payment-security">
                    <h2>Secured By:</h2>
                    <img src="{{ asset('User/img/godaddy.svg') }}" alt="Payment Security" />
                    <img src="{{ asset('User/img/norton.svg') }}" alt="Payment Security" />
                    <img src="{{ asset('User/img/ssl.svg') }}" alt="Payment Security" />
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Footer Bottom Start -->
<div class="footer-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-6 copyright">
                <p>Copyright &copy; <a href="#">Your Site Name</a>. All Rights Reserved</p>
            </div>

            <div class="col-md-6 template-by">
                <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                <p>Designed By <a href="https://htmlcodex.com">HTML Codex</a></p>
            </div>
        </div>
    </div>
</div>
<!-- Footer Bottom End -->



@endsection
