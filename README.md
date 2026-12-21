# TypeRocket Agent Skills

Use these skills when building a WordPress application with **TypeRocket v7**.

- [`typerocket-v7`](skills/typerocket-v7/SKILL.md) helps the agent find the TypeRocket UI, forms, taxonomy, models, routes, and queues already available in the project. It covers Open and identifies where the requested implementation needs Pro.
- [`typerocket-v7-pro-setup`](skills/typerocket-v7-pro-setup/SKILL.md) guides a customer through getting Pro, installing the plugin ZIP or Composer package, and verifying the installation. Enter license keys directly in WordPress or private Composer authentication.

## Install in a project

Clone or download this repository. Copy each skill folder you want from `skills/`, including its `references` folder, into your coding agent’s project skills directory.

| Agent | Project directory | Invoke the application skill | Invoke Pro setup |
| --- | --- | --- | --- |
| Codex | `.agents/skills/` | `$typerocket-v7` | `$typerocket-v7-pro-setup` |
| Claude Code | `.claude/skills/` | `/typerocket-v7` | `/typerocket-v7-pro-setup` |

Open the WordPress project in your agent and invoke a skill with a task. For example, ask it to add a TypeRocket Repeater to an existing post type, validate each row on save, and verify that it reloads in the editor.

The skills run in your coding environment. They are written for **TypeRocket v7 only**. See the [v7 AI Agents guide](https://typerocket.com/docs/v7/ai-agents/) for examples and the [Agent Skills specification](https://agentskills.io/specification) for the format.
