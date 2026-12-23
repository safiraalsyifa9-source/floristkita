<div class="col-6 {{ $col ?? 'col-xl-3' }}">
    <div class="stat-card d-flex gap-3 align-items-center">
        <div class="stat-ico"><i class="fa-solid {{ $icon }}"></i></div>
        <div class="min-w-0">
            <div class="small text-muted text-truncate">{{ $label }}</div>
            <div class="fw-bold fs-5 text-truncate" style="color:var(--rose-deep)">{{ $value }}</div>
        </div>
    </div>
</div>
