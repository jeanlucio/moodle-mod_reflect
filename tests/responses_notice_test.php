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
 * Tests for what the answer form tells the student.
 *
 * @package    mod_reflect
 * @category   test
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_reflect;

/**
 * Checks that the student is told, where they answer, that their teachers see the answers.
 *
 * @coversNothing
 */
final class responses_notice_test extends \advanced_testcase {
    /**
     * The answer form tells the student that their teachers see the answers with their name.
     *
     * @return void
     */
    public function test_the_answer_form_says_who_reads_the_answers(): void {
        global $OUTPUT;

        $html = $OUTPUT->render_from_template('mod_reflect/view_student', [
            'cmid' => 1,
            'instanceid' => 1,
            'hasquestions' => true,
            'questions' => [['id' => 1, 'question' => 'How confident are you?', 'isnumeric' => true]],
        ]);

        $notice = s(get_string('responsesvisibility', 'mod_reflect'));
        $this->assertMatchesRegularExpression('/role="note"[^>]*>\s*' . preg_quote($notice, '/') . '\s*</', $html);
    }

    /**
     * The open-text answer shows its placeholder in the user's language.
     *
     * @return void
     */
    public function test_the_open_text_answer_uses_the_translated_placeholder(): void {
        global $OUTPUT;

        $html = $OUTPUT->render_from_template('mod_reflect/view_student', [
            'cmid' => 1,
            'instanceid' => 1,
            'hasquestions' => true,
            'questions' => [['id' => 1, 'question' => 'What did you learn?', 'istext' => true]],
        ]);

        $placeholder = s(get_string('responseplaceholder', 'mod_reflect'));
        $this->assertStringContainsString('placeholder="' . $placeholder . '"', $html);
    }

    /**
     * Each answer field is labelled by the text of its question.
     *
     * @return void
     */
    public function test_each_answer_field_is_labelled_by_its_question(): void {
        global $OUTPUT;

        $html = $OUTPUT->render_from_template('mod_reflect/view_student', [
            'cmid' => 1,
            'instanceid' => 1,
            'hasquestions' => true,
            'questions' => [
                ['id' => 7, 'question' => 'How confident are you?', 'isnumeric' => true],
                ['id' => 8, 'question' => 'What did you learn?', 'istext' => true],
            ],
        ]);

        $this->assertMatchesRegularExpression('/id="reflect-question-7"[^>]*>How confident are you\?</', $html);
        $this->assertMatchesRegularExpression('/id="reflect-question-8"[^>]*>What did you learn\?</', $html);
        $this->assertMatchesRegularExpression('/id="reflect-slider-7"[^>]*aria-labelledby="reflect-question-7"/', $html);
        $this->assertMatchesRegularExpression('/id="reflect-text-8"[^>]*aria-labelledby="reflect-question-8"/', $html);
    }
}
