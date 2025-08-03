<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-md rounded-md">
                        <div class="mb-6">
                            <h2 class="text-2xl font-semibold text-gray-800 mb-2">Product Details</h2>

                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-600">Name:</h3>
                                <p class="text-xl font-bold text-gray-900">{{ $product->name }}</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-600">Description:</h3>
                                <p class="text-gray-800">{{ $product->description }}</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-600">Price:</h3>
                                <p class="text-gray-800">Rs. {{ $product->price }}</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-600">Stock:</h3>
                                <p class="text-gray-800">{{ $product->stock }}</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-600">Image:</h3>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="w-64 h-64 object-cover rounded-md border">
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <a href="{{ route('product.edit', $product->id) }}"
                               class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>

                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                                Back
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
