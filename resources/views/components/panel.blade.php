
@php
    $classes = 'p-4 bg-red-50/5 rounded-xl flex gap-x-6  border border-transparent hover:border-blue-600 group transition-colors duration-300';
@endphp
<div {{ $attributes(['class'=>$classes]) }}>
    {{ $slot }}
</div>
