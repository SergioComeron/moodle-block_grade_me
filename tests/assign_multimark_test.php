<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Assignment multi-marker query tests.
 *
 * @package    block_grade_me
 * @category   test
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_grade_me;

/**
 * @group block_grade_me
 */
final class assign_multimark_test extends \advanced_testcase {

    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/grade_me/plugins/assign/assign_plugin.php');
        parent::setUpBeforeClass();
    }

    /**
     * Empty user list still returns false.
     */
    public function test_query_assign_rejects_empty_users(): void {
        $this->resetAfterTest();
        $this->assertFalse(block_grade_me_query_assign([]));
    }

    /**
     * On Moodle 5.2 the query must mention assign_mark; on older cores it must not.
     */
    public function test_query_assign_includes_multimark_only_when_available(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $user = $this->getDataGenerator()->create_user();
        list($sql, $params) = block_grade_me_query_assign([$user->id]);

        $this->assertNotFalse($sql);
        $this->assertNotEmpty($params);

        if (block_grade_me_assign_has_multimark()) {
            $this->assertStringContainsString('assign_mark', $sql);
            $this->assertStringContainsString('markercount', $sql);
        } else {
            $this->assertStringNotContainsString('assign_mark', $sql);
            $this->assertStringContainsString('asgn_sub.timemodified >= ag.timemodified', $sql);
        }
    }
}
