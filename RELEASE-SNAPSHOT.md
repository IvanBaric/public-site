# ivanbaric/public-site 0.1.1-rc.1

This release candidate extracts reusable changes validated in Moja knjižnica, source commit b1e99ec209a1dde5dc6810486ccd8219c7126f13, and reconciles the current standalone upstream. Application records, credentials and photographs are not part of this release.

- Validate password-reset input and apply rate limits and password-confirmation protection.
- Current-password changes require the authenticated owner; shared auth views and user-menu controls updated.

## Installation and adoption

Use the versioned Git repository in the consuming project's Composer repositories (root Composer repository definitions are authoritative). Allow these RC versions explicitly, or use minimum-stability RC with prefer-stable true. Do not copy path repositories from this package into a deployed application.

Shared dependency minimums:

- `ivanbaric/admin-ui`: `^0.1.5-rc.2`
- `ivanbaric/corexis`: `^0.1.9-rc.4`
- `ivanbaric/gallery`: `^0.1.5-rc.3`
- `ivanbaric/pages`: `^0.1.8-rc.3`
- `ivanbaric/velora`: `^0.1.2-rc.4`

Run the consuming application's migrations, including required package migrations, and review published configuration overrides. Rebuild its frontend when importing changed package CSS/JavaScript. Shared public read/cache APIs require host integration; installation alone does not replace a host controller or grant access. Bind project-specific guards where needed; keep fresh authorization and tenant checks on every independent request. Bulk SQL writers that bypass model events must call the corresponding invalidator.

## Validation boundary

Tested together with the coordinated package set on PHP 8.4.27 / Laravel 13.40.0 using isolated test databases. Package tests and source syntax checks are recorded in the release audit. Other PHP/Laravel versions, production concurrency and complete browser/assistive-technology matrices are not certified by this release. No automatic production deployment or data migration was performed.
