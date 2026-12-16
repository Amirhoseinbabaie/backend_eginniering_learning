# Learning State — Source of Truth

> This file is the portable handoff between agents, IDEs, and ChatGPT conversations. Update it as the programme progresses. Do not rely on chat memory.

## Learner settings

- Weekly study time: 10–15 hours.
- Learning depth: balanced — understand the mechanism and trade-offs, then apply them.
- Language: Persian explanations; English technical vocabulary and official documentation.
- Primary career direction: Laravel/PHP Backend Developer.
- Learning method: small problem-driven projects; learner implements; agent mentors and reviews.

## Technical baseline (verify before relying on it)

- Host: Debian.
- IDE: PhpStorm 2023 (recorded baseline; may change).
- Runtime: Docker / Laravel Sail.
- PHP: 8.3 in the current Sail environment (recorded baseline).
- Laravel: 13 (recorded baseline).
- Database: MySQL 8.4 (recorded baseline).
- Current/previous practice project: AIWallpaper backend.
- Preference: use PHP and Composer inside Docker rather than depending on host PHP.

These are historical notes. Update when the environment changes.

## Programme status

- Overall status: Not started.
- Current phase: Phase 01 — PHP Engineering & Clean Code.
- Active project: Project 01 — Task Management Domain (small PHP/OOP exercise).
- Active project status: Passport to be finalized before implementation.
- Current stage: Programme setup.
- Last confirmed milestone: Learning repository structure and agent contract prepared.
- Completed projects: None confirmed.
- Current blockers: None recorded.
- Next single action: Review and confirm the Project 01 passport, then begin the concept-study stage.

## Confirmed decisions

- Projects remain small and focused; normally 1–3 weeks each.
- The learner writes the implementation.
- Agent must not provide the full solution by default.
- Project passports and this state file are the durable context.
- Do not advance to the next project without review and learner confirmation.

## Active project links

- Passport: `projects/phase-01-php/project-01-task-management/PROJECT_PASSPORT.md`
- Project review: create `PROJECT_REVIEW.md` in the same folder when review begins.
- Learning notes: create `LEARNING_NOTES.md` in the same folder as needed.

## Session log

| Date | Project | Milestone | Evidence / notes |
|---|---|---|---|
| 2026-12-16 | Programme setup | Initial learning system prepared | Initial state; no project implementation claimed |

## Update rules

When updating this file:
1. Preserve confirmed history; do not rewrite it as if earlier events did not happen.
2. Distinguish `Planned`, `In progress`, `Blocked`, `Under review`, and `Completed`.
3. Never infer completion from elapsed time or chat silence.
4. Keep the next action to one concrete step.
5. Update the session log only for meaningful, confirmed milestones.
