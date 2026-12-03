# Sunrise 0.1

**Sign in:** open [Sunrise Control](http://127.0.0.1:8787) and create your local account on the first visit. Subsequent visits use email/password or the saved browser session. WordPress’s Sunrise screen provides the connection and approval flow.

Clerk development sign-in is now available at [Sunrise account sign-in](http://127.0.0.1:8787/clerk), including Google. The WordPress connection belongs to the administrator who enrolled it. All WordPress administrators can see connection ownership, copy sanitized site diagnostics and request a check-in. Reconnection, credential replacement, disconnect and private policy/inventory operations through REST or CLI remain owner-only. Each administrator can enroll independently, including into a different account/network, without replacing another connection. Credentials, approval details, sequences and pauses are scoped to their local user ID in the non-autoloaded `sunrise_agents` option; the original single-owner option migrates without changing its secret or central IDs. Background check-ins run under the enrolled owner's capabilities without requiring that owner to be logged in.

**Diagnostics:** Site Settings keeps the copyable diagnostic log available even before enrollment or after disconnection. It identifies the current WordPress administrator, lists connection owners by name/login and ID, and includes every connection’s recent sanitized events and diagnostic details without credentials. Another administrator can remain connected and reporting independently.

**Connection policies:** component/core exceptions outrank category and site defaults. At equal specificity, the latest explicit change wins across connections using service-issued per-setting revisions; check-in order and unrelated edits do not change precedence. `inherit` withdraws that connection’s rule and reveals the remaining rules. An active administrator’s emergency pause blocks automatic updates until that administrator releases it. Losing an owner’s capabilities or revoking their connection removes its rules; other connections continue. With no valid connected policy, managed updates remain off. Overridden receipts report `local_policy_override` without another network’s identity.

**WordPress menu:** Open **Tools → Sunrise** for connection settings and diagnostics. Old Settings links redirect to Tools.

**Hosted transport:** Sunrise defaults to production at `https://desk.sunrisecontrol.app`. To send an individual WordPress site to staging instead, open `wp-admin/tools.php?page=sunrise&sunrise_environment=1`, select **Staging**, save, then authenticate and approve that site's new connection at `https://staging.sunrisecontrol.app`. This hidden, nonce-protected setting requires an administrator with all update capabilities and applies to every Sunrise connection on that WordPress installation. Production and staging have separate accounts and site records. Changing the Control address pauses managed updates and reports until each administrator reconnects; previous remote records/history are retained. Pending remote update work must finish or be reconciled before switching. Sites enrolled at the old staging hostname must reconnect after upgrading, including those staying in staging. The trusted `SUNRISE_CONTROL_URL` wp-config.php override takes precedence and disables the selector; the HTTP loopback exception remains local-only. Hosted requests use WordPress’s safe HTTP API, TLS verification, no redirects, bounded responses and an honest Sunrise User-Agent.

Run `php tests/control-origin-check.php` for origin selection checks. Run `wp --user=1 eval-file /path/to/tests/agent-environment-check.php` on a disposable local site with `SUNRISE_TEST_SITE` and `DISABLE_WP_CRON` enabled and no `SUNRISE_CONTROL_URL` override. The environment test intercepts all HTTP and restores its saved options and cron schedule.

**Local central-service pilot is working:** both Cove fixtures are enrolled and applying network plugin/theme rules with site exceptions, explicit component approvals, and durable background policy preparation. See [Sunrise Control README](</Users/jonschroeder/Local Sites/Sunrise Control/README.md>) for setup, verification, and current limits. The sections below also document the legacy, unenrolled WordPress controller.

**Development prototype:** the intended hosted, multi-network service is described in [ARCHITECTURE.md](ARCHITECTURE.md). Automatic-update policy and error visibility are the primary features. The native API documentation below describes the local prototype, not a completed hosted service or a production security review.

**Installation identity and recovery:** Sunrise creates a random installation ID, keeps a public ID anchor in `wp-content/sunrise-installation.php`, and stores URL hashes and an auth-salt-derived change detector in the database. The anchor survives database-only replacement. Identity uses the configured WordPress `siteurl` and `home` options, including trusted configuration overrides, rather than request-specific URL schemes or translated frontend links. These identifiers are not credentials, and the local salt marker is never sent to Control. A configured URL, salt, or anchor mismatch pauses Sunrise policy enforcement, outbound credential use, and update jobs until explicitly reviewed. The pause persists even if the URL is changed back.

For a same-URL recovery, choose **Reconnect this site**. Sunrise first verifies the saved credential and its exact account/network/site/generation/URL. A working key resumes reporting without opening Control or replacing credentials. An unreadable or rejected key requires approval of replacement credentials for the same site record; keep WordPress open and its first report and policy acknowledgment finish automatically. Outages and throttling retain the original key. Pending requests resume checking when the page opens, and authenticated recovery polls renew the same approval link's ten-minute freshness window on current Control releases.

**Advanced local controls → Replace connection credentials** intentionally replaces the key and requires approval while retaining the site record/history. If the original record was deleted or this should be a separate site, use **Create new site connection** and confirm the new-record action. Previous remote history remains separate; other administrators and native WordPress auto-update settings are retained. Pending remote update work blocks the reset. A changed-domain clone still requires **Connect as a new site**; a public installation ID alone never authorizes recovery.

Run `wp --user=1 eval-file /path/to/tests/agent-restart-check.php` on a disposable local site with `SUNRISE_TEST_SITE` and `DISABLE_WP_CRON` enabled. The test intercepts all HTTP and restores the original Sunrise options, identity anchor, cron schedule, and administrator fixtures.

A changed installation that cannot use same-site recovery offers **Connect as a new site**. This clears copied local connection state and begins fresh enrollment without changing the original remote record. A database replaced under an intact destination anchor retains the destination ID; a new clone receives a new ID. WordPress combines authorized connections locally; Control never merges tenant records by URL or public installation ID.

WordPress needs write access to the anchor file. Missing/unreadable anchors pause Sunrise; restore the original file to keep the destination ID, or explicitly reconnect with a new ID. A tool copying both files and database can also copy the anchor. Identical copies retaining the same URLs and salts cannot be detected automatically. Uninstall removes the database identity but retains the public anchor, so reinstall requires review rather than silently taking over a copied database.

Run `wp --user=<owner> eval-file /path/to/sunrise/tests/identity-check.php` on an enrolled disposable local fixture with `SUNRISE_TEST_SITE` and `DISABLE_WP_CRON` enabled. It restores the original identity, anchor, connection state, and cron schedule and never sends a credential to the remote service.

The first central-service specification is [CONTROL-CONTRACT.md](CONTROL-CONTRACT.md). Run its permission, policy, and lifecycle reference checks with `node --test tests/control-contract.test.mjs` from the Sunrise Control directory. These checks do not require a database and do not exercise deployed authentication or tenant isolation.

Install the same plugin on the target and controller. **Sunrise** manages this installation or a saved connection. No external service, JavaScript build, vendor SDK, custom tables, or custom scheduler is required. This first release supports **single-site WordPress 6.6+ and PHP 7.4+**; Multisite is explicitly disabled. The optional controller requires OpenSSL.

## Connect

1. Install and activate Sunrise on both WordPress sites.
2. On the target, create a dedicated **Application Password** under **Users → Profile**, using an administrator who can perform the updates you need.
3. In the controller's **Sunrise → Connect another site**, enter the target's WordPress installation URL, username, and application password.
4. Use the site selector to view inventory, change policies, or submit an update job.

Use the WordPress installation URL, including a subdirectory where applicable. Connections belong to the controller user who added them. The target credential is separate from the user's normal password: changing the normal password does not revoke it. Deleting/demoting the user, revoking the application password, or disabling application passwords prevents subsequent authorized operations. Queued jobs recheck the original user and application-password UUID before execution.

WordPress application passwords carry their user's capabilities across WordPress APIs; they are **not scoped solely to Sunrise**. Use a dedicated application password and secure the controller accordingly. No login passwords are collected and no users are silently created. Automatic plugin installation from another site is deferred until a distribution/onboarding channel exists.

Saved credentials use AES-256-GCM, with a key derived from this controller's WordPress auth salts and authenticated context identifying the user, URL, and username. Changing salts requires reconnecting. This protects a database-only copy, not a compromised controller server. “Forget connection” removes the saved secret here; revoke it on the target to invalidate it everywhere. Uninstall cleanup removes local Sunrise data; it cannot revoke credentials on other sites.

## Update policy

Activation leaves existing settings alone. Sunrise adds filters early, preserving later host/security filters, WordPress file-modification restrictions, automatic-updater disabling, and provider `disable_autoupdate` flags.

* `site`: `inherit`, `on`, or `off`. This is the default for items without an override. `on` includes installed inactive plugins/themes and stable major/minor core releases.
* `core`: `inherit`, `off`, `minor`, or `all`. Explicit Sunrise policies exclude development releases. `WP_AUTO_UPDATE_CORE=false` or `minor` is respected.
* `plugins` / `themes`: maps of installed IDs to `on`, `off`, or `inherit`. An explicit item choice overrides the site default. `inherit` removes the override, restoring the site/native decision.
* Exceptions affect **automatic updates only**. Explicit manual update jobs remain allowed by the user's capabilities.

Settings are Sunrise overrides, not replacements for native per-item options. Deactivating Sunrise removes its filters and restores native decisions. Other plugins and host services can enforce different policies; Sunrise reports selection and restrictions, not a guarantee that a host will run an update. Independent managed-host update services cannot be controlled through WordPress filters.

## REST API

Namespace: `/wp-json/sunrise/v1`. The controller falls back to `/?rest_route=/sunrise/v1/...` when pretty permalinks are unavailable.

All routes require an authenticated user with `manage_options`. Writes additionally require the corresponding native update capabilities. REST authentication uses WordPress application passwords over HTTPS; native cookie authentication with an `X-WP-Nonce` is also supported. GET requests do not change update state. Responses include `Cache-Control: private, no-store` and vary on authorization/cookies.

| Method | Route | Purpose |
| --- | --- | --- |
| GET | `/inventory` | Cached inventory, offers, policy, user capabilities, cron and host restrictions |
| GET | `/policy` | Current Sunrise overrides |
| POST | `/policy` | Validate and merge a policy patch |
| POST | `/jobs` | Queue a refresh, a single explicit update, or a native automatic-update run |
| GET | `/jobs/{request_id}` | Inspect job status/result |
| POST | `/jobs/{request_id}/run` | Run the queued job directly if cron/loopbacks are unavailable |
| POST | `/jobs/{request_id}/acknowledge` | Acknowledge an interrupted job after inspecting the site |

Policy patch:

```json
{"site":"on","core":"minor","plugins":{"example/example.php":"off"}}
```

Job bodies (generate a new UUID v4 for each intentional operation):

```json
{"request_id":"312c5e09-31e0-4239-a5b4-47006c880eba","action":"refresh"}
```

```json
{"request_id":"64caebf5-e07b-4c12-93c8-dcdfe9459b61","action":"update","type":"plugin","id":"example/example.php","version":"2.1.0"}
```

```json
{"request_id":"d8225884-42d7-42bc-a55f-695e042fa78f","action":"auto_updates"}
```

For themes, use `type: theme` and the stylesheet directory as `id`. For core, use `type: core`, `id: wordpress`, and an offered version. Package URLs, arbitrary filesystem paths, downgrades, and arbitrary cron hooks cannot be submitted. Manual jobs verify the installed version after the native upgrader returns.

Inventory includes all installed ordinary plugins/themes, their active status (including active parent themes), versions, and cached offers. Must-use plugins and drop-ins are informational and not updated by Sunrise. Package URLs and license-bearing provider data are omitted. `update_available: null` means unknown; a missing premium update feed must not look like “up to date.” `last_check_attempt` is WordPress's attempt timestamp, **not proof of a successful provider response**. `auto_update_selected` reflects filters, not filesystem readiness or vendor compatibility guarantees. Premium updates rely on the vendor's installed updater and license.

Scheduled outbound-agent work uses a fresh native WordPress admin-AJAX request with a two-minute, server-only owner session and a one-use ticket bound to that session and connection. Providers initialize normally with administrator capabilities before their bootstrap hooks run; no vendor loader is needed for this behavior. The worker retains native license checks, owner revalidation, job fences, policy rules and hourly retry exclusions. Requests never redirect or send cookies to another origin. Blocked loopbacks retain a scheduled retry and log `background_context_failed`; anonymous cron execution is not used as a fallback. Temporary sessions are destroyed on completion or expire, and replayed/expired requests and changed connections are rejected.

Native plugin offers are keyed by installed file paths. Sunrise normalizes the offer's `plugin` property to that installed key for every provider, without changing package URLs or version checks. Historical name-only failure records are matched only to one unambiguous installed plugin; duplicate names are not guessed, and the same mapping preserves bonus retry guards.

## Jobs, retries, and cron

Enqueue returns **202** promptly. Native WP-Cron invokes the same worker as the authenticated `/run` endpoint. Connected sites add one installation-wide automatic-update pass per hour after a successful background policy check-in and acknowledgment. It refreshes offers (sharing the five-minute refresh cooldown), then invokes the native WordPress updater with the effective policy, filesystem/provider/compatibility restrictions and native rollback behavior. Busy or unresolved Sunrise work, local pause and failed policy synchronization block the extra pass. Completion sends fresh inventory and outcomes to Control. Manual check-ins and ordinary page requests do not install updates inline.

The extra hourly pass excludes versions with recorded native/Control failures or an unconfirmed bonus attempt. It records intent before installing, so a fatal exit cannot retry the same version hourly. A newer offered version remains eligible. These exclusions are temporary filters around the extra pass: WordPress's normal scheduled updater can still retry failed versions, and explicit updates retain their existing behavior. Native scheduling is unchanged. The extra pass needs working WP-Cron (traffic-driven or a host cron runner); it is not a wall-clock guarantee. Refresh jobs attempt provider checks no more than once every five minutes.

One Sunrise job runs per site, with the latest **20** results retained. Same user + same request ID + same body returns the original job during that retention window. A conflicting body or another active job receives **409**. Do not retry an old operation after its result has aged out. Poll pending jobs no faster than the returned **Retry-After: 15**. For host **429/503**, honor Retry-After and use exponential backoff with jitter. Never respond to a timeout by submitting a new request ID: query the original ID first. The bundled controller makes explicit requests without automatic retry loops, disables redirects, and remembers submitted IDs before sending them.

The direct `/run` request can outlast a proxy timeout; the job may still complete. The worker shares WordPress's automatic-updater lock for manual operations. These locks cannot coordinate independent host processes or every concurrent wp-admin/plugin updater; avoid running multiple maintenance tools simultaneously.

Fatal/exception outcomes are marked `interrupted` when possible. A process killed without shutdown can remain `running`. Neither is automatically retried; they block further Sunrise jobs until inspected and acknowledged. A `running` job can only be acknowledged after an hour and after its worker lock expires. The UI provides this recovery action. Deactivation cancels queued jobs. Results report error codes without raw upgrader messages or secret-bearing download URLs.

Sunrise uses native upgraders and their available rollback behavior. It does not implement backups, visual regression checks, or comprehensive application-health rollback. An installed version is not proof that every page/function still works. Core's native database-upgrade loopback is also subject to host restrictions.

## Local testing

Set this on each local WordPress installation:

```php
define( 'WP_ENVIRONMENT_TYPE', 'local' );
```

WordPress then supports application-password authentication over local HTTP. The controller only permits HTTP for `localhost`, `*.localhost`, `127.0.0.1`, or `::1`, and only when the controller environment is `local`. For a local self-signed HTTPS certificate, the connection form provides an explicit opt-in restricted to those hosts. Production targets always require HTTPS with certificate verification. No global TLS-verification filter is installed. Other local hostnames can use trusted HTTPS.

The development setup has two Cove sites, with the same source plugin symlinked into each:

* `sunrise-controller`: the controller UI, WordPress 6.9.7.
* `sunrise-target`: the disposable target, WordPress 6.6, PHP 8.1.

Use `cove url sunrise-controller` and `cove login sunrise-controller` to open it. HTTP/HTTPS ports are machine-specific. The target's site policy is deliberately off during testing so normal core auto-updates do not change the compatibility fixture.

On a **disposable** installation only, add `define( 'SUNRISE_TEST_SITE', true );`, activate Sunrise, and run:

```sh
wp --path=/path/to/disposable/wordpress eval-file /path/to/sunrise/tests/check.php
```

The check requires WordPress CLI and PHP ZipArchive, refuses non-local/non-test sites, blocks outbound HTTP during checks, and exercises permissions, policy precedence, private inventory, update-name collision, idempotency, a real native fixture-plugin update, compatibility rejection, revocation, and credential encryption. It cleans up its temporary plugin, user, jobs, and policy changes. Run with no other Sunrise jobs pending.

For real HTTP authentication, normal-password changes, revocation, and both worker entry points, temporarily set `DISABLE_WP_CRON=true` to keep traffic from racing the test, then run:

```sh
python3 tests/http-check.py --wp-root /path/to/disposable/wordpress \
  --url https://sunrise-target.localhost:8453 --insecure-local
```

The last flag is only needed for a self-signed local certificate. This check explicitly invokes `wp-cron.php`, which still works with traffic-driven cron disabled, and creates/deletes a dedicated test user. Keep the disposable site's core policy off during this test to preserve its WordPress version.

## Hosting references and validation still needed

* [SiteDistrict request identification rules](https://sitedistrict.com/service-and-crawler-request-rules): identify the controller with a genuine User-Agent and explanatory URL. Sunrise sends `SunriseController/0.1.0 (+CONTROLLER_HOME_URL)`. Publish information about the controller at that URL before hosted rollout. User-Agent is identification, not authentication.
* [SiteDistrict blocked-service guidance](https://sitedistrict.com/our-service-or-tool-is-being-blocked): use REST and inspect blocked-request logs. Do not impersonate ManageWP or WP Umbrella.
* [WP Umbrella connection troubleshooting](https://support.wp-umbrella.com/en/articles/79-how-to-resolve-we-can-t-communicate-with-your-wordpress-site-error-in-wp-umbrella): useful reference for REST and firewall diagnostics.
* [WordPress application-password documentation](https://developer.wordpress.org/advanced-administration/security/application-passwords/).
* [WP Engine update sources](https://wpengine.com/support/wordpress-update-source/): native update APIs preserve the host's configured update mirror/provider.

Flywheel, WP Engine, and SiteDistrict are **target environments, not yet certified integrations**. Validate on staging at each host: credential/Authorization handling, WAF/User-Agent behavior, cache bypass, 429 handling, loopbacks, writable files, core restrictions, premium updates, and native auto-update behavior. Firewalls can reject a request before any plugin code executes. Host restrictions are surfaced rather than bypassed.

Control's Sites row uses only the last five routine check-ins for its indicators and interval estimate. Manual checks, signed wakes, setup, early scheduled work, and immediate follow-up reports are excluded. Signed wakes run through a separate one-off cron event, preserving the normal hourly event and its routine marker, including when a wake needs short follow-up work. Routine classification and the configured interval are negotiated with Control; older unclassified reports are not reused. Run `wp --user=<owner> eval-file tests/agent-cadence-check.php` and `tests/agent-wake-check.php` on an enrolled disposable local site to verify classification, independent scheduling, follow-ups and retry behavior with HTTP intercepted.

The central-service agent pushes inventory outbound about every one hour through WP-Cron and falls back to ordinary WordPress traffic when a host disables traffic-driven cron. The local Site settings page shows the last successful check-in, configured cadence, and next cron event; **Check in now** runs synchronously without cron. It also supports approved credential re-authentication and a copyable, bounded diagnostic log. CLI sync and authenticated wake requests remain available. A new connection reports its current update inventory immediately after approval while the initiating WordPress tab is open. Newly delivered policies are acknowledged in the same synchronization. Local/private sites can report without accepting inbound requests. See [Sunrise Control README](</Users/jonschroeder/Local Sites/Sunrise Control/README.md>) for the local pilot configuration and its limitations.

## Central installation pilot

Central exact-version jobs now run through the outbound agent, independently of automatic-update policy. The service first advertises support, then receives offered versions and can queue a specific installed component/version. WordPress obtains a scoped start authorization, persists its execution record, validates local access and the current offer, and uses its native updater. A lost result is retried without repeating installation.

Interrupted work retains `sunrise_remote_job_fence`, pauses managed automatic updates and blocks other Sunrise installations until the service records explicit reconciliation. The process-held `wp-content/.sunrise-execution.php` lock supplements WordPress's expiring locks; hosts without usable file locking refuse execution. This file and all `sunrise_` state are installation-local and must not be pushed/pulled as content. Identity recovery also acquires this lock before clearing copied state.

The real Cove/API check installed only a disposable synthetic plugin on WordPress 6.6/PHP 8.1 and verified duplicate suppression and cleanup. No live plugin/core/theme updates were installed. Run `tests/agent-job-recovery-check.php` with WP-CLI on an enrolled disposable local site for offline recovery checks. The agent supports plugin/theme/core job types through the existing native updater; actual central theme/core replacements and target-host behavior still need certification. Bulk jobs and the Update now UI remain separate work.


## Network navigation and error summaries

Sunrise has a Site settings page at the bottom of the WordPress administrator menu. Open Sunrise Control selects the current connection's network using a navigation hint; Control independently checks the human's membership. No site credential or human token travels in this URL.

Fatal summaries are **on by default for connected sites**, with an explicit off switch. Capture records the error category, relative code path (or `outside/unknown`), line, timestamps, sampled count, a sanitized first-line message (up to 2,000 bytes), and up to twelve code-only stack frames when PHP provides them. Argument values and objects are discarded; messages redact common credential assignments, emails, URLs, query text, and absolute paths. Custom application text may still appear in messages. Full message dumps and request bodies are not collected. Collection is at most once per ten seconds per installation, with 100 local groups retained for three days from first observation. Counts are samples, not total failures. Each enabled administrator connection uploads these shared installation summaries under its own site credential after normal synchronization. An unchanged acknowledged batch makes no extra HTTP request; lost acknowledgments retry cumulative counts without duplication. Disabling one connection stops its uploads; another enabled connection may still collect/report. Previously received data remains until server retention expires.

The service advertises `error_reports: true` in check-in responses. From 0.3.19, agents send optional `details` only when Control also advertises `error_details: true`; older services continue receiving location-only summaries. `POST /v1/agent/errors` accepts up to 100 bounded diagnostic summaries and derives scope exclusively from the site credential. It retains at most 100 groups per connection, with three-day expiry; hourly bounded cleanup removes up to 1,000 expired groups per run. Maintainers/administrators use `GET N/errors` (100-row composite cursor) and `POST N/errors/{site}/{id}/resolve` with the displayed `revision`. Stale resolutions fail with 412. Increasing counts reopen resolved groups; duplicate delivery leaves them resolved. Viewers and other networks cannot read or resolve them. Resolution marks operator review, not a verified repair.

Collection preserves the native WordPress error response through its passive `wp_php_error_message` filter and a shutdown fallback. Failures before plugin loading, hard kills, memory exhaustion, or custom handlers that exit before either callback may not be observable. A missing report is not proof of health. No production debugging setting is enabled, and no HTTP runs in the error handler. Error delivery waits for a successful ordinary sync; local/unreachable sites report when they next run WordPress cron or a manual sync.

Verification: plugin `tests/errors-check.php`, `tests/agent-check.php` and `tests/identity-check.php` run sequentially on enrolled disposable Cove fixtures. Service `node tests/cove-error-shutdown-check.mjs` deliberately triggers a fatal on the pinned disposable target, checks capture after process exit, then restores its options. Do not run `error-fatal-fixture.php` alone: the parent script owns cleanup. `node tests/browser-plugin-check.mjs` checks the WordPress Site settings page headlessly; `node --experimental-strip-types browser-network-check.ts` checks trusted network selection, resolution/recurrence, policies and viewer restrictions against real HTTP/PostgreSQL.


## Plugin releases

Install **sunrise.zip** from [GitHub Releases](https://github.com/jonschr/sunrise/releases). For the SiteDistrict pilot, activate Sunrise and use the **Connect this site** notice as the owning administrator. A signed-in Control account with one eligible network completes without another click; multiple eligible networks retain the reviewed network choice. The staging Control URL is built in; no wp-config.php changes are required. Local settings and connected-site credentials are never bundled in the ZIP.

Sunrise bundles the same Plugin Update Checker library used by legacy RentFetch, updated to upstream v5.7. It checks published releases approximately every twelve hours and provides the native Plugins-page **Check for updates** link. Only a published, non-draft, non-prerelease GitHub release with a `sunrise.zip` asset is eligible; there is no fallback to main, bare tags, or source archives. Sites need no GitHub credentials. The separate `Update URI` and early cache filter prevent the WordPress.org name collision while allowing the GitHub offer to appear.

To release: update `Version` and `VERSION` in sunrise.php, `Stable tag` and the short changelog in readme.txt, and add the next numbered section to changes.md. Commit those changes, then push main and a matching `vX.Y.Z` tag. The GitHub workflow requires the security, recovery, scheduling and native-update fixtures to pass on PHP 7.4, 8.1 and 8.5, validates matching versions, packages only committed runtime files, and publishes the ZIP with that version's changes.md notes. `python3 scripts/package.py v0.2.1` builds the current installable package locally from a clean tree. Build output is ignored by git. Do not move an already published tag; increment the version for a replacement.


### Sunrise self-updates

From 0.2.3, packaged Sunrise installations select their own published GitHub releases for WordPress's native automatic updater even when the network's plugin policy is off. Other plugins are unaffected. Host restrictions, disabled offers, filesystem checks and cron availability still apply. Symlinked installations and Git checkouts are excluded to protect development work. Existing installations need the 0.2.3 update once to gain this behavior.

### WP Migrate update discovery

Sunrise 0.3.16 initializes WP Migrate’s standard provider before inventory, explicit refreshes, and plugin installation validation. WP Migrate normally skips this provider in cron, even when its cached upgrade information is available. Version selection, beta opt-in and licensed packages stay with the provider; only sanitized availability/version metadata reaches Control. Run `php tests/migrate-updates-check.php /absolute/disposable/wordpress/root` with WP Migrate files installed on an isolated Cove site (`SUNRISE_TEST_SITE`, local environment, cron disabled) to verify the real cron path without downloading or installing an update.

### WP Migrate license delivery

From Sunrise 0.3.18, Control can supply a WP Migrate license to installations with the active `wp-migrate-db-pro/wp-migrate-db-pro.php` plugin. Activation uses WP Migrate’s own API and user/global license storage, including its reactivation flow. A different `WPMDB_LICENCE` constant takes precedence and is never overwritten. Validity checks use cached state; unchanged rejected keys and temporary failures follow the existing retry limits. `php tests/migrate-licenses-check.php /absolute/disposable/wordpress/root` exercises actual WP Migrate code with intercepted HTTP; add `constant` to check a wp-config conflict. The fixture requires `SUNRISE_TEST_SITE`, a local environment, disabled cron, and WP Migrate files. No real license or vendor request is required.

Run `php tests/error-diagnostics-check.php` for bounded message and trace sanitization checks. `php tests/error-diagnostics-check.php fatal` exercises real fatal capture (the fatal subprocess exits nonzero). PHP 8.1 and 8.5 are verified, including trace arguments enabled.

From Sunrise 0.3.21, Control can deliver a Soliloquy License Key to `soliloquy/soliloquy.php`. Sunrise verifies the key using Soliloquy’s native protocol over HTTPS, preserves its case and punctuation, and updates native license state only after acceptance. Configured `SOLILOQUY_LICENSE_KEY` constants and key filters are respected. The native updater is available during cron, including older Soliloquy versions. Run `php tests/soliloquy-licenses-check.php /absolute/disposable/wordpress/root` (or add `constant`) to check real installed Soliloquy code with intercepted vendor responses. Verified versions: 2.5.7, 2.6.0, 2.6.6, 2.6.12, and 2.7.5. No real license activation is needed for the fixture.


From Sunrise 0.3.24, fatal reports include up to three recent sampled occurrence contexts after Control advertises `error_context: true`. Context identifies frontend/admin/REST/AJAX/cron/CLI execution, sanitized method/path, current post and queried-object IDs, template, up to eight active hooks, the current dynamic block and renderer, and up to eight related registered callbacks with code locations/priorities. Callback registration identifies diagnostic leads, not proven causes. Context availability depends on how far WordPress loaded and which runtime globals remain available.

Paths omit query strings and fragments and redact sensitive or long segments. Bodies, cookies, headers, user IDs, trace arguments and callback objects are never collected. Each context is at most 8 KiB; error groups retain three contexts under the existing ten-second sampling and three-day retention rules. Traces retain up to 32 code-only frames with an explicit truncation flag; older services receive at most 12 frames and no new fields. Normal check-ins negotiate support, and diagnostic delivery batches stay near 512 KiB with acknowledgment only after every batch succeeds. Old failures cannot recover context that was never captured.

Run `php tests/error-context-check.php` (also `cron`, `rest`, `ajax`, `cli`) and `php tests/error-diagnostics-check.php` for offline sanitization/bounds checks. `tests/errors-check.php` exercises negotiation, retention and partial/batched delivery on a disposable enrolled local fixture. Control's `tests/cove-error-shutdown-check.mjs` verifies actual user and block-rendering fatal recovery and restores its fixture state.

Run `wp --user=1 eval-file tests/hourly-updates-check.php` with this plugin installed on a disposable local site with `SUNRISE_TEST_SITE` and `DISABLE_WP_CRON` enabled. All HTTP is intercepted; a synthetic active plugin is installed and rolled back through the native updater. The check restores saved options, update transients, cron and identity anchor, and removes its fixture files.

Requested and hourly provider refreshes use WordPress's native force-check arguments rather than rewriting `last_checked`: premium updater filters can overwrite that shared timestamp and inadvertently suppress WordPress.org discovery. Plugin/theme checks send only a fixed `sunrise_refresh:true` update statistic. The shared five-minute cooldown, worker locks and automatic-installation suppression remain; failed requests retain cached offers and acknowledge only `refresh_attempted`. The offline `tests/forced-refresh-check.php` fixture reproduces timestamp rewriting and verifies discovery, inventory reporting, cooldown and failure preservation. `tests/agent-refresh-check.php` also checks request deduplication, expiry and worker contention. Both run in the mandatory verification script.

## Manual update telemetry (0.3.26)

Native authenticated WordPress dashboard single/Ajax/bulk plugin and theme updates and core updates report a separate manual source after Control negotiates `manual_update_activity`. A unique safe intent is saved before installation and the installed version is verified; errors use existing safe categories. Interrupted/unconfirmed attempts become unverified, and same-version reinstalls remain unchanged. Automatic/Sunrise runs and unrelated admin requests are excluded. Upload replacement, host/file tooling and periods without active Sunrise may remain source-unknown inventory observations. Early requests that never expose an update offer/context are not a complete attempt audit.

The non-autoloaded option journal uses independent rows to preserve concurrent events, 90-day retention, batches of 100 and per-connection acknowledged cursors. Exact pending reports survive lost replies without consuming another account's events. A pending attempt holds delivery for up to an hour before being marked unverified; very long running updates can remain unverified. Retention bounds offline recovery to 90 days. Local identity reset/uninstall removes the journal and hashed target guards. Failed or unconfirmed manual versions are excluded only from bonus hourly passes for 90 days; normal native/manual retries remain unchanged. Successful manual installation clears that target guard.

Run `tests/manual-updates-check.php` and `tests/manual-report-check.php` with WP-CLI as an administrator on a disposable local fixture with `SUNRISE_TEST_SITE` and `DISABLE_WP_CRON`. The fixtures intercept outbound HTTP, restore connection/options/files and never update live WordPress sites.

Enabled Sunrise automatic-update policies take precedence over WordPress’s global `automatic_updater_disabled` switch, including `AUTOMATIC_UPDATER_DISABLED`. No override toggle or host configuration rewrite is needed. The applied effective policy determines which individual plugins, themes and core updates may run. Filesystem restrictions, per-type provider filters, core constraints, local/billing policy pauses, identity checks and execution fences remain. If no Sunrise policy enables automatic updates, native global decisions are unchanged. After Control advertises `automatic_updater_status:true`, the agent reports measured global/plugin/theme availability and policy/file-modification/installation state. The hourly fixture verifies actual native installation under a host block and constant, withdrawal of policy, restrictions and existing failure/rollback protections.

While active, Sunrise suppresses WordPress automatic plugin-update emails only when every reported plugin result is explicitly successful. Failures, mixed plugin batches and unknown outcomes retain WordPress’s normal notification behavior, including existing notification opt-outs and duplicate-failure suppression. Theme/core notifications and Control activity reporting are unchanged. `tests/update-emails-check.php` exercises the native mail decision flow with outgoing mail intercepted.

When the final queued installation result is acknowledged, a successful background check-in confirming no remaining queued work now hands off to the same guarded hourly native updater. Foreground synchronization remains installation-free for automatic work. This does not reset the hourly timestamp, retry blocked versions, bypass pauses/fences, or change routine/wake scheduling. The hourly fixture covers queue acknowledgment, native installation, remaining work, lost acknowledgments/check-ins, cooldown, pause, failed targets and uncertain recovery.

## Pending security and reliability changes

Native WordPress installers share Sunrise's process-held installation lock. Manual/bulk work retains it through shutdown and rollback; the native automatic pass releases it on completion. Conflicting work fails before installation, without creating a manual failed-version guard. Sunrise's central, hourly and legacy workers use that same lock. An unresolved central execution still requires normal recovery before another installer can proceed.

Traffic-driven recovery retries every five minutes instead of using the hourly routine interval. Longer Control Retry-After delays remain authoritative. Deferred visitor requests do not rewrite the diagnostic log. Routine cron and instant-wake scheduling remain separate. Fatal message sanitization also covers standalone credential formats, and sanitizes retained diagnostics before reporting.

`bash scripts/verify.sh /absolute/disposable/wordpress/root` runs syntax/redaction checks and the required WordPress fixture suites. It refuses ordinary sites through each fixture's guards, blocks bootstrap HTTP, and installs only intercepted synthetic packages. The reusable GitHub workflow prepares WordPress 6.6 and tests PHP 7.4/8.1/8.5; tagged publishing requires every matrix job to pass. `tests/seed-ci.php` is only for an empty disposable fixture, never a connected installation.


Remote theme deletion uses Control's existing reviewed batch/job workflow. Theme support is negotiated independently of plugin management. Only ordinary themes in the standard themes directory on a single-site installation can be deleted. Sunrise protects both the current stylesheet (child theme when present) and template (parent theme), rechecks them at execution and immediately before native deletion, and verifies removal. Unsupported paths, symlinks, file restrictions, missing permissions, changed identities/versions and interactive filesystem credentials are rejected. Interrupted operations retain their fence and report uncertainty rather than repeating deletion. Run `tests/theme-management-check.php` with WP-CLI as an administrator on an enrolled disposable fixture with `SUNRISE_TEST_SITE`, a local environment and disabled cron; it uses only generated theme files and intercepted HTTP and restores connection/theme state afterward.

Site profiles include the WordPress administration email (Settings → General) and the connection owner’s WordPress account email after Control negotiates `site_contact_emails`. These are separate contacts, not authentication identifiers. Background reports use the validated connection owner; changed or cleared addresses update the next acknowledged profile. Older Control installations continue receiving name/icon-only profiles.


### Plugin changelog reporting

After Control negotiates `plugin_changelogs`, background check-ins read up to two installed update providers through WordPress's `plugins_api` / `plugin_information` hook, using the native offer slug. This reuses PUC JSON and repository release/readme/Markdown handling, EDD, Freemius and compatible vendor gateways without activating plugins or sharing licensing/package metadata. The collector does not fall through to WordPress.org; Control already provides the public-repository lookup.

Only sanitized changelog text/headings, the installed basename, target/provider versions and truncation flag are reported. Successful lookups wait twelve hours; failures wait at least one hour or the provider's Retry-After. Caches are isolated per enrolled administrator, and replacing the connection invalidates them. Offer or installed-version/identity changes invalidate the local lookup cache. Each lookup limits WordPress HTTP calls, duration, redirects and response size; third-party code using its own transport cannot be fully bounded by WordPress hooks. The existing persisted report/receipt protocol protects retries. Providers that are not loaded, omit changelogs or use a separate details interface can remain unavailable. Nothing downloads or installs an update for this feature.

### Prompt diagnostic follow-ups

Sunrise 0.3.39 schedules a coalesced, diagnostic-only WP-Cron report shortly after a captured fatal. It performs no HTTP during shutdown, and follow-up callbacks never synchronize policy or execute update jobs. They retain connection ownership, installation identity checks, worker locks, capture opt-outs and provider Retry-After. Retries expire when the latest captured error is older than fifteen minutes; routine reporting remains available.

Sunrise 0.3.40 negotiates `error_followups` independently. Supporting Control receives a bounded `checked_at` snapshot timestamp; this is not a new occurrence time. A single captured occurrence schedules a final follow-up just beyond five minutes even when diagnostics are unchanged, enabling an honest completed/no-repeat status. Without negotiation, acknowledged unchanged groups remain coalesced as before. Another fatal may advance an outstanding follow-up but cannot shorten provider backoff. Missing traffic or unavailable WP-Cron can delay or prevent confirmation; no repeat reported is not proof that every request succeeds.

### Administrator-access monitoring (0.3.42)

On single-site WordPress, a supporting Control response negotiates `administrator_access`. Sunrise first establishes the existing privileged-user baseline without generating retroactive notices. New administrator users, later promotions, equivalent persisted role powers and direct capability grants are journaled from native metadata hooks. Changes to role definitions schedule reconciliation. Only entry into administrator-level access creates a notice; changes to a user who already has that access do not. A direct, bounded metadata snapshot also finds persistent grants missed by normal user-list hooks. Runtime-only `user_has_cap` filters and a compromised plugin/runtime cannot be reliably detected by this mechanism; this is human-review telemetry rather than malware scanning.

Only user IDs, usernames, selected administrator powers, a known initiating user's ID/name and times are reported. No password, hash, email address or complete user object is retained. User mutations only append a non-autoloaded event and schedule background work; they never perform reporting HTTP. Coalesced reports run after roughly 30 seconds through WP-Cron, using the enrolled owner's existing connection lock and origin/installation checks. Successful check-ins also reconcile, with unchanged snapshots coalesced for an hour. Monitoring never executes an update job or changes a WordPress user. Control confirmation is separate and does not whitelist future grants.

The shared local journal retains at most 1,000 events for 30 days. Each connection has its own persisted acknowledgment cursor and immutable pending payload; at most 100 events are sent per batch, five batches per invocation, with another scheduled report for remaining work. Reconciliation waits for the final batch. Snapshots cap at 500 privileged users and explicitly flag incomplete coverage; journal pruning also flags a coverage gap. Transport failures preserve pending content, conflicts rebase the independent report sequence, and Retry-After cannot be shortened by another grant or routine check-in. Deactivation unschedules reporting; uninstall removes monitoring options and journal entries. Working WP-Cron and connectivity are required. Existing multisite restrictions remain.
