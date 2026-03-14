@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            Pengaturan Hak Akses (Role)
        </h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card" style="padding: 24px; overflow-x: auto;">
        <form action="{{ route('admin.roles.update') }}" method="POST">
            @csrf

            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border);">
                        <th style="text-align: left; padding: 12px; color: var(--ink-muted); width: 200px;">Menu / Halaman</th>
                        @foreach($roles as $role)
                            <th style="padding: 12px; color: white; text-align: center; text-transform: capitalize;">
                                @if($role === 'superadmin')
                                    <span class="badge badge-priority-tinggi">Superadmin</span>
                                @elseif($role === 'admin')
                                    <span class="badge badge-priority-sedang">Admin</span>
                                @elseif($role === 'manager')
                                    <span class="badge badge-priority-rendah">Manager</span>
                                @else
                                    <span class="badge badge-category">User Biasa</span>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 16px 12px; color: white;">
                            <span style="display: inline-block; width: 24px;">{{ $menu->icon }}</span>
                            {{ $menu->name }}
                        </td>
                        @foreach($roles as $role)
                            <td style="padding: 16px 12px; text-align: center;">
                                <input type="checkbox"
                                       name="permissions[{{ $role }}][{{ $menu->id }}]"
                                       value="1"
                                       style="width: 18px; height: 18px; accent-color: var(--brand); cursor: pointer;"
                                       @if($role === 'superadmin') checked disabled @endif
                                       @if(in_array($menu->id, $roleMenus[$role] ?? [])) checked @endif>

                                @if($role === 'superadmin')
                                    <input type="hidden" name="permissions[superadmin][{{ $menu->id }}]" value="1">
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 24px; text-align: right;">
                <button type="submit" class="btn btn-primary" style="background: var(--brand); color: white; padding: 10px 24px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
