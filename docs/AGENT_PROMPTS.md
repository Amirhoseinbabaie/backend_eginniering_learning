# Agent Prompts

Use these prompts in any coding agent or chat. The repository files remain the source of truth.

## A. Start / resume a learning session

Read `AGENTS.md`, `LEARNING_STATE.md`, `ROADMAP.md`, and the active project's `PROJECT_PASSPORT.md`. Summarize the confirmed state, identify the current stage, and propose exactly one next action. Do not infer progress from chat history. Do not write code or change files yet.

## B. Explain the concept

We are at the concept-study stage of the active project's passport. Explain the primary concept in Persian: what it is, why it exists, what problem it solves, how it works at a useful conceptual level, common mistakes, and when not to use it. Recommend official documentation first and at most one focused supplementary resource. Do not start implementing the project or reveal its intended solution.

## C. Give me the challenge

Read the active passport. Present only the learner-facing problem, requirements, symptoms, reproduction steps, constraints, non-goals, and acceptance criteria. Do not reveal the root cause, intended design, or solution. If the starter project is missing, ask whether I want a minimal starter scaffold or a challenge against an existing repository.

## D. Help me analyze without solving

I will describe my analysis and proposed approach. Challenge assumptions, ask questions, point out missing edge cases, and give hints progressively. Do not write the implementation. Do not reveal the full solution unless I explicitly ask.

## E. Debugging help

Help me diagnose the specific issue using the evidence I provide. First identify what is known versus unknown. Suggest the smallest useful diagnostic step. Do not guess, make unrelated changes, or rewrite the feature. Explain what each diagnostic result would mean.

## F. Review my implementation

Act as Senior Reviewer. Read the active passport and inspect the implementation and tests available to you. Review against the acceptance criteria and `docs/REVIEW_RUBRIC.md`. Report Blocker, Major, Minor, and Suggestions separately. Reference exact files/locations where possible. Distinguish verified findings from assumptions. Do not edit code or provide a wholesale rewrite. End with the most important next correction.

## G. Refactoring review

Review the code for responsibility boundaries, cohesion, coupling, duplication, naming, complexity, Laravel/PHP conventions, and unnecessary abstractions. First identify problems and explain why they matter. Offer alternative directions without rewriting the code. Keep the primary learning objective in scope.

## H. Test planning

Based on the passport and current implementation, help me identify meaningful unit/feature/integration tests. Explain what behavior each test protects. Do not claim tests passed unless you actually ran them and can report the result.

## I. Close a project

Use the passport and actual evidence to assess every acceptance criterion. Run or inspect tests only if the environment/tool access permits. Produce a `PROJECT_REVIEW.md` using the template. Ask me the understanding-check questions if I have not answered them. Do not mark the project complete or advance the roadmap until completion criteria are met and I confirm.

## J. Handoff to a new agent/chat

Prepare a concise handoff using `docs/SESSION_HANDOFF_TEMPLATE.md`. Include only confirmed work, decisions, blockers, current stage, and one next action. Identify which repository files are the authoritative context for the next agent.

## K. Design the next project passport

Only do this after the current project has passed its completion gate and I confirm moving forward. Read `ROADMAP.md`, `LEARNING_STATE.md`, and the previous project review. Create the next project's passport using `docs/PROJECT_PASSPORT_TEMPLATE.md`. Keep it small, focused, and appropriate to demonstrated skill gaps. Do not silently change the roadmap.
