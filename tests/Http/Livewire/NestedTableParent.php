<?php

namespace Rappasoft\LaravelLivewireTables\Tests\Http\Livewire;

use Livewire\Component;

final class NestedTableParent extends Component
{
    public function render(): string
    {
        return <<<'HTML'
            <div>
                <div>ParentComponentTest</div>
                <div><livewire:child /></div>
            </div>
            HTML;
    }
}
