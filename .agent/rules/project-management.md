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
