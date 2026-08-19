# Installation

## Moodle 5.1 and 5.2

1. Copy this plugin into `public/blocks/grade_me` inside your Moodle install
   (`$CFG->dirroot/blocks/grade_me`).
2. Confirm the server meets Moodle 5.2 requirements (PHP 8.3+, supported database).
3. Go to Site administration → Notifications and complete the plugin upgrade.
4. Optionally run the scheduled task `block_grade_me\task\cache_grade_data`
   so the block fills immediately.

## Moodle 5.0 and earlier 4.x

1. Place this plugin’s code into `blocks/grade_me` within your Moodle install.
2. From Site administration, open Notifications.
3. Follow the on-screen instructions to complete the install.

If you are upgrading an existing Grade Me 4.5 site together with Moodle core,
keep the plugin folder in place; Moodle 5.x moves the web root to `public/`,
so the same relative path becomes `public/blocks/grade_me`.
