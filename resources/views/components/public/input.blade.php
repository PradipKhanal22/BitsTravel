@props(['type' => 'text', 'name', 'label' => null, 'placeholder' => null, 'value' => null, 'required' => false, 'error' => null, 'light' => false])

<div class="space-y-1">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium {{ $light ? 'text-white' : 'text-dark' }}">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        value="{{ old($name, $value) }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => $light ? 'input-field-light' : 'input-field']) }}
    >
    @if($error)
        <p class="text-sm text-red-500">{{ $error }}</p>
    @endif
</div>
