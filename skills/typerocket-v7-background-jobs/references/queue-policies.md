# Duplicate jobs, overlap, and failure policies

## Choose a concurrency policy

| What the queue needs | TypeRocket behavior |
| --- | --- |
| Each request represents separate work | Use a standard job. Identical payloads can produce more than one action. |
| One outstanding rebuild covers all requests | Implement `TypeRocket\Utility\Jobs\Interfaces\AllowOneInSchedule`. If any action of the same job class is pending or running, TypeRocket calls `alreadyScheduled($firstFoundActionId)`, logs against the first action, and rejects the new dispatch with an `Error`. The first payload stays as scheduled. |
| Keep each action, and postpone work while another action of the class is running | Implement `TypeRocket\Utility\Jobs\Interfaces\WithoutOverlapping`. TypeRocket skips this attempt’s `handle()` and schedules a replacement with the same payload. The original action completes. Follow `postponed($newActionId)` and the action log to see when the work finishes. |

Both interfaces operate across the job class. Use an application operation key, atomic state change, or per-record lock when uniqueness or exclusion belongs to a record. `Queue::findScheduledJob(Queue::HOOK_PREFIX . SomeJob::class)` can locate a pending or running action once Action Scheduler is ready. That lookup is a snapshot. Keep the duplicate and overlap policies separate so the duplicate check does not block the overlap replacement.

`WithoutOverlapping` can create a replacement due immediately on an already-due action. To give a running action time to finish, scope `typerocket_job_postpone_delay` to the intended class. Its default is `0`, which preserves the existing schedule. `willPostpone(): bool` can opt an individual action out of postponement.

```php
use Example\Events\Jobs\RefreshRegistrationCount;
use TypeRocket\Utility\Jobs\Interfaces\JobCanQueue;

// This affects RefreshRegistrationCount only if it implements WithoutOverlapping.
add_filter('typerocket_job_postpone_delay', static function ($delay, JobCanQueue $job, $actionId) {
    return $job instanceof RefreshRegistrationCount ? 60 : $delay;
}, 10, 3);
```

[Duplicate and overlapping jobs](https://typerocket.com/docs/v7/queues/#section-duplicate-jobs-and-overlapping-jobs) · [Postponement filter](https://typerocket.com/docs/v7/wordpress-hooks/#section-filters-typerocketjobpostponedelay)

## Retry temporary failures deliberately

When a queued handler throws, TypeRocket logs the error, calls `failed(array $data)` if it constructed the job, and rethrows so the scheduler records the failed action. Returning normally completes the attempt. A worker that stops abruptly can be marked failed by scheduler cleanup later, outside this callback.

The failure data includes `message`, `thrown`, `file`, `payload`, `jobClass`, `action`, `actionId`, `context`, and `job`. Classify the throwable using the provider adapter’s error types. Keep credentials and sensitive provider responses out of thrown messages because the queue logs them.

In the job below, `TemporaryPartnerFailure` means the application has classified the operation as safe to retry. Keep the same operation key and schedule a bounded number of retries. A provider timeout might leave the outcome unknown, so reconcile or use the provider’s idempotency support before submitting again.

```php
// Inside a registered job, with TemporaryPartnerFailure imported from your adapter.
public function failed(array $data): void
{
    $payload = $data['payload'];
    $attempt = (int) ($payload['attempt'] ?? 0);

    if (!($data['thrown'] instanceof TemporaryPartnerFailure) || $attempt >= 3) {
        return;
    }

    $payload['attempt'] = $attempt + 1;

    try {
        $retryId = static::dispatch($payload, time() + 60 * (2 ** $attempt));
    } catch (\Throwable) {
        $retryId = 0;
    }

    $this->logToAction($retryId > 0
        ? "Scheduled partner retry as action #{$retryId}."
        : 'Could not schedule partner retry.');
}
```

This schedules retries after 60, 120, and 240 seconds from the successive failures. Each is a separate action and the original remains failed. Prefer the provider’s retry timing when available. If the job implements `AllowOneInSchedule`, schedule its retry from a separate recovery process after the original is marked failed. During `failed()`, the original can still count as running.

## Retention and cleanup

- The scheduler is shared with other plugins. `action_scheduler.retention_period` governs retention for completed and canceled actions. `timeout_period` allows stale pending claims to be released, and `failure_period` allows stale running actions to be marked as failed. These settings use seconds. Set provider request timeouts in the handler or its client.
- On Action Scheduler 4.x, TypeRocket keeps failed actions by default. `action_scheduler.failed_retention_period` can opt into cleanup in seconds. A missing setting or `null` preserves failed actions.
- `Queue::cancelJobs(SomeJob::class)` cancels pending actions for that class. In-progress work may finish. Removal deletes actions and their history. For deliberate TypeRocket-only cleanup, pass `true` to helpers such as `Queue::removeJobsFailed(true)`. Without that argument, matching actions from other plugins are also in scope. Review failure logs before removing them.

[Failure handling and cleanup](https://typerocket.com/docs/v7/queues/#section-failed-actions)
