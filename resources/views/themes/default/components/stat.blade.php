@props(['value', 'label', 'icon' => null])

<div class="text-center">
    <div class="text-4xl md:text-5xl font-extrabold text-[var(--brand)]">{{ $value }}</div>
    <div class="mt-2 text-sm md:text-base text-gray-600">{{ $label }}</div>
</div>
