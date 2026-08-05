@props(['links' => [], 'theme' => 'light'])

@php
    $navClass = $theme === 'dark' ? 'text-emerald-400' : 'text-slate-500';
    $activeClass = $theme === 'dark' ? 'text-white' : 'text-slate-800';
    $hoverClass = $theme === 'dark' ? 'hover:text-white' : 'hover:text-emerald-700';
    $dividerClass = $theme === 'dark' ? 'text-emerald-800/50' : 'text-slate-300';
@endphp

<nav aria-label="Breadcrumb" class="mb-6 flex w-full">
    <ol class="flex items-center space-x-1.5 text-xs sm:text-sm font-medium {{ $navClass }} overflow-x-auto whitespace-nowrap pb-2 scrollbar-hide w-full uppercase tracking-widest font-black">
        <li>
            <a href="{{ url('/') }}" class="{{ $hoverClass }} transition-colors flex items-center py-1 pr-1" aria-label="Beranda">
                Beranda
            </a>
        </li>
        @foreach($links as $label => $url)
            <li>
                <div class="flex items-center">
                    <span class="{{ $dividerClass }} mx-1 sm:mx-2">/</span>
                    @if($loop->last || !$url)
                        <span class="{{ $activeClass }} truncate max-w-[150px] sm:max-w-xs block py-1 pl-1" aria-current="page">{{ $label }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $hoverClass }} transition-colors py-1 px-1">{{ $label }}</a>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
