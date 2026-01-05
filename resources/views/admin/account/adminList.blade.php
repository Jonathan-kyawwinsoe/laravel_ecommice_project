@extends('admin.layout.layout')

@section('content')
    <div class="container">
        <div class=" d-flex justify-content-between my-2">
            <a href="{{ route('account.userList') }}"> <button class=" btn btn-sm btn-secondary"> User List</button> </a>
            <div class="">
                <form action="{{ route('account.adminList') }}" method="get">

                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ old('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-hover shadow-sm ">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th>Platform</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($admin as $item)
                            <tr>
                                <td><img class="img-profile img-thumbnail w-50 "
                                        src="{{ asset($item->profile != null ? 'profile/' . $item->profile : 'default/download.png') }}">
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{!! $item->address == null
                                    ? '<span class="text-danger"><i class="fa-solid fa-ban"></i>NO Data</span>'
                                    : $item->address !!}</td>
                                <td>{!! $item->phone == null
                                    ? '<span class="text-danger"><i class="fa-solid fa-ban"></i>NO Data</span>'
                                    : $item->phone !!}</td>
                                <td><span
                                        class="btn btn-sm bg-danger text-white rounded shadow-sm">{{ ucfirst($item->role) }}</span>
                                </td>

                                <td>{{ $item->created_at->format('d-M-Y') }}</td>
                                <td>
                                    @if ($item->provider == 'simple')
                                        <span class="btn btn-sm bg-success text-white rounded shadow-sm"><i
                                                class="fa-solid fa-registered"></i></span>
                                    @endif
                                    @if ($item->provider == 'google')
                                        <span class="btn btn-sm bg-danger text-white rounded shadow-sm"><i
                                                class="fa-brands fa-google"></i></span>
                                    @endif
                                    @if ($item->provider == 'github')
                                        <span class="btn btn-sm bg-primary text-white rounded shadow-sm"><i
                                                class="fa-brands fa-github"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>

                                    @if ($item->role != 'super_admin')
                                        <button type="button" onclick="deleteProcess({{ $item->id }})"
                                            class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{ $admin->links() }}</span>

            </div>
        </div>
    </div>
@endsection
@section('js-script')
    <script>
        function deleteProcess($id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                    });

                    setInterval(() => {
                        location.href = '/admin/account/admin/delete/' + $id
                    }, 1000);
                }
            });
        }
    </script>
@endsection
