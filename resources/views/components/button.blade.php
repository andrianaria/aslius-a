<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex',
]) }}>
    {{ $slot }}
</button>
