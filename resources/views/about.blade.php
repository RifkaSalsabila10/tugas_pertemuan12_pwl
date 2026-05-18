@extends('cakup')

@section('title', 'About')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-xl shadow p-6 flex flex-col sm:flex-row items-center gap-6">
        <img src="img/aku.jpeg" alt=""
            class="w-32 h-32 object-cover rounded-full border-4 border-amber-200 shrink-0">
        <div>
            <h2 class="text-xl font-bold text-amber-900">Rifka Salsabila</h2>
            <p class="text-gray-500 text-sm mt-1">Mahasiswa Teknologi Rekayasa Perangkat Lunak</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-bold text-amber-800 mb-4">Data Diri</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <tbody class="divide-y divide-amber-100">
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900 w-1/3">Nama</td>
                        <td class="py-3 text-gray-700">Rifka Salsabila</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900">Tempat Lahir</td>
                        <td class="py-3 text-gray-700">Sungailiat</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900">Tanggal Lahir</td>
                        <td class="py-3 text-gray-700">10 Agustus 2007</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900">Jenis Kelamin</td>
                        <td class="py-3 text-gray-700">Perempuan</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900">Agama</td>
                        <td class="py-3 text-gray-700">Islam</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-amber-900">Jurusan</td>
                        <td class="py-3 text-gray-700">Teknologi Rekayasa Perangkat Lunak</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-bold text-amber-800 mb-3">Hobi</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> Membaca buku</li>
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> Menonton film</li>
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> Mendengarkan musik</li>
            </ul>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-bold text-amber-800 mb-3">Keahlian</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> HTML dan CSS</li>
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> JavaScript dasar</li>
                <li class="flex items-center gap-2"><span class="text-amber-500"></span> Microsoft Office</li>
            </ul>
        </div>
    </div>

</div>
@endsection