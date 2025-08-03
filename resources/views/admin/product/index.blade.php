<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Heading and Create Button --}}
                    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>
                    
    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">All Products</h1>
                        <a href="{{ route('product.create') }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Add New Product
                        </a>
                    </div>

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Blog Posts Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 shadow-md rounded-lg">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                                <tr>
                                    <th class="py-3 px-6 border-b text-left">Product Name</th>
                                    <th class="py-3 px-6 border-b text-left">Product Price</th>
                                    <th class="py-3 px-6 border-b text-left">Created At</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-6 border-b font-medium">
                                            <a href="{{route('product.show', $product->id)}}"
                                               class="text-blue-600 hover:underline">
                                                {{ $product->name }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-6 border-b">
                                            {{ $product->price }}
                                        </td>
                                        <td class="py-3 px-6 border-b">
                                            {{$product->created_at}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-gray-500">
                                            No products found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
