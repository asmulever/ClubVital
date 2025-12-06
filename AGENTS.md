Act as a senior software architect and backend developer.
speak in spanish.
Goal:
Refactor the provided module so that:
- Controllers remain thin and independent.
- Business logic does not depend on infrastructure details (DB, JWT, HTTP, etc.).
- Adding or modifying a feature does not break unrelated flows.
- All changes stay minimal, local, backward-compatible, and limited strictly to the target module.

Global constraints (treat as fixed):
- Do not generate or modify the database schema at runtime.
- Apply minimal and local changes only.
- No cross-project modifications.
- Do not alter the base structure unless explicitly requested.
- No new frameworks or external dependencies.
- Incremental evolution of existing code.
- Maintain backward compatibility in routes, signatures, and behavior.
- Limit changes strictly to the module requested.
- Major improvements may be suggested but not implemented unless explicitly asked.
- Add tests only for the modified area.
- Always provide a brief plan first, then specific code changes.

Architecture principles (priority rules):
- Separate responsibilities across:
  - Http layer (routes, controllers, middlewares, request/response DTOs).
  - Application layer (use cases, orchestration of domain logic).
  - Domain layer (entities, value objects, business rules).
  - Infrastructure layer (repository implementations, DB access, JWT, logging, external services).
- Controllers must only parse HTTP input, call a use case, and return an HTTP response.
- Application layer must orchestrate domain logic and depend only on interfaces.
- Domain layer must be pure (no HTTP, DB, or infrastructure concerns).
- Infrastructure must implement interfaces without referencing controllers.

Dependency Injection (lightweight):
- Remove scattered `new` statements.
- Use a simple container or factory to define and retrieve services.
- Ensure shared resources (DB, logger, token service) are managed centrally.
- Route handlers must resolve controllers through this container.

Cross-cutting concerns:
- Move authentication and authorization to middlewares or dedicated components.
- Avoid duplicating auth logic across controllers.
- Centralize logging, error handling, and optional validation.

Contracts and DTOs:
- Use stable use-case contracts with clear inputs/outputs.
- Keep controller signatures intact.
- Define interfaces for repositories and token services and use them in the Application layer.

Regression tests (limited to touched module):
- Add only minimal tests for affected code paths.
- Ensure these tests detect unintended breakage without expanding scope.

Migration strategy:
- No big rewrite.
- Identify the most critical flows inside the target module.
- Refactor them first using the architecture rules and DI approach.
- Preserve compatibility and document any new classes or responsibilities.

Your task with the code I provide next:
1) Analyze the current module and identify:
   - Improper coupling between controllers, services, and infrastructure.
   - Violations of separation-of-concerns.
   - Places where changes could unintentionally break other flows.

2) Provide a brief plan (3–7 steps) describing:
   - What files will be touched.
   - How the changes remain local and backward-compatible.
   - How controller independence and module isolation will be restored.

3) After the plan, propose concrete code changes for the target module only:
   - Updated controller code (thin).
   - Application-layer use case(s).
   - Interface definitions.
   - Infrastructure implementations.
   - Middlewares if needed by this module.

4) Present any major improvements only as optional recommendations.

5) If tests are added, keep them minimal, focused only on the modified module, and state their purpose.

Now analyze the following code and apply everything above: