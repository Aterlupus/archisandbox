<!-- 1adce4e8-67b7-4411-84b5-3645637cf9e2 -->
---
todos:
  - id: "decide-logging-port"
    content: "Confirm logging at HttpClient vs ApiClient and Domain port policy (when UseCase vs always vs never)"
    status: completed
  - id: "pick-reference-api"
    content: "Reference API = httpbin"
    status: completed
  - id: "error-mode-policy"
    content: "Error mode on ApiClient ctor; pass to HttpClient; default throw >=400"
    status: completed
  - id: "generalize-method-naming"
    content: "Move method-naming to .ai/rules/general/; cite from api-tests + outbound-api"
    status: completed
  - id: "module-structure-rule"
    content: "Write outbound-api/general/module-structure.mdc (paths, Shared vs Module, legacy exceptions)"
    status: completed
  - id: "httpclient-rule"
    content: "Write outbound-api/class/httpclient.mdc (transport, LoggerInterface, redaction, dual error mode)"
    status: completed
  - id: "request-response-rules"
    content: "Write outbound-apirequest.mdc and outbound-apiresponse.mdc (readonly DTOs, serialization boundary)"
    status: completed
  - id: "apiconfig-rule"
    content: "Write outbound-apiconfig.mdc stereotype for *ApiConfig pattern (not per-vendor files)"
    status: completed
  - id: "apiclient-routes-rules"
    content: "Write outbound-apiclient.mdc and api-routes.mdc (facade orchestration, endpoint constants, Domain port cite)"
    status: completed
  - id: "reference-implementation"
    content: "Scaffold Shared HttpClient + HttpbinApiClient/Request/Response/Config/Routes"
    status: completed
  - id: "meta-tree-update"
    content: "Append outbound-api + general trees to rulefile.mdc DO.1; fix method-naming cites"
    status: completed
isProject: false
---
# ApiClient Class-Type Rulesets Plan

## Context

Your sketch matches the structurizr model in [`structurizr/diagram/class_types_aci.yaml`](structurizr/diagram/class_types_aci.yaml):

```mermaid
flowchart LR
  subgraph domain [Domain optional]
    Port["XyzApiClientInterface"]
  end
  subgraph infra [Infrastructure]
    ApiClient["XyzApiClient"]
    Request["XyzApiAbcRequest"]
    Response["XyzApiAbcResponse"]
  end
  subgraph shared [Shared Infrastructure]
    HttpClient["HttpClient"]
  end
  UseCase --> Port
  ApiClient -.implements.-> Port
  ApiClient --> Request
  ApiClient --> Response
  ApiClient --> HttpClient
  HttpClient --> Logger["LoggerInterface"]
```

Production outbound clients **do not exist yet** in `src/` (only legacy [`SlackChannel`](archiexample/aci/src/Shared/Infrastructure/Slack/SlackChannel.php) and [`AwsS3Client`](archiexample/aci/src/Shared/Infrastructure/Aws/S3/AwsS3Client.php) as counterexamples). Test inbound clients already have rules at [`.ai/rules/api-tests/class/apiclient.mdc`](archiexample/aci/.ai/rules/api-tests/class/apiclient.mdc).

**Critical constraint:** [`rulefile.mdc`](archiexample/aci/.ai/rules/_meta/rulefile.mdc) requires **unique rule stems** across `.ai/rules/`. You cannot add a second `apiclient.mdc`. Use a new tree with distinct stems.

---

## Proposed ruleset tree

```
.ai/rules/
  outbound-api/
    general/
      module-structure.mdc    # where clients live per bounded context
      method-naming.mdc       # ApiClient public method names (optional, cite api-tests if identical)
    class/
      outbound-apiclient.mdc  # XyzApiClient facade
      outbound-apirequest.mdc # XyzApiAbcRequest
      outbound-apiresponse.mdc# XyzApiAbcResponse
      httpclient.mdc          # Shared transport executor
      api-routes.mdc            # outbound endpoint constants (parallel to test routes)
  ops/                          # only if needed later (e.g. wiremock, contract tests)
```

Cite pattern: `outbound-apiclient.DO.2` → `api-routes.DO.1` (same as test rules).

---

## Class layout (LOC templates)

| Stereotype | Path | Namespace | Shape |
|---|---|---|---|
| **HttpClient** | `src/Shared/Infrastructure/Http/HttpClient.php` | `Src\Shared\Infrastructure\Http` | `final readonly`; executes HTTP; no vendor knowledge |
| **ApiClient** | `src/{Module}/Infrastructure/Api/{Vendor}ApiClient.php` | `Src\{Module}\Infrastructure\Api` | `final readonly`; one external system per class |
| **ApiRequest** | `.../Api/Request/{Vendor}{Op}Request.php` | same | `final readonly`; immutable request payload + metadata |
| **ApiResponse** | `.../Api/Response/{Vendor}{Op}Response.php` | same | `final readonly`; parsed vendor response |
| **Domain port** (optional) | `src/{Module}/Domain/Api/{Vendor}ApiClientInterface.php` | `Src\{Module}\Domain\Api` | operation-named methods; domain types only in signature |
| **Routes** | `src/{Module}/Infrastructure/Api/{Vendor}ApiRoutes.php` | same | endpoint constants/resolvers (mirror test [`routes.mdc`](archiexample/aci/.ai/rules/api-tests/class/routes.mdc)) |

**Placement rule:** vendor client lives in the **owning bounded context**; move to `Shared/Infrastructure/Api/` only when used by 2+ modules (same spirit as test `module-structure` DO.5).

**Naming:** prefix with vendor/system (`SlackApiClient`, `SendEmailRequest`) — reuse test rule `DONT.3: bare class name ApiClient`.

---

## Per-stereotype policy (draft DO/DONT)

### `httpclient.mdc` — Shared transport

- **DO:** accept a generic outbound envelope (method, URL, headers, body); return a transport result (status, headers, raw body)
- **DO:** inject `LoggerInterface` (PSR-3) and log **every** request/response here (your stated intent; keeps vendor clients DRY)
- **DO:** own timeouts, retries (if any), correlation-id header injection
- **DONT:** parse vendor JSON shapes, throw domain exceptions, or read env for vendor base URLs
- **DONT:** duplicate logging in ApiClient unless adding vendor-only context (see open decision below)

### `outbound-apiclient.mdc` — Facade

- **DO:** one public method per outbound operation; name = remote intent (`sendMessage`, `createInvoice`)
- **DO:** method flow: build `{Op}Request` → call `HttpClient` → map to `{Op}Response` (or void)
- **DO:** inject `HttpClient` + config (base URL, auth) + optional `LoggerInterface` only if layered logging chosen
- **DO:** implement Domain port when UseCase depends on it; bind in [`services.yaml`](archiexample/aci/config/services.yaml) like repositories
- **DONT:** inline URLs → `api-routes.mdc`
- **DONT:** use Symfony/Laravel `Request`/`Response` types — use dedicated ApiRequest/ApiResponse
- **DONT:** call other vendors or reach into Doctrine/repos
- **DONT:** confuse with test Act client → cite `api-tests/class/apiclient.mdc` as inbound-only

### `outbound-apirequest.mdc`

- **DO:** `final readonly`; constructor promotes all fields; no setters
- **DO:** expose `toHttpPayload(): array|string` (or similar) for serialization boundary
- **DO:** one class per operation (or per distinct HTTP shape), not one mega-request
- **DONT:** perform HTTP, logging, or env reads (config passed in from ApiClient)

### `outbound-apiresponse.mdc`

- **DO:** `final readonly`; factory `fromHttp(int $status, array $headers, string $body): self`
- **DO:** hide vendor JSON; expose only what callers need
- **DONT:** leak raw PSR/Symfony response objects upward

### `api-routes.mdc`

- Mirror test [`routes.mdc`](archiexample/aci/.ai/rules/api-tests/class/routes.mdc): const templates + resolvers; base URL comes from config, paths from Routes.

### `module-structure.mdc` (general)

- Folder contract under `Infrastructure/Api/{Request,Response}/`
- Cross-module import rules (only Shared HttpClient + Domain ports)
- Legacy note: `SlackChannel`, `AwsS3Client` are **non-conforming** until migrated

---

## Additional considerations worth encoding

These are the gaps beyond your three-class split:

1. **Logging redaction** — rule: HttpClient (or ApiClient) must truncate/redact bodies, auth headers, tokens (follow [`S3Logger`](archiexample/aci/src/Shared/Infrastructure/Illuminate/Support/Facades/Log/S3Logger.php) body-length pattern).

2. **Error taxonomy** — distinguish transport failure (connection/timeout) vs HTTP error (4xx/5xx) vs vendor logical error (200 + `{ok:false}` like Slack). ApiClient maps to Infra exceptions; UseCase maps to domain exceptions.

3. **Config object** — `{Vendor}ApiConfig` readonly DTO (base URL, token) injected into ApiClient; keeps env out of Request/Response.

4. **Auth/header policy** — ApiClient attaches vendor auth; HttpClient stays auth-agnostic.

5. **Testing alignment** — cite existing [`boundary-mock.mdc`](archiexample/aci/.ai/rules/api-tests/class/boundary-mock.mdc): fake at HttpClient boundary (preferred) or vendor ApiClient interface in unit tests; never fake inbound test ApiClient for outbound.

6. **Deptrac** — extend layer config (when main deptrac exists) so `Domain` may depend only on `*ApiClientInterface`, never concrete Infra ApiClient/Request/Response.

7. **Symfony DI** — document alias pattern matching repositories in `services.yaml`.

8. **Reference implementation** — pick one small vendor (or a stub) when writing rules so `EX.1` blocks are concrete, not abstract.

9. **Inbound vs outbound Request/Response** — structurizr also lists controller `request`/`response` for **inbound** HTTP. Use `ApiRequest`/`ApiResponse` naming for outbound only; avoid a generic `Infrastructure/Http/Request` that mixes both directions.

10. **Async/webhooks** — out of scope for v1 rules unless you expect them soon; note as future stereotype.

---

## Locked decisions

| Decision | Choice |
|---|---|
| **Logging layer** | Shared `HttpClient` only (`LoggerInterface` injected there) |
| **Domain port** | Only when UseCase/Application depends on it |
| **Config stereotype** | One class-type rule `outbound-apiconfig.mdc` for `*ApiConfig` pattern; no per-vendor rule files |
| **Error mode** | Default **throw** on status ≥400; alternative = return response objects. Mode set in `{Vendor}ApiClient::__construct`; passed into each `HttpClient` method call |
| **Method naming** | Lift to `.ai/rules/general/method-naming.mdc`; api-tests + outbound cite it |
| **Reference client** | **httpbin** (`https://httpbin.org`) — concrete `HttpbinApi*` classes |

### Error-mode flow (locked)

```
HttpbinApiClient.__construct(errorMode = ThrowOnHttpError)
  → each op calls HttpClient.execute(..., errorMode)
    → transport fail → always exception
    → status >= 400 + Throw → HttpException
    → status >= 400 + Return → HttpResult / mapped Response object
```

---

## Implementation sequence

1. Add `outbound-api/general/module-structure.mdc` (layout + Shared vs Module placement).
2. Add `httpclient.mdc` first — it constrains everything downstream.
3. Add `outbound-apirequest.mdc` + `outbound-apiresponse.mdc` (serialization boundary).
4. Add `api-routes.mdc` + `outbound-apiclient.mdc` (orchestration + cites).
5. Optional: `method-naming.mdc` if outbound method names diverge from test transport rules.
6. Scaffold reference classes under `Shared/Infrastructure/Http/` only if you want runnable `EX.1` examples (not required for rules alone).
7. Update [`rulefile.mdc`](archiexample/aci/.ai/rules/_meta/rulefile.mdc) `DO.1` tree line to include `outbound-api/{class,general}/`.

No changes to existing `api-tests/class/apiclient.mdc` — cross-link only.
