@props([
    'variant' => 'primary',     // primary, secondary, danger, ghost
    'size' => 'md',             // sm, md, lg
    'href' => null,             // if null, render as <button>
    'icon' => null,             // optional icon (SVG path or component)
    'disabled' => false,
    'loading' => false,
    'fullWidth' => false,
])

@php
  // Variant styles
  $variantClasses = match($variant) {
    'primary' => 'bg-emerald-800 hover:bg-emerald-800 text-white shadow-md shadow-emerald-800/20 hover:shadow-lg hover:shadow-emerald-800/30',
    'secondary' => 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200',
    'danger' => 'bg-red-600 hover:bg-red-700 text-white shadow-md shadow-red-600/20',
    'ghost' => 'bg-transparent hover:bg-slate-100 text-slate-600 border border-slate-200',
    default => 'bg-slate-100 text-slate-600',
  };

  // Size styles
  $sizeClasses = match($size) {
    'sm' => 'px-3 py-2 text-xs rounded-md gap-1.5',
    'md' => 'px-5 py-3 text-sm rounded-xl gap-2',
    'lg' => 'px-7 py-4 text-base rounded-2xl gap-2.5',
    default => 'px-5 py-3 text-sm rounded-xl gap-2',
  };

  // Width
  $widthClass = $fullWidth ? 'w-full' : '';

  // State classes
  $stateClasses = $disabled || $loading ? 'opacity-60 cursor-not-allowed' : 'active:scale-95 transition-transform duration-75';

  // Combine all classes
  $buttonClasses = "inline-flex items-center justify-center font-bold transition-all duration-200 " .
    $variantClasses . ' ' .
    $sizeClasses . ' ' .
    $widthClass . ' ' .
    $stateClasses;
@endphp

@if($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $buttonClasses]) }}>
    @if($icon)
      {{ $icon }}
    @endif
    {{ $slot }}
  </a>
@else
  <button 
    type="button"
    {{ $disabled || $loading ? 'disabled' : '' }}
    {{ $attributes->merge(['class' => $buttonClasses]) }}>
    
    @if($loading)
      <svg class="animate-spin w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
      </svg>
    @endif
    
    @if($icon && !$loading)
      {{ $icon }}
    @endif
    
    {{ $slot }}
  </button>
@endif




