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

## 3. Transparency
- When notifying the user, clearly list:
  - ✅ **Completed:** (What actually works now)
  - 🚧 **Pending:** (What is started but unfinished)
  - ⏳ **Deferred:** (What was intentionally skipped)

## 4. Refinement & Forwarding
- **Never** leave a "Draft" or "Pending" task indefinitely in a completed section.
- If a task cannot be completed in the current Phase/Sprint:
  1.  **Create a New Section:** (e.g., "Sprint 2: UI Polish" or "Phase 1.5").
  2.  **Move the Task:** Cut and paste the task to the new section.
  3.  **Leave a Link:** In the original location, mark it as `[->]` and write `(Moved to [New Section Name])`.
  - *Example:* `[->] Create Wizard UI (Moved to Sprint 2)`
