@extends('user.layout.master')

@section('content')
    <div class="container-fluid pt-5 mt-5">



        <a href="{{ route('user.ListPage') }}" class="btn btn-primary mx-3">Back</a>



        <!-- DataTales Example -->
        <div class="card shadow mb-4 col">
            <div class="card-header py-3">
                <div class="">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-primary">Your Profile (
                            <span class="text-danger">{{ Auth::user()->role }}</span> )
                        </h6>

                    </div>
                </div>
                <form action="{{ route('user.profile.update') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-3">

                                <img class="img-profile img-thumbnail" id="output"
                                    src="{{ asset(Auth::user()->profile != null ? 'profile/' . Auth::user()->profile : 'default/download.png') }}">
                                <input type="file" accept="image/*" name="image" id="output"
                                    class="form-control mt-1 w-75" onchange="loadFile(event)">

                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Name</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror "
                                                placeholder="Name..." value="{{ Auth::user()->name }}">
                                            @error('name')
                                                <small class=" invalid-feedback">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Email</label>
                                            <input type="text" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ Auth::user()->email }}" placeholder="Email...">
                                            @error('email')
                                                <small class=" invalid-feedback">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Phone</label>
                                            <input type="text" name="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                value="{{ Auth::user()->phone }}" placeholder="09xxxxxx">
                                            @error('phone')
                                                <small class=" invalid-feedback">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Address</label>
                                            <input type="text" name="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                value="{{ Auth::user()->address }}" placeholder="Address">
                                            @error('address')
                                                <small class=" invalid-feedback">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <a href="{{ route('userProfile.changePasswordPage') }}"class="btn btn-primary mx-3">Change
                                        Password</a>
                                </div>

                                <input type="submit" value="Update" class="btn btn-primary mt-3">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <!-- /.container-fluid -->
    @endsection
