---
title: Requirements
weight: 1
---

Use the latest security patch of a [supported Laravel release](https://laravel.com/docs/releases#support-policy) and a compatible [Livewire](https://livewire.laravel.com) version.

| Laravel | PHP versions tested | Livewire versions accepted |
| --- | --- | --- |
| 12 | 8.2 through 8.5 | 3.8.15 or newer 3.x, or 4.4.14 or newer 4.x |
| 13 | 8.3 through 8.6 | 3.8.15 or newer 3.x, or 4.4.14 or newer 4.x |

Composer still permits PHP 8.1 and Laravel 10 or 11 for legacy applications. Those releases are outside security support and no longer run in the package test matrix. Upgrade applications to a supported combination and run `composer audit` against the installed dependencies.
