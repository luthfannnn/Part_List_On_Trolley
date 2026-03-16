@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#C8102E] focus:ring-[#C8102E] rounded-md shadow-sm']) }}>