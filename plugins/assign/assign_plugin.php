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
 * Grade Me Moodle 2.3+ assign plugin.
 *
 * @package    block_grade_me
 * @copyright  2013 Dakota Duff {@link http://www.remote-learner.net}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * @return array Specifics on the capabilities of the assign plugin type
 */
function block_grade_me_required_capability_assign() {
    $enabledplugins['assign'] = array(
        'capability' => 'mod/assign:grade',
        'default_on' => true,
        'versiondependencies' => 'ANY_VERSION'
        );
    return $enabledplugins;
}

/**
 * Whether this Moodle has the 5.2 multi-marker assignment tables/fields.
 *
 * @return bool
 */
function block_grade_me_assign_has_multimark() {
    global $DB;
    static $hasmultimark = null;

    if ($hasmultimark === null) {
        $dbman = $DB->get_manager();
        $hasmultimark = $dbman->table_exists('assign_mark') && $dbman->field_exists('assign', 'markercount');
    }

    return $hasmultimark;
}

/**
 * Build SQL query for the assignment (assign) plugin
 *
 * @param array $gradebookusers ID's of gradebook users
 * @return mixed SQL query and parameters or false on failure
 */
function block_grade_me_query_assign($gradebookusers) {
    global $DB, $USER;

    if (empty($gradebookusers)) {
        return false;
    }
    list($insql, $inparams) = $DB->get_in_or_equal($gradebookusers);

    $query = ", asgn_sub.id submissionid, asgn_sub.userid, asgn_sub.timemodified timesubmitted,
                asgn_sub.attemptnumber, a.maxattempts
        FROM {assign_submission} asgn_sub
        JOIN {assign} a ON a.id = asgn_sub.assignment
   LEFT JOIN {block_grade_me} bgm ON bgm.courseid = a.course AND bgm.iteminstance = a.id
   LEFT JOIN {assign_grades} ag ON ag.assignment = asgn_sub.assignment AND ag.userid = asgn_sub.userid AND
        asgn_sub.attemptnumber = ag.attemptnumber
       WHERE asgn_sub.userid $insql AND asgn_sub.status = 'submitted' AND a.grade <> 0";

    if (block_grade_me_assign_has_multimark()) {
        // Moodle 5.2+: keep classic logic for single-marker assignments, and hide
        // multi-marker items this grader has already marked. Also honour allocations.
        $query .= "
         AND (
                (COALESCE(a.markercount, 1) <= 1
                 AND (ag.id IS NULL OR asgn_sub.timemodified >= ag.timemodified))
             OR (a.markercount > 1
                 AND NOT EXISTS (
                     SELECT 1
                       FROM {assign_mark} amk
                       JOIN {assign_grades} agm ON agm.id = amk.gradeid
                      WHERE amk.assignment = asgn_sub.assignment
                        AND amk.marker = ?
                        AND agm.userid = asgn_sub.userid
                        AND agm.attemptnumber = asgn_sub.attemptnumber
                        AND amk.mark IS NOT NULL
                 ))
         )";
        $inparams[] = $USER->id;

        if ($DB->get_manager()->table_exists('assign_allocated_marker')) {
            $query .= "
         AND (
                NOT EXISTS (
                    SELECT 1
                      FROM {assign_allocated_marker} aam0
                     WHERE aam0.assignment = asgn_sub.assignment
                )
             OR EXISTS (
                    SELECT 1
                      FROM {assign_allocated_marker} aam
                     WHERE aam.assignment = asgn_sub.assignment
                       AND aam.student = asgn_sub.userid
                       AND aam.marker = ?
                )
         )";
            $inparams[] = $USER->id;
        }
    } else {
        $query .= "
         AND (ag.id IS NULL OR asgn_sub.timemodified >= ag.timemodified)";
    }

    return array($query, $inparams);
}
