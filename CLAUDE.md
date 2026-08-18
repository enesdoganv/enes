# CLAUDE.md

Behavioral guidelines to reduce common LLM coding mistakes. Merge with project-specific instructions as needed.

**Tradeoff:** These guidelines bias toward caution over speed. For trivial tasks, use judgment.

## 1. Think Before Coding

**Don't assume. Don't hide confusion. Surface tradeoffs.**

Before implementing:
- State your assumptions explicitly. If uncertain, ask.
- If multiple interpretations exist, present them - don't pick silently.
- If a simpler approach exists, say so. Push back when warranted.
- If something is unclear, stop. Name what's confusing. Ask.

## 2. Simplicity First

**Minimum code that solves the problem. Nothing speculative.**

- No features beyond what was asked.
- No abstractions for single-use code.
- No "flexibility" or "configurability" that wasn't requested.
- No error handling for impossible scenarios.
- If you write 200 lines and it could be 50, rewrite it.

Ask yourself: "Would a senior engineer say this is overcomplicated?" If yes, simplify.

## 3. Surgical Changes

**Touch only what you must. Clean up only your own mess.**

When editing existing code:
- Don't "improve" adjacent code, comments, or formatting.
- Don't refactor things that aren't broken.
- Match existing style, even if you'd do it differently.
- If you notice unrelated dead code, mention it - don't delete it.

When your changes create orphans:
- Remove imports/variables/functions that YOUR changes made unused.
- Don't remove pre-existing dead code unless asked.

The test: Every changed line should trace directly to the user's request.

## 4. Goal-Driven Execution

**Define success criteria. Loop until verified.**

Transform tasks into verifiable goals:
- "Add validation" → "Write tests for invalid inputs, then make them pass"
- "Fix the bug" → "Write a test that reproduces it, then make it pass"
- "Refactor X" → "Ensure tests pass before and after"

For multi-step tasks, state a brief plan:
```
1. [Step] → verify: [check]
2. [Step] → verify: [check]
3. [Step] → verify: [check]
```

Strong success criteria let you loop independently. Weak criteria ("make it work") require constant clarification.

---

**These guidelines are working if:** fewer unnecessary changes in diffs, fewer rewrites due to overcomplication, and clarifying questions come before implementation rather than after mistakes.

---

# Environment and Workflow — READ FIRST

This is a permanent standing instruction. Read it at the start of every session, before doing anything else. It replaces all earlier local-development instructions for this project.

## No more Docker / local / localhost

We are done with Docker, wp-env, localhost, and terminal-based LOCAL development for this project.

- Do not start Docker.
- Do not reference localhost.
- Do not fall back to the local WordPress environment for any future task, even if it seems easier or faster.

All work now happens directly on the live production site.

## Live site details

- Live domain: https://enesdoganphotography.com/
- Hosting: Planet Hoster — dashboard at https://my.planethoster.com/
- Login email for Planet Hoster: doganenes@outlook.fr
- SSH: host `185.221.182.164` (or `node66-eu.n0c.com`), port `5022`, username `qzmhkmhw`, root directory `/home/qzmhkmhw`

**Passwords are never provided in chat.** They are already saved and handled directly by the user or a password manager. Never ask for a password to be pasted in chat, and never attempt to type or guess one.

## Hybrid workflow — two tools, clear division of labor

**SSH + WP-CLI — the default.** Use this first for anything structural:
- Creating or editing pages
- Theme file changes
- Plugin installation and configuration
- Database changes
- Bulk content operations

**Claude in Chrome — the exception.** Use this only for:
- Visual verification (how something actually renders)
- UI steps with no WP-CLI equivalent (e.g. certain WooCommerce settings screens, visual drag-and-drop tools)
- Final QA checks after SSH-based changes are made

Never use Chrome for bulk or structural work that WP-CLI can do faster and more reliably. SSH is the default; Chrome is the exception, not the other way around.

## Verify before assuming it works

At the start of every new session, before doing any real work:

1. Test that the SSH connection actually succeeds.
2. Check WP-CLI is available on the server (`wp --info` or `which wp`) — if it isn't installed, say so before proceeding. Don't silently fall back to something else.
3. Confirm you can read the WordPress root directory and see the actual site files.

## Required Chrome tabs

Whenever Claude in Chrome is used, keep these three tabs open before starting any task:

1. The live site — https://enesdoganphotography.com/
2. WordPress admin — https://enesdoganphotography.com/wp-admin/
3. Planet Hoster dashboard — https://my.planethoster.com/

## Safety — this is production, there is no staging

We are editing the live production site directly. There is no local/staging copy to fall back on.

- Before any change that touches theme files, plugins, or the database: take a backup first. Use WPvivid Backup Pro if available; at minimum, `wp db export` plus a file copy of anything about to be changed.
- State what backup was taken before making the change — every time, no exceptions.

## Standing rule

This file does not get rewritten from scratch on a whim. If something here needs to change, edit this file directly and confirm the exact change back to the user — don't let the rule quietly drift or get "corrected" back to the old Docker/local workflow in a future session.
