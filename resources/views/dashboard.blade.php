<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Azore Wear</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white">
      <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold">Azore Wear</a>
        <ul class="flex space-x-6">
          <li><a href="{{ route('dashboard') }}" class="hover:text-gray-300 {{ request()->routeIs('dashboard') ? 'text-blue-400' : '' }}">Home</a></li>
          <li><a href="{{ route('show.products') }}" class="hover:text-gray-300">Products</a></li>
          <li><a href="{{ route('show.cart') }}" class="hover:text-gray-300">Cart</a></li>

          @auth
          <li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="hover:text-red-400">Logout</a>
          </li>
          <li class="flex items-center">
            <span class="text-gray-300">
              👤 {{ Auth::user()->name }}
            </span>
          </li>
          @else
          <li><a href="{{ route('login') }}" class="hover:text-blue-400">Login</a></li>
          <li><a href="{{ route('register') }}" class="hover:text-blue-400">Register</a></li>
          @endauth
        </ul>
      </div>
    </nav>

    <!-- Flash Message -->
    @if (session('success'))
      <div class="container mx-auto mt-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    <!-- Hero Section -->
    <header class="bg-white text-center py-16 shadow">
      <h1 class="text-4xl font-bold mb-4">Welcome to Azore Wear</h1>
      <p class="text-lg text-gray-600 mb-6">Trendy and affordable fashion</p>
      <a href="{{ route('show.products') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">Shop Now</a>
    </header>

    <!-- Featured Products -->
    <section class="container mx-auto mt-10 px-4">
      <h2 class="text-2xl font-semibold mb-6">Featured Products</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($featuredProducts as $product)
        <div class="bg-white rounded shadow overflow-hidden flex flex-col">
          
      <a href="{{route('products.show',$product->id)}}">
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-[500px] object-cover">
      </a>
          
          <div class="p-4 flex-1 flex flex-col">
            <h5 class="text-lg font-semibold mb-2">{{ $product->name }}</h5>
            <p class="text-gray-600 mb-4">${{ number_format($product->price, 2) }}</p>
            <a href="{{ route('cart.add', $product->id) }}" class="mt-auto inline-block px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 text-sm">Add to Cart</a>
          </div>
        </div>
        @empty
        <p class="text-gray-500">No featured products available.</p>
        @endforelse
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-10">
      &copy; 2025 ClothingStore
    </footer>
  </body>
</html>
