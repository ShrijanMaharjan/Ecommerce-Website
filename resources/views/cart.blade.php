<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cart - Clothing Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white">
      <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold">Azore Wear</a>
        <ul class="flex space-x-6">
          <li><a href="{{ route('dashboard') }}" class="hover:text-gray-300">Home</a></li>
          <li><a href="{{ route('show.products') }}" class="hover:text-gray-300">Products</a></li>
          <li><a href="{{ route('show.cart') }}" class="text-blue-400">Cart</a></li>

          @auth
          <li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="hover:text-red-400">Logout</a>
          </li>
          <li class="flex items-center">
            <span class="text-gray-300">👤 {{ Auth::user()->name }}</span>
          </li>
          @else
          <li><a href="{{ route('login') }}" class="hover:text-blue-400">Login</a></li>
          <li><a href="{{ route('register') }}" class="hover:text-blue-400">Register</a></li>
          @endauth
        </ul>
      </div>
    </nav>

    <!-- Cart Content -->
    <div class="container mx-auto px-4 mt-10">
      <h2 class="text-2xl font-semibold mb-6">Your Shopping Cart</h2>

      @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
          {{ session('success') }}
        </div>
      @endif

      @if(count($cart) > 0)
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded-lg">
          <thead class="bg-gray-200 text-left">
            <tr>
              <th class="p-4">Product</th>
              <th class="p-4">Price</th>
              <th class="p-4">Quantity</th>
              <th class="p-4">Subtotal</th>
              <th class="p-4">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($cart as $id => $item)
              <tr class="border-t">
                <td class="p-4">{{ $item['name'] }}</td>
                
                <td class="p-4">${{ $item['price'] }}</td>
                <td class="p-4">
                  <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center space-x-2">
                    @csrf
                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 border rounded px-2 py-1">
                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Update</button>
                  </form>
                </td>
                <td class="p-4">${{ $item['price'] * $item['quantity'] }}</td>
                <td class="p-4">
                  <a href="{{ route('cart.remove', $id) }}" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Remove</a>
                </td>
              </tr>
            @endforeach
            <tr class="border-t font-bold">
              <td colspan="3" class="p-4">Total</td>
              <td class="p-4">${{ $total }}</td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-6 text-right">
        <h4 class="text-xl font-semibold mb-4">Total: ${{ $total }}</h4>
        <a href="{{route('checkout.show')}}" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">Proceed to Checkout</a>
      </div>

      @else
        <p class="text-gray-600">Your cart is empty.</p>
      @endif
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-10">
      &copy; 2025 ClothingStore
    </footer>

  </body>
</html>
