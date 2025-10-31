@props(['size' => 'default', 'showText' => true])

@php
    $sizeClasses = [
        'small' => 'w-8 h-8',
        'default' => 'w-10 h-10',
        'large' => 'w-12 h-12',
        'xl' => 'w-16 h-16',
    ];
    
    $textSizeClasses = [
        'small' => 'text-lg',
        'default' => 'text-2xl',
        'large' => 'text-3xl',
        'xl' => 'text-4xl',
    ];
    
    $logoSize = $sizeClasses[$size] ?? $sizeClasses['default'];
    $textSize = $textSizeClasses[$size] ?? $textSizeClasses['default'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <!-- Palm Tree Logo Image -->
    <img src="{{ asset('images/logo.png') }}" 
         alt="PalmTrace Logo" 
         class="{{ $logoSize }} object-contain">
    
    <!-- Text -->
    @if($showText)
    <span class="{{ $textSize }} font-bold">
        <span class="text-[#2d6b30]">PALM</span><span class="text-[#1e3a52]">TRACE</span>
    </span>
    @endif
</div>
