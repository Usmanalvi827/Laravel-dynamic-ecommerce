<?php

namespace App\Services;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemService
{
    public function dataInsert(Request $request)
{
    $request->validate([
        'firstName' => 'required',
        'lastName' => 'required',
        'country' => 'required',
        'address' => 'required',
        'zipcode' => 'required',
        'number' => 'required|digits:11',
        'email' => 'required|email',
        'pick' => 'required',
    ]);

    $order = Order::create([
        'firstname' => $request->firstName,
        'lastname' => $request->lastName,
        'country' => $request->country,
        'address' => $request->address,
        'zipcode' => $request->zipcode,
        'phonenumber' => $request->number,
        'email' => $request->email,
        'payment_type' => $request->pick,
        'status' => 'pending',
    ]);

    foreach (session('cart') as $productId => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'quantity' => $item['quantity'],
            'price' => $item['price'],
'customer_name' => $request->firstName . ' ' . $request->lastName, // 👈 Added line
        ]);
    }

    session()->forget('cart');

    return redirect()->route('checkout')->with('message', 'Order placed successfully!');
}

public function getAllData()
{
return Order::all();
}

public function orderiddata($id)
{
 return OrderItem::where('order_id',$id)->get();

}




}
