@extends('Admin.layout.master')

@section('content')
 <div class="container">
        <div class="d-flex justify-content-around my-2">
                <div class="">
                    <button class="btn btn-secondary rounded shadow-sm"><i class="fa-solid fa-database"></i>Product count {{(   count($products)  )}}</button>
                    <a href="{{ route('product#list')}}" class="btn btn-outline-primary rounded shadow-sm">All products </a>
                    <a href="{{ route('product#list','lowAmt')}}" class="btn btn-outline-danger rounded shadow-sm">Low amount product list <i class="fa-solid fa-exclamation"></i></a>
                </div>
            <div class="">
                <form action="{{ route('product#list') }}" method="GET">
                    @csrf
                    <div class="d-flex justify-content-center">
                        <input type="text" name="searchKey" value="{{request('searchKey')}}" class="form-control" placeholder="Enter search key...">
                    <button type="submit" class="btn"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-hover shadow-sm">
                    <thead class="bg-primary text-white">
                        <tr>

                            <th>Name</th>
                            <th>Photo</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($products) != 0)
                            @foreach ($products as $item)
                                <tr>

                                    <td>{{ $item['name'] }}</td>
                                    <td><img src="{{ asset('product/' . $item['photo']) }}"
                                            class="img-thumbnail rounded shadow-sm" style="width:100px" alt=""></td>
                                            <td>{{ $item['author']}}</td>
                                    <td>{{ $item['price']}} mmk</td>
                                    <td class="col-2">
                                        <button type="button" class="btn btn-secondary position-relative">
                                            {{ $item['stock'] }}
                                            @if ($item['stock'] <= 3)
                                                <span
                                                    class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                                    low amt stock
                                                </span>
                                            @endif
                                        </button>
                                    </td>
                                    <td>{{ $item['category_name'] }}</td>
                                    <td>
                                        <a href="{{ route('detail#page',$item['id'])}}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
                                        <a href="{{route('update#page',$item['id'])}}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <a href="{{route('delete#product',$item['id'])}}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="colspan-4">
                                    <h5 class="text-muted text-center">There is no data...</h5>
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>
                <span class="d-flex justify-content-end"></span>

            </div>
        </div>
    </div>

@endsection
