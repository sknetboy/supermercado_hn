<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $summary = $this->summary($cart);
        return view('cart.index', compact('cart','summary'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product' => ['required'], // id o barcode
            'qty' => ['required','integer','min:1'],
        ]);

        $product = Product::query()
            ->when(is_numeric($data['product']),
                fn($q) => $q->where('id', $data['product']),
                fn($q) => $q->where('barcode', $data['product']))
            ->firstOrFail();

        $cart = session('cart', []);
        $key = (string)$product->id;

        $line = $cart[$key] ?? [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'tax_rate' => $product->tax_rate,
            'qty' => 0,
        ];
        $line['qty'] += $data['qty'];

        $cart[$key] = $line;
        session(['cart' => $cart]);

        return back()->with('ok','Producto añadido');
    }

    public function remove(Request $request)
    {
        $id = (string)$request->validate(['product_id' => ['required','integer']])['product_id'];
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back()->with('ok','Producto removido');
    }

    protected function summary(array $cart): array
    {
        $subtotal = 0; $tax_total = 0; $total = 0;
        foreach ($cart as $line) {
            $line_sub = $line['price'] * $line['qty'];
            $line_tax = round($line_sub * ($line['tax_rate']/100), 2);
            $subtotal += $line_sub;
            $tax_total += $line_tax;
        }
        $total = $subtotal + $tax_total;
        return compact('subtotal','tax_total','total');
    }
}
