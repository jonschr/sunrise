=== Sunrise ===
Contributors: jonschroeder
Requires at least: 6.6
Requires PHP: 7.4
Stable tag: 0.3.42
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Private WordPress update inventory, policies, remote jobs, and an optional WordPress-based controller.

== Installation ==

Upload sunrise.zip through Plugins > Add New > Upload Plugin, then activate Sunrise.
Open Tools > Sunrise to manage the connection and site settings.
Sunrise connects to https://desk.sunrisecontrol.app by default. No wp-config.php change is needed.
For staging, open wp-admin/tools.php?page=sunrise&sunrise_environment=1, select Staging,
save, then reconnect. Changing the Control address requires fresh enrollment; previous remote history is retained.

Choose Connect this site from the WordPress notice or Sunrise page. When your signed-in
Sunrise account has one eligible network, the connection and first update report finish automatically.
Sunrise keeps itself updated through the native WordPress automatic updater, independently of network plugin policies. Other plugins retain their existing settings. No credential is generated on activation.

== Requirements ==

Single-site WordPress 6.6+, PHP 7.4+. The controller additionally needs PHP OpenSSL.
HTTPS is required except for explicitly local WordPress environments. See README.md for local setup, API details, security, and host limitations.

Updates come from published GitHub releases at github.com/jonschr/sunrise. Use the sunrise.zip release asset. WordPress.org updates are disabled to prevent replacement by an unrelated plugin with the same name.

== Changelog ==

= 0.3.42 =
* Report newly granted administrator access for review in Sunrise Control, using a bounded journal and an initial baseline.

= 0.3.41 =
* Force requested and hourly update checks even when premium providers overwrite the shared cache timestamp.

= 0.3.40 =
* Complete a negotiated five-minute diagnostic follow-up even when a single fatal does not repeat, so Control can label completed follow-ups separately from unknown recurrence.

= 0.3.39 =
* Upload new fatal diagnostics through a short, coalesced WP-Cron follow-up, independently of hourly inventory checks. Preserve worker locks, opt-outs, retries and normal update behavior.

= 0.3.38 =
* Share bounded changelog notes from installed update providers after Control negotiation. Cache lookups per connection owner and retain compatibility with older Control versions.

= 0.3.37 =
* Report the site administration email and connection-owner email after Control negotiation. Refresh changed or cleared contacts without changing authentication.

= 0.3.36 =
* Initialize scheduled checks and updates in an authenticated administrator request so update providers load normally.
* Normalize plugin update identities and reconcile unambiguous legacy failure names without resetting bonus retry protection.

= 0.3.35 =
* Delete inactive themes through reviewed Control requests, protecting active child and parent themes and preserving interrupted outcomes without repeating deletion.
* Move Sunrise to Tools; retain redirects for existing Settings links.

= 0.3.34 =
* Suppress success-only automatic plugin-update emails while preserving normal failure and mixed-result notifications.

= 0.3.33 =
Reviewed remote plugin deactivation/deletion, safe ordered uninstall, short interrupted-job recovery and fresh state during overlapping reports.

= 0.3.32 =
* Let all administrators see connection owners, copy sanitized site diagnostics and request a check-in.
* Keep reconnection, credential replacement and disconnect owner-only; shared check-ins do not run installations or connection repair.

= 0.3.31 =
* Simplify connection controls and verify working existing credentials without repeat approval. Automatically finish check-in after replacement-key approval; show the actual hourly cadence.

= 0.3.30 =
* Redact credentials from fatal diagnostics, including retained messages before upload.
* Retry recovery every five minutes without changing routine hourly check-ins or server backoff.
* Coordinate native and Sunrise installations with a shared execution lock; conflicting work defers without a failed-update record.

= 0.3.29 =
* Recheck eligible automatic updates after the final queued update is acknowledged and the queue is empty.
* Preserve hourly cooldowns, failed-version exclusions, pauses and worker locks.

= 0.3.28 =
* Let enabled Sunrise policies take precedence over the host global automatic-updater block without an extra toggle.
* Report actual updater availability while retaining component policies, file restrictions, pauses and retry protections.

= 0.3.27 =
* Run instant refreshes and their follow-ups separately, preserving regular hourly check-ins and routine cadence tracking.
* Retain authentication, replay protection and explicit Retry-After backoff; clear pending wakes when connections are removed.

= 0.3.26 =
* Report native dashboard manual update successes, safe failures and unverified interruptions separately from automatic/Sunrise runs.
* Retain a 90-day acknowledged event journal with independent account cursors and safe replay.
* Exclude failed/unconfirmed manual versions from bonus hourly passes while preserving normal retries.

= 0.3.25 =
* Add a guarded hourly native automatic-update pass after background policy sync, with immediate result reporting.
* Exclude failed/unconfirmed versions only from the extra pass; preserve normal WordPress retries.


= 0.3.25 =
Report site PHP versions and more specific update failure reasons, with negotiated compatibility for older Control versions.

= 0.3.22 =
Add a confirmed recovery workflow with a fresh connection code, renew stale approval requests, and prevent request-specific URLs from triggering installation identity review.

= 0.3.21 =
Add Soliloquy license delivery, HTTPS verification, and native background updater support, including older Soliloquy versions.

= 0.3.20 =
Move Sunrise under Settings and update its admin page links and screen assets.

= 0.3.19 =
Report sanitized fatal-error messages and code-only stack traces when available. Negotiate details with Control while preserving older-server compatibility.

= 0.3.18 =
Add WP Migrate license delivery from Control, native activation/reactivation, and cached licensing for background updates.

= 0.3.17 =
Classify routine check-ins separately from setup, manual checks, wakes, and follow-up reports so Control can show the real schedule.

= 0.3.16 =
Load WP Migrate’s normal update provider for background inventory, refreshes, and installation validation so its target version matches wp-admin.

= 0.3.15 =
* Default to production, with a hidden per-site staging setting.
* Require fresh enrollment after a Control address change and prevent credentials crossing environments.
* Block environment changes during pending remote update work.

= 0.3.14 =
* Check in hourly by default and bring existing six-hour schedules forward on upgrade.
* Preserve manual checks, signed wakes, and urgent follow-ups.

= 0.3.13 =
* Reduce routine check-ins and default outage retries to every six hours, with scheduling jitter.
* Preserve manual checks, signed wakes, and early enrollment or job follow-ups.

= 0.3.12 =
* Learn the current Sunrise release during each Control check-in and refresh exact self-update metadata before installation.
* Replace clone identity choices with ordinary new-site enrollment when an installation no longer matches its connected site.

= 0.3.11 =
* Recover automatically when a restored site database has an older outbound check-in sequence than Control.

= 0.3.10 =
* Replace the embedded Control dashboard with local site connection settings and direct check-in and re-authentication controls.
* Add a copyable 14-day diagnostic log for cron, transport, identity, and reconnection failures without storing credentials or request bodies.
* Retire the unfinished migration workbench and its transfer protocol.

= 0.3.9 =
* Recover same-site moves through Control on ordinary traffic when cron is unavailable.
* Publish immutable update metadata with each GitHub release.

= 0.3.8 =
* Recover an approved reconnection when its locally saved enrollment ID was lost during migration or concurrent updates.

= 0.3.7 =
* Finish an approved reconnection after migration cleanup changes local identity files or administrator passwords.

= 0.3.6 =
* Exchange approved reconnections during WordPress initialization, without relying on cron or PHP shutdown callbacks.

= 0.3.5 =
* Retry salt-change reconnection after ordinary site requests when a migrated host does not run WordPress cron.
* Keep explicit Control exclusions authoritative over host and provider automatic-update selections.

= 0.3.4 =
* Request an administrator-approved Control reconnection after a same-site move changes WordPress salts.

= 0.3.3 =
* Report successful and failed native automatic updates to Sunrise Control activity for 24 hours.

= 0.3.2 =
* Restore missing check-in events during ordinary WordPress initialization and reserve the next event before synchronization begins.

= 0.3.1 =
* Show the installed Sunrise Client version beneath the Sunrise Control version in the WordPress dashboard.

= 0.3.0 =
* Add persistent two-admin site pairing and direct push/pull database migrations with automatic serialized-safe URL/path replacement and destination recovery tables.

= 0.2.30 =
* Ignore unfamiliar future license metadata safely while retaining strict input validation.

= 0.2.29 =
* Check Sunrise release metadata hourly during routine Control check-ins and immediately for requested update checks.

= 0.2.28 =
* Restore Advanced Custom Fields PRO license keys through its native licensing API, including legacy versions.

= 0.2.27 =
* Move Administration and Site settings from the dashboard header into the Sunrise sidebar.

= 0.2.26 =
* Retry a configured premium plugin key once after each new update failure, even when an earlier activation attempt rejected the same saved key.

= 0.2.25 =
* Avoid shared-host GitHub API limits by checking one static, release-validated metadata file.

= 0.2.24 =
* Refresh GP Premium and GenerateBlocks Pro's private updater caches after restoring a license without clearing unrelated plugin updates.

= 0.2.23 =
* Include standard Plugin Update Checker offers in automated check-ins so Control matches WordPress's Plugins screen.

= 0.2.22 =
* Restore GP Premium, GenerateBlocks Pro, and Admin Columns Pro licenses from write-only Control settings when a license is missing or an update fails.

= 0.2.21 =
* Replace gradient navigation backgrounds with the Sunrise sky image and improve sidebar navigation states and spacing.

= 0.2.20 =
* Show one centered maintenance message when the central database service is unavailable.

= 0.2.19 =
* Add the Sunrise gradient sidebar to the native WordPress migration screen.
* Choose one other connected site first, then select a clear Push or Pull direction.

= 0.2.18 =
* Keep migration selection, preparation, exact-plan review, approval, cancellation, and status inside WordPress.
* Remove the migration handoff to the hosted Control interface; Control remains the private transfer coordinator and file relay.

= 0.2.17 =
* Use the plugin REST path for remote requests, with WordPress's root query route as the non-pretty-permalink fallback instead of `/index.php`.
* Prepare settings and file scopes together as separate recoverable plans.
* Add an end-to-end, read-only whole-database inventory preflight. Database writes remain disabled.

= 0.2.16 =
* Offer connection from every WordPress admin page and send the first update report immediately after approval.
* Remove the redundant Sunrise page header and present unconnected sites in a compact setup card.

= 0.2.15 =
* Complete WordPress's database upgrade after a remote core update, including local HTTPS test sites.

= 0.2.14 =
* Classify update failures into safe, useful reasons without transmitting provider messages, package URLs, or credentials.

= 0.2.13 =
* Report the freshly installed WordPress core version immediately after a successful remote update.

= 0.2.12 =
* Stop remote activity after Control revokes a connection and offer reconnection in WordPress.
* Keep unconnected installations idle without changing native auto-update selections or other administrators' connections.

= 0.2.10 =
* Check in every five minutes for testing, with existing short jitter and retry backoff.
* Move existing routine schedules forward on upgrade and retain earlier queued-work events.
* Open Control at its canonical root URL.

= 0.2.8 =
* Add selected/all/active/excluded plugin and theme file transfers, and incremental media files.
* Use private resumable archives, exact pair approvals, hash checks, destination recovery and live progress.
* File transfers require compatible Control storage, ZipArchive and private temporary storage; database/content handlers are still in development.

= 0.2.2 =
* Use a thirty-minute routine check-in interval for testing and reschedule existing connections on upgrade.
* Enable error summaries by default, with an off switch, three-day retention, and a 100-group cap.
* Preserve early queued-work check-ins and longer Retry-After delays.

= 0.2.1 =
* Use Sunrise staging as the default Control service; no configuration is required to connect.

= 0.2.0 =
* Add GitHub release updates using the bundled Plugin Update Checker library.
* Package installable releases automatically from matching version tags.
* Start numbered release notes in changes.md.
* Continue remaining queued updates after a completed job without changing routine reporting.
* Prepare the existing network inventory, policy, update and recovery features for SiteDistrict pilot testing.

See changes.md for release notes and current testing limits.

Sunrise self-updates respect host restrictions and require working WordPress cron. Development checkouts and symlinked plugin directories are never replaced automatically.
