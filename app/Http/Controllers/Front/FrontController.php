<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class FrontController extends Controller
{
    public function index()
    {


        $feature_products=Product::where('trending','1')->get();
        $feature_category=Category::where('popular','1')->get();

         return view('frontend.index',['product'=>$feature_products],['category'=>$feature_category]);
    }

    public function category()
    {
        $category=Category::where('status','0')->get();
        return view('frontend.category',['category'=>$category]);
    }
    public function category_view($slug)
    {
       if(Category::where('slug',$slug)->exists())
       {
           $category=category::where('slug',$slug)->first();
           $product=product::where('cate_id',$category->id)->where('status','0')->get();
           return view('frontend.products.index',compact('category','product'));
               
       }
       else 
       {
          return redirect('/')->with('status','slug doest not avilable');
       }
    }

    public function productview($cate_slug,$prod_slug)
    {

        if(Category::where('slug',$cate_slug)->exists())
        {
        
        if(Product::where('slug',$prod_slug)->exists())
        {

          $product=Product::where('slug',$prod_slug)->first();
          return view('frontend.products.view',compact('product'));
        }
        else 
        {
           return redirect('/')->with('status','Product slug doest not avilable');
        }
     }
    else 
       {
          return redirect('/')->with('status','Category slug doest not avilable');
       }

    }
}
