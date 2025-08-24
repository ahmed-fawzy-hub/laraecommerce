@extends('maindesign')

@section('viewcart_products')
<div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
    
<table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 12px; text-align: left; border_bottom: 1px solid #ddd;">Product Title</th>
            <th style="padding: 12px; text-align: left; border_bottom: 1px solid #ddd;">Product Price</th>
            <th style="padding: 12px; text-align: left; border_bottom: 1px solid #ddd;">Product Image</th>
            <th style="padding: 12px; text-align: left; border_bottom: 1px solid #ddd;">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            $price = 0;
        @endphp
        @foreach ($cart as $cart_product)
        <tr>
            <td style="padding: 12px; ">{{ $cart_product->product->product_title }}</td>
            <td style="padding: 12px; ">{{ $cart_product->product->product_prices }}</td>
            <td style="padding: 12px; "><img src="{{ asset('products/' . $cart_product->product->product_image) }}" alt="Product Image" style="width: 150px; "></td>
            <td style="padding: 12px; "><a style="padding: 10px; background-color: red; color: white;" 
                href="{{ route('removecartproducts', $cart_product->id) }}" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
            </td>
            
        </tr>
        @php
            $price += $cart_product->product->product_prices;
        @endphp
        @endforeach
        <tr style="border-bottom: 1px solid #ddd; background-color: gray;">
            <td style="padding: 12px; ">Total Price:</td>
            <td style="padding: 12px; ">${{ $price }}</td>
            <td style="padding: 12px; "></td>
            <td style="padding: 12px; "></td>
        </tr>
    </tbody>
</table>
@if (session('order_message'))
    
<div style="border: 1px solid blue; color:white; border-radius: 4px rounded; padding: 10px; margin-bottom: 10px;  background-color: blue;">
    {{ session('order_message') }}
</div>
@endif

<form action="{{ route('confirm_order') }}" method="POST" style="margin-top: 20px;">
        @csrf
        <input type="text" name="receiver_address" placeholder="Enter Your Address" required><br><br><br>
        <input type="text" name="receiver_phone" placeholder="Enter Your Phone Number" required><br><br><br>
        <input class="btn btn-primary" type="submit" name="submit" value="confirm order"><br><br><br>
        
              <a href="{{ route('stripe',  $price) }}" 
   style="background-color: #72d8cfff; padding: 12px; border-radius: 12px;">
   Pay Now
</a>

</div>
@endsection