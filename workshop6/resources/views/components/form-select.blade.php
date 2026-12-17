@props(['name', 'label', 'options' => [], 'selected' => ''])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none']) }}>
        @foreach($options as $optionValue => $optionLabel)
            @php
                $val = is_int($optionValue) ? $optionLabel : $optionValue;
            @endphp
            <option value="{{ $val }}" @selected(old($name, $selected) == $val)>
                {{ $optionLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
