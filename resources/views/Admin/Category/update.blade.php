@extends('Admin.layout.master')
@section('content')
<div class="container-fulid mt-3">
    {{-- Begin page heading --}}

    <div class="">
        <div class="row">
            <div class="col-4 offset-2">
                <a href="{{ route('category#list') }}" class="btn btn-sm bg-dark text-white mb-3 mt-2">back</a>
                <div class="card ">
                    <div class="card-body shadow ">
                        <form action="{{ route('update#category',$category->id) }}" method="POST">
                            @csrf
                            <input type="text" class="form-control @error('categoryName') is-invalid
                            @enderror" value="{{ old('categoryName',$category->name)}}" name="categoryName" placeholder="Enter category name...">
                                @error('categoryName')
                                    <small class="invalid-feedback">{{  $message}}</small>
                                @enderror
                            <input type="submit" value="Update" class="btn btn-outline-primary mt-3">
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
