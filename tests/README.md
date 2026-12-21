# Running the tests

Requires PHP 8.0+, Composer, and a MySQL/MariaDB server. WordPress, its test
library, and BuddyPress are installed into `vendor/` as dev dependencies.

1. `composer install`
2. Create an empty database: `mysql -u root -p -e 'CREATE DATABASE wp_test'`
3. If your credentials differ from those in `phpunit.xml.dist`, either copy it to
   `phpunit.xml` (untracked; `multisite.xml.dist` to `multisite.xml`) and edit the
   `WP_TESTS_DB_*` values, or set those variables in your shell.
4. `composer test`, or `composer test:multisite`. Pass PHPUnit arguments after `--`:
   `composer test -- --filter Permissions`

Tables prefixed `bpdocstests_` are dropped on every run, so never point the tests
at a database you care about.

## Changing versions

- WordPress: change the `roots/wordpress-no-content` and `wp-phpunit/wp-phpunit`
  constraints together, then run `composer update` on both.
- BuddyPress: change the version **and** the URL in the `repositories` section of
  `composer.json`, then run `composer update buddypress/buddypress-src`. (BP's
  Packagist package omits the test library, so we use the GitHub source.)

## Releases

Pushing a tag builds the release zip and attaches it to a GitHub release. To
build the same zip locally from the latest commit, run `bin/build-dist`. Never
package the working directory by hand: its `vendor/` includes all of WordPress
and BuddyPress.
