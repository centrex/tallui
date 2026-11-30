<?php

declare(strict_types = 1);

namespace Centrex\TallUi\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Tags extends Component
{
    public function __construct(
        public string $name = 'tags',
        public ?string $label = null,
        public array $value = [],
        public ?string $placeholder = 'Add tag…',
        public ?string $helper = null,
        public ?string $error = null,
        public string $color = 'primary',
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            @php
                // wire:model / wire:model.live → entangle `tags` with the Livewire array property,
                // so the component works inside Livewire forms, not just a submitted <form>.
                $wireModelKey = collect(array_keys($attributes->getAttributes()))
                    ->first(fn ($key) => str_starts_with((string) $key, 'wire:model'));
                $wireModel = $wireModelKey !== null ? $attributes->get($wireModelKey) : null;
                $wireLive = $wireModelKey !== null && str_contains((string) $wireModelKey, '.live');
            @endphp
            <div
                x-data="{
                    @if ($wireModel)
                        tags: $wire.entangle(@js($wireModel)){{ $wireLive ? '.live' : '' }},
                    @else
                        tags: {{ Js::from($value) }},
                    @endif
                    input: '',
                    {{-- An entangled property may arrive as null; always work on a list. Reassign rather than mutate so entangle syncs. --}}
                    get list() { return Array.isArray(this.tags) ? this.tags : []; },
                    add() {
                        const tag = this.input.trim();
                        if (tag && !this.list.includes(tag)) { this.tags = [...this.list, tag]; }
                        this.input = '';
                    },
                    remove(i) { this.tags = this.list.filter((_, j) => j !== i); },
                    onKey(e)  { if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); this.add(); } },
                }"
                class="form-control w-full"
                {{ $attributes->whereDoesntStartWith('wire:model') }}
            >
                @if($label)
                    <label class="label">
                        <span class="label-text font-medium">{{ $label }}</span>
                    </label>
                @endif

                {{-- Hidden inputs for plain form submission (Livewire syncs via entangle instead) --}}
                @unless ($wireModel)
                <template x-for="(tag, i) in list" :key="i">
                    <input type="hidden" name="{{ $name }}[]" :value="tag" />
                </template>
                @endunless

                {{-- Tag display + input --}}
                <div @class([
                    'input input-bordered flex flex-wrap items-center gap-1.5 min-h-[2.5rem] h-auto py-1.5 px-2',
                    'input-error' => $error,
                ])>
                    <template x-for="(tag, i) in list" :key="i">
                        <span @class(['badge gap-1', "badge-{$color}"])>
                            <span x-text="tag"></span>
                            <button type="button" @click="remove(i)" class="hover:opacity-70">&times;</button>
                        </span>
                    </template>
                    <input
                        x-model="input"
                        @keydown="onKey($event)"
                        @blur="add()"
                        type="text"
                        placeholder="{{ $placeholder }}"
                        class="flex-1 min-w-[80px] bg-transparent outline-none border-none text-sm p-0"
                    />
                </div>

                @if($error)
                    <label class="label"><span class="label-text-alt text-error">{{ $error }}</span></label>
                @elseif($helper)
                    <label class="label"><span class="label-text-alt text-base-content/60">{{ $helper }}</span></label>
                @endif
            </div>
            BLADE;
    }
}
