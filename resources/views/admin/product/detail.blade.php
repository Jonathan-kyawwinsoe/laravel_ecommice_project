@extends('admin.layout.layout')

@section('content')
    <div class="container-fluid">


        <a href="{{ route('product.list') }}" class=" text-black m-3"> <i class="fa-solid fa-arrow-left-long"></i> Back</a>

        <!-- DataTales Example -->
        <di class="row">
            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Photo :</div>
                        <div class="col-7">
                            <img src="{{ asset('productImage/' . $products->image) }}"
                                class=" img-thumbnail rounded shadow-sm" style="width:100px" alt="">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Name :</div>
                        <div class="col-7">{{ $products->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Price :</div>
                        <div class="col-7">{{ $products->price }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Category :</div>
                        <div class="col-7">{{ $products->category_name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Stock :</div>
                        <div class="col-7">{{ $products->stock }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Desciption :</div>
                        <div class="col-7">{{ $products->description }}</div>
                    </div>
                </div>
            </div>
    </div>
    </div>
@endsection
