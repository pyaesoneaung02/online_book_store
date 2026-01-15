@extends('admin.layout.master')
@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4 col">
        <div class="card-header py-3">
            <div class="">
                <div class="">
                    <h6 class="m-0 font-weight-bold text-primary">Admin Profile (<span class="text-danger">{{Auth::user()->role}} Role</span>)</h6>
                </div>
            </div>
        </div>
        <form action="{{route('update#profile')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-3">
                        <input type="hidden" name="oldImage">
                        <img src="{{asset(Auth::user()->profile != null ? 'profile/'.Auth::user()->profile : 'Admin/assets/images/users/1.jpg' )}}" class="img-profile img-thumbnail" id="output" alt="">
                        <input type="file" name="image" id="" class="form-control mt-1  @error('image')
                            is-invalid
                        @enderror" onchange="loadFile(event)">
                        @error('image')
                            <small class="invalid-feedback">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control @error('name')
                                        is-invalid
                                    @enderror" placeholder="Name..." value="{{old('name', Auth::user()->name != null? Auth::user()->name:Auth::user()->nickname)}}">
                                    @error('name')
                                        <small class="invalid-feedback">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control @error('email')
                                        is-invalid
                                    @enderror" placeholder="Email..." value="{{old('email',Auth::user()->email)}}">
                                    @error('email')
                                        <small class="invalid-feedback">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="" class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control @error('address')
                                        is-invalid
                                    @enderror" placeholder="Address..." value="{{old('address',Auth::user()->address)}}">
                                    @error('address')
                                        <small class="invalid-feedback">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="" class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control @error('phone')
                                        is-invalid
                                    @enderror" placeholder="09*********" value="{{old('phone',Auth::user()->phone)}}">
                                    @error('phone')
                                        <small class="invalid-feedback">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <input type="submit" value="Save" class="btn btn-outline-rounded bg-primary text-white">
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
