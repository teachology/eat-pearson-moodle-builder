# E.A.T Pearson Course Builder

Target: Moodle 5.2.x. This local plugin creates the approved Pearson Edexcel architecture for Mathematics, Computing / Information Technology, Science and Physics.

## Install
1. Zip folder name must remain `local_eatpearson`.
2. Site administration > Plugins > Install plugins.
3. Upload `local_eatpearson.zip` and complete the upgrade.
4. Site administration > Courses > E.A.T Pearson Course Builder.
5. Click **Create or update the approved architecture**.

The provisioning operation is idempotent. It creates missing categories/courses/sections and updates generated section shells, but does not delete user content. Moodle 5.2 uses dedicated Question bank activities, so the plugin creates one hidden core `qbank` activity inside every master-bank course and builds the approved category taxonomy there.

CLI alternatives:
- `php local/eatpearson/cli/provision.php --dry-run`
- `php local/eatpearson/cli/provision.php`
- `php local/eatpearson/cli/backup_all.php --destination=/secure/path`

## Version 1.0.1

- Fixed the admin builder page by explicitly loading Moodle's `adminlib.php` before calling `admin_externalpage_setup()`.

## Version 1.0.3

- Adds preflight checks for Moodle version, course format, qbank module and required database tables.
- Splits provisioning into Categories, Courses and sections, and Question banks phases.
- Adds precise failed-item reporting instead of Moodle's generic database error page.
- Uses minimal section updates and schema-aware question-category inserts.
- Safely resumes after a partial run and does not delete existing content.


## 1.0.3 fix
The Question Bank activity creator now resolves and supplies the numeric `qbank` module ID required by Moodle core `add_moduleinfo()`. This fixes `Column 'module' cannot be null` during Step 3.
