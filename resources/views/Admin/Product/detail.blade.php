@extends('Admin.layout.master')
@section('content')
<div class="container mt-4">
    <div class="row mt-2">


        <div class="col">
            <img class="img-thumbnail rounded shadow-sm w-100" src="{{ asset('product/' . $products->photo) }}" alt="Card image cap">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $products->description }}</p>
            </div>
        </div>
        <div class="col">
            <ul class="list-group list-group-flush">
                <div class="mb-2 btn btn-outline-primary rounded shadow ">
                    Name : {{ $products->name}}
                </div>
                <div class="mb-2 btn btn-outline-primary rounded shadow ">
                    Price : {{ $products->price}} mmk
                </div>
                <div class="mb-2 btn btn-outline-primary rounded shadow ">
                     Stock : {{ $products->stock}}
                </div>
                <div class="mb-2 btn btn-outline-primary rounded shadow ">
                    Category : {{ $products->category_name}}
                </div>
            </ul>
            <div class="card-body">
                <a href="{{route('product#list')}}" class="card-link">Book list</a>
                <a href="{{ route('create#product#view')}}" class="card-link">Add Books</a>
            </div>
        </div>



    </div>

</div>

@endsection
