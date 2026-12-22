# Register and run TypeRocket v7 jobs

## Choose the registration path

TypeRocket Core includes Action Scheduler through Composer and supports Action Scheduler 3.9 and 4.x. Check which version is active when multiple plugins provide it.

- **Application owns the TypeRocket config.** Check that `TypeRocket\Services\JobQueueRunner` is in `app.services`. If you use Galaxy, `php galaxy make:job RefreshRegistrationCount` scaffolds the class and updates the registry when the config file exists and can be updated. Otherwise add the actual job FQCN to the `jobs` array in `config/queue.php`.
- **Companion plugin or theme owns only its code.** Use the installed TypeRocket runtime and its Action Scheduler. Load the class with the companion's autoloader and add the following hook from the bootstrap. Preserve the site's existing config and queue mode. If the runner is missing in an installation you control, it can be added through `typerocket_services` before the service loader runs. Check the active runner before dispatching.

```php
use Example\Events\Jobs\RefreshRegistrationCount;
use TypeRocket\Utility\Jobs\Queue;

add_action('typerocket_loaded', static function () {
    Queue::registerJob(RefreshRegistrationCount::class);
});
```

Use one registration path per job. Keep it available outside the admin and on WP-CLI or cron requests. TypeRocket can fire `typerocket_loaded` before Action Scheduler initializes on WordPress `init` at priority 1. Register the class in `typerocket_loaded`. If you dispatch during startup, use `action_scheduler_init` or a callback that runs after it. [Queues and jobs](https://typerocket.com/docs/v7/queues/) · [Action Scheduler initialization](https://actionscheduler.org/api/)

## Example on Open

Refresh a derived registration count after an event has been saved. The job gets a record ID and can safely recompute the same value if run again. It uses the grouped metadata from an event editor with a registration-button Repeater. Keep the inherited constructor where possible. Dispatch creates the job with its payload, and the worker reconstructs it and calls `handle()` without parameters. Resolve services inside `handle()` using the application’s usual service access.

```php
<?php

namespace Example\Events\Jobs;

use TypeRocket\Utility\Jobs\Job;

class RefreshRegistrationCount extends Job
{
    public function handle(): void
    {
        $id = filter_var(
            $this->payload['event_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false || get_post_type($id) !== 'event') {
            return;
        }

        $settings = get_post_meta($id, 'event_editor_repeatable', true);
        $buttons = is_array($settings) ? ($settings['registration_buttons'] ?? []) : [];
        $count = is_array($buttons) ? count($buttons) : 0;
        $updated = update_post_meta($id, 'example_registration_count', $count);

        if ($updated === false && (string) get_post_meta($id, 'example_registration_count', true) !== (string) $count) {
            throw new \RuntimeException('Could not write the registration count.');
        }
    }
}
```

After the TypeRocket fields for the event have been persisted successfully, call `RefreshRegistrationCount::dispatch(['event_id' => $id]);` from the save flow you own. When the save runs in a transaction, enqueue after commit so the worker can read the record.

## Dispatch results and timing

- In queued mode, a positive result is the Action Scheduler action ID. Zero signals that scheduling failed. An unregistered job or a duplicate rejected by `AllowOneInSchedule` throws an `Error`. When staff need to trace work, keep the accepted action ID alongside the application’s record or operation. Report enqueue failure separately from a successful primary save.
- Set the job’s `DELAY` constant for a default delay in seconds, or pass a Unix timestamp as the second argument to `dispatch()` to override it. A due time marks eligibility. The runner and its backlog determine the start time.
- For local inline execution, set `'mode' => 'sync'` at the top level of `config/queue.php`. A successful inline dispatch returns `-1` and a thrown exception reaches the caller. It skips scheduling, overlap checks, action logs, and the scheduler’s `failed()` callback. Test queued mode separately.
- Each dispatch schedules one action. For recurring work, use the existing recurring trigger. For multi-stage work with an ordering dependency, enqueue the next stage after the current one succeeds. For large jobs, use short batches with a saved cursor when the work needs to resume.

## Verify the runner

1. Dispatch one job in scheduled mode. Find its action ID or its `typerocket_job.<FullyQualifiedJobClass>` hook in **Tools → Scheduled Actions**, or **WooCommerce → Status → Scheduled Actions** on a WooCommerce site. Check saved arguments, due time, pending status, and the log. In a queued handler, `$this->id`, `$this->action`, `$this->context`, and `logToAction()` provide action context. Action arguments and log messages are visible in the admin.
2. Let the site's runner pick it up, or run a hook-scoped command in the sandbox. Use that filtering only for jobs without implicit ordering dependencies on other hooks.

   ```sh
   wp action-scheduler run --hooks='typerocket_job.Example\Events\Jobs\RefreshRegistrationCount' --batch-size=25 --batches=1
   ```

3. Confirm the handler’s effect and a completed action. For overlap, check the replacement ID and its progress. Test the chosen duplicate policy and a controlled failure. For external writes, cover success, a temporary error followed by a deliberate retry, a permanent error, and duplicate input against a stub or sandbox. Keep old job classes and compatible payload handlers available while older actions are pending.
4. Check the age of pending actions and choose a runner frequency and batch size for the workload. If a host-scheduled WP-CLI command replaces the default runner, confirm other hooks still have a runner. A hook-scoped command only processes the selected hooks. `Queue::run()` processes the shared scheduler queue, so use a disposable site for direct tests. [Scheduled Actions screen](https://actionscheduler.org/admin/) · [Action Scheduler WP-CLI](https://actionscheduler.org/wp-cli/)
