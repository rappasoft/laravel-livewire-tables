---
title: Installation
weight: 3
---

Install the package with Composer.

``` bash
composer require rappasoft/laravel-livewire-tables
```

Use Livewire `^3.8.15 || ^4.4.14` and the latest patch of a [supported Laravel version](requirements.md). For an existing application, update both packages together and review the lockfile changes.

```bash
composer update rappasoft/laravel-livewire-tables livewire/livewire --with-all-dependencies
composer audit
```

## Upgrading custom tables

- Keep table configuration in `configure()`. The package limits which methods browsers can call. Check custom Blade templates and JavaScript for calls to package methods outside `browserCallableMethods()`. Prefer the existing bindings, such as `wire:model.live="perPage"`. If necessary, override `browserCallableMethods()` to extend the parent list only with methods you intend to expose. Validate their input.
- Submit reordered rows through `storeReorder()`. The [saving callback](../reordering/saving.md) runs on the server. The properties `reorderStatus`, `currentlyReorderingStatus` and `defaultReorderColumn` are locked.
- Scope `builder()` to the current user's records. Check permissions in every [bulk action](../bulk-actions/processing-bulk-actions.md) and reorder callback. Hiding a button does not authorize an operation.
- Merge updates to published Blade views into your overrides. Column attributes are now escaped. Use plain values and keep attribute names under application control.

## Arabic translations

The Arabic locale supports both PHP translations and `livewire-tables.use_json_translations`. If you published translations, merge the new keys from `resources/lang/php/ar/core.php` or `resources/lang/json/ar.json`. Keep the `:selected` and `:total` placeholders in the complete selection messages. The table uses the shorter messages when the total is unavailable. Other locales can supply the same keys or keep their existing labels.

If you published the bulk action row, update `components/table/tr/bulk-actions.blade.php` and include the new `includes/selection-message.blade.php` template. Set `dir="rtl"` on the page or table container for Arabic layouts.

## Moving to Livewire 4

To upgrade an application to Livewire 4, follow the [Livewire upgrade guide](https://livewire.laravel.com/docs/4.x/upgrading), then clear the application caches:

```bash
php artisan optimize:clear
```

Search and filter blur bindings use `wire:model.live.blur` to preserve Livewire 3 behavior on Livewire 4.1 and later. If you have published package views, merge the updated bindings into your overrides. Custom bindings supplied with `setWireMethod()` are used as provided.
