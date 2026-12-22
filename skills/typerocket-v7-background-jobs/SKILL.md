---
name: typerocket-v7-background-jobs
description: Build background work with TypeRocket v7 Core Jobs and Action Scheduler. Use when a save, import, outbound API call, webhook, notification, sync, or bulk task can finish later or needs observable progress, bounded retries, or protection against duplicate effects.
---

# TypeRocket v7 background jobs

Reach for TypeRocket Jobs when an operation can finish after the current request. WordPress ships WP-Cron for scheduling callbacks. TypeRocket Core supplies a job class, dispatch API, and an Action Scheduler queue with action IDs, statuses, and logs. Open includes the job APIs. Verify the queue runner on the installation you’re working with. [TypeRocket queues](https://typerocket.com/docs/v7/queues/) · [WP-Cron](https://developer.wordpress.org/plugins/cron/) · [Action Scheduler](https://actionscheduler.org/)

| Situation | Start here |
| --- | --- |
| Validation, authorization, or the write the user needs to confirm | Complete it in the current request. Queue follow-up work once those changes are durable. |
| Update an external contact after a save, generate a report, send a follow-up, or import many rows | Use a registered TypeRocket Job. Queue stable identifiers and process large work in bounded batches. |
| A regular trigger is needed | Follow the site's existing scheduler for the trigger and dispatch a TypeRocket Job for the work. `Job::dispatch()` schedules one action. |
| The project already has a worker or an integration with its own delivery queue | Trace that workflow first. Keep the implementation that already owns delivery, deduplication, and status. |

## Wire the job

1. Verify the host loads `TypeRocket\Services\JobQueueRunner`, Action Scheduler initializes, and `queue.mode` is suitable. Use `sync` for local inline execution and verify real scheduling in queued mode.
2. Reuse an existing job or extend `TypeRocket\Utility\Jobs\Job` and implement `handle()`. Register it in the app’s `queue.jobs` list or from the companion plugin or theme using `Queue::registerJob()`. The job class and registration must also load in worker requests.
3. Dispatch after the primary write or transaction commits and Action Scheduler is initialized. Use `typerocket_loaded` to register the job and `action_scheduler_init` if you need to dispatch during startup. Pass small JSON-compatible values, such as the record ID and an operation ID. Load secrets from the existing integration settings inside the worker. Decide whether the job should read current state or use a stored snapshot of the intended change.
4. Verify the resulting action was queued and that the worker ran it. A positive action ID confirms enqueueing. Verify both the final action status and the job’s actual effect. Follow the replacement action ID when a job was postponed.

## Handle integration outcomes

- Keep API calls in the existing provider client or a small adapter. Set a timeout and classify responses according to the provider’s contract. Success may mean accepted for processing, with delivery status arriving later.
- Make repeated execution safe. Use the operation's stable ID with the provider’s idempotency API when available, and record the outcome per operation where duplicate effects matter. An uncertain response can mean the provider already applied the change.
- Retry only failures the integration can safely repeat. Cap the attempts, use delays, and honor provider retry guidance. In queued mode, TypeRocket logs thrown failures and calls `failed()` when it could construct the job. Define the retry policy in the application. Keep credentials, full request bodies, and sensitive responses out of action arguments and logs.
- For incoming webhooks, verify the provider request with its supported mechanism and persist the delivery ID before acknowledging accepted work. Reuse the application's existing route and enqueue from the accepted, validated event so duplicate deliveries can be recognized.

See [setup and worker checks](references/queue-setup.md) for registration, delays, and an Open example. Read [overlap and failure policies](references/queue-policies.md) before adding duplicate controls, retries, or cleanup. Test scheduled mode on a sandbox with real Action Scheduler execution. Use a fake client or a provider sandbox to test external responses and duplicate handling.
