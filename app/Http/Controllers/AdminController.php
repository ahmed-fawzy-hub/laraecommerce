<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function addCategory(){
        return view('admin.addcategory');
    }

    public function postAddCategory(Request $request){
        $category = new Category();
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('category_message', 'Category Added Successfully');
    }

    public function viewCategory(){
        $categories = Category::all();
        return view('admin.viewcategory', compact('categories'));
    }

    public function updateCategory($id){
        $category = Category::findOrFail($id);
        return view('admin.updatecategory', compact('category'));
    }

    public function postUpdateCategory(Request $request, $id){
        $category = Category::findOrFail($id);
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('category_update_message', 'Category Updated Successfully');
    }

    public function deleteCategory($id){
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('deletecategory_message', 'Category Deleted Successfully');
    }


    //products methods


    public function addProduct(){
        $categories = Category::all();
        return view('admin.addproduct', compact('categories'));
    }

    public function postAddProduct(Request $request){
        $product = new Product();
        $product->product_title = $request->product_title;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_prices = $request->product_prices;
        $image = $request->product_image;
        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $product->product_image = $imagename;
        }
        $product->product_category = $request->product_category;
        $product->save();
        if($image && $product->save()){
            $request->product_image->move('products', $imagename);
        }
        return redirect()->back()->with('product_message', 'Product Added Successfully');
    }

    public function viewProduct(){
        $products = Product::paginate(2);
        return view('admin.viewproduct', compact('products'));
    }

    public function updateProduct($id){
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.updateproduct', compact('product', 'categories'));
    }

    public function postUpdateProduct(Request $request, $id){
        $product = Product::findOrFail($id);
        $product->product_title = $request->product_title;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_prices = $request->product_prices;
        $image = $request->product_image;
        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $product->product_image = $imagename;
        }
        $product->product_category = $request->product_category;
        $product->save();
        if($image && $product->save()){
            $request->product_image->move('products', $imagename);
        }
        return redirect()->back()->with('product_update_message', 'Product Updated Successfully');
    }

    public function deleteProduct($id){
        $product = Product::findOrFail($id);
        $image_path = public_path('products/' . $product->product_image);
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        $product->delete();
        return redirect()->back()->with('deleteproduct_message', 'Product Deleted Successfully');
    }

    public function searchProduct(Request $request){
        $search = $request->search;
        $products = Product::where('product_title', 'like', "%$search%")
        ->orWhere('product_description', 'like', "%$search%")
        ->orWhere('product_category', 'like', "%$search%")->paginate(2);
        return view('admin.viewproduct', compact('products'));
    }

    public function viewOrder(){
        $orders = Order::all();
        return view('admin.vieworders', compact('orders'));
    }

    public function changeStatus(Request $request,$id){
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back();
    }

    public function downloadPDF($id){
        $data = Order::findOrFail($id);
        $pdf = Pdf::loadView('admin.invoice', compact('data'));
        return $pdf->download('invoice.pdf');
    }
}
