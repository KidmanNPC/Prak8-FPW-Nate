@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Buku Baru</h1>
        <form action="/simpan-buku" method="post">
            @csrf
            <div class="mb-4">
                <label for="judul" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Judul</label>
                <input type="text" name="judul" id="judul" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="pengarang" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Pengarang</label>
                <input type="text" name="pengarang" id="pengarang" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="penerbit" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Penerbit</label>
                <input type="text" name="penerbit" id="penerbit" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Kategori Buku</label>
                <select name="kategori_buku_id" id="kategori_buku_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value=" ">-- Pilih Kategori --</option>
                @foreach ($kategoriBuku as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Simpan</button>
            </div>
        </form>
    </div>
@endsection