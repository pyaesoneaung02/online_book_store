@extends('Admin.layout.master')
@section('content')
    {{-- Begin Page Content --}}
    <div class="container-fulid">
        {{-- Begin page heading --}}
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                Payment
            </h1>
        </div>
        <div class="">
            <div class="row">
                <div class="col-4 offset-1">
                    <a href="{{ route('payment')}}" class="btn btn-sm bg-dark text-white mb-3">back</a>
                    <div class="card mt-3">
                        <div class="card-body shadow p-3 rounded">
                            @foreach ($payment as $item)
                            <form action="{{ route('edit#Payment',$item->id)}}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Name</label>
                                    <input type="text" name="accountName" value="{{old('accountName',$item->account_name)}}" placeholder="Enter account name.." class="form-control @error('accountName')
                                        is-invalid
                                    @enderror" >
                                    @error('accountName')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Number</label>
                                    <input type="text" name="accountNumber" value="{{old('accountNumber',$item->account_number)}}" placeholder="Enter account number.." class="form-control @error('accountNumber')
                                        is-invalid
                                    @enderror" >
                                    @error('accountNumber')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Type</label>
                                    <input type="text" name="accountType" value="{{old('accountType',$item->account_type)}}" placeholder="Enter account type..." class="form-control @error('accountType')
                                        is-invalid
                                    @enderror" >
                                    @error('accountType')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
                                <input type="submit" value="Save" class="btn btn-outline-primary mt-3">
                            </form>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
