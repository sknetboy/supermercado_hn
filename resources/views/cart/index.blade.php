@extends('layout')
@section('content')
    <h2>Carrito</h2>

    <form method="post" action="{{ route('cart.add') }}">
        @csrf
        <input name="product" placeholder="ID o Código de barras">
        <input type="number" name="qty" value="1" min="1" style="width:80px">
        <button>Añadir por código</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $cart = session('cart', []); @endphp
            @foreach($cart as $line)
                <tr>
                    <td>{{ $line['name'] }}</td>
                    <td>{{ $line['qty'] }}</td>
                    <td>{{ number_format($line['price'], 2) }}</td>
                    <td>{{ number_format($line['price'] * $line['qty'], 2) }}</td>
                    <td>
                        <form method="post" action="{{ route('cart.remove') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $line['product_id'] }}">
                            <button>Quitar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $subtotal = 0;
        $tax_total = 0;
        foreach ($cart as $l) {
            $ls = $l['price'] * $l['qty'];
            $lt = round($ls * ($l['tax_rate'] / 100), 2);
            $subtotal += $ls;
            $tax_total += $lt;
        }
    @endphp

    <p>Subtotal: {{ number_format($subtotal, 2) }}</p>
    <p>Impuestos: {{ number_format($tax_total, 2) }}</p>
    <p>Total: {{ number_format($subtotal + $tax_total, 2) }}</p>

    <form method="post" action="{{ route('sales.store') }}">
        @csrf
        <button>Confirmar venta</button>
    </form>
@endsection