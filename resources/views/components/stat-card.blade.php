@props(['label', 'value', 'color' => ''])
<div class="pink-card h-100 p-3 p-md-4">
    <div class="small font-weight-bold text-uppercase" style="color: var(--berry-500); letter-spacing: 0.04em;">{{ $label }}</div>
    <div class="h2 font-weight-bold mt-2 mb-0 {{ $color }}" style="color: var(--berry-900);">{{ $value }}</div>
</div>
