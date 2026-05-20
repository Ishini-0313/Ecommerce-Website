@extends('layouts.app')

@section('content')
    <div class="row">
        @foreach($products as $product)
            <!-- <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('product_images/'.$product->product_image1) }}" class="card-img-top">

                    <div class="card-body">
                        <h5>{{ $product->product_title }}</h5>

                        <p>${{ $product->product_price }}</p>

                        <a href="/product/{{ $product->id }}" class="btn btn-primary">
                            View Details
                        </a>
                    </div>
                </div>
            </div> -->

            <div class='col-md-4 mb-2'>
                <div class='card'>
                    <img src="{{asset('product_images/'.$product->product_image1)}}" class='card-img-top' alt='$title '>
                    <div class='card-body'>
                        <h5 class='card-title'>{{$product->product_title}}</h5>
                        <p class='card-text'>{{$product->product_description}}</p>
                        <p class='card-text'>Price: {{$product->product_price}}/-</p>
                        <a href='index.php?add_to_cart=$id' class='btn btn-info'>Add to cart</a>
                        <a href='product_details.php?product_id=$id' class='btn btn-secondary'>View More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
