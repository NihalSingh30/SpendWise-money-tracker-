@props(['name', 'tone' => 'blue'])

<span {{ $attributes->class(['icon-tile', "tone-{$tone}"]) }} aria-hidden="true"><x-icon :name="$name" /></span>
