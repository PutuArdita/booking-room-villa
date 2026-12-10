<form method="GET" {{ $attributes->merge(['class' => 'mb-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200']) }}>
    {{ $slot }}
</form>