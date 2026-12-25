---
name: code-patterns
description: Preferred code patterns for Rookology's Vue 3 + TypeScript front end and Laravel back end. Use when writing or reviewing Vue components, composables, dialogs, forms or lists, or when writing Laravel controllers, Form Requests, routes, policies, enums, query scopes, factories or feature tests.
---

# Code patterns

Use these when they fit. Don't add an abstraction before there are two real uses for it.

## Vue

**Map enums with `Record`, not `if` chains.** Adding an enum case then fails type checking until
every map handles it.

```ts
const medalLabel: Record<Medal, string> = {
    [Medal.Gold]: 'Gold',
    [Medal.Silver]: 'Silver',
    [Medal.Bronze]: 'Bronze',
};
```

**Separate choosing from saving.** `ThemePicker` takes a value and emits a change, with no HTTP.
`SavedThemePicker` wraps it and saves. The first then works in forms, previews and tests.

**Generic list components with a typed slot.** The list owns layout and the empty state; the parent
owns the row.

```vue
<script setup lang="ts" generic="T extends { id: number | string }">
defineProps<{ items: T[]; emptyText: string }>();
</script>

<template>
    <ul v-if="items.length">
        <li v-for="item in items" :key="item.id"><slot name="row" :item="item" /></li>
    </ul>
    <p v-else>{{ emptyText }}</p>
</template>
```

**One generic composable per behaviour, not one per model.** For create/edit dialogs, write a single
`useEditDialog<T>()` that returns `open`, `editing`, `create()` and `edit(item)`.

**Pages stay thin.** A page loads data and arranges feature components. Put those in
`components/<feature>/`, generated shadcn-vue parts in `components/ui/`, and our own shared parts in
`components/shared/`.

**Components don't check which page they are on.** Pass a prop or a slot instead.

**Every form or button that saves:**

- ignores a second submit while the first is running, and clears that state on success and failure
- shows Laravel's 422 messages next to the fields, and other failures as a visible message
- links each `<label>` to its input

**Use shadcn-vue menus and dialogs** instead of hand-made hover menus. They handle the keyboard,
focus and touch.

**Date-only values are not moments.** `new Date('2026-05-06')` is midnight UTC, so it shows as May 5
in New York. Format dates like `earned_on` through one shared helper that keeps the calendar day.

## Laravel

**Show authorization in the route.** Use one route file per domain and `can:` middleware next to
each route that takes a model. A missing check is then easy to spot.

```php
Route::put('/follows/{follow}', [FollowController::class, 'update'])->middleware('can:update,follow');
```

**Check ownership when validating ids from the client.** A plain `exists` rule accepts another
user's row.

```php
Rule::exists('collections', 'id')->where('user_id', $this->user()->id)
```

**Share repeated rules.** If the store and update requests use the same rules, keep them in one place.

**`match` on enums without `default`.** A forgotten case then throws instead of passing silently.

**Name queries with scopes**, such as `active()` or `ordered()`, and reuse them.

**Don't create rows just to show defaults.** Calculate the untouched state, such as an unsolved
trainer position, and create the row on the first real action. Back it with a unique key and
`firstOrCreate()`, which already handles two requests racing.

**No queries in accessors or `$appends`.** They run once per row. Use `withExists()`, `withCount()`
or eager loading.

**Never call `date_default_timezone_set()` per request.** It also changes how `created_at` is saved.
Use the shared "today" helper from the `xp-streaks` skill.

## Tests

- Name factory states after what they mean: `->completed()`, `->dueToday()`.
- Use `afterCreating()` to build the related rows a model always needs.
- Freeze time with `travelTo()` whenever a date matters.
- For every endpoint that takes a model, test that another user is refused **and** that the owner's
  row is unchanged.
