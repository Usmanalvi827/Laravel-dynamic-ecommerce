<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Services\OrderItemService;
use App\Models\Invoice;

class OrderItemsController extends Controller
{
    //
    public function index()
    {
        $orderItems = OrderItem::with('order')->get();
        return view('Backend.admin-pages.ordersitemslist', compact('orderItems'));
    }

    public function getAllData()
    {
        $orders = new OrderItemService;
        $orders_data = $orders->getAllData();
        return  view("Backend.admin-pages.orders", compact("orders_data"));
    }

    public function ordersdata($id)
    {
        $orders = new OrderItemService;
        $orders_data = $orders->orderiddata($id);
        // dd($orders_data);
        return view("Backend.admin-pages.orders-items", compact("orders_data"));
    }

    public function dataInsert(Request $request)
    {
        $orderItems = new OrderItemService();
        $orderItems->dataInsert($request);
        return redirect()->back()->with("message", "Check Out Done");
    }


    public function ordersStatus($id)
    {
        $orderStatus = Order::findOrFail($id);
        // dd($orderStatus->status);
        if ($orderStatus->status === "pending") {
            $orderStatus->status = "dispatched";

            // @dd($orderStatus->status);
        } else {
            $orderStatus->status = "pending";

            // @dd($orderStatus->status);
        }
        $orderStatus->save();
        return redirect()->back();
    }





}
