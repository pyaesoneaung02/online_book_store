@extends('User.layout.master')

@section('content')
    <!-- Product Detail Start -->
    <div class="product-detail">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="product-detail-top">
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <div class="">
                                    <img src="{{ asset('product/' . $product['photo']) }}" alt="Product Image">

                                </div>

                            </div>
                            <div class="col-md-7">
                                <div class="product-content">
                                    <div class="title">
                                        <h2>{{ $product['name'] }}</h2>
                                        <span class="text-danger">({{ $product->available_stock }} items left)</span>
                                        <p class="mb-3">Category : {{ $product->category_name }}</p>
                                    </div>
                                    <div class="rating">
                                        @php
                                            $stars = number_format($rating);
                                        @endphp
                                        @for ($i = 1; $i <= $stars; $i++)
                                            <i class="fa fa-star text-success"></i>
                                        @endfor
                                        @for ($j = $stars + 1; $j <= 5; $j++)
                                            <i class="fa fa-star text-secondary"></i>
                                        @endfor
                                        <span class="ms-3 mb-2"><i class="fa fa-eye text-success"></i>
                                            {{ $viewCount }}</span>
                                    </div>
                                    <div class="price">
                                        <h4>${{ $product['price'] }}</h4>

                                    </div>
                                    <form action="{{ route('add#toCart') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="userId" value="{{ Auth::user()->id }}">
                                        <input type="hidden" name="productId" value="{{ $product->id }}">
                                        <div class="quantity">
                                            <h4>Quantity:</h4>
                                            <div class="qty">
                                                <button type="button" class="btn-minus"><i
                                                        class="fa fa-minus"></i></button>
                                                <input type="text" name="count" value="1">
                                                <button type="button" class="btn-plus"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn border px-4 py-2 mb-4"><i
                                                class="fa fa-shopping-cart"></i>Add to Cart</button>
                                        <button type="button" class="btn border px-4 py-2 mb-4" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal"><i class="fa fa-star"></i>Rate!</button>
                                    </form>
                                    <div class="modal fade" id="exampleModal" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('product#rating') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="productId" value="{{ $product->id }}">
                                                    <div class="modal-body">
                                                        <div class="rating-css">
                                                            @if ($userRatings != 0)
                                                                @php
                                                                    $ratingStars = number_format($userRatings);
                                                                @endphp
                                                                @for ($i = 1; $i <= $ratingStars; $i++)
                                                                    <input type="radio" value="{{ $i }}"
                                                                        name="productRating" checked
                                                                        id="rating{{ $i }}">
                                                                    <label for="rating{{ $i }}"
                                                                        class="fa fa-star "></label>
                                                                @endfor
                                                                @for ($j = $ratingStars + 1; $j <= 5; $j++)
                                                                    <input type="radio" value="{{ $j }}"
                                                                        name="productRating"
                                                                        id="rating{{ $j }}">
                                                                    <label for="rating{{ $j }}"
                                                                        class="fa fa-star"></label>
                                                                @endfor
                                                            @else
                                                                <div class="star-icon">
                                                                    <input type="radio" value="1"
                                                                        name="productRating" checked id="rating1">
                                                                    <label for="rating1" class="fa fa-star"></label>
                                                                    <input type="radio" value="2"
                                                                        name="productRating" id="rating2">
                                                                    <label for="rating2" class="fa fa-star"></label>
                                                                    <input type="radio" value="3"
                                                                        name="productRating" id="rating3">
                                                                    <label for="rating3" class="fa fa-star"></label>
                                                                    <input type="radio" value="4"
                                                                        name="productRating" id="rating4">
                                                                    <label for="rating4" class="fa fa-star"></label>
                                                                    <input type="radio" value="5"
                                                                        name="productRating" id="rating5">
                                                                    <label for="rating5" class="fa fa-star"></label>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Rating</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row product-detail-bottom">
                        <div class="col-lg-12">
                            <ul class="nav nav-pills nav-justified">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="pill" href="#description">Description</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="pill" href="#comment">Leave Your comment</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link position-relative" data-toggle="pill" href="#reviews">Reviews
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ count($comment) }}</span>
                                    </a>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <div id="description" class="container tab-pane active">
                                    <h4>About this Book</h4>
                                    <p>{{ $product->description }}</p>
                                </div>
                                <div id="reviews" class="container tab-pane fade">
                                    @foreach ($comment as $item)
                                        <div class="d-flex">
                                            <img src="{{ asset($item->user_profile == null ? 'Admin/assets/images/users/1.jpg' : 'profile/' . $item->user_profile) }}"
                                                class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;"
                                                alt="">
                                            <div class="">
                                                <p class="" style="font-size: 14px;">
                                                    {{ $item->created_at->format('j-F-Y h:m') }}</p>
                                                <div class="d-flex justify-content-between">
                                                    <h5>{{ $item->user_name }}</h5>
                                                    @if ($item->user_id == Auth::user()->id)
                                                        <a href="{{ route('commentDelete', $item->id) }}"><button
                                                                class="btn btn-sm btn-outline-danger"><i
                                                                    class="fa fa-trash"></i></button></a>
                                                    @endif
                                                </div>
                                                <p>{{ $item->message }} </p>
                                            </div>
                                        </div>
                                        <hr>
                                    @endforeach
                                </div>
                                <div id="comment" class="container tab-pane fade">
                                    <form action="{{ route('product#comment') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $product->id }}">
                                        <h4 class="mb-1 mt-2 fw-bold">Leave a comment</h4>
                                        <div class="row g-1">
                                            <div class="col-lg-12">
                                                <div class="border-bottom rounded">
                                                    <textarea name="customerComment" id="" class="form-control border-0 shadow-sm" cols="30"
                                                        rows="8" placeholder="Your Review *" spellcheck="false"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <button type="submit" class="btn border px-4 py-1">
                                                    Post Comment</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product">
                        @if (count($productList) != 0)
                            <div class="section-header">
                                <h1>Related</h1>
                            </div>
                        @endif
                        <div class="row align-items-center product-slider product-slider-3">
                            @foreach ($productList as $item)
                                @if ($product->id != $item->id)
                                    <div class="col">
                                        <div class="product-item">
                                            <div class="product-title">
                                                <a href="">{{ $item->name }}</a>
                                                <div class="ratting">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                            <div class="product-image">
                                                <a href="">
                                                    <img src="{{ asset('product/' . $item->photo) }}"
                                                        alt="Product Image">
                                                </a>
                                                <div class="product-action">
                                                    <a href="#"><i class="fa fa-cart-plus"></i></a>
                                                    <a href="#"><i class="fa fa-heart"></i></a>
                                                    <a href="#"><i class="fa fa-info"></i></a>
                                                </div>
                                            </div>
                                            <div class="product-price">
                                                <h3><span>$</span>{{ $item->price }}</h3>

                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Side Bar Start -->
                <div class="col-lg-4 sidebar">
                    <div class="sidebar-widget category">
                        <h2 class="title">Category</h2>
                        <nav class="navbar bg-light">
                            <ul class="navbar-nav">
                                @foreach ($categories as $item)
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#">{{ $item->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>


                </div>
                <!-- Side Bar End -->
            </div>
        </div>
    </div>
    <!-- Product Detail End -->

    <!-- Back to Top -->
    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
@endsection
