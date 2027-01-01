<?php

namespace Rappasoft\LaravelLivewireTables\Tests\Visuals;

use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Rappasoft\LaravelLivewireTables\Tests\Http\Livewire\PetsTable;
use Rappasoft\LaravelLivewireTables\Tests\TestCase;

#[Group('Visuals')]
final class BootstrapSortingPillsTest extends TestCase
{
    public static function themes(): array
    {
        return [['bootstrap-4'], ['bootstrap-5']];
    }

    #[DataProvider('themes')]
    public function test_sorting_pills_name_native_buttons_and_clear_one_or_all_sorts(string $theme): void
    {
        config(['livewire-tables.theme' => $theme]);

        $table = Livewire::test(new class extends PetsTable
        {
            public function configure(): void
            {
                parent::configure();
                $this->setSingleSortingDisabled();
                $this->setSortingPillsItemAttributes(['class' => 'custom-pill', 'data-pill' => 'test']);
                $this->setSortingPillsClearSortButtonAttributes(['class' => 'custom-remove']);
                $this->setSortingPillsClearAllButtonAttributes(['class' => 'custom-clear']);
            }
        })->call('sortBy', 'id')
            ->call('sortBy', 'name')
            ->assertSeeHtml('class="lwt-pills"')
            ->assertSeeHtml('class="lwt-pill__title">Key</span>')
            ->assertSeeHtml('class="lwt-pill__value">0-9</span>')
            ->assertSeeHtml('data-pill="test"')
            ->assertSeeHtml('custom-pill');

        $document = new \DOMDocument;
        $document->loadHTML($table->html(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        foreach (['Key' => 'id', 'Name' => 'name'] as $title => $field) {
            $buttons = $xpath->query('//button[@type="button" and @aria-label="Remove sort option: '.$title.'"]');
            $this->assertCount(1, $buttons);
            $this->assertSame("clearSort('".$field."')", $buttons->item(0)->getAttribute('wire:click'));
            $this->assertStringContainsString('lwt-pill__remove', $buttons->item(0)->getAttribute('class'));
            $this->assertStringContainsString('custom-remove', $buttons->item(0)->getAttribute('class'));
        }

        $clear = $xpath->query('//button[@type="button" and @aria-label="Clear: Applied Sorting"]');
        $this->assertCount(1, $clear);
        $this->assertSame('clearSorts', $clear->item(0)->getAttribute('wire:click.prevent'));
        $this->assertStringContainsString('lwt-pills__clear', $clear->item(0)->getAttribute('class'));
        $this->assertStringContainsString('custom-clear', $clear->item(0)->getAttribute('class'));

        $table->call('clearSort', 'id')
            ->assertDontSeeHtml('Remove sort option: Key')
            ->assertSeeHtml('Remove sort option: Name')
            ->call('clearSorts')
            ->assertDontSeeHtml('class="lwt-pills"');
    }

    #[DataProvider('themes')]
    public function test_custom_labels_and_styles_can_replace_defaults(string $theme): void
    {
        config(['livewire-tables.theme' => $theme]);
        Livewire::test(new class extends PetsTable
        {
            public function configure(): void
            {
                parent::configure();
                $this->setSortingPillsItemAttributes(['default-styling' => false, 'class' => 'custom-pill']);
                $this->setSortingPillsClearSortButtonAttributes(['default-styling' => false, 'aria-label' => 'Remove custom sort']);
                $this->setSortingPillsClearAllButtonAttributes(['default-styling' => false, 'aria-label' => 'Reset custom sorts']);
            }
        })->call('sortBy', 'name')
            ->assertSeeHtml('class="custom-pill"')
            ->assertSeeHtml('aria-label="Remove custom sort"')
            ->assertSeeHtml('aria-label="Reset custom sorts"')
            ->assertDontSeeHtml('Remove sort option: Name')
            ->assertDontSeeHtml('lwt-pill__remove')
            ->assertDontSeeHtml('lwt-pills__clear');
    }

    public function test_published_filter_pills_item_uses_the_current_markup(): void
    {
        config(['livewire-tables.theme' => 'bootstrap-5']);
        Livewire::test(new class extends PetsTable
        {
            public function filters(): array
            {
                $filters = parent::filters();
                $filters[0]->setFilterPillBlade('livewire-tables::components.tools.filter-pills.pills-item');

                return $filters;
            }
        })->call('setFilter', 'breed', ['1'])
            ->assertSeeHtml('lwt-pill__title')
            ->assertSeeHtml('lwt-pill__value')
            ->assertSeeHtml('wire:key="table-filter-pill-breed"')
            ->assertSeeHtml('lwt-pill__remove')
            ->assertDontSeeHtml('badge-pill');
    }
}
