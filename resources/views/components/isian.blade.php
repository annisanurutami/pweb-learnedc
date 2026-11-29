@props(['label', 'name', 'type' => 'text', 'nilai' => null, 'wajib' => true])
<label class="field"><span>{{ $label }}</span><input name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $nilai) }}" {{ $attributes }} @required($wajib)></label>
