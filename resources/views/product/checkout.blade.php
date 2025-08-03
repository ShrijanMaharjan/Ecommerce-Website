<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Checkout - Azore Wear</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Navbar (reuse your navbar here if needed) -->

  <div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- Cart Summary -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
        @foreach ($cartItems as $item)
          <div class="flex justify-between items-center mb-4 border-b pb-2">
            <div>
              <p class="font-semibold">{{ $item['name'] }}</p>
              <p class="text-sm text-gray-600">Size: {{ $item['size'] ?? 'N/A' }}</p>
              <p class="text-sm text-gray-600">Quantity: {{ $item['quantity'] }}</p>
            </div>
            <div class="text-right font-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
          </div>
        @endforeach

        <div class="flex justify-between mt-6 text-lg font-bold">
          <span>Subtotal:</span>
          <span>${{ number_format($subtotal, 2) }}</span>
        </div>
      </div>

      <!-- Shipping / Billing Info -->
      <form action="{{ route('checkout.process') }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf

        <h2 class="text-xl font-semibold mb-4">Shipping Information</h2>

        <div class="mb-4">
          <label for="name" class="block mb-1 font-medium">Full Name</label>
          <input type="text" name="name" id="name" required class="w-full border border-gray-300 rounded px-4 py-2">
        </div>

        <div class="mb-4">
          <label for="email" class="block mb-1 font-medium">Email</label>
          <input type="email" name="email" id="email" required class="w-full border border-gray-300 rounded px-4 py-2">
        </div>

        <div class="mb-4">
          <label for="address" class="block mb-1 font-medium">Shipping Address</label>
          <textarea name="address" id="address" required class="w-full border border-gray-300 rounded px-4 py-2" rows="3"></textarea>
        </div>

        <div class="mb-4">
          <label for="phone" class="block mb-1 font-medium">Phone Number</label>
          <input type="text" name="phone" id="phone" required class="w-full border border-gray-300 rounded px-4 py-2">
        </div>

        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700">
          Place Order
        </button>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white text-center py-4 mt-10">
    &copy; 2025 Azore Wear
  </footer>

</body>
</html>
