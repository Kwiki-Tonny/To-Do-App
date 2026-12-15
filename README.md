# Focus To-Do PWA

A focus-driven Progressive Web App (PWA) built with **Laravel**, **Vue.js 3 (Inertia.js)**, and **MySQL**, installable on mobile and desktop with cross-device sync, strict daily high-priority limits, automatic stale-task handling, reschedule tracking, smart insights, and configurable reminders.

---

## Why This App Exists

Most task lists turn into guilt-inducing backlogs when everything is marked urgent and overdue items pile up unnoticed. This app acts like a calm productivity coach built around three principles:

* **Honest status buckets:** Tasks live in **Inbox**, **Stale**, or **Completed**, each mapped to its own clear view and sorting behavior[cite: 1, 2, 6].
* **Enforced daily focus:** Caps **High** priority tasks at **3 per target date** so every day stays realistic and actionable.
* **Accountability with recovery:** Automatically moves missed deadlines to **Stale**, keeps a full log of reschedules, and lets overdue items be cleanly rescued back to **Inbox**[cite: 2, 3, 4, 5, 6].

---

## Core Features & Rules

* **Task Attributes:** Title, short description, dates (`created_at`, `due_at`, `completed_at`), status (`inbox` | `completed` | `stale`), priority (`low` | `medium` | `high`), and per-task reminder/snooze overrides[cite: 1, 2, 3, 4, 5, 6].
* **Daily High-Priority Cap (Max 3):** Limits `high` priority tasks to 3 per day. Once full for a target date, the UI hides the `High` option (leaving `Medium` and `Low`) and displays:
  > *"You cannot have more than 3 high priority tasks for max efficiency."*[cite: 3, 4, 5]
* **Automatic Stale Transition & Recovery:**
  * Tasks whose due date passes without completion move to **Stale** (via scheduled checks and on-load sync)[cite: 2, 6].
  * Extending a stale task's due date or moving it back to **Inbox** sets `status = inbox`, refreshes `created_at`, and allows normal completion[cite: 3, 4, 5].
* **Reschedule Audit Log:** Every due-date change is recorded in `task_reschedule_logs`[cite: 5].
* **Deterministic Sorting & Tie-Breaking:**
  * **Inbox:** Grouped by due date, ordered by priority (`High > Medium > Low`), with alphabetical (`A–Z`) tie-breaking[cite: 1, 2, 6].
  * **Stale:** Ordered by oldest overdue first, then priority (`High > Medium > Low`), with alphabetical (`A–Z`) tie-breaking[cite: 2, 6].
  * **Completed:** Ordered by completion order/date and due/entered date, ignoring priority, with alphabetical (`A–Z`) tie-breaking[cite: 1, 6].
* **Reminders, Snooze & End-of-Day Review:** Supports configurable notifications (defaulting to 30 minutes before and at due time), snoozing, per-task and global settings, and a pre-end-of-day review and next-day planning reminder[cite: 3, 4, 5].
* **Insights & Theme Customization:** Includes a snapshot **pie chart**, trend **bar graphs**, actionable recommendations based on priority, completion time, and frequency, and customizable theme colors.
* **Installable PWA:** Supports Home Screen / desktop installation, offline caching, and cross-device sync between phone and PC.

---

## Tech Stack

* **Backend:** Laravel (PHP), Laravel Breeze (authentication), Eloquent ORM, Laravel Scheduler
* **Frontend:** Vue.js 3, Inertia.js, Vite, `vite-plugin-pwa`
* **Database:** MySQL
* **Charts & Notifications:** Chart.js (or Apache ECharts), Web Push (VAPID)
* **Deployment:** Laravel Forge (with HTTPS/SSL required for PWA & Service Workers)

---

## Project Structure (Target Layout)

```text
├── app/
│   ├── Console/Commands/        # Overdue-to-stale sweep, task reminders, EOD review
│   ├── Http/Controllers/        # Task, Reschedule, Insights, Settings controllers
│   ├── Models/                  # Task, TaskRescheduleLog, AppSetting, User
│   └── Services/                # PriorityGuardService, RescheduleService, RecommendationService
├── database/
│   └── migrations/              # tasks, task_reschedule_logs, app_settings tables
├── resources/
│   └── js/
│       ├── Layouts/             # AppLayout with theme support & navigation
│       ├── Pages/               # Inbox, Stale, Completed, Insights, Settings
│       └── Components/          # PrioritySelector, Charts, EodReviewModal
└── vite.config.js               # Vite + PWA manifest & service worker config
