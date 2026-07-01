@props(['name', 'label' => null, 'options' => [], 'placeholder' => 'Select an option', 'required' => false, 'error' => null, 'light' => false])

<div class="space-y-1">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium {{ $light ? 'text-white' : 'text-dark' }}">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    <select 
        name="{{ $name }}"
        id="{{ $name }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => ($light ? 'input-field-light' : 'input-field')]) }}
    >
        <option value="" disabled selected>{{ $placeholder }}</option>
        @foreach($options as $value => $optionLabel)
            <option value="{{ $value }}" {{ old($name) == $value ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @if($error)
        <p class="text-sm text-red-500">{{ $error }}</p>
    @endif
</div>
