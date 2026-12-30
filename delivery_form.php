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

defined('MOODLE_INTERNAL') || die;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

/**
 * Delivery form of the tool_delivery plugin.
 *
 * @package    tool_delivery
 * @author     Valery Fremaux <valery.fremaux@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright Valery Fremaux
 */

require_once($CFG->libdir.'/formslib.php');

/**
 * Delivery Form class.
 */
class Delivery_Form extends moodleform {

    /**
     * Form definition.
     */
    public function definition() {

        $mform = $this->_form;

        $config = get_config('tool_delivery');

        if (is_dir($config->prodscriptpath.'/'.$config->dir.'-'.strtoupper($config->method))) {
            $prodcmd = 'cmd1';
            $delivcmd = 'cmd';
            $deliveryoptions = [];
            $prodoptions = ['disabled' => true];
        } else {
            $prodcmd = 'cmd';
            $delivcmd = 'cmd1';
            $deliveryoptions = ['disabled' => true];
            $prodoptions = [];
        }

        $mform->addElement('header', 'h1', '');
        $mform->setExpanded('h1');
        $mform->addElement('radio', $prodcmd, '', get_string('syncback', 'tool_delivery'), 'syncback', $prodoptions);
        $mform->addElement('radio', $prodcmd, '', get_string('supersyncback', 'tool_delivery'), 'supersyncback', $prodoptions);

        $mform->addElement('text', 'synccomponentpath', get_string('componentpath', 'tool_delivery'), ['size' => 40]);
        $mform->setType('synccomponentpath', PARAM_PATH);

        $mform->addElement('header', 'h2', '');
        $mform->setExpanded('h2');
        $mform->addElement('radio', $prodcmd, '', get_string('goback', 'tool_delivery'), 'goback', $prodoptions);

        $mform->addElement('header', 'h3', '');
        $mform->setExpanded('h3');
        $mform->addElement('radio', $delivcmd, '', get_string('update', 'tool_delivery'), 'update', $deliveryoptions);

        $mform->addElement('text', 'componentpath', get_string('componentpath', 'tool_delivery'), ['size' => 40]);
        $mform->setType('componentpath', PARAM_PATH);

        $mform->addElement('textarea', 'comment', get_string('comment', 'tool_delivery'), ['cols' => 40, 'rows' => 4]);
        $mform->setType('comment', PARAM_TEXT);

        $mform->addElement('header', 'h4', '');
        $mform->setExpanded('h4');
        $mform->addElement('radio', $delivcmd, '', get_string('backtoprod', 'tool_delivery'), 'backtoprod', $deliveryoptions);

        $this->add_action_buttons(true, get_string('run', 'tool_delivery'));
    }

    /**
     * Form validation.
     * @param object $data
     * @param array $files
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function validation($data, $files = []) {
    }
}
