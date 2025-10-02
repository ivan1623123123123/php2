<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category; // ← Для шаблона
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items'])->latest()->paginate(10);
        $categories = Category::all(); // ← Для шаблона
        return view('admin.orders.index', compact('orders', 'categories'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        $categories = Category::all(); // ← Для шаблона
        return view('admin.orders.show', compact('order', 'categories'));
    }

    public function edit(Order $order)
    {
        $categories = Category::all(); // ← Для шаблона
        return view('admin.orders.edit', compact('order', 'categories'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:new,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.index')->with('success', 'Статус заказа обновлён!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Заказ удалён!');
    }
}