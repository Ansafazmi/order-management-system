<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:0',
        ]);

        // keep only items with qty > 0
        $items = collect($validated['items'])->filter(fn($i) => isset($i['qty']) && (int)$i['qty'] > 0)->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Please select at least one product with quantity greater than zero.']);
        }

        $userId = auth()->id();
        if (! $userId) {
            throw ValidationException::withMessages(['user' => 'You must be authenticated to place an order.']);
        }

        DB::transaction(function () use ($items, $userId) {
            $total = 0;

            // verify stock and reserve (lock rows)
            foreach ($items as $index => $it) {
                $product = Product::where('id', $it['id'])->lockForUpdate()->first();
                if (! $product) {
                    throw ValidationException::withMessages(["items.{$index}.id" => 'Product not found.']);
                }

                $qty = (int)$it['qty'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages(["items.{$index}.qty" => "Insufficient stock for {$product->name}. Available: {$product->stock}"]);
                }

                // Deduct stock
                $product->decrement('stock', $qty);

                $total += $product->price * $qty;
            }

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $total,
            ]);

            foreach ($items as $it) {
                $product = Product::find($it['id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => (int)$it['qty'],
                    'price' => $product->price,
                ]);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    public function create()
    {
        $products = Product::all();
        return view('orders.create', compact('products'));
    }

    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }
}
