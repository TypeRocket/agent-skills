# Use TypeRocket jobs for background work

TypeRocket Core jobs run through Action Scheduler. Use them for work that can finish later, such as processing an import, syncing a saved record, or sending a follow-up notification. Validate the request and complete the primary write first. Dispatch work once the data the job needs has been saved. Keep work synchronous when the user needs its result to proceed.

1. Look for existing jobs and the application's queue configuration. For background execution, check that `TypeRocket\Services\JobQueueRunner` is loaded and that Action Scheduler can process actions in the target environment. With `queue.mode` set to `sync`, dispatch executes the job inline.
2. Reuse an existing job if it fits. Otherwise create a class extending `TypeRocket\Utility\Jobs\Job` with a `handle()` method. The Galaxy `make:job` command creates and registers it. For manual setup, add the class to `queue.jobs`.
3. Call the job's `dispatch()` after TypeRocket loads and the primary write succeeds. Pass JSON-compatible values. For work tied to a record, prefer a stable record ID and load the current state in the handler. Skip secrets and unnecessary personal data in the stored payload.
4. Plan for a repeat attempt or a changed record. Use the application's existing deduplication or overlap controls when the job needs them. Verify the action can be queued, completes in the configured runner, and produces the expected result.

[Queues and jobs](https://typerocket.com/docs/v7/queues/)
