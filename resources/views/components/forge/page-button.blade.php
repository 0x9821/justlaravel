@props(['action', 'disabled' => false])
<button type="button" class="secondary fui:disabled:opacity-50 fui:disabled:cursor-default" wire:click="{{ $action }}" wire:loading.attr="disabled" @disabled($disabled)>{{ $slot }}</button>
