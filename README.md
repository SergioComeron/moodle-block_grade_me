# Grade Me block

This block shows teachers a list of submitted work that still needs grading
(assignments, manual quiz questions, and optionally forum/glossary/data/lesson).

## Moodle versions

| Branch | Moodle |
| --- | --- |
| `MOODLE_405_STABLE` | 4.5 (last upstream release) |
| `cursor/moodle-52-compat-0bd6` (this work) | 5.0–5.2 |

Upstream (`remotelearner/moodle-block_grade_me`) last published a 4.5 build in
October 2024 and does not list 5.x on moodle.org. See
[docs/moodle52.md](docs/moodle52.md) for the 5.2 compatibility plan.

## Installation on Moodle 5.1 / 5.2

Place the plugin in `public/blocks/grade_me` (Moodle 5.0 and earlier: `blocks/grade_me`),
then run Site administration → Notifications.

Requires PHP 8.3+ on Moodle 5.2.

## Documentation

- [Moodle 5.2 compatibility](docs/moodle52.md)
- [Installation](docs/install.md)
- [Contributing](CONTRIBUTING.md)
- [Moodle.org plugin page](https://moodle.org/plugins/block_grade_me)
- [Upstream issue tracker](https://github.com/remotelearner/moodle-block_grade_me/issues)
