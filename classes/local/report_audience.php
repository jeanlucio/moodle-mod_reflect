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
 * Students listed in the responses report.
 *
 * @package    mod_reflect
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_reflect\local;

/**
 * Decides which students the responses report lists for the current user.
 *
 * Self-assessment answers are only shown to the teachers of the student's group when the activity
 * uses separate groups, as core modules do with their reports.
 */
class report_audience {
    /**
     * Returns the students whose answers the current user may read in the report.
     *
     * Follows the group selected in the activity's group menu. With separate groups, a user who
     * belongs to no group and cannot access all groups gets nobody, instead of falling back to
     * "all participants".
     *
     * @param \cm_info|\stdClass $cm Course module of the activity.
     * @param \context_module $context Context of the activity.
     * @param string $userfields User fields to fetch, with the "u." prefix.
     * @return \stdClass[] Users keyed by id.
     */
    public static function get_students(\cm_info|\stdClass $cm, \context_module $context, string $userfields): array {
        if (self::is_outside_every_group($cm, $context)) {
            return [];
        }
        $groupid = (int) groups_get_activity_group($cm, true);
        return get_enrolled_users($context, 'mod/reflect:submit', $groupid, $userfields);
    }

    /**
     * Tells whether the activity uses separate groups and the current user may see none of them.
     *
     * @param \cm_info|\stdClass $cm Course module of the activity.
     * @param \context_module $context Context of the activity.
     * @return bool
     */
    public static function is_outside_every_group(\cm_info|\stdClass $cm, \context_module $context): bool {
        $separate = (int) groups_get_activity_groupmode($cm) === SEPARATEGROUPS;
        return $separate && (int) groups_get_activity_group($cm, true) === 0
            && !has_capability('moodle/site:accessallgroups', $context);
    }
}
