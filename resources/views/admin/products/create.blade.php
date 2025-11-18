@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="flex h-screen bg-gray-900">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>
            <nav class="space-y-4">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                    Dashboard
                </a>
                <a href="{{ route('admin.products') }}" class="block px-4 py-2 rounded hover:bg-gray-800 bg-gray-700">
                    Produk
                </a>
                <a href="{{ route('admin.orders') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                    Pesanan
                </a>
                <a href="{{ route('admin.users') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                    Pengguna
                </a>
                <hr class="my-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <div class="p-8">
                <h1 class="text-3xl font-bold mb-6">Tambah Produk Baru</h1>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow p-6">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold mb-2">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                            <textarea name="description" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">Harga</label>
                                <input type="number" name="price" value="{{ old('price') }}" step="0.01" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Kategori Produk</label>
                                <select name="category" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="man" {{ old('category') === 'man' ? 'selected' : '' }}>Man (Pria)</option>
                                    <option value="women" {{ old('category') === 'women' ? 'selected' : '' }}>Women (Wanita)</option>
                                    <option value="kids" {{ old('category') === 'kids' ? 'selected' : '' }}>Kids (Anak-anak)</option>
                                    <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">Stok</label>
                                <input type="number" name="stock" value="{{ old('stock') }}" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Gambar</label>
                                <input type="file" name="image" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" accept="image/*">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" checked class="rounded">
                                <span class="ml-2">Aktif</span>
                            </label>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                                Simpan
                            </button>
                            <a href="{{ route('admin.products') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
