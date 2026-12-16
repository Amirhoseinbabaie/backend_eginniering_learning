# Review Rubric

Use this rubric as a guide, not as a substitute for mandatory acceptance criteria.

## Severity definitions

- **Blocker:** security vulnerability, data loss/corruption, incorrect core behavior, or a mandatory requirement failure. Must be fixed before completion.
- **Major:** significant maintainability, performance, reliability, or test weakness. Fix or explicitly accept with a reason.
- **Minor:** local improvement that does not materially compromise the project.
- **Suggestion:** optional alternative, learning extension, or stylistic preference.

## Dimensions

### 1. Problem understanding and analysis — 20
- Can the learner explain the observed behavior and root cause?
- Are assumptions and edge cases identified?
- Does the design address the actual problem?

### 2. Correctness and implementation — 25
- Does it satisfy the functional requirements?
- Are boundary cases handled?
- Are state transitions and failure paths correct?
- Is behavior deterministic and understandable?

### 3. Readability and maintainability — 20
- Are names clear?
- Are methods/classes cohesive?
- Are responsibilities placed appropriately?
- Is duplication reduced without over-abstraction?
- Is complexity justified?

### 4. Design and extensibility — 15
- Are dependencies explicit and manageable?
- Are abstractions justified by actual variation or complexity?
- Are framework conventions used appropriately?
- Is the design simpler than reasonable alternatives?

### 5. Tests and error handling — 10
- Do tests verify meaningful behavior?
- Are important success and failure paths covered?
- Are errors handled and reported appropriately?
- Is there evidence that tests were run?

### 6. Explanation of decisions — 10
- Can the learner explain the mechanism?
- Can they justify trade-offs?
- Can they identify an alternative and why it was not chosen?
- Can they explain limitations?

## Completion rules

A score of 80/100 is a useful target, not an automatic pass. No project passes with unresolved Blocker findings or unmet mandatory acceptance criteria. A high score cannot compensate for a security or data-integrity failure.
