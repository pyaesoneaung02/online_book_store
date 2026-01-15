@extends('Admin.layout.master')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between my-2">
        <a href="{{ route('admin#list#view')}}"><button class="btn  btn-secondary"> <i class="fa-solid fa-left-long"></i>back</button></a>
        <div class="">
            <form action="{{route('user#list#view')}}" method="GET">
                @csrf
                <div class="input-group">
                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class="form-control" placeholder="Enter search key...">
                    <button type="submit" class="btn bg-dark text-white"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table table-hover shadow-sm">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Phone</th>

                        <th>Created Date</th>
                        <th>Role</th>
                        <th>Login Platform</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($userData as $item )
                    <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->name}}</td>
                        <td>{{$item->email}}</td>
                        <td>{{$item->address}}</td>
                        <td>{{$item->phone}}</td>

                        <td>{{$item->created_at->format('j-F-Y')}}</td>
                        <td><span class="btn btn-sm bg-danger text-white rounded shadaw-sm">{{$item->role}}</span></td>
                        <td>

                            @if ($item['provider'] == 'google')<i class="fa-brands fa-google text-primary"></i>

                            @endif
                            @if ($item['provider'] == 'simple')<i class="fa-solid fa-right-to-bracket text-primary"></i>

                            @endif
                        </td>
                        <td>
                            @if ($item->role !== 'superadmin')
                                <a href="" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>


                            @endif
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            {{-- <span class="d-flex justify-content-end">{{$userData->links()}}</span> --}}
        </div>
    </div>
</div>

@endsection
