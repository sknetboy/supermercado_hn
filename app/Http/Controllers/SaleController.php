<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->withErrors('El carrito está vacío');
        }

        return DB::transaction(function () use ($cart) {
            // Verificar stock
            foreach ($cart as $line) {
                $p = Product::lockForUpdate()->find($line['product_id']);
                if (!$p)
                    throw new \Exception('Producto no encontrado');
                if ($p->stock < $line['qty']) {
                    throw ValidationException::withMessages([
                        'stock' => "Stock insuficiente para {$p->name}"
                    ]);
                }
            }

            // Calcular totales
            $subtotal = 0;
            $tax_total = 0;
            foreach ($cart as $line) {
                $line_sub = $line['price'] * $line['qty'];
                $line_tax = round($line_sub * ($line['tax_rate'] / 100), 2);
                $subtotal += $line_sub;
                $tax_total += $line_tax;
            }
            $sale = Sale::create([
                'subtotal' => $subtotal,
                'tax_total' => $tax_total,
                'total' => $subtotal + $tax_total,
            ]);

            // Crear ítems y descontar stock
            foreach ($cart as $line) {
                $p = Product::lockForUpdate()->find($line['product_id']);
                $line_sub = $line['price'] * $line['qty'];
                $line_tax = round($line_sub * ($line['tax_rate'] / 100), 2);
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $p->id,
                    'qty' => $line['qty'],
                    'price' => $line['price'],
                    'tax_rate' => $line['tax_rate'],
                    'subtotal' => $line_sub,
                    'tax_amount' => $line_tax,
                    'total' => $line_sub + $line_tax,
                ]);
                $p->decrement('stock', $line['qty']);
            }

            session()->forget('cart');
            return redirect()->route('products.index')->with('ok', "Venta #{$sale->id} registrada");
        });
    }
}

