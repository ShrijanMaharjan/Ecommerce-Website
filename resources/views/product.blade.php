<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Products - Clothing Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white">
      <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{route('dashboard')}}" class="text-xl font-bold">Azore Wear</a>
        <ul class="flex space-x-6">
          <li><a href="{{route('dashboard')}}" class="hover:text-gray-300">Home</a></li>
          <li><a href="{{route('show.products')}}" class="text-blue-400">Products</a></li>
          <li><a href="{{route('show.cart')}}" class="hover:text-gray-300">Cart</a></li>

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
    @if (session('success'))
      <div class="container mx-auto mt-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    <!-- Product List -->
    <div class="container mx-auto px-4 mt-10">
      <h2 class="text-2xl font-semibold mb-6">Our Products</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($products as $product)
        <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
          <a href="{{ route('products.show', $product->id) }}">
        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-[500px] object-cover" />
      </a>
          <div class="p-4 flex flex-col flex-1">
            <h5 class="text-lg font-bold mb-2">{{ $product->name }}</h5>
            <p class="text-gray-700 mb-4">${{ $product->price }}</p>
            <a href="{{ route('cart.add', $product->id) }}" class="mt-auto inline-block bg-green-600 text-white text-sm px-4 py-2 rounded hover:bg-green-700">Add to Cart</a>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-10">
      &copy; 2025 ClothingStore
    </footer>
  </body>
</html>
