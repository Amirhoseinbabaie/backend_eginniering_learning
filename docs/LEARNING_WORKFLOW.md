# Learning Workflow

## Before a project

1. Confirm the active passport and the current stage in `LEARNING_STATE.md`.
2. Read the problem statement and acceptance criteria.
3. Identify what is known, what must be studied, and what is deliberately out of scope.
4. Do not start implementation until the learner can describe the problem in their own words.

## Study stage

The agent prepares:
- A short concept map (not a textbook).
- Why the concept exists and what problem it solves.
- Key terms and mechanisms.
- Official documentation links.
- At most one focused course/video/article if it adds value.
- A small list of questions the learner should be able to answer before coding.

Prefer official docs:
- PHP: https://www.php.net/docs.php
- Laravel: https://laravel.com/docs
- MySQL: https://dev.mysql.com/doc/
- Redis: https://redis.io/docs/
- RabbitMQ: https://www.rabbitmq.com/docs
- Vue: https://vuejs.org/guide/
- Nuxt: https://nuxt.com/docs
- Node.js: https://nodejs.org/docs
- Docker: https://docs.docker.com/
- Pest: https://pestphp.com/docs
- PHPUnit: https://docs.phpunit.de/

Check documentation version against the project's actual dependency/runtime version.

## Challenge stage

The agent gives the learner:
- Problem statement.
- User stories or concrete behavior requirements.
- Starting code/repository description.
- Known symptoms and reproduction steps.
- Constraints and non-goals.
- Acceptance criteria.
- Test scenarios or expected observations.

The agent must not reveal the intended fix in the initial challenge. If a starter repository is requested, generate only the minimal scaffold and deliberate defects needed for the objective.

## Implementation stage

Learner owns:
- Problem analysis.
- Design proposal.
- Implementation.
- Tests.
- Refactoring.
- Commit history.

Agent supports through questions, hints, explanations, and targeted review.

## Review stage

Review against:
- Passport acceptance criteria.
- `REVIEW_RUBRIC.md`.
- Actual source code and test evidence.

The review must identify findings by severity, file/location where possible, why it matters, and a suggested next step. Do not automatically rewrite the project.

## Closeout

Create or update:
- `PROJECT_REVIEW.md`
- `LEARNING_NOTES.md`
- `LEARNING_STATE.md`

Record:
- What was implemented and verified.
- What remains incomplete.
- What the learner can explain independently.
- Important mistakes and lessons.
- Any follow-up exercise.
- The next project only after the learner confirms the current project is complete.
