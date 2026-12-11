<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Tests for the students listed in the responses report.
 *
 * @package    mod_reflect
 * @category   test
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_reflect\local;

/**
 * Checks that the report lists only the students of the groups the viewer may see.
 *
 * @covers \mod_reflect\local\report_audience
 */
final class report_audience_test extends \advanced_testcase {
    /** @var \stdClass Course of the fixture. */
    private \stdClass $course;

    /** @var \stdClass Student in group A. */
    private \stdClass $studenta;

    /** @var \stdClass Student in group B. */
    private \stdClass $studentb;

    /** @var \stdClass Group A. */
    private \stdClass $groupa;

    /**
     * Builds a course with two groups and one student in each.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course();
        $this->groupa = $generator->create_group(['courseid' => $this->course->id]);
        $groupb = $generator->create_group(['courseid' => $this->course->id]);
        $this->studenta = $generator->create_and_enrol($this->course, 'student');
        $this->studentb = $generator->create_and_enrol($this->course, 'student');
        $generator->create_group_member(['groupid' => $this->groupa->id, 'userid' => $this->studenta->id]);
        $generator->create_group_member(['groupid' => $groupb->id, 'userid' => $this->studentb->id]);
    }

    /**
     * Creates an activity in the given group mode and returns its course module.
     *
     * @param int $groupmode NOGROUPS, SEPARATEGROUPS or VISIBLEGROUPS.
     * @return \cm_info
     */
    private function create_activity(int $groupmode): \cm_info {
        $instance = $this->getDataGenerator()->create_module('reflect', [
            'course' => $this->course->id,
            'groupmode' => $groupmode,
        ]);
        return get_fast_modinfo($this->course)->get_cm($instance->cmid);
    }

    /**
     * Returns the ids of the students the report lists for the current user.
     *
     * @param \cm_info $cm Course module.
     * @return int[]
     */
    private function listed(\cm_info $cm): array {
        $users = report_audience::get_students($cm, \context_module::instance($cm->id), 'u.id');
        $ids = array_map('intval', array_keys($users));
        sort($ids);
        return $ids;
    }

    /**
     * Without groups, the teacher sees every student.
     *
     * @return void
     */
    public function test_without_groups_every_student_is_listed(): void {
        $cm = $this->create_activity(NOGROUPS);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $this->setUser($teacher);

        $expected = [(int) $this->studenta->id, (int) $this->studentb->id];
        sort($expected);
        $this->assertSame($expected, $this->listed($cm));
    }

    /**
     * With separate groups, a teacher of group A sees only the students of group A.
     *
     * @return void
     */
    public function test_separate_groups_limit_a_teacher_to_their_group(): void {
        $cm = $this->create_activity(SEPARATEGROUPS);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $this->getDataGenerator()->create_group_member(['groupid' => $this->groupa->id, 'userid' => $teacher->id]);
        $this->setUser($teacher);

        $this->assertSame([(int) $this->studenta->id], $this->listed($cm));
        $this->assertFalse(report_audience::is_outside_every_group($cm, \context_module::instance($cm->id)));
    }

    /**
     * With separate groups, a teacher in no group and without access to all groups sees nobody.
     *
     * @return void
     */
    public function test_separate_groups_show_nobody_to_a_teacher_outside_every_group(): void {
        $cm = $this->create_activity(SEPARATEGROUPS);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $this->setUser($teacher);

        $this->assertSame([], $this->listed($cm));
        $this->assertTrue(report_audience::is_outside_every_group($cm, \context_module::instance($cm->id)));
    }

    /**
     * With separate groups, a teacher who may access all groups still sees every student.
     *
     * @return void
     */
    public function test_access_to_all_groups_lists_every_student(): void {
        $cm = $this->create_activity(SEPARATEGROUPS);
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($teacher);

        $expected = [(int) $this->studenta->id, (int) $this->studentb->id];
        sort($expected);
        $this->assertSame($expected, $this->listed($cm));
    }
}
