@props([
    'label' => '',
    'name' => '',
    'id' => null,
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'autocomplete' => null,
])

@php $id = $id ?: $name; @endphp

<div class="mb-3">
    @if ($label)
        <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    @endif
    @if ($type === 'password')
        <div class="auth-password">
            <input type="password" class="form-control" id="{{ $id }}" name="{{ $name }}"
                placeholder="{{ $placeholder }}" value="{{ $value }}" @required($required)
                @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif>
            <button type="button" class="auth-password-toggle" data-toggle-password data-target="#{{ $id }}"
                aria-label="Show password">
                <i class="bi bi-eye"></i>
            </button>
            <div class="invalid-feedback"></div>
        </div>
    @else
        <input type="{{ $type }}" class="form-control" id="{{ $id }}" name="{{ $name }}"
            placeholder="{{ $placeholder }}" value="{{ $value }}" @required($required)
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif>
        <div class="invalid-feedback"></div>
    @endif
</div>