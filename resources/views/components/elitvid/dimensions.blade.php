@props(['sizes'])

{{-- Размеры L / W / H (см) по кадру «растения»; пустые не выводятся --}}
<dl class="rd-dims">
    @foreach ($sizes as $label => $value)
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
    @endforeach
</dl>
