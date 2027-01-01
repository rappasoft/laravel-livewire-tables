@aware([ 'tableName','isTailwind','isBootstrap','isBootstrap4','isBootstrap5', 'localisationPath'])

@if ($isTailwind)
    <div>
        @if ($this->sortingPillsAreEnabled() && $this->hasSorts())
            <div class="mb-4 px-4 md:p-0" x-cloak x-show="!currentlyReorderingStatus">
                <small class="text-gray-700 dark:text-white">{{ __($localisationPath.'Applied Sorting') }}:</small>

                @foreach($this->getSorts() as $columnSelectName => $direction)
                    @php($column = $this->getColumnBySelectName($columnSelectName) ?? $this->getColumnBySlug($columnSelectName))

                    @continue(is_null($column))
                    @continue($column->isHidden())
                    @continue($this->columnSelectIsEnabled && ! $this->columnSelectIsEnabledForColumn($column))

                    <span
                        wire:key="{{ $tableName }}-sorting-pill-{{ $columnSelectName }}"
                        {{
                            $attributes->merge($this->getSortingPillsItemAttributes())
                            ->class([
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium leading-4 capitalize' => $this->getSortingPillsItemAttributes()['default-styling'],
                                'bg-indigo-100 text-indigo-800 dark:bg-indigo-200 dark:text-indigo-900' => $this->getSortingPillsItemAttributes()['default-colors'],
                            ])
                            ->except(['default-styling', 'default-colors'])
                        }}
                    >
                        {{ $column->getSortingPillTitle() }}: {{ $column->getSortingPillDirectionLabel($direction, $this->getDefaultSortingLabelAsc, $this->getDefaultSortingLabelDesc) }}

                        <button
                            wire:click="clearSort('{{ $columnSelectName }}')"
                            type="button"
                            {{
                                $attributes->merge($this->getSortingPillsClearSortButtonAttributes())
                                ->class([
                                    'flex-shrink-0 ml-0.5 h-4 w-4 rounded-full inline-flex items-center justify-center focus:outline-none' => $this->getSortingPillsClearSortButtonAttributes()['default-styling'],
                                    'text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:bg-indigo-500 focus:text-white' => $this->getSortingPillsClearSortButtonAttributes()['default-colors'],
                                ])
                                ->except(['default-styling', 'default-colors'])
                            }}
                        >
                            <span class="sr-only">{{ __($localisationPath.'Remove sort option') }}</span>
                            <x-heroicon-m-x-mark class="h-3 w-3" />
                        </button>
                    </span>
                @endforeach

                <button
                    wire:click.prevent="clearSorts"
                    class="focus:outline-none active:outline-none"
                >
                    <span
                        {{
                            $attributes->merge($this->getSortingPillsClearAllButtonAttributes())
                            ->class([
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium' => $this->getSortingPillsClearAllButtonAttributes()['default-styling'],
                                'bg-gray-100 text-gray-800 dark:bg-gray-200 dark:text-gray-900' => $this->getSortingPillsClearAllButtonAttributes()['default-colors'],
                            ])
                            ->except(['default-styling', 'default-colors'])
                        }}
                    >
                        {{ __($localisationPath.'Clear') }}
                    </span>
                </button>
            </div>
        @endif
    </div>
@elseif ($isBootstrap)
    <div>
        @if ($this->sortingPillsAreEnabled() && $this->hasSorts())
            <div class="lwt-pills" x-cloak x-show="!currentlyReorderingStatus">
                <span class="lwt-pills__label">
                    {{ __($localisationPath.'Applied Sorting') }}
                </span>

                @foreach($this->getSorts() as $columnSelectName => $direction)
                    @php($column = $this->getColumnBySelectName($columnSelectName) ?? $this->getColumnBySlug($columnSelectName))

                    @continue(is_null($column))
                    @continue($column->isHidden())
                    @continue($this->columnSelectIsEnabled && ! $this->columnSelectIsEnabledForColumn($column))

                    <div
                        wire:key="{{ $tableName . '-sorting-pill-' . $columnSelectName }}"
                        {{
                            $attributes->merge($this->getSortingPillsItemAttributes())
                            ->class([
                                'lwt-pill' => $this->getSortingPillsItemAttributes()['default-styling'],
                            ])
                            ->except(['default-styling', 'default-colors', 'type'])
                        }}
                    >
                        <span class="lwt-pill__title">{{ $column->getSortingPillTitle() }}</span>
                        <span class="lwt-pill__value">{{ $column->getSortingPillDirectionLabel($direction, $this->getDefaultSortingLabelAsc, $this->getDefaultSortingLabelDesc) }}</span>

                        <button
                            type="button"
                            wire:click="clearSort(@js($columnSelectName))"
                            {{
                                $attributes->merge($this->getSortingPillsClearSortButtonAttributes())
                                ->merge(['aria-label' => __($localisationPath.'Remove sort option').': '.$column->getSortingPillTitle()])
                                ->class([
                                    'lwt-pill__remove' => $this->getSortingPillsClearSortButtonAttributes()['default-styling'],
                                ])
                                ->except(['default-styling', 'default-colors', 'type'])
                            }}
                        >
                            <x-heroicon-m-x-mark class="lwt-btn__icon" aria-hidden="true" style="font-size: 0.7rem;" />
                        </button>
                    </div>
                @endforeach

                <button
                    type="button"
                    wire:click.prevent="clearSorts"
                    {{
                        $attributes->merge($this->getSortingPillsClearAllButtonAttributes())
                        ->merge(['aria-label' => __($localisationPath.'Clear').': '.__($localisationPath.'Applied Sorting')])
                        ->class([
                            'lwt-pills__clear' => $this->getSortingPillsClearAllButtonAttributes()['default-styling'],
                        ])
                        ->except(['default-styling', 'default-colors', 'type'])
                    }}
                >
                    <x-heroicon-o-x-circle class="lwt-btn__icon" aria-hidden="true" />
                    <span>{{ __($localisationPath.'Clear') }}</span>
                </button>
            </div>
        @endif
    </div>
@endif
