<div class="mb-4">
    <div class="d-flex align-items-center gap-2">
        <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
            <i class="bi bi-trophy fs-4"></i>
        </div>
        <div>
            <div class="fw-bold brand-title">Jewepe Sport</div>
            <small class="brand-subtitle">Persediaan Barang</small>
        </div>
    </div>
</div>
<nav class="nav flex-column">
    @foreach($nav as $group)
        @php $visibleItems = collect($group['items'])->where('show', true); @endphp
        @if($visibleItems->isNotEmpty())
            <div class="nav-section">{{ $group['section'] }}</div>
            @foreach($visibleItems as $item)
                <a class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                    <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
                </a>
            @endforeach
        @endif
    @endforeach
</nav>
