@extends('layouts.admin')

@section('title', ($terminal->exists ? 'Ubah Terminal' : 'Tambah Terminal') . ' — TransLoka')
@section('page_title', $terminal->exists ? 'Ubah Data Terminal' : 'Tambah Terminal Baru')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $terminal->exists ? route('admin.terminals.update', $terminal) : route('admin.terminals.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($terminal->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Terminal</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $terminal->code) }}" placeholder="TRM-AND" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono uppercase">
                </div>
                <div>
                    <label for="type" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Fasilitas</label>
                    <select id="type" name="type" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['terminal' => 'Terminal', 'halte' => 'Halte', 'pelabuhan' => 'Pelabuhan', 'kampus' => 'Kawasan Kampus'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $terminal->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Terminal / Halte</label>
                <input id="name" type="text" name="name" value="{{ old('name', $terminal->name) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="district" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kecamatan / Wilayah</label>
                <input id="district" type="text" name="district" value="{{ old('district', $terminal->district) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Lengkap</label>
                <input id="address" type="text" name="address" value="{{ old('address', $terminal->address) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700 pt-1">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $terminal->is_active))>
                <span>Terminal atau halte dalam status aktif melayani penumpang</span>
            </label>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Data
                </button>
                <a href="{{ route('admin.terminals.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
