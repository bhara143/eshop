<?php

namespace App\Http\Controllers\Front;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;


class CheckoutController extends Controller
{
    public function index()
    {
        $cartitems = Cart::where('user_id', Auth::id())->get();
        return view('frontend.checkout', compact('cartitems'));
    }

    public function placeorder(Request $request)
    {
       $request->validate([
        'fname'    => 'required|string|max:255',
        'lname'    => 'required|string|max:255',
        'email'    => 'required|email',
        'phone'    => 'required|digits:10',
        'address1' => 'required|string|max:255',
        'address2' => 'nullable|string|max:255',
        'city'     => 'required|string|max:255',
        'state'    => 'required|string|max:255',
        'country'  => 'required|string|max:255',
        'pincode'  => 'required|digits:6',
    ],[
        'fname.required' => 'First Name is required',
        'lname.required' => 'Last Name is required',
        'email.required' => 'Email is required',
        'phone.required' => 'Phone is required',
        'address1.required' => 'Address is required',
        'city.required' => 'City is required',
        'state.required' => 'State is required',
        'country.required' => 'Country is required',
        'pincode.required' => 'Pincode is required',
    ]);
        $order = new Order();
        $order->user_id = Auth::id();
        $order->fname = $request->input('fname');
        $order->lname = $request->input('lname');
        $order->email = $request->input('email');
        $order->phone = $request->input('phone');
        $order->address1 = $request->input('address1');
        $order->address2 = $request->input('address2');
        $order->city = $request->input('city');
        $order->state = $request->input('state');
        $order->country = $request->input('country');
        $order->pincode = $request->input('pincode');

        //total calculate the total price
        $total = 0;

        $cartitems_total = Cart::where('user_id', Auth::id())->get();

        foreach ($cartitems_total as $prod) 
        {
            $total += ($prod->products->selling_price * $prod->prod_qty);
        }

        $order->total_price = $total;

        $order->tracking_no = 'bharat' . rand(1111, 9999);
        $order->save();

        $cartitems = Cart::where('user_id', Auth::id())->get();
        foreach ($cartitems as $items) {
            OrderItem::create([
                'order_id' => $order->id,
                'prod_id' => $items->prod_id,
                'qty' => $items->prod_qty,
                'price' => $items->products->selling_price,

            ]);
            $prod = Product::where('id', $items->prod_id)->first();
            $prod->qty = $prod->qty - $items->prod_qty;
            $prod->update();
        }

        if (Auth::user()->address1 == NULL) {


            $user = User::where('id', Auth::id())->first();
            $user->name = $request->input('fname');
            $user->lname = $request->input('lname');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            $user->address1 = $request->input('address1');
            $user->address2 = $request->input('address2');
            $user->city = $request->input('city');
            $user->state = $request->input('state');
            $user->country = $request->input('country');
            $user->pincode = $request->input('pincode');
            $user->update();
        }
        $cartitems = Cart::where('user_id', Auth::id())->get();
        Cart::destroy($cartitems);
        return redirect('/')->with('status', "Order Placed Successfully");
    }
}
