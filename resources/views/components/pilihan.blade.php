@props(['label', 'name', 'wajib' => true])
<label class="field"><span>{{ $label }}</span><select name="{{ $name }}" {{ $attributes }} @required($wajib)>{{ $slot }}</select></label>
