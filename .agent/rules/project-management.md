---
trigger: always_on
---

# Project Management & Reporting Rules

## 1. Task Updating
- **Never** mark a parent task as `[x]` unless ALL sub-tasks are complete.
- If a sub-task is skipped or deferred, mark it as `[-]` or add `(Deferred)` to the text, but leave the box un-checked `[ ]`.
- Update `ACTION_ITEMS.md` *during* the task execution, specifically when verifying your work.

## 2. Partial Completion
- If a task involves full-stack work (Backend + UI) and you only complete one side:
  - **Do NOT** check the main item.
  - **Explicitly** break down the item if it isn't already:
    - `[x] Backend Logic`
    - `[ ] Frontend UI`

## 3. Verification Requirement
- A task is considered **complete** only when:
  - The implementation exists.
  - The expected behavior is verified (manual test, WP-CLI, automated test if available, or a documented check).
- If verification is pending, the task MUST remain unchecked `[ ]`.
- Verification evidence must be recorded in `ACTION_ITEMS.md` or the task’s designated artifact and include:
  - What was tested
  - How it was verified
  - Any limitations or assumptions

## 4. Refinement & Forwarding
- **Never** leave a "Draft" or "Pending" task indefinitely in a completed section.
- If a task cannot be completed in the current Phase/Sprint:
  1.  **Create a New Section:** (e.g., "Sprint 2: UI Polish" or "Phase 1.5").
  2.  **Move the Task:** Cut and paste the task to the new section.
  3.  **Leave a Link:** In the original location, mark it as `[->]` and write `(Moved to [New Section Name])`.
  - *Example:* `[->] Create Wizard UI (Moved to Sprint 2)`

## 5. Scope & Blockers
- **Blocked Tasks:** If a task cannot proceed due to external factors:
  - Mark it as `[!]` and add `(Blocked: reason)`.
  - Example: `[!] Integrate Payment API (Blocked: waiting for API credentials)`
- **Scope Control:** Do NOT expand a task beyond its original definition.
  - If additional work is discovered, create a **NEW** task.

## 6. Roadmap Alignment
- **Periodic Check:** At the end of every Sprint or major feature completion, cross-reference `.agent/planning/00-roadmap.md` with `.agent/planning/01-action-items.md`.
- **Syncing:** Ensure `task.md` (Agent Memory) matches `.agent/planning/01-action-items.md` (Project Truth).
- **Drift Prevention:** If a proposed task is not in the Roadmap, flag it for review before starting.