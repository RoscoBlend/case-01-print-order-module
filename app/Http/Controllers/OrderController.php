<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Показать историю заказов текущего пользователя.
     */
        public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Показать форму создания заказа.
     */
    public function create()
    {
        return view('orders.create');
    }

    /**
     * Сохранить новый заказ.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'format' => ['required', 'string', 'max:100'],
            'material' => ['required', 'string', 'max:255'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'layout' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png,zip',
                'max:10240',
            ],
        ]);

        $layoutPath = null;

        if ($request->hasFile('layout')) {
            $layoutPath = $request
                ->file('layout')
                ->store('order-layouts', 'public');
        }

        Order::create([
            'user_id' => Auth::id(),
            'product_type' => $validated['product_type'],
            'quantity' => $validated['quantity'],
            'format' => $validated['format'],
            'material' => $validated['material'],
            'layout_path' => $layoutPath,
            'comment' => $validated['comment'] ?? null,
            'status' => 'new',
        ]);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Заказ успешно создан.');
    }
    public function updateStatus(Request $request, Order $order)
{
    if ($order->user_id !== $request->user()->id) {
        abort(403);
    }

    $validated = $request->validate([
        'status' => [
            'required',
            'in:new,in_progress,ready,cancelled',
        ],
    ]);

    $order->update([
        'status' => $validated['status'],
    ]);

    return redirect()
        ->route('orders.index')
        ->with('success', 'Статус заказа обновлён.');
}
}
