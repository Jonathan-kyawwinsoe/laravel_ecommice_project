@extends('admin.layout.layout')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Payment Method</h1>
        </div>

        <div class="">
            <div class="row">
                <div class="col-4 offset-4">
                    <div class="card">
                        <div class="card-title">
                            <a href="{{ route('payment.list') }}"
                                class="btn btn-sm bg-dark text-white rounded shadow-sm mt-2 mx-2">Back</a>
                        </div>
                        <div class="card-body shadow">
                            <form action="{{ route('payment.update', $paymentMethod->id) }}" method="post"
                                class="p-3 rounded">
                                @csrf
                                <input type="text" name="accountName"
                                    value="{{ old('accountName', $paymentMethod->account_name) }}"
                                    class=" form-control @error('accountName') is-invalid @enderror  mt-4"
                                    placeholder="Account Name...">
                                @error('accountName')
                                    <small class=" invalid-feedback">{{ $message }}</small>
                                @enderror
                                <input type="text" name="accountNumber"
                                    value="{{ old('accountNumber', $paymentMethod->account_number) }}"
                                    class=" form-control @error('accountNumber') is-invalid @enderror mt-4"
                                    placeholder="Account Number...">
                                @error('accountNumber')
                                    <small class=" invalid-feedback">{{ $message }}</small>
                                @enderror
                                <input type="text" name="type" value="{{ old('type', $paymentMethod->type) }}"
                                    class=" form-control @error('type') is-invalid @enderror mt-4" placeholder="Type...">
                                @error('type')
                                    <small class=" invalid-feedback">{{ $message }}</small>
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
