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
 * This library is a third-party proposal for standardizing mail
 * message constitution for third party modules. It is actually used
 * by all ethnoinformatique.fr module. It relies on mail and message content
 * templates that should reside in a mail/{$lang} directory within the
 * module space.
 * @package tool_delivery
 * @copyright  2010 David Mudrak <david.mudrak@gmail.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

/**
 * @package    tool_delivery
 * @author     Valery Fremaux <valery.fremaux@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * useful templating functions from an older project of mine, hacked for Moodle
 * @param template the template's file name from $CFG->sitedir
 * @param infomap a hash containing pairs of parm => data to replace in template
 * @return a fully resolved template where all data has been injected
 * @package tool_delivery
 */
function tool_delivery_compile_mail_template($template, $infomap, $lang = '') {
    global $USER;

    if (empty($lang)) {
        $lang = $USER->lang;
    }
    $lang = substr($lang, 0, 2); // Be sure we are in moodle 2.

    $notification = implode('', tool_delivery_get_mail_template($template, $lang));
    foreach ($infomap as $akey => $avalue) {
        $notification = str_replace("<%%$akey%%>", $avalue, $notification);
    }
    return $notification;
}

/**
 * resolves and get the content of a Mail template, acoording to the user's current language.
 * @param virtual the virtual mail template name
 * @param module the current module
 * @param lang if default language must be overriden
 * @return string the template's content or false if no template file is available
 * @package tool_delivery
 */
function tool_delivery_get_mail_template($virtual, $lang = '') {
    global $CFG;

    if ($lang == '') {
        $lang = $CFG->lang;
    }
    $templatename = "{$CFG->dirroot}/admin/tool/delivery/mails/{$lang}/{$virtual}.tpl";
    if (file_exists($templatename)) {
        return file($templatename);
    }

    debugging("template $templatename not found");
    return [];
}
