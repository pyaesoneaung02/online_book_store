@extends('Admin.layout.master')

@section('content')
<div class="container">
    <div class="row ">
        <div class="col-6 offset-3 card p-3 shadow-sm rounded">

            <form action="{{ route('update#product') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="oldPhoto" value="{{$products->photo}}">
                <input type="hidden" name="productId" value="{{$products->id}}">
                <div class="card-body">
                    <div class="mb-3">

                        <img src="{{ asset('product/'.$products->photo) }}" class="img-profile mb-1 w-50" id="output" alt="">
                        <input type="file" name="photo" id="" class="form-control mt-1  @error('photo') is-invalid @enderror" onchange="loadFile(event)">
                        @error('photo')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Book Name</label>
                                <input type="text" name="productName" value="{{ old('productName',$products->name) }}"
                                    placeholder="Enter Book name .."
                                    class="form-control @error('productName')
                        is-invalid
                    @enderror">
                                @error('productName')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Category Name</label>
                                <select name="categoryId" id=""
                                    class="form-control @error('categoryId')
                        is-invalid
                    @enderror">
                                    <option value="">Choose category...</option>
                                    @foreach ($categories as $item)
                                        <option value="{{ $item->id }}"
                                            @if (old('categoryId',$products->category_id) == $item->id) selected @endif>{{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoryId')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Price</label>
                                <input type="text" name="price" value="{{ old('price',$products->price) }}"
                                    placeholder="Enter price..."
                                    class="form-control @error('price')
                            is-invalid
                        @enderror">
                                @error('price')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Stock</label>
                                <input type="text" name="stock" value="{{ old('stock',$products->stock) }}"
                                    placeholder="Enter stock..."
                                    class="form-control @error('stock')
                            is-invalid
                        @enderror">
                                @error('stock')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Author</label>
                            <input type="text" name="author" value="{{ old('author',$products->author )}}"
                                        placeholder="Enter author name .."
                                        class="form-control @error('author')
                            is-invalid
                        @enderror">
                                    @error('author')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <textarea rows="10" cols="30" name="description" placeholder="Enter desctiption..."
                            class="form-control @error('description')
                    is-invalid
                @enderror"> {{ old('description',$products->description) }}</textarea>
                        @error('description')
                            <small class="invalid-feedback">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <input type="submit" class="btn btn-primary w-100 shadow-sm rounded" value="Save">
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
