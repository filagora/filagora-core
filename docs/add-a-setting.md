---
title: Add a setting
weight: 20
description: Declare a typed setting with a default, then read and write it in code.
doc_type: how-to
---

You end up with a setting your package owns: it has a default, and code reads and writes it with the right type.

## Before you start

- A package or application with a service provider.
- `filagora/filagora-core` installed, with its migrations run or adopted, so the settings table exists.

## Steps

1. Declare the setting in your service provider's `boot` method:

   ```php
   use Filagora\Core\Settings\SettingDefinition;
   use Filagora\Core\Settings\SettingsRegistry;
   use Filagora\Core\Settings\SettingType;

   $this->app->make(SettingsRegistry::class)->define(new SettingDefinition(
       'forum_post_edit_window_minutes',
       SettingType::Integer,
       30,
       label: 'Forum post edit window minutes',
       description: 'How long regular users may edit their own posts after posting.',
   ));
   ```

   The arguments are the key, the type, the default, a label, a description and `public` (a boolean, `false` unless you set it, stored with the row as `is_public`). Choose the type from this list:

   | Type | Stored and read as |
   | --- | --- |
   | `String` | A string |
   | `Text` | A string, edited in a larger box on the settings screen |
   | `Integer` | An integer |
   | `Boolean` | `true` or `false` |
   | `Json` | An array decoded from JSON |
   | `Page` | A string: a route beginning with `/`, or a CMS page slug |

2. Read the setting where you need it, using the method that matches the type:

   ```php
   $minutes = app(SettingsRegistry::class)->integer('forum_post_edit_window_minutes');
   ```

   There are `string()`, `integer()` and `boolean()` helpers, and `get()` for any type. Each takes a fallback for when the value is missing or has the wrong shape.

3. Write a value from code, if you need to:

   ```php
   app(SettingsRegistry::class)->set('forum_post_edit_window_minutes', 45);
   ```

   `set()` creates the row when it does not exist and takes the type from your definition.

## Check it worked

Before anything is stored, reading the key returns your default:

```php
app(SettingsRegistry::class)->integer('forum_post_edit_window_minutes'); // 30
```

After `set()`, the setting is a row on the settings screen of the Filament dashboard, where staff can change it. The screen is denied until the Gate ability `filagora.settings.manage` is defined: with `filagora/filagora-entitlements` installed it maps to an entitlement, and otherwise you define it yourself.

A stored row wins over the default, and the default wins over the fallback you pass in. The registry remembers values for the length of a request and forgets them when a `SettingChanged` event fires.

## Related

- [Core package reference](/docs/packages/core/)
- [Access control](/docs/concepts/access-control/)
