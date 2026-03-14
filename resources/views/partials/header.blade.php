<header class="app-header">
    <div class="header-inner">
        <div class="logo">
            @if(isset($global_setting) && $global_setting->logo)
                <img src="{{ Storage::url($global_setting->logo) }}" alt="Logo" style="height: 32px; width: auto; border-radius: 4px; object-fit: contain;">
            @else
                <div class="logo-icon">TF</div>
            @endif
            <a href="{{ route('tasks.index') }}" style="text-decoration: none;">
                <h1>{{ isset($global_setting) && $global_setting->company_name ? $global_setting->company_name : 'TaskFlow' }}</h1>
            </a>
        </div>

        @auth
        <div style="display: flex; align-items: center; gap: 16px;">
            <div class="header-badge" style="display: flex; align-items: center; gap: 8px;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--success); display: inline-block;"></span>
                <a href="{{ route('profile.edit') }}" style="color: inherit; text-decoration: none;">{{ Auth::user()->name }}</a>
            </div>

            @hasAccess('admin.dashboard')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm" style="padding: 6px 12px; font-size: 13px;">Analitik Admin</a>
            @endhasAccess

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 13px;">Keluar</button>
            </form>
        </div>
        @else
        <div class="header-badge">Manajemen Tugas Digital</div>
        @endauth
    </div>
</header>
