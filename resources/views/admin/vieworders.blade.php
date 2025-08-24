@extends('admin.maindesign')

@section('view_orders')
    <table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">customer Name</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Address</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Phone</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Price</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Image</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Status</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px; ">{{ $order->user->name}}</td>
                    <td style="padding: 12px; ">{{ $order->receiver_address }}</td>
                    <td style="padding: 12px; ">{{ $order->receiver_phone }}</td>
                    <td style="padding: 12px; ">{{ $order->products->product_title }}</td>
                    <td style="padding: 12px; ">{{ $order->products->product_prices }}</td>
                    <td style="padding: 12px; "><img src="{{ asset('products/' . $order->products->product_image) }}"
                            alt="Product Image" style="width: 150px; "></td>
                    <td style="padding: 12px; ">
                        <form action="{{ route('admin.change_status', $order->id) }}" method="POST">
                            @csrf
                            <select name="status" id="status">
                                <option value=" {{ $order->status}}">{{ $order->status }}</option>
                                <option value="delivered">Delivered</option>
                                <option value="pending">pending</option>
                            </select>
                            <input type="submit" name="submit" value="submit" onclick="return confirm('Are you sure?')">
                        </form>
                    </td>
                    <td style="padding: 12px; ">
                        <a href="{{ route('admin.downloadpdf', $order->id) }}" class="btn btn-primary">Downnload PDF</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection