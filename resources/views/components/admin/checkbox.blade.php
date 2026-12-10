@props(['name', 'label', 'checked' => false, 'hint' => null])

<div>
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="flex cursor-pointer items-start gap-3">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))
            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500">
        <span>
            <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
            @if ($hint)
                <span class="block text-xs text-gray-500">{{ $hint }}</span>
            @endif
        </span>
    </label>
</div>