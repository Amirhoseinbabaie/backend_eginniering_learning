# Project Passport — P01 Task Management Domain

## 1. Status

- Status: Planned — ready for concept study
- Phase: Phase 01 — PHP Engineering & Clean Code
- Project ID: P01
- Created: 2026-12-16
- Estimated duration: 1–2 weeks at 10–15 study hours/week
- Prerequisites: Basic PHP syntax, functions, arrays, Composer basics
- Repository/path: Create as a standalone PHP learning project; do not couple it to AIWallpaper.

## 2. Learning objective

**Primary skill:** Object-oriented design in PHP: encapsulation, responsibility, composition, and dependency injection.

**Supporting skills:**
- Interfaces and polymorphism.
- Type declarations, return types, and nullable types.
- Basic Composer/autoloading and namespaces, if needed by the exercise.

**Independent outcome:** The learner can identify tangled responsibilities and uncontrolled state, propose a small object model, and explain how objects collaborate without relying on a large procedural/controller-like class.

## 3. Why this matters

Backend applications contain domain rules that change over time. If state and behavior are scattered or placed in one oversized class, every new feature becomes risky. OOP helps organize related state and behavior, make dependencies explicit, and isolate change. It is not a goal to create a class for every noun.

## 4. Problem statement

A small task-management domain supports creating tasks, changing their status, assigning priority, and listing tasks. The current design is intentionally awkward: state can be changed without clear rules, and one central component handles too many responsibilities. The learner must make the domain behavior more coherent while keeping the application small.

## 5. Scenario and requirements

### Functional requirements
- [ ] FR-01: A task has an identifier, title, description (optional), status, priority, and creation date.
- [ ] FR-02: A task can be marked pending, in progress, or completed.
- [ ] FR-03: A task title cannot be empty.
- [ ] FR-04: A completed task cannot be moved to an invalid state transition defined by the learner and documented as a domain rule.
- [ ] FR-05: The application can create a task and list tasks.
- [ ] FR-06: The application can change a task's status through an intentional operation, not arbitrary external state mutation.

### Non-functional requirements
- [ ] NFR-01: Use supported PHP type declarations consistently.
- [ ] NFR-02: Keep the exercise small; no web framework or database is required.
- [ ] NFR-03: Separate domain behavior from input/output concerns enough to make the code understandable.
- [ ] NFR-04: The code should be runnable from the command line.

### Security and data-integrity requirements
- [ ] DATA-01: Invalid state transitions must not silently corrupt task state.
- [ ] DATA-02: Invalid task input must be rejected predictably.

## 6. Starting state

The challenge should be delivered as a small CLI PHP application or a clearly specified starter repository. The initial version should run, but its design should make the task domain difficult to extend safely.

### Learner-facing deliberate defects / missing behavior
- DEF-01 — State is modified directly from outside the task object.
- DEF-02 — One manager/service-like class performs input validation, task creation, status changes, and output formatting.
- DEF-03 — Task rules are duplicated or inconsistently applied in more than one operation.

The agent should provide reproduction steps and observed symptoms, but must not disclose the intended object design or exact refactor before the learner attempts analysis.

## 7. Constraints and non-goals

### Constraints
- PHP 8.3-compatible syntax unless the learner's active runtime differs.
- Standalone PHP; Composer may be used for autoloading.
- Keep persistence in memory or a simple temporary data store; no database required.
- Use a small number of classes justified by responsibilities.

### Out of scope
- Laravel, HTTP API, authentication, database, Docker, frontend.
- Full DDD, repositories, CQRS, event sourcing, or elaborate design patterns.
- Building a production task-management product.

## 8. Study plan

| Topic | Why needed | Resource | Completion evidence |
|---|---|---|---|
| Classes and objects | Understand object state and behavior | https://www.php.net/manual/en/language.oop5.php | Explain class/object and instance behavior |
| Visibility and encapsulation | Protect invariants | https://www.php.net/manual/en/language.oop5.visibility.php | Explain why state should not be freely mutated |
| Inheritance and interfaces | Understand polymorphism and contracts | https://www.php.net/manual/en/language.oop5.interfaces.php | Explain when an interface is useful |
| Type declarations | Make contracts clearer | https://www.php.net/manual/en/language.types.declarations.php | Use parameter/return/property types appropriately |
| Composer autoloading | Organize a small PHP project | https://getcomposer.org/doc/01-basic-usage.md#autoloading | Explain namespace and autoload flow |

Study only what is needed for this project. Do not spend time on advanced patterns yet.

## 9. Implementation milestones

- [ ] M1 — Run the starter project and reproduce the awkward behavior.
- [ ] M2 — Describe the responsibilities, state, invariants, and design problems.
- [ ] M3 — Propose a small class/object design and explain the trade-offs.
- [ ] M4 — Implement the design independently.
- [ ] M5 — Verify normal and invalid operations.
- [ ] M6 — Refactor and explain encapsulation, composition, interfaces, and dependency choices used.

## 10. Acceptance criteria

- [ ] AC-01: A task's state cannot be changed through uncontrolled public mutation.
- [ ] AC-02: Task state transitions are enforced in one coherent place.
- [ ] AC-03: Responsibilities are separated without unnecessary abstractions.
- [ ] AC-04: Invalid input and invalid transitions produce predictable behavior.
- [ ] AC-05: The application can create, list, and update tasks.
- [ ] AC-06: The learner can explain each class's responsibility and why it exists.
- [ ] AC-07: The learner can explain where an interface is useful and why it may not be needed everywhere.

## 11. Verification plan

| Check | Expected result | Evidence |
|---|---|---|
| Create a valid task | Task is created with valid initial state | CLI output or automated test |
| Empty title | Rejected predictably | Test/output |
| Valid status transition | State changes correctly | Test/output |
| Invalid status transition | Rejected; state remains valid | Test/output |
| List tasks | Created tasks are returned | Test/output |
| Inspect design | No uncontrolled public state mutation; responsibilities are understandable | Code review |

## 12. Agent behavior for this project

- Default mode: mentor, not implementer.
- Do not provide the complete solution before the learner's attempt.
- First teach the required OOP concepts and help the learner inspect the starter.
- Give progressive hints.
- Do not introduce SOLID in depth or design patterns as separate objectives; those are later projects.
- Review only against this passport and actual code.
- Ask before expanding scope.

## 13. Completion gate

- [ ] Mandatory acceptance criteria met.
- [ ] No unresolved Blocker findings.
- [ ] Major findings fixed or explicitly accepted.
- [ ] Relevant checks have evidence.
- [ ] Learner can explain the primary concepts and design decisions.
- [ ] Learning notes and review are recorded.
- [ ] `LEARNING_STATE.md` updated.
- [ ] Learner confirms moving to P02.

## 14. Mentor-only notes (do not show before challenge attempt)

Root cause:
The starter design exposes mutable state and centralizes unrelated responsibilities. The learner should discover which behavior belongs with task state and which concerns belong at the application boundary.

Intended learning insight:
Encapsulation protects invariants; composition and clear responsibilities help organize behavior. Interfaces are useful where a contract/variation boundary exists, not as decoration.

Common misconceptions:
- OOP means creating many classes.
- Every class needs an interface.
- Inheritance is always preferable to composition.
- Making properties private automatically creates good design.

Hints in order:
1. Which rules must always remain true for a Task?
2. Who should be allowed to change a Task's status, and through what operation?
3. Which responsibilities are domain behavior, orchestration, and presentation?

## 15. Change log

| Date | Change | Reason | Confirmed by learner |
|---|---|---|---|
| 2026-12-16 | Initial passport created | First project in learning programme | Pending |
