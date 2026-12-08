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
                @foreach($users as $user)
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
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
