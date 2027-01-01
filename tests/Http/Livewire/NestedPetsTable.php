<?php

namespace Rappasoft\LaravelLivewireTables\Tests\Http\Livewire;

final class NestedPetsTable extends PetsTable
{
    public function configure(): void
    {
        parent::configure();
        $this->setLayout('livewire-tables::tests.layout1');
    }
}
