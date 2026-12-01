@extends('layouts.app')

@section('content')
<section class="h-fit w-full py-10">
    <!-- banner -->
    <div class="text-stone-900 text-center flex justify-center content-center">
        <h1 class="text-3xl font-bold drop-shadow">Lakukan Pengaduan Ketidaknyamanan Fasilitas Publik Disini</h1>
    </div>

    <div class="mx-80">
        <form action="POST" class="mt-8 grid gap-6">
            @csrf
            <div>
                <label for="" class="mb-1 block text-sm font-medium text-gray-700 text-center">Judul Pengaduan</label>
                <input type="text" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
            </div>

            <div class="flex justify-between w-full gap-2">
                <div>
                    <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Tanggal Lapor</label>
                    <input type="datetime-local" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
                </div>

                <div>
                    <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Kategori</label>
                    <select name="kategori" id="" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2">
                        <option value="">Fasilitas Rusak</option>
                        <option value="">Laka lantas</option>
                        <option value="">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Link Lokasi</label>
                    <input type="url" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="col-span-2">
                    <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Deskripsi</label>
                    <input type="textbox" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-4 text-stone-800">
                </div>

                <div>
                    <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Lampirkan Bukti</label>
                    <input type="file" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-4 text-stone-800">
                </div>
            </div>
        </form>
    </div>

</section>
@endsection