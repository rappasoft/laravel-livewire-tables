---
title: Bulk Action Export
weight: 3
---

This [Laravel Excel](https://laravel-excel.com) example uses a user export policy. It exports only approved fields from records the current user can export.

```php
use App\Exports\UsersExport;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

public function bulkActions(): array
{
    return [
        'export' => 'Export',
    ];
}

public function export()
{
    $users = $this->builder()->whereKey($this->getSelected())->get();
    $rows = $users->map(function ($user) {
        Gate::authorize('export', $user);

        return $user->only(['id', 'name']);
    });

    $this->clearSelected();

    return Excel::download(new UsersExport($rows), 'users.xlsx');
}
```

The export class returns the authorized rows without running another query.

```php
<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection
{
    public function __construct(private Collection $rows) {}

    public function collection(): Collection
    {
        return $this->rows;
    }
}
```
