---
title: Processing Bulk Actions
weight: 3
---

Define a public method for each key in the bulk actions array. Use `getSelected()` to read selected primary keys and `clearSelected()` after a successful action.

When the browser updates `selected`, the table checks the keys against `builder()` and any `setBulkActionsRowFilter()` callback. This adds a query for a nonempty selection, with larger selections checked in batches. A user can still call your public action when its button is hidden. Scope the query to the current user and authorize the operation inside the action.

This example uses a users table with an `id` primary key and a user update policy.

```php
public array $bulkActions = [
    'activateSelected' => 'Activate',
];

public function activateSelected(): void
{
    $users = $this->builder()->whereKey($this->getSelected())->get();

    foreach ($users as $user) {
        \Illuminate\Support\Facades\Gate::authorize('update', $user);
    }

    foreach ($users as $user) {
        $user->active = true;
        $user->saveOrFail();
    }

    $this->clearSelected();
}
```
