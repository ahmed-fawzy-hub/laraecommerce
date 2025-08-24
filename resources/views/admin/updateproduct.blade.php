@extends('admin.maindesign')

@section('add_product')

@if (session('product_update_message'))
<div class="alert alert-success">
    {{ session('product_update_message') }}
</div>
@endif

<div class="container-fluid">
    <form action="{{ route('admin.postupdateproduct', $product->id) }}" method="POST" enctype="multipart/form-data" class="w-50">
        @csrf
        
        <div class="form-group mb-3">
            <label for="product_title">Product Title</label>
            <input type="text" id="product_title" name="product_title" value="{{ $product->product_title }}" class="form-control" placeholder="Enter product title">
        </div>

        <div class="form-group mb-3">
            <label for="product_description">Product Description</label>
            <textarea id="product_description" name="product_description" value="{{ $product->product_description }}" class="form-control" rows="4" placeholder="Enter product description">
                {{ $product->product_description }}
            </textarea>
        </div>

        <div class="form-group mb-3">
            <label for="product_quantity">Product Quantity</label>
            <input type="number" id="product_quantity" name="product_quantity" value="{{ $product->product_quantity }}" class="form-control" placeholder="Enter product quantity">
        </div>

        <div class="form-group mb-3">
            <label for="product_price">Product Price</label>
            <input type="number" step="0.01" id="product_price" name="product_prices" value="{{ $product->product_prices }}" class="form-control" placeholder="Enter product price">
        </div>

        <div class="form-group mb-3">
            <img src="{{ asset('products/' . $product->product_image) }}" alt="Product Image" style="width: 100px; ">
            <label>Old Image</label>
            <input type="file" id="product_image" name="product_image" class="form-control"><label>New Image</label>
        </div>

        <div class="form-group mb-3">
            
            <select id="product_category" name="product_category" class="form-control">
                <option value="{{ $product->product_category }}">{{ $product->product_category }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->category }}">{{ $category->category }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

@endsection
