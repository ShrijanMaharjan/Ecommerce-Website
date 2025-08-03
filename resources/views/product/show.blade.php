<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $product->name }} - Azore Wear</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white">
      <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold">Azore Wear</a>
        <ul class="flex space-x-6">
          <li><a href="{{ route('dashboard') }}" class="hover:text-gray-300">Home</a></li>
          <li><a href="{{ route('show.products') }}" class="text-blue-400">Products</a></li>
          <li><a href="{{ route('show.cart') }}" class="hover:text-gray-300">Cart</a></li>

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

    <!-- Success Message -->
    @if (session('success'))
      <div class="container mx-auto mt-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    <!-- Product Details Section -->
    <div class="container mx-auto px-4 mt-10">
      <div class="bg-white shadow-lg rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
        
        <!-- Image on Left -->
        <div>
          <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-[600px] object-cover rounded-xl shadow-md">
        </div>

        <!-- Details on Right -->
        <div>
          <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
          <p class="text-gray-700 mb-4">{{ $product->description }}</p>
          <p class="text-2xl text-green-600 font-semibold mb-6">${{ number_format($product->price, 2) }}</p>


          <!-- Add to Cart Button -->
          <form action="{{ route('cart.add', $product->id) }}" method="GET">

            <label for="size" class="block mb-2 font-medium">Select Size:</label>
  <select name="size" id="size" required class="w-full border border-gray-300 rounded px-4 py-2 mb-4">
    <option value="" disabled selected>Choose a size</option>
    <option value="S">Small (S)</option>
    <option value="M">Medium (M)</option>
    <option value="L">Large (L)</option>
    <option value="XL">Extra Large (XL)</option>
  </select>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
              Add to Cart
            </button>
          </form>

          <!-- Size Chart -->
          <div class="mt-10">
            <h2 class="text-xl font-semibold mb-2">Size Chart</h2>
            <table class="w-full border border-gray-300 text-sm">
              <thead class="bg-gray-200">
                <tr>
                  <th class="p-2 border">Size</th>
                  <th class="p-2 border">Chest (in)</th>
                  <th class="p-2 border">Waist (in)</th>
                  <th class="p-2 border">Length (in)</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="p-2 border text-center">S</td>
                  <td class="p-2 border text-center">34–36</td>
                  <td class="p-2 border text-center">28–30</td>
                  <td class="p-2 border text-center">26</td>
                </tr>
                <tr>
                  <td class="p-2 border text-center">M</td>
                  <td class="p-2 border text-center">38–40</td>
                  <td class="p-2 border text-center">32–34</td>
                  <td class="p-2 border text-center">27</td>
                </tr>
                <tr>
                  <td class="p-2 border text-center">L</td>
                  <td class="p-2 border text-center">42–44</td>
                  <td class="p-2 border text-center">36–38</td>
                  <td class="p-2 border text-center">28</td>
                </tr>
                <tr>
                  <td class="p-2 border text-center">XL</td>
                  <td class="p-2 border text-center">46–48</td>
                  <td class="p-2 border text-center">40–42</td>
                  <td class="p-2 border text-center">29</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Back Link -->
          <a href="{{ route('show.products') }}" class="inline-block mt-6 text-blue-600 hover:underline">← Back to Products</a>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-10">
      &copy; 2025 ClothingStore
    </footer>
  </body>
</html>
