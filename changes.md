# Changes

Release history starts with 0.2.0. Earlier development commits are not backfilled.

## Unreleased

## 0.3.42 — 2026-12-02

- Monitor newly granted administrator access after a negotiated initial baseline. Report new administrators, promotions and equivalent persisted capabilities without collecting passwords or user email addresses.
- Deliver bounded administrator-change metadata in the background with immutable retries and periodic reconciliation. Existing update and single-site behavior is retained.

## 0.3.41 — 2026-12-02

- Force native update discovery during requested and hourly checks even when premium updaters rewrite the shared cache timestamp. Preserve cached offers on provider failures and the existing refresh cooldown.

## 0.3.40 — 2026-11-17

- Complete a negotiated diagnostic follow-up after five minutes even when a single captured fatal does not repeat. Send the checked snapshot time separately from occurrence times; retain legacy coalescing, opt-outs, locks and provider backoff.

## 0.3.39 — 2026-11-17

- Coalesce a diagnostic-only upload shortly after a captured PHP fatal so Control can distinguish repeated errors from brief update-time failures. Respect connection locks, opt-outs and retry backoff; never send HTTP during fatal shutdown or execute update jobs in this follow-up. Working WP-Cron is required.

## 0.3.38 — 2026-10-30

- Share bounded plugin changelogs from installed native update providers after Control negotiation, including Plugin Update Checker JSON and repository Markdown notes. Cache lookups, rotate through offers, and retain normal update behavior.

## 0.3.37 — 2026-10-30

- Report the WordPress administration email and connection-owner email after Control negotiation. Refresh changed addresses through acknowledged site profiles; keep older Control versions compatible.

## 0.3.36 — 2026-10-27

- Run scheduled checks and updates in a fresh, authenticated WordPress admin request so update providers initialize under the connected administrator. Normalize all plugin update offer IDs to installed file paths.
- Match legacy name-only failure records to an unambiguous installed plugin, allowing verified versions to close old warnings while keeping failed targets excluded from bonus hourly retries.

## 0.3.35 — 2026-10-21

- Move Sunrise from Settings to Tools, preserving old Settings bookmarks and environment-selection links.
- Support negotiated remote deletion of inactive themes through reviewed Control jobs. Protect the active theme and its parent, validate permissions, identity, version and filesystem access, and preserve interrupted outcomes without repeating deletion.

## 0.3.34 — 2026-10-20

- Suppress WordPress automatic plugin-update emails when every reported plugin update succeeds. Preserve normal notifications for failures, mixed results and unknown outcomes; update reporting in Control is unchanged.
- Keep later failures eligible for notification after a successful retry, even when its success email is suppressed.

## 0.3.33 — 2026-10-20

- Reload connection state after acquiring its write lock so overlapping reports cannot overwrite a newer job record. Read fresh native lock ownership before recovery.

- Recover queued-job receipts and interrupted executors on a short separate check-in instead of waiting an hour. Retain the no-repeat fence, verify the old process stopped before releasing its recorded locks, and honor server retry delays.

- Include parent-theme usage in inventory so Control can distinguish themes in use from inactive themes.

- Support negotiated remote plugin deactivation/deletion jobs, including ordered deactivation then uninstall in one request. Verify owner permissions, plugin identity/version, dependencies and filesystem access; protect Sunrise and unsupported paths, retain interrupted outcomes without automatic destructive retries, and report fresh inventory.

## 0.3.32 — 2026-10-19

- Let every WordPress administrator view and copy sanitized diagnostics for all site connections, including disconnected connections, with owner names and WordPress user IDs.
- Show who owns each connection and offer Check in now to other administrators. These shared check-ins report inventory and acknowledge policy without running installations or connection repair; only the owner can reconnect, replace credentials or disconnect. Keep local pauses, owner capabilities, connection locks and normal background behavior.

## 0.3.31 — 2026-10-18

- Show one primary connection action for the current state; move credential replacement, separate-site enrollment and disconnect into clearly explained advanced controls.
- Verify and retain a working existing site credential during same-site recovery without another Control approval. Unreadable or rejected credentials still require approval; outages retain the original credential.
- Keep pending connection pages checking for approval, then send the first check-in automatically. Treat waiting for approval as a pending state rather than a failed check-in.
- Report the actual hourly routine cadence in Site Settings.

## 0.3.30 — 2026-10-18

- Redact standalone API keys, bearer credentials, JWTs and Sunrise credentials from fatal messages, including retained diagnostics before upload.
- Retry connection recovery every five minutes on ordinary traffic while preserving hourly routine check-ins and longer server retry delays. Avoid diagnostic log writes on every deferred visitor request.
- Coordinate native WordPress plugin, theme, bulk and core installations with Sunrise workers using the shared process lock. Defer conflicting work without recording a failed installation; retain rollback and uncertain-job protection.
- Require security, recovery, scheduling and native-update fixtures on PHP 7.4, 8.1 and 8.5 before tagged releases can publish.

## 0.3.29 — 2026-10-17

- Recheck eligible automatic updates immediately after the final queued update is acknowledged and Control confirms the queue is empty. Preserve the hourly cooldown, failed-version exclusions, pauses, worker locks and normal queued-work continuation.

## 0.3.28 — 2026-10-17

- Automatically let enabled Sunrise policies take precedence over WordPress’s global automatic-updater switch, including host blocks, without an extra toggle. Report actual updater availability after Control negotiates support; retain file restrictions, per-component policies, pauses, identity/worker guards and failed-version retry protections.

## 0.3.27 — 2026-10-17

- Run instant refreshes and their follow-up work separately from regular hourly check-ins. Preserve the existing hourly event and routine cadence marker when a refresh is requested or completed.
- Retain authenticated wake requests, replay protection and explicit Retry-After backoff. Clear pending wake events on revocation, disconnect, identity reset, deactivation and uninstall.

## 0.3.26 — 2026-10-16

- Capture authenticated native dashboard plugin, theme and core update attempts separately from automatic and Sunrise runs. Record UUIDs before installation; verify installed versions and report safe failure categories or unverified interruptions without provider messages, packages, credentials or user identifiers.
- Retain concurrent-safe local event rows for 90 days and report batches of up to 100 after Control negotiates support. Advance an independent cursor for each account only after its exact pending report is acknowledged; retain unsent events across response loss.
- Exclude failed/unconfirmed manual target versions from the bonus hourly updater for 90 days, while retaining normal native retries and explicit updates. Confirmed manual success clears the target guard. Clean up local journal/guards on identity reset or uninstall.
- Verify real native plugin/theme/bulk installation, core download errors, no-change and interrupted outcomes, source isolation, paging and multi-account acknowledgment on PHP 8.1 and 8.5 with all HTTP intercepted.

## 0.3.25 — 2026-10-16

- After successful background policy synchronization, refresh offers and run WordPress's native automatic updater at most once per hour per installation. Respect effective policies, local pause, native restrictions, queued central work and shared worker/process locks; report inventory and outcomes immediately afterward.
- Skip failed or unconfirmed component versions only in the extra hourly pass. Preserve normal WordPress retries and explicit update actions; newer offered versions remain eligible. Retain attempt intent before installation so fatal exits cannot create hourly retry loops.
- Verify native installation, fatal rollback, ordinary native retry, interrupted attempts, reporting retries, cooldown and worker isolation on a disposable local WordPress site with all HTTP intercepted.

## 0.3.24 — 2026-10-15

- Capture bounded request type, sanitized path/method, current and queried post IDs, template, active hooks, current dynamic block/renderer and relevant registered hook callbacks at fatal errors. Exclude request bodies, query strings, cookies, arguments and absolute paths; redact sensitive path segments.
- Retain the last three sampled occurrence contexts per error group and up to 32 argument-free trace frames with an explicit truncation indicator. Keep existing sampling, opt-out and three-day retention.
- Negotiate context support independently; older services receive the existing location/message/12-frame shape. Deliver larger reports in bounded batches and acknowledge only after every batch succeeds.

## 0.3.23 — 2026-10-15

- Report the site’s PHP version after Control negotiates support, with a bounded follow-up for the first report.
- Preserve detailed update preflight codes and classify compatibility, package, download/provider, filesystem, disk-space, maintenance, lock and rollback failures without transmitting raw provider messages or credentials. Keep older Control versions compatible.
- Identify caught PHP argument, type, syntax and runtime errors separately from other updater exceptions.

## 0.3.22 — 2026-10-15

- Bind installation identity, enrollment, policy checks, and wake authentication to the configured WordPress address. Background HTTP scheme changes and translated frontend links no longer look like a moved or cloned site; real configured URL changes still require review.
- Renew expired or deleted re-authentication requests with a fresh approval link instead of retrying a missing request forever. Clear stale approval details and bound renewal to one retry per attempt.
- Add **Connection recovery → Get a new connection code** for deleted or stuck Control connections. Preserve other administrators, native update settings, and remote history; block resets during pending updates. Same-site identity recovery remains paused until fresh approval.

## 0.3.21 — 2026-10-15

- Receive Soliloquy license keys from Control using the existing encrypted delivery and bounded retry flow. Verify through its native verify-key protocol over HTTPS, including older releases that hard-code HTTP. Preserve key formatting and unrelated settings; respect configured constants and license-key filters.
- Update native license flags, type, refresh timing, and addon cache after accepted activation. Load the native core updater during cron, refresh its captured key without duplicate hooks, and preserve addon updaters.
- Verify actual Soliloquy 2.5.7, 2.6.0, 2.6.6, 2.6.12, and 2.7.5 code in an isolated WordPress cron fixture with intercepted HTTP, including replacement, rejection, outage, malformed response, and configuration guards.

## 0.3.20 — 2026-10-15

- Move Sunrise from the top-level WordPress sidebar into Settings > Sunrise. Retain administrator access requirements, update screen-specific assets and notice handling, and point page links, forms, and redirects at the Settings page. Remove the unused top-level menu icon styling.

## 0.3.19 — 2026-10-15

- Capture bounded, sanitized fatal-error messages and up to twelve code-only stack frames when PHP provides them. Never retain trace arguments or objects; redact common credentials, emails, URLs, queries, and absolute paths from messages. Custom application text may still appear.
- Negotiate diagnostic details with Control while preserving legacy summary delivery and acknowledgments. Existing reports cannot recover discarded messages or traces.
- Verify real fatal capture on PHP 8.1 and 8.5, credential redaction, and WordPress recovery and delivery compatibility.

## 0.3.18 — 2026-10-15

- Add WP Migrate to encrypted license delivery from Control. Use its native activation and reactivation API, preserve license key formatting, and respect a configured WPMDB_LICENCE constant.
- Update native per-user and cron-compatible global license storage, clear stale upgrade/license caches, and refresh the native download credential. Keep normal validity checks local and preserve existing retry limits.
- Verify WP Migrate 2.6.13 and 2.7.7 with intercepted vendor responses in an isolated cron fixture.

## 0.3.17 — 2026-10-14

- Classify normal scheduled and overdue traffic check-ins separately from manual checks, signed wakes, setup, early continuations, and immediate follow-up reports.
- Negotiate cadence reporting with Control, retain classification across exact-report retries, and report the configured interval without changing the hourly schedule.
- Add intercepted regression checks for routine reports, bonus work, follow-ups, retries and traffic fallback.

## 0.3.16 — 2026-10-14

- Load WP Migrate’s normal update provider during background inventory, provider refreshes, and plugin installation checks. This fixes installed/target versions appearing in wp-admin but missing from cron reports. Keep provider license and download details on the WordPress site.
- Add a disposable cron-context regression check using WP Migrate’s actual provider; no plugin updates are installed.

## 0.3.15 — 2026-10-14

- Default to production at https://desk.sunrisecontrol.app.
- Add a hidden administrator setting at `wp-admin/admin.php?page=sunrise&sunrise_environment=1` to select production or staging at https://staging.sunrisecontrol.app without editing code.
- Require fresh enrollment when the Control address changes; retain previous remote records and prevent old credentials or policies from crossing environments.
- Block environment changes while connection or remote update work is pending. Preserve trusted wp-config.php overrides for development.

## 0.3.14 — 2026-10-08

- Change routine Control check-ins and default outage retries from six hours to one hour, with up to thirty seconds of jitter.
- Bring existing six-hour schedules forward on upgrade while preserving earlier enrollment/job events and manual checks.

## 0.3.13 — 2026-10-08

- Reduce routine Control check-ins and default outage retries from five minutes to six hours, with up to thirty seconds of jitter.
- Preserve already queued early checks, immediate manual checks, signed wakes, and urgent enrollment/job follow-ups.
- Keep longer server Retry-After delays authoritative.

## 0.3.12 — 2026-09-18

- Learn Control's current Sunrise release during every check-in and force a fresh verified release lookup before an exact Sunrise installation.
- Present a changed-domain clone as a new site to connect, without clone terminology or installation-identity choices.

## 0.3.11 — 2026-09-18

- Rebase a restored site's stale outbound report sequence from Control's authenticated receipt and retry the rebuilt report immediately.

## 0.3.10 — 2026-09-18

- Replace the embedded Control dashboard with a local Site settings page showing connection status, last check-in, five-minute cadence, next cron run, immediate check-in, and re-authentication controls.
- Retain a bounded, copyable 14-day diagnostic history of cron, transport, identity, and reconnection state without credentials, salts, authorization headers, request bodies, or personal user data.
- Remove the unfinished migration workbench, transfer endpoints, and background transfer protocol. Existing private recovery files are left untouched during upgrade.

## 0.3.9 — 2026-09-18

- Attempt overdue check-ins on ordinary WordPress traffic so disabled or delayed host cron cannot strand a connected site.
- Let any same-URL identity review request a separately approved Control reconnection, then accept Control's current credential generation after a safe retry.
- Record the last local recovery error and publish update metadata as an immutable GitHub release asset.

## 0.3.8 — 2026-09-18

- Re-submit a started same-site reconnection idempotently when migration or concurrent update state lost its saved enrollment ID, then exchange the existing Control approval.

## 0.3.7 — 2026-09-18

- Continue an already-started, Control-approved reconnection after migration cleanup removes the identity anchor or changes the administrator password hash.
- Restore a missing installation anchor only after Control confirms the existing site's replacement credential.

## 0.3.6 — 2026-09-18

- Exchange approved same-site reconnections directly during an ordinary WordPress request, without relying on WordPress cron or host shutdown processing.

## 0.3.5 — 2026-09-18

- Retry an approved salt-change reconnection after ordinary WordPress requests when the migrated host does not execute WordPress cron.
- Make Control's explicit plugin and theme exclusions win over later host and provider automatic-update filters.

## 0.3.4 — 2026-09-18

- Detect same-URL moves that retain the installation anchor but replace WordPress salts, then send a bounded reconnection request to Control.
- Rotate the connection credential only after a Control administrator approves the existing site record, preserving local policy and check-in sequence state.

## 0.3.3 — 2026-09-15

- Report successful and failed native automatic updates to Sunrise Control activity for 24 hours.

## 0.3.2 — 2026-09-12

- Restore missing owner check-in events during routine WordPress initialization, even when the saved cadence is already current.
- Schedule each successor before check-in work begins so an interrupted request cannot leave the connection without another event.

## 0.3.1 — 2026-09-11

- Show the installed Sunrise Client version beneath the Sunrise Control version in the WordPress dashboard.

## 0.3.0 — 2026-09-11

- Pair two connected sites only after a WordPress administrator approves on each site. Keep multiple encrypted, site-specific pairings available to every current administrator without granting access to the rest of the network.
- Push or pull complete WordPress database tables directly between paired sites, including users, with chunk hashes, private staging, atomic table replacement, retained destination backups, cancellation guards, and local restore.
- Automatically replace source site/home URLs and filesystem roots inside plain text, JSON, and ordinary PHP-serialized values while preserving serialization lengths. Keep destination Sunrise identity, pairing, cron, and Control state; require Control reauthentication if its owning administrator was replaced.

## 0.2.30 — 2026-09-11

- Ignore unfamiliar future license identifiers and metadata fields without blocking check-ins; malformed identifiers remain rejected.

## 0.2.29 — 2026-09-11

- Check Sunrise release metadata hourly during routine five-minute Control check-ins and immediately for requested update checks, so low-traffic sites do not depend on an administrator visiting WordPress Updates.

## 0.2.28 — 2026-09-11

- Restore Advanced Custom Fields PRO license keys through its native licensing API, including legacy versions.

## 0.2.27 — 2026-09-11

- Move the WordPress-only Administration and Site settings controls from the dashboard header into the Sunrise sidebar.

## 0.2.26 — 2026-09-11

- Retry a configured premium plugin key once after each new update failure. An unchanged invalid result remains suppressed until another failure or dashboard key change, and temporary failures retain their one-hour backoff when nothing new happens.

## 0.2.25 — 2026-09-10

- Read one static update manifest instead of GitHub's unauthenticated REST API, avoiding the shared-IP 60-request limit seen on SiteDistrict. Continue accepting only the exact version-matched `sunrise.zip` GitHub release asset.

## 0.2.24 — 2026-09-10

- Refresh GP Premium and GenerateBlocks Pro's license-specific updater caches after successful activation, then run queued work in a fresh request so their native updaters use the restored key.
- Stop clearing WordPress's shared plugin-update cache during license retries, which could temporarily hide unrelated third-party updates.

## 0.2.23 — 2026-09-10

- Include standard Plugin Update Checker cache entries in automated five-minute inventory reports even when the owning plugin only registers its updater in wp-admin. Package details remain on the site; Control receives only its existing safe inventory summary.

## 0.2.22 — 2026-09-10

- Restore GP Premium, GenerateBlocks Pro, and Admin Columns Pro license state from write-only Control settings when the local license is invalid or a new update attempt fails. Invalid keys wait for a dashboard change; temporary provider failures retry at most hourly.

## 0.2.21 — 2026-09-10

- Replace the migration sidebar gradient with the Sunrise sky image and refine navigation contrast, hover feedback, and spacing.

## 0.2.20 — 2026-09-10

- Relay central service failures once through the embedded dashboard and show the branded, centered maintenance state instead of duplicate raw errors above and inside the frame.

## 0.2.19 — 2026-09-10

- Give the native WordPress migration screen the same Sunrise gradient sidebar and direct Network/Migrations navigation as the rest of the managed interface.
- Replace the misleading source/destination-first controls with one other-site selector followed by explicit Push and Pull choices. Show the resolved source → destination route only after the other site is selected.

## 0.2.18 — 2026-09-10

- Keep migration selection, preparation, exact-plan review, approval, cancellation, progress, and recovery in the WordPress administrator. Local sites use the same workflow without opening the hosted app.
- Use the existing scoped network delegation to create and approve immutable transfers. Control remains the coordinator and private file relay; a raw site credential still cannot authorize migration work.

## 0.2.17 — 2026-09-10

- Send remote requests to the plugin's `/wp-json/sunrise/v1/...` route first and fall back to WordPress's root `?rest_route=...` form only for non-pretty permalinks. Stop posting directly to `/index.php`.
- Let one migration selection prepare native settings and plugin/theme/media files as separate immutable plans with their existing recovery boundaries.
- Carry the existing bounded whole-database snapshot and destination comparison through the agent protocol as a read-only preflight. It reports tables, rows, bytes, identity, and automatic URL mapping without claiming schemas match or permitting approval or writes.
- Remove temporary database row files after Control accepts or terminally rejects the read-only manifest, including exact retry and expiry cleanup.

## 0.2.16 — 2026-09-10

- Offer a one-click connection from every WordPress administration page. Open the approval in a new tab, poll only while it is pending, and send the full update inventory immediately after approval instead of waiting for routine cron.
- Remove the redundant white Sunrise header and give an unconnected installation a compact setup card. Keep the existing reviewed approval and cron path as fallbacks.

## 0.2.15 — 2026-09-10

- Complete WordPress's native database upgrade through a fresh loopback request after replacing core files, with a local-only certificate exception for HTTPS development sites.

## 0.2.14 — 2026-09-10

- Classify central update failures into safe, useful reasons such as license, package download, filesystem, and compatibility failures without transmitting provider messages, package URLs, or credentials.

## 0.2.13 — 2026-09-10

- Read the installed WordPress core version from the replaced core files after a successful update, instead of reporting the stale version loaded at the start of the request.
- Prevent a completed core update from briefly reappearing in Control's available updates while the same agent process reports its result.

## 0.2.12 — 2026-09-10

- Treat a connection revoked by Control as disconnected: stop scheduled check-ins, remote policy, network dashboard access and error reporting until an administrator reconnects.
- Keep an installed but unconnected plugin idle, preserve native auto-update selections, and leave other administrators' connections intact.

## 0.2.11 — 2026-09-09

- Add an authenticated wake-only endpoint that schedules an immediate check-in and starts WordPress cron. Requests are bound to the administrator connection, generation and URL, expire quickly, and are replay-safe and rate-limited.
- Negotiate a separate derived wake key with Control without exposing the normal site credential. Routine five-minute polling remains the fallback.

## 0.2.10 — 2026-09-09

- Shorten routine check-ins to five minutes for testing, plus up to thirty seconds of jitter. Existing connections migrate to the shorter schedule on upgrade without postponing earlier queued-work events.
- Open Control at its canonical root URL; older Control links continue to redirect.
- Add internal database snapshot preview and private staging primitives. Full database migration remains unavailable until approved identity handoff and atomic replacement/recovery are complete.

## 0.2.9 — 2026-09-09

- Fill the WordPress content area on Sunrise pages and suppress unrelated WordPress notices there. Move installation and connection controls into Site settings.
- Select migration peers directly from an authenticated, paginated dropdown. Preserve the selected site and direction without opening a Control window.
- Show the one-time network permission link only when needed. Exact migration approvals still require authenticated Control access.

## 0.2.8 — 2026-09-09

- Implement plugin and theme file selection: all, active, selected, or all except selected. Include active parent themes and exclude Sunrise itself.
- Transfer media files since the last successful transfer, since a UTC date, or all files. Hash checkpoints detect changed files even when timestamps are backdated. Attachment records still require the upcoming database/content handler.
- Freeze private ZIP archives and resume bounded, authenticated uploads/downloads through a compatible Control service. Require both exact transfer approvals before downloading to the destination.
- Verify archive and file hashes, protect destination edits, reject unsafe paths/symlinks and executable uploads, and honor host file-modification controls. Retain destination installation identity and administrator connections.
- Add per-owner file recovery, seven-day cleanup for completed copies, progress reporting, and bounded continuation jobs. Interrupted writes remain fenced; invalid downloads report failure without writing.
- Fix catalog requests on sites using plain permalinks and save migration preferences immediately.
- Pilot limits: ZipArchive and private temporary storage required; at most 5,000 files, 10,000 scanned entries and 512 MiB per transfer. Posts, full databases and arbitrary tables remain in development.

## 0.2.7 — 2026-09-09

- Bring network-wide updates, failures, site details, activity and automatic-update policies into WordPress using the shared Control dashboard.
- Keep access tied to the connected administrator and a separately approved network update permission. Other WordPress administrators still need their own connection.
- Add direct Control administration and permission links; move local connection settings below the dashboard.
- Keep credentials on the server and isolate the dashboard in a sandboxed service frame. Migration and account administration authority are never delegated through this dashboard.

## 0.2.6 — 2026-09-09

- Add a WordPress migration workbench with persistent per-administrator source/destination, scope and preset selections, explicit push/pull direction and live transfer status.
- Choose the counterpart through a signed-in Control window. Only the selected name, URL and ID return; network credentials remain outside WordPress.
- Prepare selected native settings with exact source/destination approval in Control. Transfer-only synchronization uses the existing durable writer and recovery journal; it does not install unrelated queued updates.
- Show content, media, plugin/theme file and table scopes as in development. Incremental/date modes are retained as preferences but cannot execute until their handlers exist.
- Clear saved migration preferences after identity recovery or uninstall.

## 0.2.5 — 2026-09-09

- Report open native WordPress automatic-update failures as distinct components, with bounded, classified reasons and no raw messages, API keys or download URLs.
- Clear failures after successful automatic updates or a reported installed version reaches the failed target, including updates completed outside Sunrise.
- Negotiate failure reporting and resolution checks with Control; send native failure snapshots only when changed and preserve exact retries.
- Clear local failure reports when reconnecting a cloned/replaced installation or uninstalling Sunrise.

## 0.2.4 — 2026-09-09

- Report the site's name and a small local favicon thumbnail to compatible Control services. Send the profile only when changed; omit large, unsupported or unavailable icons.
- Negotiate profile support before sending new fields, preserving older Control compatibility and exact report retries.
- Use the existing bounded follow-up check-in to populate a newly negotiated profile without waiting for the next routine cycle.

## 0.2.3 — 2026-09-09

- Keep Sunrise itself selected for native automatic updates, independent of network plugin policies, using the existing published-release feed.
- Respect provider-disabled offers and host restrictions. Preserve symlinked development installations and Git checkouts.
- Leave other plugins' automatic-update settings unchanged. WordPress cron, filesystem checks and native upgrade recovery still apply.

## 0.2.2 — 2026-09-09

- Shorten routine outbound check-ins from twelve hours to thirty minutes, plus up to thirty seconds of jitter, for the testing pilot.
- Reschedule existing connections on upgrade while retaining earlier pending work and honoring longer future server Retry-After delays. Reactivation restores connection scheduling.
- Enable location-only fatal summaries by default for connected sites, preserving explicit opt-outs. Retain at most 100 local groups for three days.
- Update the WordPress connection panel to show the new cadence. WP-Cron still requires site traffic or an external scheduler.

## 0.2.1 — 2026-09-09

- Default new connections to `https://sunrise-staging.elod.in`, so the testing plugin works immediately after installation.
- Keep the optional `SUNRISE_CONTROL_URL` override for local development and preserve existing connection origin checks.

## 0.2.0 — 2026-09-09

### Added

- Amber Sunrise Control mark for the WordPress menu and plugin update details.

- GitHub release update checking using bundled Plugin Update Checker 5.7, with WordPress's normal update notices and manual “Check for updates” action.
- Automatic `sunrise.zip` packaging and GitHub release publication when a matching version tag is pushed.
- Numbered release notes and checks that the plugin header, runtime version, stable tag and release tag agree.

### Changed

- Completed remote updates schedule a near-term check-in for remaining queued work. Routine reporting remains every twelve hours.
- Sunrise keeps its own update source and rejects cached offers from the unrelated WordPress.org plugin.

### Testing scope

- Initial release for the hosted staging pilot and SiteDistrict compatibility testing.
- Existing functionality includes per-administrator connections, clone detection/reconnection, outbound inventory, automatic-update policies, exact-version update jobs, and opt-in error summaries.
- Single-site WordPress only. Local checks cover WordPress 6.6 and 6.9.7 on PHP 8.1; live host compatibility is still being tested.
- Migration previews and local native-setting recovery are available; remote migration execution remains gated by the service. This release does not provide general post, media, plugin/theme file or database-table transfers.
