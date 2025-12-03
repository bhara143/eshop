<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
          $data=Product::all();
         return view('admin.products.index',['product'=>$data]);
    }

    public function create()
    {
        $category=Category::all();
         return view('admin.products.add',['category'=>$category]);
    }
    public function insert(Request $request)
    {
          
        $product=new Product();
        if($request->hasFile('image'))
        {
      
                $file=$request->file('image');
                $ex= $file->getClientOriginalExtension();
                $filename=time().'.'.$ex;
                $file->move(public_path('upload/product'),$filename);
                $product->image=$filename;
        }
        $product->cate_id=$request->input('cate_id');
        $product->name=$request->input('name');
        $product->slug=$request->input('slug');
        $product->description=$request->input('description');
        $product->small_description=$request->input('small_description');
        $product->original_price=$request->input('original_price');
        $product->selling_price=$request->input('selling_price');
        $product->status=$request->input('status')==true ? '1':'0';
        $product->trending=$request->input('trending')==true ? '1':'0';
        $product->qty=$request->input('qty');
        $product->tax=$request->input('tax');
        $product->meta_title=$request->input('meta_title');
        $product->meta_keywords=$request->input('meta_keywords');
        $product->meta_description=$request->input('meta_description');
        $product->save();
        return redirect('products')->with('status','Product Saved Successfully');

    }
    public function edit($id)
    {  
         $product=Product::find($id);
         return view('admin.products.edit',['prod'=>$product]);
    }

    public function update_product(Request $request, $id)
    {
        $product=Product::find($request->id);
        if($request->hasFile('image'))
        {
          
            $file=$request->file('image');
            $ext=$file->getClientOriginalExtension();
            $filename=time().'.'.$ext;
            $file->move('upload/product/',$filename);
            $product->image=$filename;      
        }
        $product->name=$request->input('name');
        $product->slug=$request->input('slug');
        $product->description=$request->input('description');
        $product->small_description=$request->input('small_description');
        $product->original_price=$request->input('original_price');
        $product->selling_price=$request->input('selling_price');
        $product->status=$request->status==true?'1':'0';
        $product->trending=$request->trending==true?1:0;
        $product->qty=$request->input('qty');
        $product->tax=$request->input('tax');
        $product->meta_title=$request->input('meta_title');
        $product->meta_keywords=$request->input('meta_keywords');
        $product->meta_description=$request->input('meta_description');
        $product->save();
        return redirect('products')->with('status','Product Updated Successfully');
    }

    public function delete($id)
    {

        $product=Product::find($id);
        $product->delete();
        
        return redirect('products')->with('status','Product Deleted Successfully');
    }


}
