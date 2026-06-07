@props([
    'type' => 'info',  // success, error, warning, info
    'dismissible' => false,
])

@php
  $typeClasses = match($type) {
    'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
    'error' => 'bg-red-50 border-red-200 text-red-800',
    'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
    'info' => 'bg-amber-50 border-amber-200 text-amber-800',
    default => 'bg-slate-50 border-slate-200 text-slate-800',
  };

  $iconClasses = match($type) {
    'success' => 'w-5 h-5 text-emerald-800',
    'error' => 'w-5 h-5 text-red-600',
    'warning' => 'w-5 h-5 text-amber-600',
    'info' => 'w-5 h-5 text-amber-600',
    default => 'w-5 h-5 text-slate-600',
  };
@endphp

<div {{ $attributes->merge(['class' => "p-4 rounded-xl border $typeClasses flex items-start gap-3"]) }}>
  <svg class="{{ $iconClasses }} shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
    @if($type === 'success')
      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
    @elseif($type === 'error')
      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
    @elseif($type === 'warning')
      <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
    @else
      <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1H7a1 1 0 000 2h2a1 1 0 100-2zm2 3a1 1 0 100 2h2a1 1 0 100-2H9z"/>
    @endif
  </svg>

  <div class="flex-1 space-y-1">
    {{ $slot }}
  </div>

  @if($dismissible)
    <button type="button" @click="$el.parentElement.remove()" class="text-current opacity-70 hover:opacity-100 transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  @endif
</div>





