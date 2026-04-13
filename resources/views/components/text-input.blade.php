@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#2a2f47] border-[#3a3f57] text-white focus:border-amber-500 focus:ring-amber-500 rounded-lg']) }}>
