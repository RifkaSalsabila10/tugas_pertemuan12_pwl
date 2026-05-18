@extends('cakup')

@section('title', 'Home')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow p-6 sm:p-8 space-y-4">
        <h2 class="text-xl font-bold text-amber-900 border-b border-amber-100 pb-3">
            Selamat Datang 👋
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Halo! Nama saya Rifka. Selamat datang di website pribadi saya.
        </p>
        <p class="text-gray-700 leading-relaxed">
            Website ini dibuat sebagai tugas mata kuliah Pemrograman Web
            menggunakan framework Laravel. Di sini saya menampilkan
            informasi tentang diri saya.
        </p>
        <div class="pt-2">
            <h3 class="text-base font-semibold text-amber-800 mb-3">Isi Website</h3>
            <ul class="space-y-2 text-gray-700">
                <li class="flex items-start gap-2">
                    <span class="text-amber-500 mt-0.5">▸</span>
                    <span><span class="font-semibold">Home</span> — halaman sapaan dan deskripsi singkat</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-amber-500 mt-0.5">▸</span>
                    <span><span class="font-semibold">About</span> — profil lengkap, foto diri, dan informasi hobi</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-amber-500 mt-0.5">▸</span>
                    <span><span class="font-semibold">Kesukaan</span> — halaman tentang buku yang saya sukai</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-amber-500 mt-0.5">▸</span>
                    <span><span class="font-semibold">Kontak</span> — formulir dan media sosial saya</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection