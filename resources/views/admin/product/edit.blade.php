<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>
<body>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-md rounded-md">
    <h1 class="text-2xl font-bold mb-6">Edit Product</h1>

    {{-- Form --}}
    <form action="{{route('product.update',$product->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        {{-- Title --}}
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Product Name:</label>
            <input type="text" name="name" id="title"
                   class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Enter the product name" value="{{$product->name }}">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Content --}}
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Product Details:</label>
            <textarea name="description" id="content" rows="8"
                      class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Enter the description...">{{ $product->description }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Price--}}
        <div class="mb-4">
            <label for="price">Product Price:</label>
            <input type="number" name="price" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{$product->price}}">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{$message}}</p>                
            @enderror
        </div>

    

        <div class="mb-4">
            <label for="stock">Product Stock:</label>
            <input type="number" name="stock" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{$product->stock}}">
            @error('stock')
                <p class="text-red-500 text-sm mt-1">{{$message}}</p>                
            @enderror
        </div>

        
        <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Current Image:</label>

        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" 
             alt="Product Image" 
             class="w-48 h-48 object-cover rounded border mb-2">
        @else
        <p class="text-gray-500">No image uploaded.</p>
        @endif
        </div>

        <div class="mb-4">
    <label for="image" class="block text-sm font-medium text-gray-700">Change Image:</label>
    <input 
        type="file" 
        name="image" 
        id="image"
        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
               file:rounded file:border-0
               file:text-sm file:font-semibold
               file:bg-blue-50 file:text-blue-700
               hover:file:bg-blue-100"
    >
    @error('image')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>


        {{-- Buttons --}}
        <div class="flex items-center space-x-4">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Update
            </button>

            <a href="{{ route('product.index') }}"
               class="bg-gray-300 text-gray-800 px-5 py-2 rounded hover:bg-gray-400">
                Back
            </a>
        </div>
    </form>
</div>

</body>
</div>
</div>
</div>
</div>
</html>
</x-app-layout>