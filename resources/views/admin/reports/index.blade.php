@extends('layouts.admin')

@section('title', 'Laporan Penumpang — TransLoka')
@section('page_title', 'Tindak Lanjut Laporan Layanan')
@section('page_subtitle', 'Tinjau laporan ketepatan waktu, kondisi armada, serta fasilitas halte dari penumpang.')

@section('content')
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

                <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="lg:col-span-5 space-y-3 border-t lg:border-t-0 lg:border-l border-slate-200 pt-4 lg:pt-0 lg:pl-6">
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
                    <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                        Simpan Tindak Lanjut
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white border border-slate-200 p-10 text-center text-sm text-slate-600">
                Belum ada laporan layanan yang masuk.
            </div>
        @endforelse
    </div>
@endsection
