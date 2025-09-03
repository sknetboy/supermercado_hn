@extends('layout')
@section('content')
    <h2>Productos</h2>

    <form method="get">
        <input name="q" value="{{ $q }}" placeholder="Buscar por nombre o código">
        <button>Buscar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Código</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->barcode }}</td>
                    <td>{{ number_format($p->price, 2) }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>
                        <form method="post" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="product" value="{{ $p->id }}">
                            <input type="number" name="qty" value="1" min="1" style="width:80px">
                            <button>Añadir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
@endsection