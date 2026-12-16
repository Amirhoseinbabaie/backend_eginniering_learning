# Backend Engineering Learning System

A tool-agnostic, project-based learning system for becoming a stronger Laravel/PHP Backend Developer.

## Start here

1. Read `AGENTS.md`. It defines the agent's role and operating rules.
2. Read `LEARNING_STATE.md`. It is the durable source of truth for current progress.
3. Read `ROADMAP.md` for the overall learning sequence.
4. Open the active project's `PROJECT_PASSPORT.md`.
5. Start work using the relevant prompt in `docs/AGENT_PROMPTS.md`.

## Core principles

- The learner writes and owns the implementation.
- The agent teaches, frames problems, answers questions, diagnoses, and reviews; it does not take over.
- Every project has one primary learning objective and a deliberately bounded scope.
- Project completion requires evidence and review, not merely a working demo.
- The repository is the source of truth. Chat history and agent memory are not.
- Do not silently change the roadmap, project requirements, or learning state.

## Personal learning settings

- Available study time: 10–15 hours per week.
- Learning depth: balanced — understand the underlying concepts, then apply them to practical work.
- Language: Persian explanations, with English official documentation and high-quality resources where useful.
- Current technical baseline: Laravel 13, PHP 8.3, MySQL 8.4, Docker/Sail, Debian host, PhpStorm. Verify versions in the active project before assuming they remain current.

## Repository map

- `AGENTS.md`: agent-independent operating contract.
- `LEARNING_STATE.md`: current state and handoff point between agents/chats.
- `ROADMAP.md`: ordered curriculum and project catalogue.
- `docs/`: workflow, templates, prompts, review rubric, and ChatGPT Project instructions.
- `projects/`: project passports and project-specific evidence.
