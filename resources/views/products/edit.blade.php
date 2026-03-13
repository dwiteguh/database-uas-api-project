{{-- resources/views/products/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Produk</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label>Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded p-2">
                    @error('name') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label>Deskripsi</label>
                    <textarea name="description" class="w-full border rounded p-2">{{ old('description', $product->description) }}</textarea>
                    @error('description') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label>Harga</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border rounded p-2">
                    @error('price') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label>Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full border rounded p-2">
                    @error('stock') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label>Upload Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
                    @error('image') <small class="text-red-600">{{ $message }}</small> @enderror
             
                    @if ($product->image)
                    <div class="mt-3">
                        <p class="text-sm text-gray-600" >Gambar Saat Ini</p>
                        <img src="{{ asset('storage/'.$product->image)}}" alt="Gambar Produk" width="120" class="rounded shadow">
                    </div>
                    @else
                    <p class="text-gray-500 text-sm mt-2">Belum Ada Gambar</p>
                    @endif
                </div>

                <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('products.index') }}" class="ml-2 text-gray-600">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
