<!-- resources/views/livewire/language-switcher.blade.php -->
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center gap-2 px-4 py-2 text-sm">
        {{ $languages[$currentLanguage] }}
        <x-heroicon-s-chevron-down class="w-4 h-4" />
    </button>

    <div x-show="open" @click.outside="open = false" class="absolute z-10 mt-2 w-40 bg-white rounded-md shadow-lg">
        @foreach($languages as $code => $name)
        <button
            wire:click="changeLanguage('{{ $code }}')"
            class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100">
            {{ $name }}
        </button>
        @endforeach
    </div>
</div>