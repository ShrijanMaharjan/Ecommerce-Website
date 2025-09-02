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
                            <h1 class="text-2xl font-bold mb-6">Add Product</h1>

                            {{-- Form --}}
                            <form action="{{route('product.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Product Name --}}
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-700">Product Name:</label>
                                    <input type="text" name="name" id="name" {{-- Changed id from title to name for consistency --}}
                                           class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="Enter the product name" value="{{ old('name') }}">
                                    @error('name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Product Details --}}
                                <div class="mb-4">
                                    <label for="description" class="block text-sm font-medium text-gray-700">Product Details:</label>
                                    <textarea name="description" id="description" rows="8" {{-- Changed id from content to description --}}
                                              class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                              placeholder="Enter the description...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
            <div class="mt-2 flex flex-wrap gap-4">
                @foreach($categories as $category)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" 
                               name="categories[]" 
                               value="{{ $category->id }}"
                               {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}
                               class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-700 text-sm">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
            

                                {{-- Price --}}
                                <div class="mb-4">
                                    <label for="price">Product Price:</label>
                                    <input type="number" name="price" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{old('price')}}">
                                    @error('price')
                                        <p class="text-red-500 text-sm mt-1">{{$message}}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
    <label for="is_featured" class="block font-medium text-sm text-gray-700">Featured:</label>
    <select name="is_featured" id="is_featured" class="form-select mt-1 block w-full">
        <option value="0" >No</option>
        <option value="1" >Yes</option>
    </select>
    @error('is_featured')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>








                                {{-- Product Stock --}}
                                <div class="mb-4">
                                    <label for="stock">Product Stock:</label>
                                    <input type="number" name="stock" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{old('stock')}}">
                                    @error('stock')
                                        <p class="text-red-500 text-sm mt-1">{{$message}}</p>
                                    @enderror
                                </div>

                                {{-- Product Image --}}
                                <div class="mb-4">
                                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                                        Product Image:
                                    </label>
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
                                        Add
                                    </button>

                                    <a href="{{ route('product.index') }}"
                                       class="bg-gray-300 text-gray-800 px-5 py-2 rounded hover:bg-gray-400">
                                        Back
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
</x-app-layout>