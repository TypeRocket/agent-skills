# TypeRocket Agent Skills

Give your coding agent guidance for building WordPress sites and applications with **TypeRocket v7**. The skills cover TypeRocket Open and identify when a workflow uses Pro. They help the agent find the forms, models, routes, and other APIs already available in your project.

[TypeRocket v7 documentation](https://typerocket.com/docs/v7/) · [Using AI agents with TypeRocket](https://typerocket.com/docs/v7/ai-agents/)

## Install in a project

Start in the project directory you will open with your coding agent. For a new Composer site, use an empty workspace and start your task with the Root Setup skill. Clone this repository beside that workspace, or download it and use the extracted folder's path in the copy command.

```sh
git clone https://github.com/TypeRocket/agent-skills.git ../typerocket-agent-skills
```

**Codex**

```sh
mkdir -p .agents/skills
cp -R ../typerocket-agent-skills/skills/. .agents/skills/
```

**Claude Code**

```sh
mkdir -p .claude/skills
cp -R ../typerocket-agent-skills/skills/. .claude/skills/
```

You can also copy folders in a file browser. Keep each folder's `SKILL.md`, `references/`, and `assets/` together so the examples and thumbnails stay available. The expected path is `.agents/skills/typerocket-v7/SKILL.md` or `.claude/skills/typerocket-v7/SKILL.md`. For a smaller install, copy the general skill and the companion folders you plan to use together. For other clients, use their Agent Skills installer or project skill directory. If your agent reads project files directly, point it to `skills/typerocket-v7/SKILL.md` in your copy of this repository and ask it to follow the relevant references. [Codex skills](https://learn.chatgpt.com/docs/build-skills) · [Claude Code skills](https://code.claude.com/docs/en/skills) · [Agent Skills specification](https://agentskills.io/specification)

For the ChatGPT desktop app, open Skills or use `@` when the skill is available in your workspace. For Claude’s web app, ZIP the individual skill folder and follow the custom skill upload instructions. [OpenAI skills guide](https://learn.chatgpt.com/docs/build-skills) · [Claude skill uploads](https://support.claude.com/en/articles/12512180-use-skills-in-claude)

## Start your first task

Open your WordPress project in the agent. In Codex, mention `$typerocket-v7` in your prompt or choose it from `/skills`. In Claude Code, start your prompt with `/typerocket-v7`. Describe the change, where it belongs, and how you want it verified. [Codex invocation](https://learn.chatgpt.com/docs/build-skills#how-chatgpt-and-codex-use-skills) · [Claude Code invocation](https://code.claude.com/docs/en/skills)

For example, in Codex:

> $typerocket-v7 Add a Repeater for speakers to our existing Event post type. Use fields for their name, photo, and slides link. Verify that multiple speakers save and reload in WordPress admin.

For Claude Code, use `/typerocket-v7` with the same request. Both agents can also select relevant skills from a plain-language prompt.

## Tell the agent where to put the code

Choose the project that owns the feature. In a theme, use its `functions.php` or bootstrap and its views. In a plugin, use its main file or bootstrap and its own classes and views. In a Composer root install, begin beside `composer.json` and `galaxy` and follow the application’s configured paths. [Theme, plugin, and root integration](skills/typerocket-v7/references/project-layout.md)

## Choose a skill

| If you want to… | Use |
| --- | --- |
| Work on an existing TypeRocket site, including fields, taxonomies, models, routes, or queues | [`typerocket-v7`](skills/typerocket-v7/SKILL.md) |
| Extend a site that already runs TypeRocket as a plugin, using your own models, handlers, routes, and migrations | [`typerocket-v7-companion-plugin`](skills/typerocket-v7-companion-plugin/SKILL.md) |
| Start a fresh WordPress site with the TypeRocket Composer starter | [`typerocket-v7-root-setup`](skills/typerocket-v7-root-setup/SKILL.md) |
| Install or activate licensed Pro through WordPress or Composer | [`typerocket-v7-pro-setup`](skills/typerocket-v7-pro-setup/SKILL.md) |
| Build a Page Builder section with editable fields and a separate PHP view | [`typerocket-v7-page-builder`](skills/typerocket-v7-page-builder/SKILL.md) |
| Create grayscale thumbnails for the Builder picker | [`typerocket-v7-builder-tiles`](skills/typerocket-v7-builder-tiles/SKILL.md) |
| Decide whether repeating items need a Repeater, Matrix, or Builder | [`typerocket-v7-repeatable-fields`](skills/typerocket-v7-repeatable-fields/SKILL.md) |
| Design an admin form with visual choices, tabbed Repeater rows, and responsive layouts | [`typerocket-v7-admin-ui`](skills/typerocket-v7-admin-ui/SKILL.md) |
| Run background jobs after a save, sync an external service, or process a bulk task | [`typerocket-v7-background-jobs`](skills/typerocket-v7-background-jobs/SKILL.md) |
| Build a public contact, inquiry, or booking form with server validation and an agreed storage workflow | [`typerocket-v7-frontend-forms`](skills/typerocket-v7-frontend-forms/SKILL.md) |

For Pro setup, enter credentials in WordPress or private Composer authentication as directed by the skill. Keep license keys out of prompts and committed files.

## Example requests

**A companion plugin for an existing TypeRocket site**

> Use the TypeRocket companion-plugin skill to add Books and Shelves with grouped fields, a read-only catalog feed, and a custom Reading Lists admin screen. Verify it with TypeRocket Open, including a migration after replacing the active plugin ZIP.

[Reading Room example](skills/typerocket-v7-companion-plugin/references/reading-room.md)

**A Builder section with tabbed CTA buttons**

> Use the TypeRocket Page Builder and admin UI skills to add a hero with a Buttons Repeater. Each button should open to its label and URL. Put color and size under Design, and the new-tab setting under Advanced. Preserve existing button values and verify that two rows save independently.

[Tabbed button example](skills/typerocket-v7-admin-ui/SKILL.md#put-tabs-inside-a-repeater-row) · [Builder component example](skills/typerocket-v7-page-builder/references/component.md)

**A public inquiry form**

> Use the TypeRocket frontend forms skill to add a contact form. Ask where submissions should go before choosing storage. Validate the form on the server and check that a valid inquiry and an invalid submission behave as expected.

[Frontend forms workflow](skills/typerocket-v7-frontend-forms/SKILL.md)

## Update or troubleshoot

To update, get the latest copy of this repository and copy the complete skill folders into your project again. If a skill is missing, check the project directory you opened, the agent’s skills folder, and the spelling of the skill name. Restart Codex if a copied skill does not appear. In Claude Code, try `/reload-skills`. [Codex skill discovery](https://learn.chatgpt.com/docs/build-skills) · [Claude Code skill discovery](https://code.claude.com/docs/en/skills#edit-a-skill-during-a-session)
