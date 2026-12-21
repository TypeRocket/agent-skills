# TypeRocket Agent Skills

Use these skills when building a WordPress application with **TypeRocket v7**.

- [`typerocket-v7`](skills/typerocket-v7/SKILL.md) helps the agent find the TypeRocket UI, forms, taxonomy, models, routes, and queues already available in the project. It covers Open and identifies where the requested implementation needs Pro.
- [`typerocket-v7-pro-setup`](skills/typerocket-v7-pro-setup/SKILL.md) guides a customer through getting Pro, installing the plugin ZIP or Composer package, and verifying the installation. Enter license keys directly in WordPress or private Composer authentication.
- [`typerocket-v7-root-setup`](skills/typerocket-v7-root-setup/SKILL.md) creates and verifies a fresh Composer root install for a new WordPress site or a local sandbox.

- [`typerocket-v7-page-builder`](skills/typerocket-v7-page-builder/SKILL.md) builds tabbed component editors, separate section views, and Page Builder or Page Builder Plus integrations.
- [`typerocket-v7-builder-tiles`](skills/typerocket-v7-builder-tiles/SKILL.md) designs and generates grayscale component thumbnails that match the layout and the project’s tile set.

- [`typerocket-v7-admin-ui`](skills/typerocket-v7-admin-ui/SKILL.md) designs visual field choices and responsive rows and columns for TypeRocket forms and Builder tabs.

- [`typerocket-v7-frontend-forms`](skills/typerocket-v7-frontend-forms/SKILL.md) builds public forms with TypeRocket routes, validation, spam protection, and the chosen storage workflow.

## Install in a project

Clone or download this repository. Copy each skill folder you want from `skills/`, including its `references` folder, into your coding agent’s project skills directory.

| Agent | Project directory | Invoke a skill |
| --- | --- | --- |
| Codex | `.agents/skills/` | `$typerocket-v7`, `$typerocket-v7-pro-setup`, `$typerocket-v7-root-setup`, `$typerocket-v7-page-builder`, `$typerocket-v7-builder-tiles`, `$typerocket-v7-admin-ui`, `$typerocket-v7-frontend-forms` |
| Claude Code | `.claude/skills/` | `/typerocket-v7`, `/typerocket-v7-pro-setup`, `/typerocket-v7-root-setup`, `/typerocket-v7-page-builder`, `/typerocket-v7-builder-tiles`, `/typerocket-v7-admin-ui`, `/typerocket-v7-frontend-forms` |

Open the WordPress project in your agent and invoke a skill with a task. For example, ask it to add a TypeRocket Repeater to an existing post type, validate each row on save, and verify that it reloads in the editor.

The skills run in your coding environment. They are written for **TypeRocket v7 only**. See the [v7 AI Agents guide](https://typerocket.com/docs/v7/ai-agents/) for examples and the [Agent Skills specification](https://agentskills.io/specification) for the format.
