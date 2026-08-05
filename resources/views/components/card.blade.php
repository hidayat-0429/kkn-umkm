@props([
    'image' => null,
    'imageAlt' => 'Card image',
    'category' => null,
    'categoryColor' => 'emerald',  // emerald, teal, slate
    'title' => null,
    'description' => null,
    'href' => null,
    'hoverable' => true,
    'variant' => 'default', // default, featured
])

@php
  $hoverClasses = $hoverable 
    ? 'hover:shadow-xl hover:-translate-y-1 hover:border-emerald-300 group'
    : '';

  $categoryColorMap = [
    'emerald' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'teal' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'slate' => 'bg-slate-100 text-slate-700 border-slate-200',
  ];
@endphp

<div {{ $attributes->merge(['class' => "bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 flex flex-col h-full $hoverClasses"]) }}>
  
  {{-- Image Section --}}
  @if($image)
    <div class="relative overflow-hidden bg-slate-100 aspect-[4/3] w-full">
      <img 
        src="{{ $image }}" 
        alt="{{ $imageAlt }}"
        loading="lazy"
        class="w-full h-full object-cover {{ $hoverable ? 'group-hover:scale-110' : '' }} transition-transform duration-500"
        onerror="this.src='{{ asset('images/no-image.png') }}'"
      >
      
      <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 via-transparent to-transparent {{ $hoverable ? 'opacity-0 group-hover:opacity-100' : '' }} transition-opacity duration-300"></div>
      
      {{-- Category Badge --}}
      @if($category)
        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-bold backdrop-blur-sm border {{ $categoryColorMap[$categoryColor] ?? $categoryColorMap['emerald'] }} shadow-sm">
          {{ $category }}
        </span>
      @endif
    </div>
  @endif

  {{-- Content Section --}}
  <div class="p-5 flex flex-col flex-1 justify-between space-y-4">
    <div class="space-y-1.5">
      @if($title)
        <h3 class="text-lg font-bold text-slate-900 line-clamp-2 {{ $hoverable ? 'group-hover:text-emerald-800' : '' }} transition-colors duration-200">
          {{ $title }}
        </h3>
      @endif
      
      @if($description)
        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed">
          {{ $description }}
        </p>
      @endif
    </div>

    {{-- Footer Section --}}
    @if($slot->isNotEmpty() || $href)
      <div class="pt-4 border-t border-slate-100">
        @if($slot->isNotEmpty())
          {{ $slot }}
        @elseif($href)
          <a href="{{ $href }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-800 hover:text-emerald-800 transition-colors">
            <span>Lihat Detail</span>
            <svg class="w-3.5 h-3.5 {{ $hoverable ? 'group-hover:translate-x-1' : '' }} transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </a>
        @endif
      </div>
    @endif
  </div>
</div>





