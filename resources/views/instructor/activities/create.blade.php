@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('instructor.activities.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Kegiatan
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Buat Agenda Pertemuan Baru</h1>
        <p class="text-sm text-slate-600 mt-1">Setelah disimpan, Anda akan langsung diarahkan ke form pengisian presensi siswa.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ route('instructor.activities.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Pilihan Ekskul --}}
            <div>
                <label for="extracurricular_id" class="block text-sm font-semibold text-slate-700">Pilih Ekstrakurikuler <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <select name="extracurricular_id" id="extracurricular_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
                        @foreach ($extracurriculars as $ekskul)
                            <option value="{{ $ekskul->id }}" {{ old('extracurricular_id') == $ekskul->id ? 'selected' : '' }}>
                                {{ $ekskul->name }} (Jadwal: {{ $ekskul->schedule }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('extracurricular_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Judul Pertemuan --}}
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700">Judul Kegiatan / Pertemuan <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        placeholder="Contoh: Latihan Rutin - Teknik Dasar Passing & Dribbling"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('title') border-rose-500 @enderror">
                </div>
                @error('title')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Pertemuan --}}
            <div>
                <label for="activity_date" class="block text-sm font-semibold text-slate-700">Tanggal Kegiatan <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="date" name="activity_date" id="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('activity_date') border-rose-500 @enderror">
                </div>
                @error('activity_date')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi / Materi --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Rincian Materi / Catatan Pertemuan</label>
                <div class="mt-1.5">
                    <textarea name="description" id="description" rows="4"
                        placeholder="Tuliskan materi latihan, target pertemuan, atau catatan khusus hari ini..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('description') }}</textarea>
                </div>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('instructor.activities.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    Simpan & Lanjut ke Presensi &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
