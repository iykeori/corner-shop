<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// The cart is a list in the visitor's session: product id => how many.
// Sessions are kept in the database, so every copy of the app sees the same cart
class CartController extends Controller
{
    private function lines()
    {
        $cart = session('cart', []);

        return DB::table('products')->whereIn('id', array_keys($cart))->orderBy('id')->get()
            ->each(fn ($p) => $p->amount = $cart[$p->id]);
    }

    public function show()
    {
        $lines = $this->lines();

        return view('cart', [
            'lines' => $lines,
            'total' => $lines->sum(fn ($p) => $p->price_cents * $p->amount),
        ]);
    }

    // Sets how many of a product are in the cart. "add" puts them on top of what's there
    public function update(Request $request)
    {
        $data = $request->validate([
            'product' => 'required|integer|exists:products,id',
            'amount' => 'required|integer|min:0|max:20',
            'add' => 'boolean',
        ]);

        $cart = session('cart', []);
        $amount = (int) $data['amount'] + (($data['add'] ?? false) ? ($cart[$data['product']] ?? 0) : 0);
        $cart[$data['product']] = min($amount, 20);
        session(['cart' => array_filter($cart)]);

        return redirect()->route('cart');
    }

    // Writes the order down and takes the products off the shelf. Nothing is paid or sent
    public function checkout(Request $request)
    {
        $name = $request->validate(['name' => 'required|string|max:60'])['name'];
        $lines = $this->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart');
        }

        $code = Str::lower(Str::random(20));

        // All or nothing: if one product runs out, no part of the order is saved
        DB::transaction(function () use ($lines, $name, $code) {
            foreach ($lines as $p) {
                $taken = DB::table('products')->where('id', $p->id)->where('stock', '>=', $p->amount)
                    ->decrement('stock', $p->amount);
                if (! $taken) {
                    throw ValidationException::withMessages([
                        'stock' => "Sorry, there isn't enough left of: $p->name.",
                    ])->redirectTo(route('cart'));
                }
            }

            $order = DB::table('orders')->insertGetId([
                'code' => $code,
                'customer_name' => $name,
                'total_cents' => $lines->sum(fn ($p) => $p->price_cents * $p->amount),
                'created_at' => now(),
            ]);
            DB::table('order_items')->insert($lines->map(fn ($p) => [
                'order_id' => $order,
                'product_name' => $p->name,
                'price_cents' => $p->price_cents,
                'amount' => $p->amount,
            ])->all());
        });

        session()->forget('cart');

        return redirect()->route('order', $code);
    }

    public function order(string $code)
    {
        $order = DB::table('orders')->where('code', $code)->first();
        abort_unless($order, 404);

        return view('order', [
            'order' => $order,
            'items' => DB::table('order_items')->where('order_id', $order->id)->orderBy('id')->get(),
        ]);
    }
}
