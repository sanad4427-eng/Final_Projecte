<div class="mb-4">
    <label class="block mb-1 font-semibold">
        {{ $label ?? '' }}

    </label>

    <input
        type="text"
        name="{{ $name }}"
        value="{{ $value ?? old($name) }}"
        class="border rounded w-full px-3 py-2"
    >

    @error($name)
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>
