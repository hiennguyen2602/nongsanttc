@php($showLabel = $showLabel ?? false)
<a
    href="{{ $href }}"
    target="_blank"
    rel="noopener noreferrer"
    class="{{ $showLabel ? 'inline-flex h-10 items-center gap-2 rounded-full bg-slate-50 px-3 text-sm font-medium text-slate-700 ring-1 ring-slate-200 transition hover:bg-white hover:text-brand hover:shadow-sm' : 'flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full shadow-sm transition hover:opacity-90' }}"
    @if (! empty($label)) aria-label="{{ $label }}" @endif
>
    <span class="{{ $showLabel ? 'h-5 w-5 shrink-0' : 'h-full w-full' }}">
        @include('store.partials.icons.' . $platform)
    </span>
    @if ($showLabel && ! empty($label))
        <span>{{ $label }}</span>
    @endif
</a>
