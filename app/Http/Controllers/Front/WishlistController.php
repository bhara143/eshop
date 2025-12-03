<?php

namespace App\Http\Controllers\Front;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;


class WishlistController extends Controller
{
  

     public function index()
     { 
        $wishlist=Wishlist::where('user_id',Auth::id())->get();
         return view('frontend.wishlist',compact('wishlist'));
     }

     public function addwish(Request $request)
     {

        if(Auth::check())
         {
            $prod_id=$request->input('product_id');
             if(product::find($prod_id))
             {
                $wish=new Wishlist();
                $wish->prod_id=$prod_id;
                $wish->user_id=Auth::id();
                $wish->save();
                return response()->json(['status'=>'Product Added to Wishlists']);

             }else 
             {
                 return response()->json(['status'=>'Product Doest exists']);
             }
         }
         else
         {
             return response()->json(['status'=>'Login to continue']);
         }
     }


     public function deletewish(Request $request)
     {

        if(Auth::check())
        {
          
            $prod_id=$request->input('prod_id');
            if(Wishlist::where('prod_id',$prod_id)->where('user_id',Auth::id())->exists())
            {

                $cartItem=Wishlist::where('prod_id',$prod_id)->where('user_id',Auth::id())->first();
                $cartItem->delete();
                return response()->json(['status'=>"Product Deleted Successfull"]);

            }             
        
        }
        else
        {
              return response()->json(['status'=>'login to continue']);
        }
         
    }
         
         
     
}
