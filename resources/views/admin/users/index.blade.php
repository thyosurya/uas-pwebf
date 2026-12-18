@extends('layouts.admin')

@section('title', 'Pengguna Sistem — TransLoka')
@section('page_title', 'Manajemen Pengguna Sistem')
@section('page_subtitle', 'Kelola akun administrator, operator loket, dan penumpang terdaftar.')

@section('header_actions')
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Pengguna
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Akun</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Administrator</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['admin'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Operator Loket</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['operator'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penumpang</div>
            <div class="font-serif text-2xl font-medium text-slate-700 mt-1">{{ $summary['passenger'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-5">
            <label for="usr_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Nama, Email, atau Telepon</label>
            <input id="usr_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: admin@transloka.id" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="usr_role" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Peran</label>
            <select id="usr_role" name="role" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua peran</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="operator" @selected(request('role') === 'operator')>Operator</option>
                <option value="passenger" @selected(request('role') === 'passenger')>Penumpang</option>
            </select>
        </div>
        <div class="lg:col-span-3">
            <label for="usr_sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Urutkan</label>
            <select id="usr_sort" name="sort" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="role" @selected(request('sort', 'role') === 'role')>Hierarki Peran</option>
                <option value="name" @selected(request('sort') === 'name')>Nama A–Z</option>
                <option value="newest" @selected(request('sort') === 'newest')>Terbaru Terdaftar</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'role', 'sort']))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Nama</th>
                    <th class="px-4 py-3.5">Email</th>
                    <th class="px-4 py-3.5">Telepon</th>
                    <th class="px-4 py-3.5">Peran</th>
                    <th class="px-4 py-3.5">Riwayat Tiket</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $user->email }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 text-xs uppercase border {{ $user->role === 'admin' ? 'border-slate-800 bg-slate-900 text-white' : ($user->role === 'operator' ? 'border-teal-200 bg-teal-50 text-teal-800' : 'border-slate-200 bg-slate-100 text-slate-700') }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $user->bookings_count }} tiket</td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            @if(auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-600">Tidak ada akun pengguna yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $users->links() }}
        </div>
    @endif
@endsection
