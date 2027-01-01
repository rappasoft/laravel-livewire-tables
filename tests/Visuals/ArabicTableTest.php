<?php

namespace Rappasoft\LaravelLivewireTables\Tests\Visuals;

use Livewire\Livewire;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\Group;
use Rappasoft\LaravelLivewireTables\Tests\Http\Livewire\PetsTable;
use Rappasoft\LaravelLivewireTables\Tests\TestCase;

#[Group('Visuals')]
final class ArabicTableTest extends TestCase
{
    public function test_arabic_php_translations(): void
    {
        $this->assertArabicTable('livewire-tables::core.');
    }

    #[WithConfig('livewire-tables.use_json_translations', true, defer: false)]
    public function test_arabic_json_translations(): void
    {
        $this->assertArabicTable('livewire-tables::');
        $translations = require __DIR__.'/../../resources/lang/php/ar/core.php';

        foreach ($translations as $key => $value) {
            $this->assertSame($value, __($key));
            $this->assertSame($value, __('livewire-tables::'.$key));
        }
    }

    private function assertArabicTable(string $prefix): void
    {
        app()->setLocale('ar');
        config(['livewire-tables.theme' => 'bootstrap-5']);
        $this->assertSame($prefix, $this->basicTable->getLocalisationPath());
        $this->assertSame('أنت غير متصل بالإنترنت', __($prefix.'You are not connected to the internet'));

        $table = Livewire::test(new class extends PetsTable
        {
            public function configure(): void
            {
                parent::configure();
                $this->setBulkActions(['activate' => 'تفعيل']);
                $this->setBulkActionConfirms(['activate']);
            }
        })->call('sortBy', 'name')
            ->assertSee('خيارات الفرز المطبّقة')
            ->assertSeeHtml('aria-label="إزالة خيار الفرز: Name"')
            ->assertSeeHtml('aria-label="تحديد الكل"')
            ->assertSee('تحديد جميع عناصر الصفحة')
            ->assertSee('إلغاء تحديد الكل')
            ->assertSeeHtml('wire:confirm="هل أنت متأكد من تنفيذ هذه الإجراءات؟"');

        $this->assertSelectionMessages($table->html(), 'تم تحديد جميع الصفوف (5).', 'عدد الصفوف المحددة: 2. هل تريد تحديد جميع الصفوف (5)؟');

        $table->call('setPaginationMethod', 'simple');
        $this->assertSelectionMessages($table->html(), 'تم تحديد جميع الصفوف.', 'عدد الصفوف المحددة: 2. هل تريد تحديد جميع الصفوف؟');

        $table->call('setSearch', 'NoSuchPet')
            ->assertSee('لم يتم العثور على أي عناصر. حاول توسيع نطاق البحث.');
    }

    private function assertSelectionMessages(string $html, string $all, string $prompt): void
    {
        // Substitute the two dynamic counters to verify punctuation and reading order.
        $html = strtr($html, [
            '<strong><bdi dir="ltr" x-text="selectedItems.length"></bdi></strong>' => '2',
            '<strong><bdi dir="ltr" x-text="paginationTotalItemCount"></bdi></strong>' => '5',
        ]);
        $this->assertStringContainsString('<span dir="auto">'.$all.'</span>', $html);
        $this->assertStringContainsString('<span dir="auto">'.$prompt.'</span>', $html);
    }
}
