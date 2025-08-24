<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Stripe\Charge;
use Stripe\Stripe;

class UserController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index()
    {
        if (Auth::check() && Auth::user()->user_type === 'user') {

            return view('dashboard');
        } elseif (Auth::user()->user_type === 'admin') {
            return view('admin.dashboard');
        }
    }

    public function home()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }

        $products = Product::latest()->take(2)->get();
        return view('index', compact('products', 'count'));
    }

    public function productDetails($id)
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $product = Product::findOrFail($id);
        return view('product_details', compact('product', 'count'));
    }

    public function allProducts()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('allproducts', compact('products', 'count'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $product_cart = new ProductCart();
        $product_cart->product_id = $product->id;
        $product_cart->user_id = Auth::user()->id;
        $product_cart->save();
        return redirect()->back()->with('cart_message', 'Product Added to Cart Successfully');
    }

    public function cartProducts()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
            $cart = ProductCart::where('user_id', Auth::id())->get();
        } else {
            $count = '';
        }
        
        return view('viewcartproducts', compact('cart', 'count'));
    }

    public function deleteCartProducts($id){
        $cart_product = ProductCart::findOrFail($id);
        $cart_product->delete();
        return redirect()->back();
    }
    
    public function confirmOrder(Request $request){
        $cart_product_id=ProductCart::where('user_id', Auth::id())->get();
        $address=$request->receiver_address;
        $phone=$request->receiver_phone;
        foreach($cart_product_id as $cart_product){
            $order=new Order();
            $order->receiver_address=$address;
            $order->receiver_phone=$phone;
            $order->product_id=$cart_product->product_id;
            $order->user_id=Auth::id();
            $order->save();
        }
        $carts=ProductCart::where('user_id',Auth::id())->get();
        foreach($carts as $cart){
$cart_id=ProductCart::findOrFail($cart->id);
$cart_id->delete();
        }
        return redirect()->back()->with('order_message', 'Order Placed Successfully');
    }

    public function myOrders(){
        $orders=Order::where('user_id',Auth::id())->get();
        return view('viewmyorders',compact('orders'));
    }


     public function stripe($price)
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
            $cart = ProductCart::where('user_id', Auth::id())->get();
        } else {
            $count = '';
        }
        $price = $price;
        return view('stripe', compact('count', 'price'));
    }
      
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripePost(Request $request): RedirectResponse
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        Charge::create ([
                "amount" => 10 * 100,
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Test payment from itsolutionstuff.com." 
        ]);

$cart_product_id=ProductCart::where('user_id', Auth::id())->get();
        $address=$request->receiver_address;
        $phone=$request->receiver_phone;
        foreach($cart_product_id as $cart_product){
            $order=new Order();
            $order->receiver_address=$address;
            $order->receiver_phone=$phone;
            $order->product_id=$cart_product->product_id;
            $order->user_id=Auth::id();
            $order->payment_status='Paid';
            $order->save();
        }
        $carts=ProductCart::where('user_id',Auth::id())->get();
        foreach($carts as $cart){
$cart_id=ProductCart::findOrFail($cart->id);
$cart_id->delete();
        }                
        return back()
                ->with('success', 'Payment successful!');
    }
}
