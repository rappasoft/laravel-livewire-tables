<?php

namespace Rappasoft\LaravelLivewireTables\Tests\Visuals;

use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Rappasoft\LaravelLivewireTables\Tests\Http\Livewire\NestedPetsTable;
use Rappasoft\LaravelLivewireTables\Tests\Http\Livewire\NestedTableParent;
use Rappasoft\LaravelLivewireTables\Tests\TestCase;

#[Group('Visuals')]
final class CustomisationsVisualsTest extends TestCase
{
    public function test_can_use_as_nested(): void
    {
        Livewire::test([NestedTableParent::class, 'child' => NestedPetsTable::class])
            ->assertSee('ParentComponentTest')
            ->assertSee('Cartman');
    }
}
