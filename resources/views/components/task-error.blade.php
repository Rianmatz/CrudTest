@props(['field', 'bag' => 'default'])

@error($field, $bag)
    <p class="errors">{{ $message }}</p>
@enderror