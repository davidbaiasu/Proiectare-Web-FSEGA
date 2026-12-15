<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
</head>
<body>
    <div>
        <h2>Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</h2>

        <form method="POST" action="{{ route('user.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <hr>

    <h2>Your Cart</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($items->isEmpty())
        <p>Your cart is empty.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @if ($item->product)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->product->price }}</td>
                            <td>
                                <form method="POST" action="{{ route('user.cart.update', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1">
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                            <td>{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('user.cart.remove', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <p><strong>Cart Total: {{ number_format($grandTotal, 2) }}</strong></p>

        <form method="POST" action="{{ route('user.cart.clear') }}">
            @csrf
            @method('DELETE')
            <button type="submit">Clear Cart</button>
        </form>
    @endif

    <p>
        <a href="{{ route('user.shop.categories') }}">Continue Shopping</a>
    </p>
</body>
</html>