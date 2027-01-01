---
title: Saving
weight: 3
---

When the user clicks **Save**, the browser calls `storeReorder($rows)`. The table checks that reordering is enabled and keeps only rows returned by `builder()`. It passes the primary key and integer position of each row to your configured callback, which defaults to `reorder()`.

Keep the callback protected and authorize updates in your application. Public callbacks also run through `storeReorder()`. A custom frontend must call `storeReorder()` directly. Configure the sort column and reordering status in `configure()`.

For a users table with an `id` primary key and a `sort` column, this example uses the application's user update policy and rolls back the operation if any update fails.

```php
protected function reorder(array $items): void
{
    \Illuminate\Support\Facades\DB::transaction(function () use ($items) {
        foreach ($items as $item) {
            $user = $this->builder()->whereKey($item['id'])->firstOrFail();
            \Illuminate\Support\Facades\Gate::authorize('update', $user);
            $user->sort = $item['sort'];
            $user->saveOrFail();
        }
    });
}
```

If you configure a different primary key or sort column, read the corresponding values with `$item[$this->getPrimaryKey()]` and `$item[$this->getDefaultReorderColumn()]`.
