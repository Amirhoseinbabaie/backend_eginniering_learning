# Backend Engineering Roadmap

This is the curriculum map, not a demand to learn everything immediately. Project passports define the actual scope of each exercise. Reassess the sequence as skills and career needs become clearer.

## Learning constraints

- 10–15 hours per week.
- Balanced depth: concept and trade-offs first, focused practical application next.
- Persian instruction with English technical resources.
- One active project at a time.
- Typical project duration: 1–3 weeks.
- Core focus: Laravel/PHP Backend Developer.

## Phase 01 — PHP Engineering & Clean Code

**Outcome:** write maintainable PHP, understand object-oriented design, and refactor code with reasoned decisions.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P01 | Task Management Domain | OOP, encapsulation, interfaces, composition, dependency injection, types | Responsibilities and state are tangled in a procedural/overloaded design |
| P02 | Invoice & Pricing Calculator | SOLID, clean code, separation of concerns, practical patterns | Pricing, discount, tax, and shipping logic are coupled |
| P03 | Order Workflow & Error Handling | exceptions, custom exceptions, logging concepts, debugging | Failures are swallowed or reported inconsistently |

## Phase 02 — Laravel Core & Eloquent

**Outcome:** use Laravel deliberately, understand its lifecycle and conventions, and keep application logic maintainable.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P04 | Product Catalogue | Eloquent models, relationships, casts, scopes, eager loading, N+1 | Inefficient queries and misplaced data access |
| P05 | Customer Ticket API | thin controllers, Form Requests, validation, middleware, route model binding, resources | Controller owns validation, business logic, and response formatting |
| P06 | Order & Inventory Module | transactions, service container, DI, facades, service boundaries | Partial writes can leave order and inventory inconsistent |
| P07 | Discount Rules Module | events, listeners, observers, service providers, policies, lifecycle | Adding business behavior requires changes in unrelated places |

## Phase 03 — API, Authentication & Security

**Outcome:** design predictable APIs and secure Laravel/Vue SPA authentication and authorization.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P08 | Consistent REST API | resources, status codes, pagination, filtering, sorting, versioning | Endpoints return inconsistent structures and semantics |
| P09 | Laravel + Vue SPA Authentication | Sanctum, session, cookies, CSRF, CORS, authentication lifecycle | SPA login/session/cookie flow is incorrectly configured |
| P10 | Ownership & Permissions | gates, policies, roles/permissions, authorization | Users can access or modify resources they do not own |
| P11 | Account Security | password reset, verification, rate limiting, hashing, abuse prevention | Account endpoints lack appropriate protections |

## Phase 04 — Testing & Software Quality

**Outcome:** protect behavior with automated tests and make changes safely.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P12 | Order Module Test Suite | Pest/PHPUnit, unit/feature tests, factories, mocking, database tests | Existing behavior has no regression protection |
| P13 | Notification Pipeline | notifications, mail, events, queues, retry, failed jobs | Slow external work blocks the HTTP request |
| P14 | Refactor a Laravel Module | service/action boundaries, DTOs, dependency inversion, modularity | Growing coupling makes change risky |

## Phase 05 — Backend Infrastructure & Asynchronous Processing

**Outcome:** improve performance and build reliable background and inter-service processing.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P15 | Product Cache | Redis, Laravel Cache, TTL, invalidation, cache-aside | Repeated reads put unnecessary load on the database |
| P16 | Background Image Processing | queues, workers, retries, backoff, failed jobs, batching | Image processing makes the HTTP request slow |
| P17 | Order Message Pipeline | RabbitMQ, exchanges, routing, acknowledgements, retries, DLQ | Independent services need reliable asynchronous communication |
| P18 | Duplicate Payment Protection | locks, atomic operations, idempotency, race conditions | Concurrent/repeated requests create duplicate operations |

## Phase 06 — Frontend & Complementary Runtime Skills

**Outcome:** integrate confidently with modern frontends and understand where a separate Node.js service is useful.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P19 | Vue Admin Client | Composition API, Pinia, Router, TypeScript, API state/error handling | Client state and API errors are inconsistent |
| P20 | Nuxt Application | routing, SSR/CSR, server routes, data fetching, middleware, SEO | Initial rendering and server/client data handling are unsuitable |
| P21 | Small Node.js Service | runtime, event loop, async I/O, promises, Fastify/Express, Redis | A small independent service has a focused integration need |
| P22 | Real-time Updates | WebSockets, Laravel Broadcasting/Reverb, Pub/Sub concepts | Users must see status changes without refreshing |

## Phase 07 — Deployment & Delivery

**Outcome:** package, deploy, and safely deliver a Laravel application.

| ID | Project | Main learning objectives | Deliberate problem |
|---|---|---|---|
| P23 | Reproducible Docker Environment | images, containers, Dockerfile, Compose, volumes, networks, secrets | Setup differs between developer machines |
| P24 | Linux Server Deployment | Linux, Nginx, PHP-FPM, MySQL, SSL, firewall, permissions, processes | Application is not deployed reliably or securely |
| P25 | CI/CD Pipeline | GitHub Actions, automated tests, build, deployment, rollback | Release steps are manual and error-prone |

## Prerequisite and sequencing notes

- P01–P03 build general engineering foundations. If review shows a topic is already strong, shorten its exercise rather than skipping evidence-based assessment.
- P04–P07 build Laravel fluency.
- P08 should precede P09 so API behavior is understood before SPA authentication.
- P10–P11 deepen security and authorization.
- P12 should begin earlier if a project needs tests; P12 formalizes the testing skill.
- P13 introduces queues conceptually; P16 deepens queue operations.
- Redis fundamentals should precede distributed locking and RabbitMQ.
- RabbitMQ is not a replacement for Laravel Queue in every application. Learn the problem each solves.
- Vue/TypeScript knowledge should precede Nuxt.
- Node.js is complementary to the Laravel focus; do not learn it without a concrete use case.
- Real-time technologies are optional until a real-time requirement exists.
- Docker, Linux, Git, SQL, HTTP, networking, and security are cross-cutting skills. Apply them throughout, then deepen them in the relevant projects.

## Roadmap change policy

The agent may recommend additions, removals, or reordering with reasons. The learner confirms changes before this file or project status is changed.
