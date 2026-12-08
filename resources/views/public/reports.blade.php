@extends('layouts.public')

@section('title', 'Laporan Layanan Penumpang — TransLoka')

@section('content')
    <section class="bg-[#F4F6F9] border-b border-slate-200 py-14 px-6 sm:px-10">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl sm:text-5xl font-normal text-slate-950">Laporan Kondisi Layanan Transportasi</h1>
            <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                Laporkan kendala armada, ketepatan waktu, maupun fasilitas halte agar tim operasional TransLoka dapat mencatat dan menindaklanjutinya secara terstruktur.
            </p>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7 border border-slate-200 p-6 sm:p-8">
                <h2 class="text-2xl font-medium text-slate-950 mb-5">Formulir Laporan Baru</h2>

                @if($errors->any())
                    <div class="mb-5 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reports.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reporter_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Pelapor</label>
                            <input id="reporter_name" type="text" name="reporter_name" value="{{ old('reporter_name', auth()->user()?->name) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                        </div>
                        <div>
                            <label for="reporter_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                            <input id="reporter_phone" type="text" name="reporter_phone" value="{{ old('reporter_phone', auth()->user()?->phone) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kategori</label>
                            <select id="category" name="category" required class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900">
                                <option value="ketepatan_waktu">Ketepatan Waktu</option>
                                <option value="kondisi_armada">Kondisi Armada</option>
                                <option value="fasilitas_halte">Fasilitas Halte</option>
                                <option value="pelayanan_pengemudi">Pelayanan Pengemudi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label for="transit_route_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Rute Terkait</label>
                            <select id="transit_route_id" name="transit_route_id" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900">
                                <option value="">Opsional</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->code }} — {{ $route->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="vehicle_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Unit Armada</label>
                            <select id="vehicle_id" name="vehicle_id" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900">
                                <option value="">Opsional</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->unit_code }} ({{ $vehicle->plate_number }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Uraian Laporan</label>
                        <textarea id="message" name="message" rows="4" required placeholder="Tuliskan lokasi, waktu kejadian, atau masukan layanan secara jelas." class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="px-6 py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Kirim Laporan
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 border border-slate-200 bg-[#F4F6F9] p-6 sm:p-8 space-y-5">
                <h2 class="text-2xl font-medium text-slate-950">Lacak Tindak Lanjut Laporan</h2>
                <p class="text-sm text-slate-600">
                    Masukkan nomor tiket laporan untuk melihat status penanganan dan tanggapan operator dinas.
                </p>

                <form action="{{ route('reports.page') }}" method="GET" class="flex gap-2">
                    <input type="text" name="ticket_number" value="{{ request('ticket_number') }}" placeholder="Contoh: LPR-261205-001" class="flex-1 border border-slate-300 bg-white px-3 py-2 text-sm font-mono uppercase text-slate-900">
                    <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                        Lacak
                    </button>
                </form>

                @if(request()->filled('ticket_number'))
                    @if($trackedReport)
                        <div class="bg-white border border-slate-300 p-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-semibold text-slate-900">{{ $trackedReport->ticket_number }}</span>
                                <span class="px-2.5 py-0.5 text-xs uppercase border border-slate-300 bg-slate-100 text-slate-800">{{ $trackedReport->status }}</span>
                            </div>
                            <div class="text-xs text-slate-500">{{ $trackedReport->categoryLabel() }} — Pelapor: {{ $trackedReport->reporter_name }}</div>
                            <p class="text-slate-700 leading-relaxed">{{ $trackedReport->message }}</p>
                            @if($trackedReport->operator_note)
                                <div class="pt-3 border-t border-slate-200">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-[#0F766E]">Tanggapan Operator</div>
                                    <p class="text-slate-700 mt-1">{{ $trackedReport->operator_note }}</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="bg-white border border-rose-200 p-4 text-sm text-rose-800">
                            Nomor tiket laporan tidak ditemukan.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection
