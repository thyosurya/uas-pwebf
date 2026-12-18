@extends('layouts.admin')

@section('title', 'Laporan Penumpang — TransLoka')
@section('page_title', 'Tindak Lanjut Laporan Layanan')
@section('page_subtitle', 'Saring, tinjau, dan tindak lanjuti laporan ketepatan waktu, kondisi armada, serta fasilitas halte.')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Laporan</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Baru</div>
            <div class="font-serif text-2xl font-medium text-rose-700 mt-1">{{ $summary['baru'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses</div>
            <div class="font-serif text-2xl font-medium text-amber-700 mt-1">{{ $summary['diproses'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Selesai Ditangani</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['selesai'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
            <label for="rep_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Tiket, Pelapor, atau Isi Pesan</label>
            <input id="rep_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: LPR-..., pintu geser" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="rep_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="rep_status" name="status" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua status</option>
                <option value="baru" @selected(request('status') === 'baru')>Baru</option>
                <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="rep_cat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kategori</label>
            <select id="rep_cat" name="category" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua kategori</option>
                @foreach([
                    'ketepatan_waktu' => 'Ketepatan Waktu',
                    'kondisi_armada' => 'Kondisi Armada',
                    'fasilitas_halte' => 'Fasilitas Halte',
                    'pelayanan_pengemudi' => 'Pelayanan Pengemudi',
                    'lainnya' => 'Lainnya',
                ] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('category') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="rep_route" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Koridor</label>
            <select id="rep_route" name="transit_route_id" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua koridor</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" @selected((string) request('transit_route_id') === (string) $route->id)>{{ $route->code }} — {{ $route->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'status', 'category', 'transit_route_id']))
                <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="space-y-4">
        @forelse($reports as $report)
            <div class="bg-white border border-slate-200 p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-mono text-xs font-semibold text-slate-900">{{ $report->ticket_number }}</span>
                        <span class="px-2.5 py-0.5 text-xs border border-slate-200 bg-slate-50 text-slate-700">{{ $report->categoryLabel() }}</span>
                        <span class="px-2.5 py-0.5 text-xs uppercase border {{ $report->status === 'selesai' ? 'border-teal-200 bg-teal-50 text-teal-800' : ($report->status === 'diproses' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-rose-200 bg-rose-50 text-rose-800') }}">
                            {{ $report->status }}
                        </span>
                        <span class="text-xs text-slate-400 font-mono">{{ $report->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="text-xs text-slate-500">
                        Pelapor: {{ $report->reporter_name }} ({{ $report->reporter_phone }})
                        @if($report->transitRoute)
                            — Rute {{ $report->transitRoute->code }}
                        @endif
                        @if($report->vehicle)
                            — Unit {{ $report->vehicle->unit_code }}
                        @endif
                    </div>
                    <p class="text-sm text-slate-800 leading-relaxed pt-1">{{ $report->message }}</p>
                </div>

                <div class="lg:col-span-5 space-y-3 border-t lg:border-t-0 lg:border-l border-slate-200 pt-4 lg:pt-0 lg:pl-6">
                    <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status Penanganan</label>
                            <select name="status" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                                @foreach(['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($report->status === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Catatan Tindak Lanjut Operator</label>
                            <textarea name="operator_note" rows="2" class="w-full border border-slate-300 px-3 py-2 text-xs">{{ $report->operator_note }}</textarea>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                                Simpan Tindak Lanjut
                            </button>
                            <button type="submit" form="delete-report-{{ $report->id }}" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer" onclick="return confirm('Hapus laporan layanan ini secara permanen?')">
                                Hapus
                            </button>
                        </div>
                    </form>
                    <form id="delete-report-{{ $report->id }}" action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 p-10 text-center text-sm text-slate-600">
                Tidak ada laporan layanan yang cocok dengan filter pencarian.
            </div>
        @endforelse
    </div>

    @if($reports->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $reports->links() }}
        </div>
    @endif
@endsection
