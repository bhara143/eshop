<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Wishlist;



class CartController extends Controller
{
    
    public function addtoproduct(Request $request)
   {
         
        $product_id=$request->input('product_id');
        $product_qty=$request->input('product_qty');

        if(Auth::check())
        {
                
            $prod_check=Product::where('id',$product_id)->first();
            if($prod_check)
            {
                if(Cart::where('prod_id',$product_id)->where('user_id',Auth::id())->exists())
                {
                     
                       return response()->json( ['status'=>$prod_check->name."already to cart"]);
                }
                else
                {
                 $cartItem=new Cart();
                 $cartItem->prod_id=$product_id;
                 $cartItem->user_id=Auth::id();
                 $cartItem->prod_qty=$product_qty;
                 $cartItem->save();
                 return response()->json(['status'=>$prod_check->name. "Added to cart"]);
            }   }

        }
        else
        {
              return response()->json(['status'=>'login to continue']);
        }
         
    }

    public function viewcart()
    {
        

          $cartItem=Cart::where('user_id',Auth::id())->get();
          return view('frontend.cart',compact('cartItem'));

    }
    public function updateproduct(Request $request)
    {

         $prod_id=$request->input('prod_id');
         $product_qty=$request->input('prod_qty');
         if(Auth::check())
         {

             if(Cart::where('prod_id',$prod_id)->where('user_id',Auth::id())->exists())
              {
                  $cart=Cart::where('prod_id',$prod_id)->where('user_id',Auth::Id())->first();
                  $cart->prod_qty=$product_qty;
                  $cart->update();
                return response()->json(['status'=>'Quantity Updated Successfully']);
              }
         }
            

    }
    public function deleteproduct(Request $request)
    {

        if(Auth::check())
        {
          
            $prod_id=$request->input('prod_id');
            if(Cart::where('prod_id',$prod_id)->where('user_id',Auth::id())->exists())
            {

                $cartItem=Cart::where('prod_id',$prod_id)->where('user_id',Auth::id())->first();
                $cartItem->delete();
                return response()->json(['status'=>"Product Deleted Successfull"]);

            }             
        
        }
        else
        {
              return response()->json(['status'=>'login to continue']);
        }
         
    }

    public function cartcount()
    {

          $cartcount=Cart::where('user_id',Auth::id())->count();
          return response()->json(['count'=>$cartcount]);
    }

    public function wishlistcount()
    {

        $wishcount=Wishlist::where('user_id',Auth::id())->count();
        return response()->json(['wishcount'=>$wishcount]);

    }
}
