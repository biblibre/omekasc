# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.8.1] - 2026-12-09

- Make omekasc compatible with PHP 7.4 to be able to upgrade older systems

## [0.8.0] - 2026-12-08

- Add `module:status` command to show the state of one or all modules, with
  `--state`, `--json` and `--check` options

## [0.7.0] - 2026-12-01

- Add `--json` flag to commands `settings:get` and `settings:set`

  The default behaviour for `settings:get` has changed for non-strings values:
  previously they were casted as strings before being printed, now they are
  always printed as JSON

- `settings:set` arguments are now both required and not asked interactively

## [0.6.0] - 2026-11-17

- Add `module:update` command to update (and upgrade) a module
- Add `-C` global option to change directory before executing a command

## [0.5.1] - 2025-09-15

- Fix application version

## [0.5.0] - 2025-08-28

- Add `upgrade` command to update OmekaS on a tag and possibly a branch

## [0.4.0] - 2025-06-17

- Make `scaffold:module` command output a more useful `module.config.php`

## [0.3.0] - 2025-01-30

- Add command `db:migrate` to run pending database migrations

## [0.2.0] - 2025-01-28

- Add commands to activate, deactivate, install, uninstall and upgrade modules

## [0.1.0] - 2025-01-28

Initial release

[0.8.1]: https://github.com/biblibre/omekasc/releases/tag/v0.8.1
[0.8.0]: https://github.com/biblibre/omekasc/releases/tag/v0.8.0
[0.7.0]: https://github.com/biblibre/omekasc/releases/tag/v0.7.0
[0.6.0]: https://github.com/biblibre/omekasc/releases/tag/v0.6.0
[0.5.1]: https://github.com/biblibre/omekasc/releases/tag/v0.5.1
[0.5.0]: https://github.com/biblibre/omekasc/releases/tag/v0.5.0
[0.4.0]: https://github.com/biblibre/omekasc/releases/tag/v0.4.0
[0.3.0]: https://github.com/biblibre/omekasc/releases/tag/v0.3.0
[0.2.0]: https://github.com/biblibre/omekasc/releases/tag/v0.2.0
[0.1.0]: https://github.com/biblibre/omekasc/releases/tag/v0.1.0
