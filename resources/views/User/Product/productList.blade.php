@extends('User.layout.master')

@section('content')
<div class="product-view">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-12">
                        <div class="product-view-top">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="product-search">
                                        <div class="mt-3">
                                            <form action="{{ route('product#list#user') }}" method="get">
                                                @csrf
                                                <input type="text" name="searchKey" placeholder="Search by Author" >
                                            <button type="submit"><i class="fa fa-search"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="product-short">
                                        <div class="dropdown">
                                            <form action="" method="GET">
                                                @csrf
                                                <select name="sortingType" id="" class="form-control w-100 mt-3">
                                                    <option value="name,asc">A-Z by Book Name</option>
                                                    <option value="name,desc">Z-A by Book Name</option>
                                                    <option value="price,asc">Lowest Price</option>
                                                    <option value="price,desc">Highest Price</option>
                                                    <option value="created_at,asc">Oldest Books</option>
                                                    <option value="created_at,desc">Newest Books</option>
                                                </select>
                                                <input type="submit"  value="Sort" class="btn btn-success my-2 w-100">
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    @foreach ($products as $item)
                    <div class="col-md-4">
                        <div class="product-item">
                            <div class="product-title">
                                <h3 class="text-danger">{{ $item->category_name }}</h3>
                                <a href="" class="h4 text-decoration-none d-block">{{ $item->name }}</a>

                            </div>
                            <div class="product-image" style="height: 200px">
                                <a href="product-detail.html">
                                    <img src="{{ asset('product/' . $item->photo) }}" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="{{ route('product#detail',$item->id) }}"><i class="fa fa-cart-plus"></i></a>
                                    <a href="#"><i class="fa fa-heart"></i></a>
                                    <a href="{{ route('product#detail',$item->id) }}"><i class="fa fa-info"></i></a>
                                </div>
                            </div>
                            <div>
                                <h4 class="">{{$item->author}}</h4>
                            </div>
                            <div class="product-price">
                                <h3>${{ $item->price }}</h3>

                            </div>
                        </div>
                    </div>

                    @endforeach
                    <span class="d-flex justify-content-end">{{$products->links()}}</span>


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

                <div class="sidebar-widget widget-slider">
                    <div class="sidebar-slider normal-slider">
                        @foreach ($products as $item)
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
                                <h4>{{$item->author}}</h4>
                            </div>
                            <div class="product-price">
                                ${{ $item->price }}

                             </div>

                        </div>

                        @endforeach

                    </div>
                </div>


            </div>
            <!-- Side Bar End -->
        </div>
    </div>
</div>

@endsection
