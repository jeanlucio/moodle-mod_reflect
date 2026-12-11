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
 * Tests for the language files of the plugin.
 *
 * @package    mod_reflect
 * @category   test
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_reflect;

/**
 * Checks that the translations shipped with the plugin match the English strings.
 *
 * @coversNothing
 */
final class lang_test extends \basic_testcase {
    /**
     * Reads the string keys of one language file.
     *
     * @param string $lang Language code.
     * @return string[]
     */
    private function keys(string $lang): array {
        $string = [];
        include(__DIR__ . '/../lang/' . $lang . '/reflect.php');
        $keys = array_keys($string);
        sort($keys);
        return $keys;
    }

    /**
     * The Brazilian Portuguese file has exactly the keys of the English one.
     *
     * @return void
     */
    public function test_pt_br_has_the_same_keys_as_english(): void {
        $this->assertSame($this->keys('en'), $this->keys('pt_br'));
    }
}
