@extends('cakup')

@section('title', 'Kesukaan')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-xl shadow p-6 sm:p-8 space-y-3">
        <h2 class="text-xl font-bold text-amber-900 border-b border-amber-100 pb-3">
            Hal yang Saya Sukai 
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Salah satu hal yang paling saya sukai adalah membaca buku.
            Dari sekian banyak buku yang pernah saya baca, seri Harry Potter
            adalah yang paling berkesan bagi saya.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 sm:p-8 space-y-3">
        <h3 class="text-lg font-bold text-amber-800">Tentang Kegemaran Saya Membaca Harry Potter</h3>
        <p class="text-gray-700 leading-relaxed">
            Saya sangat menyukai membaca buku seri Harry Potter karya J.K. Rowling.
            Seri ini terdiri dari 4 buku dan saya sudah membaca semuanya lebih dari satu kali.
        </p>
        <p class="text-gray-700 leading-relaxed">
            Yang membuat saya tertarik adalah ceritanya yang penuh imajinasi,
            karakter-karakternya yang kuat, dan pesan moral di setiap bukunya
            seperti persahabatan, keberanian, dan kejujuran.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 sm:p-8">
        <h3 class="text-lg font-bold text-amber-800 mb-4">Daftar Buku yang Sudah Saya Baca</h3>
        <ul class="space-y-3">
            <li class="flex items-start gap-3 p-3 bg-amber-50 rounded-lg">
                <span class="text-amber-700 font-bold">1</span>
                <span class="text-gray-700">Harry Potter and the Philosopher's Stone (1997)</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-amber-50 rounded-lg">
                <span class="text-amber-700 font-bold">2</span>
                <span class="text-gray-700">Harry Potter and the Chamber of Secrets (1998)</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-amber-50 rounded-lg">
                <span class="text-amber-700 font-bold">3</span>
                <span class="text-gray-700">Harry Potter and the Prisoner of Azkaban (2001)</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-amber-50 rounded-lg">
                <span class="text-amber-700 font-bold">4</span>
                <span class="text-gray-700">Harry Potter and the Deathly Hallows (2007)</span>
            </li>
        </ul>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6 space-y-2">
            <h3 class="text-lg font-bold text-amber-800">Buku Favorit Saya ⭐</h3>
            <p class="text-sm text-gray-700 leading-relaxed">
                Buku favorit saya adalah <span class="font-semibold text-amber-700">Prisoner of Azkaban</span>
                karena ceritanya paling menarik dan banyak kejutan di dalamnya.
            </p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 space-y-2">
            <h3 class="text-lg font-bold text-amber-800">Mengapa Saya Suka Membaca</h3>
            <p class="text-sm text-gray-700 leading-relaxed">
                Membaca membuat saya bisa belajar banyak hal baru, melatih imajinasi,
                dan menambah kosakata. Selain itu membaca juga membuat pikiran lebih tenang dan fokus.
            </p>
        </div>
    </div>

</div>
@endsection