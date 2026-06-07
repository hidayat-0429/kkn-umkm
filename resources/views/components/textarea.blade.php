@props([
    'label' => null,
    'name' => '',
    'placeholder' => '',
    'rows' => 5,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'maxLength' => null,
])

<div class="space-y-1.5">
  @if($label)
    <label for="{{ $name }}" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
      {{ $label }}
      @if($required)
        <span class="text-red-600 ml-0.5">*</span>
      @endif
    </label>
  @endif

  <textarea 
    id="{{ $name }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    placeholder="{{ $placeholder }}"
    {{ $required ? 'required' : '' }}
    {{ $disabled ? 'disabled' : '' }}
    {{ $maxLength ? "maxlength=$maxLength" : '' }}
    {{ $attributes->merge(['class' => 
      'w-full px-4 py-3 rounded-xl ' .
      'border-2 border-slate-200 ' .
      'focus:border-emerald-800 focus:ring-4 focus:ring-emerald-800/10 ' .
      'transition-all duration-200 ' .
      'placeholder-slate-400 text-slate-700 ' .
      'shadow-sm focus:shadow-md ' .
      'resize-none ' .
      'disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed ' .
      ($error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : '')
    ]) }}
  >{{ $slot }}</textarea>

  @if($maxLength)
    <div class="text-right text-xs text-slate-500 font-medium">
      <span class="current-length">0</span> / {{ $maxLength }} karakter
    </div>
  @endif

  @if($error)
    <p class="text-xs text-red-600 font-medium mt-1 flex items-center gap-1">
      <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586l-6.687-6.687a1 1 0 00-1.414 1.414l8.1 8.1a1 1 0 001.414 0l8.1-8.1z"/>
      </svg>
      {{ $error }}
    </p>
  @endif

  @if($hint)
    <p class="text-xs text-slate-500 font-medium mt-1">
      {{ $hint }}
    </p>
  @endif
</div>




