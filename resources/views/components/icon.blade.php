@props([
    'name',
    'size' => 18,
    'class' => '',
])
<svg {{ $attributes->merge(['class' => trim('ico '.$class)]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('arrow')
<path d="M4 12h15m-6-6 6 6-6 6"/>
@break
@case('arrow-ur')
<path d="M7 17 17 7M8 7h9v9"/>
@break
@case('left')
<path d="M20 12H5m6-6-6 6 6 6"/>
@break
@case('right')
<path d="M4 12h15m-6-6 6 6-6 6"/>
@break
@case('play')
<path d="M8 5.5v13l10.5-6.5z" fill="currentColor" stroke="none"/>
@break
@case('plus')
<path d="M12 5v14M5 12h14"/>
@break
@case('close')
<path d="M6 6l12 12M18 6 6 18"/>
@break
@case('menu')
<path d="M4 9h16M4 15h16"/>
@break
@case('check')
<path d="m5 12.5 4.5 4.5L19 7.5"/>
@break
@case('mail')
<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>
@break
@case('spark')
<path d="M12 2v20M2 12h20M4.9 4.9l14.2 14.2M19.1 4.9 4.9 19.1"/>
@break
@case('instagram')
<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor"/>
@break
@case('behance')
<path d="M3 7h5.2a2.6 2.6 0 0 1 0 5.2H3zm0 5.2h5.8a2.9 2.9 0 0 1 0 5.8H3zM14.5 8h5M13.6 14.2h7.4a3.7 3.7 0 1 0-1 2.6"/>
@break
@case('vimeo')
<path d="M3 9.2c1.6-1.4 3-3 4.3-2.8 1.6.2 1.7 4.3 2.4 6.7.6 1.9 1 2.8 1.4 2.8.7 0 2.5-2.8 2.9-4.4.4-1.7-.6-2.4-2-1.6.9-3.3 5.5-4 5.6-.6.1 2.9-4.6 9.7-7.3 9.7-2 0-2.6-4.6-3.7-8-.5-1.6-1-2-2.7-1.2"/>
@break
@case('linkedin')
<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V16M8 7.8v.1M11.5 16v-5.5M11.5 13c0-1.6 1-2.6 2.3-2.6s2.2.9 2.2 2.6V16"/>
@break
@case('github')
<path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>
@break
@endswitch
</svg>
