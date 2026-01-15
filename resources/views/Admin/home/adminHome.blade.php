@extends('Admin.layout.master')

@section('content')
<div class="container-fluid">
    @yield('content')

    <!-- Sales Cards  -->

    <div class="row">
        <!-- Column -->
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('admin#home') }}" class="text-decoration-none">
                    <div class="box bg-cyan text-center">
                        <h1 class="font-light text-white">
                            <i class="mdi mdi-view-dashboard"></i>
                        </h1>
                        <h6 class="text-white">Dashboard</h6>
                    </div>
                </a>
            </div>
        </div>
        <!-- Column -->

        <div class="col-md-6 col-lg-4 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('admin#list#view') }}" class="text-decoration-none">
                    <div class="box bg-success text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-user-tie"></i>
                        </h1>
                        <h6 class="text-white">Admins</h6>
                    </div>
                </a>
            </div>
        </div>

        <!-- Column -->
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('user#list#view') }}" class="text-decoration-none">
                    <div class="box bg-warning text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-users"></i>
                        </h1>
                        <h6 class="text-white">Users</h6>
                    </div>
                </a>
            </div>
        </div>
        <!-- Column -->
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('category#list') }}" class="text-decoration-none">
                    <div class="box bg-danger text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-list"></i>
                        </h1>
                        <h6 class="text-white">Categories</h6>
                    </div>
                </a>
            </div>
        </div>
        <!-- Column -->
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('product#list') }}" class="text-decoration-none">
                    <div class="box bg-info text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-book"></i>
                        </h1>
                        <h6 class="text-white">Books</h6>
                    </div>
                </a>
            </div>
        </div>
        <!-- Column -->
        <!-- Column -->
        <div class="col-md-6 col-lg-4 col-xlg-3">
            <div class="card card-hover">
               <a href="{{ route('orderList#page') }}" class="text-decoration-none">
                <div class="box bg-danger text-center">
                    <h1 class="font-light text-white">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </h1>
                    <h6 class="text-white">Orders</h6>
                </div>
               </a>
            </div>
        </div>
        <!-- Column -->
        @if(Auth::user()->role == "superadmin")
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('payment') }}" class="text-decoration-none">
                    <div class="box bg-info text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-money-check-dollar"></i>
                        </h1>
                        <h6 class="text-white">Payments</h6>
                    </div>
                </a>
            </div>
        </div>
        @endif
        <!-- Column -->
        <div class="col-md-6 col-lg-2 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('saleInformation') }}" class="text-decoration-none">
                    <div class="box bg-cyan text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-comments"></i>
                        </h1>
                        <h6 class="text-white">Sale Informations</h6>
                    </div>
                </a>
            </div>
        </div>
        <!-- Column -->
        <div class="col-md-6 col-lg-4 col-xlg-3">
            <div class="card card-hover">
                <a href="{{ route('contactList') }}" class="text-decoration-none">
                    <div class="box bg-success text-center">
                        <h1 class="font-light text-white">
                            <i class="fa-solid fa-address-book"></i>
                        </h1>
                        <h6 class="text-white">Contacts</h6>
                    </div>
                </a>
            </div>
        </div>

    </div>

    <!-- Sales chart -->

    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-6">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-account fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($admins) }}</h5>
                        <small class="font-light">Total Admins</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-account fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($users) }}</h5>
                        <small class="font-light">Total Users</small>
                    </div>
                </div>

                <div class="col-6 mt-3">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-tag fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($orders) }}</h5>
                        <small class="font-light">Total Orders</small>
                    </div>
                </div>
                <div class="col-6 mt-3">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-table fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($pendingOrders) }}</h5>
                        <small class="font-light">Pending Orders</small>
                    </div>
                </div>
                <div class="col-6 mt-3">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-web fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($acceptedOrders) }}</h5>
                        <small class="font-light">Accepted Orders</small>
                    </div>
                </div>
                <div class="col-6 mt-3">
                    <div class="bg-dark p-10 text-white text-center">
                        <i class="mdi mdi-web fs-3 mb-1 font-16"></i>
                        <h5 class="mb-0 mt-1">{{ count($rejectedOrders) }}</h5>
                        <small class="font-light">Rejected Orders</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales chart -->


    <!-- Recent comment and chats -->

    {{-- <div class="row">
        <!-- column -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Latest Posts</h4>
                </div>
                <div class="comment-widgets scrollable">
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row mt-0">
                        <div class="p-2">
                            <img src="../assets/images/users/1.jpg" alt="user" width="50"
                                class="rounded-circle" />
                        </div>
                        <div class="comment-text w-100">
                            <h6 class="font-medium">James Anderson</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">April 14, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row">
                        <div class="p-2">
                            <img src="{{ asset('Admin/assets/images/users/4.jpg') }}" alt="user"
                                width="50" class="rounded-circle" />
                        </div>
                        <div class="comment-text active w-100">
                            <h6 class="font-medium">Michael Jorden</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">May 10, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row">
                        <div class="p-2">
                            <img src="{{ asset('Admin/assets/images/users/5.jpg') }}" alt="user"
                                width="50" class="rounded-circle" />
                        </div>
                        <div class="comment-text w-100">
                            <h6 class="font-medium">Johnathan Doeting</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">August 1, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">To Do List</h4>
                    <div class="todo-widget scrollable" style="height: 450px">
                        <ul class="list-task todo-list list-group mb-0" data-role="tasklist">
                            <li class="list-group-item todo-item" data-role="task">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck" />
                                    <label class="form-check-label w-100 mb-0 todo-label"
                                        for="customCheck">
                                        <span class="todo-desc fw-normal">Lorem Ipsum is simply dummy text
                                            of the printing
                                            and typesetting industry.</span>
                                        <span class="badge rounded-pill bg-danger float-end">Today</span>
                                    </label>
                                </div>
                                <ul class="list-style-none assignedto">
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/1.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Steave" />
                                    </li>
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/2.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Jessica" />
                                    </li>
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/3.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Priyanka" />
                                    </li>
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/4.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Selina" />
                                    </li>
                                </ul>
                            </li>
                            <li class="list-group-item todo-item" data-role="task">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck1" />
                                    <label class="form-check-label w-100 mb-0 todo-label"
                                        for="customCheck1">
                                        <span class="todo-desc fw-normal">Lorem Ipsum is simply dummy text
                                            of the
                                            printing</span><span
                                            class="badge rounded-pill bg-primary float-end">1 week
                                        </span>
                                    </label>
                                </div>
                                <div class="item-date">26 jun 2021</div>
                            </li>
                            <li class="list-group-item todo-item" data-role="task">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck2" />
                                    <label class="form-check-label w-100 mb-0 todo-label"
                                        for="customCheck2">
                                        <span class="todo-desc fw-normal">Give Purchase report to</span>
                                        <span class="badge rounded-pill bg-info float-end">Yesterday</span>
                                    </label>
                                </div>
                                <ul class="list-style-none assignedto">
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/3.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Priyanka" />
                                    </li>
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/4.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Selina" />
                                    </li>
                                </ul>
                            </li>
                            <li class="list-group-item todo-item" data-role="task">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck3" />
                                    <label class="form-check-label w-100 mb-0 todo-label"
                                        for="customCheck3">
                                        <span class="todo-desc fw-normal">Lorem Ipsum is simply dummy text
                                            of the printing
                                        </span>
                                        <span class="badge rounded-pill bg-warning float-end">2
                                            weeks</span>
                                    </label>
                                </div>
                                <div class="item-date">26 jun 2021</div>
                            </li>
                            <li class="list-group-item todo-item" data-role="task">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheck4" />
                                    <label class="form-check-label w-100 mb-0 todo-label"
                                        for="customCheck4">
                                        <span class="todo-desc fw-normal">Give Purchase report to</span>
                                        <span class="badge rounded-pill bg-info float-end">Yesterday</span>
                                    </label>
                                </div>
                                <ul class="list-style-none assignedto">
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/3.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Priyanka" />
                                    </li>
                                    <li class="assignee">
                                        <img class="rounded-circle" width="40"
                                            src="{{ asset('Admin/assets/images/users/4.jpg') }}"
                                            alt="user" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Selina" />
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- card -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-0">Progress Box</h4>
                    <div class="mt-3">
                        <div class="d-flex no-block align-items-center">
                            <span>81% Clicks</span>
                            <div class="ms-auto">
                                <span>125</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped" role="progressbar"
                                style="width: 81%" aria-valuenow="10" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex no-block align-items-center mt-4">
                            <span>72% Uniquie Clicks</span>
                            <div class="ms-auto">
                                <span>120</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-success" role="progressbar"
                                style="width: 72%" aria-valuenow="25" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex no-block align-items-center mt-4">
                            <span>53% Impressions</span>
                            <div class="ms-auto">
                                <span>785</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-info" role="progressbar"
                                style="width: 53%" aria-valuenow="50" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex no-block align-items-center mt-4">
                            <span>3% Online Users</span>
                            <div class="ms-auto">
                                <span>8</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped bg-danger" role="progressbar"
                                style="width: 3%" aria-valuenow="75" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- card new -->

        </div>
        <!-- column -->

        <div class="col-lg-6">
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Chat Option</h4>
                    <div class="chat-box scrollable" style="height: 475px">
                        <!--chat Row -->
                        <ul class="chat-list">
                            <!--chat Row -->
                            <li class="chat-item">
                                <div class="chat-img">
                                    <img src="{{ asset('Admin/assets/images/users/1.jpg') }}"
                                        alt="user" />
                                </div>
                                <div class="chat-content">
                                    <h6 class="font-medium">James Anderson</h6>
                                    <div class="box bg-light-info">
                                        Lorem Ipsum is simply dummy text of the printing
                                        &amp; type setting industry.
                                    </div>
                                </div>
                                <div class="chat-time">10:56 am</div>
                            </li>
                            <!--chat Row -->
                            <li class="chat-item">
                                <div class="chat-img">
                                    <img src="{{ asset('Admin/assets/images/users/2.jpg') }}"
                                        alt="user" />
                                </div>
                                <div class="chat-content">
                                    <h6 class="font-medium">Bianca Doe</h6>
                                    <div class="box bg-light-info">
                                        It’s Great opportunity to work.
                                    </div>
                                </div>
                                <div class="chat-time">10:57 am</div>
                            </li>
                            <!--chat Row -->
                            <li class="odd chat-item">
                                <div class="chat-content">
                                    <div class="box bg-light-inverse">
                                        I would love to join the team.
                                    </div>
                                    <br />
                                </div>
                            </li>
                            <!--chat Row -->
                            <li class="odd chat-item">
                                <div class="chat-content">
                                    <div class="box bg-light-inverse">
                                        Whats budget of the new project.
                                    </div>
                                    <br />
                                </div>
                                <div class="chat-time">10:59 am</div>
                            </li>
                            <!--chat Row -->
                            <li class="chat-item">
                                <div class="chat-img">
                                    <img src="{{ asset('Admin/assets/images/users/3.jpg') }}"
                                        alt="user" />
                                </div>
                                <div class="chat-content">
                                    <h6 class="font-medium">Angelina Rhodes</h6>
                                    <div class="box bg-light-info">
                                        Well we have good budget for the project
                                    </div>
                                </div>
                                <div class="chat-time">11:00 am</div>
                            </li>
                            <!--chat Row -->
                        </ul>
                    </div>
                </div>
                <div class="card-body border-top">
                    <div class="row">
                        <div class="col-9">
                            <div class="input-field mt-0 mb-0">
                                <textarea id="textarea1" placeholder="Type and enter" class="form-control border-0"></textarea>
                            </div>
                        </div>
                        <div class="col-3">
                            <a class="btn-circle btn-lg btn-cyan float-end text-white"
                                href="javascript:void(0)"><i class="mdi mdi-send fs-3"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- card -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Our partner (Box with Fix height)</h4>
                </div>
                <div class="comment-widgets scrollable" style="max-height: 130px">
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row mt-0">
                        <div class="p-2">
                            <img src="{{ asset('Admin/assets/images/users/1.jpg') }}" alt="user"
                                width="50" class="rounded-circle" />
                        </div>
                        <div class="comment-text w-100">
                            <h6 class="font-medium">James Anderson</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">April 14, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row">
                        <div class="p-2">
                            <img src="{{ asset('Admin/assets/images/users/4.jpg') }}" alt="user"
                                width="50" class="rounded-circle" />
                        </div>
                        <div class="comment-text active w-100">
                            <h6 class="font-medium">Michael Jorden</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">May 10, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Comment Row -->
                    <div class="d-flex flex-row comment-row">
                        <div class="p-2">
                            <img src="{{ asset('Admin/assets/images/users/5.jpg') }}" alt="user"
                                width="50" class="rounded-circle" />
                        </div>
                        <div class="comment-text w-100">
                            <h6 class="font-medium">Johnathan Doeting</h6>
                            <span class="mb-3 d-block">Lorem Ipsum is simply dummy text of the printing and
                                type setting industry.
                            </span>
                            <div class="comment-footer">
                                <span class="text-muted float-end">August 1, 2021</span>
                                <button type="button" class="btn btn-cyan btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-success btn-sm text-white">
                                    Publish
                                </button>
                                <button type="button" class="btn btn-danger btn-sm text-white">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-0">News Updates</h4>
                </div>
                <ul class="list-style-none">
                    <li class="d-flex no-block card-body">
                        <i class="mdi mdi-check-circle fs-4 w-30px mt-1"></i>
                        <div>
                            <a href="#" class="mb-0 font-medium p-0">Lorem ipsum dolor sit amet,
                                consectetur adipiscing
                                elit.</a>
                            <span class="text-muted">dolor sit amet, consectetur adipiscing</span>
                        </div>
                        <div class="ms-auto">
                            <div class="tetx-right">
                                <h5 class="text-muted mb-0">20</h5>
                                <span class="text-muted font-16">Jan</span>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex no-block card-body border-top">
                        <i class="mdi mdi-gift fs-4 w-30px mt-1"></i>
                        <div>
                            <a href="#" class="mb-0 font-medium p-0">Congratulation Maruti, Happy
                                Birthday</a>
                            <span class="text-muted">many many happy returns of the day</span>
                        </div>
                        <div class="ms-auto">
                            <div class="tetx-right">
                                <h5 class="text-muted mb-0">11</h5>
                                <span class="text-muted font-16">Jan</span>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex no-block card-body border-top">
                        <i class="mdi mdi-plus fs-4 w-30px mt-1"></i>
                        <div>
                            <a href="#" class="mb-0 font-medium p-0">Maruti is a Responsive Admin
                                theme</a>
                            <span class="text-muted">But already everything was solved. It will ...</span>
                        </div>
                        <div class="ms-auto">
                            <div class="tetx-right">
                                <h5 class="text-muted mb-0">19</h5>
                                <span class="text-muted font-16">Jan</span>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex no-block card-body border-top">
                        <i class="mdi mdi-leaf fs-4 w-30px mt-1"></i>
                        <div>
                            <a href="#" class="mb-0 font-medium p-0">Envato approved Maruti Admin
                                template</a>
                            <span class="text-muted">i am very happy to approved by TF</span>
                        </div>
                        <div class="ms-auto">
                            <div class="tetx-right">
                                <h5 class="text-muted mb-0">20</h5>
                                <span class="text-muted font-16">Jan</span>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex no-block card-body border-top">
                        <i class="mdi mdi-comment-question-outline fs-4 w-30px mt-1"></i>
                        <div>
                            <a href="#" class="mb-0 font-medium p-0">
                                I am alwayse here if you have any question</a>
                            <span class="text-muted">we glad that you choose our template</span>
                        </div>
                        <div class="ms-auto">
                            <div class="tetx-right">
                                <h5 class="text-muted mb-0">15</h5>
                                <span class="text-muted font-16">Jan</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

        </div>
    </div> --}}

    <!-- Recent comment and chats -->

</div>
<footer class="footer text-center">
    All Rights Reserved by Matrix-admin. Designed and Developed by
    <a href="https://www.wrappixel.com">WrapPixel</a>.
</footer>
@endsection
