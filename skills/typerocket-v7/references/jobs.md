# Use TypeRocket jobs for background work

TypeRocket Core uses Action Scheduler for queued imports, record synchronization, or follow-up notifications. Keep authorization, validation, and the primary write in the request. Enqueue after the write succeeds or its transaction commits.

1. Check that `TypeRocket\Services\JobQueueRunner` is enabled. Register a `Job` class in `queue.jobs` or use `Queue::registerJob()` during `typerocket_loaded` when a companion owns the job. Load it on worker requests too. Dispatch once Action Scheduler is ready. Enqueues at startup belong on `action_scheduler_init`.
2. Use stable record IDs and a small JSON-compatible payload. Read the record in `handle()`, and keep credentials and unnecessary personal data out of arguments and logs. Make repeated work safe when the operation can be retried.
3. A positive return is an action ID, `0` is scheduling failure, and a successful inline dispatch with `queue.mode = sync` returns `-1`. Queued dispatch can throw if the job is unregistered or a duplicate is rejected. Check the saved action and its actual result in the worker before calling the workflow verified.

Use the [background-jobs skill](../../typerocket-v7-background-jobs/SKILL.md) for registration examples, duplicate and overlap controls, retries, and worker operations. [Queues and jobs](https://typerocket.com/docs/v7/queues/)
