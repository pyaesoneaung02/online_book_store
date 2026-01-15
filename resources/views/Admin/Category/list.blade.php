@extends('Admin.layout.master')

@section('content')
<div class="container-fulid">
    {{-- Begin page heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800">
            Create Your Categories
        </h1>
    </div>
    <div class="">
        <div class="row">
            <div class="col-4 offset-1">
                <div class="card mt-3">
                    <div class="card-body shadow p-3 rounded">
                        <form action="{{ route('create#category')}}" method="POST">
                            @csrf
                            <input type="text" class="form-control @error('categoryName') is-invalid
                            @enderror" value="{{ old('categoryName')}}" name="categoryName" placeholder="Enter category name...">
                                @error('categoryName')
                                    <small class="invalid-feedback">{{  $message}}</small>
                                @enderror
                            <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                        </form>
                    </div>
                </div>
            </div>
            <div class="col ">

                <div class="card mt-3">
                    <div class="card-body">
                            <table class="table table-hover shadow-sm">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th >ID</th>
                                        <th >Name</th>
                                        <th >Created date</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                   @if (count($categories) != 0)
                                    @foreach ($categories as $item)
                                   <tr>
                                       <td>{{$item->id}}</td>
                                       <td>{{$item->name}}</td>
                                       <td>{{$item->updated_at->format('j-F-Y')}}</td>
                                       <td>
                                           <a href="{{ route('update#category#view',$item->id) }}" class="btn btn-sm btn-outline-primary rounded"><i class="fa-solid fa-pen-to-square"></i></a>
                                           <a href="{{ route('delete#category',$item->id) }}" class="btn btn-sm btn-outline-danger rounded"><i class="fa-solid fa-trash"></i></a>
                                       </td>
                                   </tr>
                                   @endforeach
                                   @else
                                   <tr>
                                    <td class="colspan-4"><h5 class="text-muted text-center">There is no data...</h5></td>
                                   </tr>
                                   @endif
                                </tbody>
                            </table>
                            <span class="d-flex justify-content-end">{{$categories->links()}}</span>
                    </div>

                </div>


            </div>
        </div>
    </div>
</div>
@endsection
