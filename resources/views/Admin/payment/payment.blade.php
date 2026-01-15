@extends('Admin.layout.master')
@section('content')
    {{-- Begin Page Content --}}
    <div class="container-fulid">
        {{-- Begin page heading --}}

        <div class="">
            <div class="row">
                <div class="col-4 offset-1">
                    <div class="card mt-3">
                        <div class="card-body shadow p-3 rounded">
                            <form action="{{route('paymentMethod')}}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Name</label>
                                    <input type="text" name="accountName" value="{{old('accountName')}}" placeholder="Enter account name.." class="form-control @error('accountName')
                                        is-invalid
                                    @enderror" >
                                    @error('accountName')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Number</label>
                                    <input type="text" name="accountNumber" value="{{old('accountNumber')}}" placeholder="Enter account number.." class="form-control @error('accountNumber')
                                        is-invalid
                                    @enderror" >
                                    @error('accountNumber')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Account Type</label>
                                    <input type="text" name="accountType" value="{{old('accountType')}}" placeholder="Enter account type..." class="form-control @error('accountType')
                                        is-invalid
                                    @enderror" >
                                    @error('accountType')
                                        <small class="invalid-feedback">{{ $message}}</small>
                                    @enderror
                                </div>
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
                                            <th >Account Name</th>
                                            <th >Account Number</th>
                                            <th >Account Type</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payment as $item)
                                        <tr>
                                            <td>{{$item->account_name}}</td>
                                            <td>{{$item->account_number}}</td>
                                            <td>{{$item->account_type}}</td>
                                            <td>
                                                <a href="{{route('edit#Page',$item->id)}}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="{{route('delete#Payment',$item->id)}}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span class="d-flex justify-content-end">{{$payment->links()}}</span>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
