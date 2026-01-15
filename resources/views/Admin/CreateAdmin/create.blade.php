@extends('Admin.layout.master')

@section('content')
<div class="container">
    <div class="row ">
        <div class="col-6 offset-3 card p-3 shadow-sm rounded">
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin#list#view') }}" class="btn bg-danger my-2 w-40 rounded shadow-sm text-white"><i class="fa-solid fa-users"></i>Admin List</a>
            </div>
            <div class="card-title bg-primary text-white h5 p-3 shadow-sm rounded">Create Admin</div>

        <form action="{{ route('create#admin') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input type="text" name="name" value="{{old('name')}}" placeholder="Enter name..." class="form-control @error('name')
                        is-invalid
                    @enderror" >
                    @error('name')
                        <small class="invalid-feedback">{{ $message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input type="email" name="email" value="{{old('email')}}" placeholder="Enter email.." class="form-control @error('email')
                        is-invalid
                    @enderror" >
                    @error('email')
                        <small class="invalid-feedback">{{ $message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input type="password" name="password" placeholder="Enter password..." class="form-control @error('password')
                        is-invalid
                    @enderror" >
                    @error('password')
                        <small class="invalid-feedback">{{ $message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" placeholder="Enter confirmPassowrd..." class="form-control @error('password_confirmation')
                        is-invalid
                    @enderror" >
                    @error('password_confirmation')
                        <small class="invalid-feedback">{{ $message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <input type="submit" class="btn btn-primary w-100 shadow-sm rounded" value="Create">
                </div>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection
