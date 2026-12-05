---
title: Add a health check
weight: 30
description: Register a check that filagora:doctor runs, so a missing requirement shows up as a clear message.
doc_type: how-to
---

You end up with a check of your own that `filagora:doctor` runs alongside core's, reporting a pass, a warning or a failure.

## Before you start

- A package or application with a service provider.
- `filagora/filagora-core` installed.

## Steps

1. Write a class that implements `Filagora\Core\Contracts\DoctorCheck` and returns a `CheckResult`:

   ```php
   use Filagora\Core\Contracts\DoctorCheck;
   use Filagora\Core\Doctor\CheckResult;

   final class QueueDriverCheck implements DoctorCheck
   {
       public function run(): CheckResult
       {
           return config('queue.default') === 'sync'
               ? CheckResult::warn('Queue driver', 'Jobs run inside the request. Use a real queue in production.')
               : CheckResult::pass('Queue driver', (string) config('queue.default'));
       }
   }
   ```

   Use `CheckResult::pass()`, `warn()` or `fail()`. Each takes a short name and a message. A warning does not fail the run, and a failure does. Report a problem as a result: if your check throws, the doctor turns the exception into a failure for you.

2. Register it in your service provider's `boot` method:

   ```php
   use Filagora\Core\Doctor\Doctor;

   $this->app->make(Doctor::class)->register(new QueueDriverCheck);
   ```

## Check it worked

```bash
php artisan filagora:doctor
```

Your check appears among core's, with its name and message.

## Related

- [Core package reference](/docs/packages/core/)
