<header class="topbar">
    <div class="topbar-title">{{ config('institution.system.description') }}</div>

    <div class="topbar-user">
        <div class="topbar-role">{{ auth()->user()->role_name }}</div>
        <div class="topbar-period">Período {{ $currentPeriod?->name ?? 'sin período vigente' }}</div>
    </div>
</header>
