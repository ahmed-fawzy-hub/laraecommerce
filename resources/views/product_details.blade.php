@extends('maindesign')

@section('product_details')
@if (session('cart_message'))
    <div style="border: 1px solid blue; color:white; border-radius: 4px rounded; padding: 10px; margin-bottom: 10px;  background-color: green;">
        {{ session('cart_message') }}
    </div>
@endif
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">{{ $product->product_title }}</h3>
        </div>
        <div class="card-body">
            <div class="row">

                <!-- صورة المنتج -->
                <div class="col-md-4 text-center">
                    <img src="{{ asset('products/' . $product->product_image) }}" 
                         alt="{{ $product->product_title }}" 
                         class="img-fluid rounded border" style="max-height: 300px;">
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-8">
                    <p><strong>Description:</strong> {{ $product->product_description }}</p>
                    <p><strong>Price:</strong> ${{ $product->product_prices }}</p>
                    <p><strong>Quantity:</strong> {{ $product->product_quantity }}</p>
                    <p><strong>Category:</strong> {{ $product->product_category }}</p>
                </div>
            </div>
        </div>

        <!-- زر رجوع و زر إضافة للسلة -->
        <div class="card-footer d-flex justify-content-between">
    <a href="{{ route('index') }}" class="btn btn-secondary">Back</a>

    <a href="{{ route('add_to_cart', $product->id) }}" style="background-color: #72a5d8ff; padding: 12px; border-radius: 12px;">
                Add to Cart
              </a>

              <a href="{{ route('stripe', $product->product_prices )}}" style="background-color: #72d8cfff; padding: 12px; border-radius: 12px;">
                Pay Now
              </a>
</div>

    </div>
</div>
@endsection
