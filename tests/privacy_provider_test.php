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
 * Privacy provider tests.
 *
 * @package    block_grade_me
 * @category   test
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_grade_me;

use block_grade_me\privacy\provider;
use core_privacy\local\metadata\collection;
use core_privacy\tests\provider_testcase;

/**
 * @group block_grade_me
 */
final class privacy_provider_test extends provider_testcase {

    /**
     * The provider must declare the quiz ngrade cache.
     */
    public function test_get_metadata(): void {
        $collection = new collection('block_grade_me');
        $newcollection = provider::get_metadata($collection);
        $itemcollection = $newcollection->get_collection();
        $this->assertCount(1, $itemcollection);
        $this->assertEquals('block_grade_me_quiz_ngrade', $itemcollection[0]->get_name());
    }

    /**
     * Deleting a user removes their cached quiz rows.
     */
    public function test_delete_data_for_user(): void {
        global $DB;

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();

        $DB->insert_record('block_grade_me_quiz_ngrade', [
            'userid' => $user->id,
            'quizid' => 1,
            'questionattemptstepid' => 1,
            'courseid' => $course->id,
            'attemptid' => 1,
        ]);
        $DB->insert_record('block_grade_me_quiz_ngrade', [
            'userid' => $other->id,
            'quizid' => 1,
            'questionattemptstepid' => 2,
            'courseid' => $course->id,
            'attemptid' => 2,
        ]);

        $context = \context_course::instance($course->id);
        $contextlist = new \core_privacy\local\request\approved_contextlist($user, 'block_grade_me', [$context->id]);
        provider::delete_data_for_user($contextlist);

        $this->assertFalse($DB->record_exists('block_grade_me_quiz_ngrade', ['userid' => $user->id]));
        $this->assertTrue($DB->record_exists('block_grade_me_quiz_ngrade', ['userid' => $other->id]));
    }
}
