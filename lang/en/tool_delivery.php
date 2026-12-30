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
 * Language strings of the tool_delivery plugin.
 *
 * @package tool_delivery
 * @copyright  2010 David Mudrak <david.mudrak@gmail.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

// Privacy.
$string['accesstools'] = 'Go to delivery tools';
$string['action'] = 'Command';
$string['application'] = 'Application';
$string['backtoprod'] = 'Plug in back';
$string['clearreportarea'] = 'Clear report file area';
$string['closesession'] = 'Close last session';
$string['comment'] = 'Comment';
$string['component'] = 'Component';
$string['componentpath'] = 'Component Path';
$string['configtooldeliverydir'] = 'From tools location the symlink directory where delivery must change moodle code';
$string['configtooldeliveryenablesessions'] = 'If enabled, you need open and close delivery sessions for updating code. Session reports will be notified to reported recipients at the end of each session.';
$string['configtooldeliverymethod'] = 'Choose the method (toolkit) for delivery';
$string['configtooldeliveryprodscriptpath'] = 'Setup the physical path to reach delivery commands';
$string['configtooldeliveryreportlogo'] = 'Logo image for the delivery report';
$string['configtooldeliverysessionopenrecipients'] = 'All recipients (comma separated list) here will be notified when a delivery session is opened';
$string['configtooldeliverysudo'] = 'Uses sudo in outcomming system commands';
$string['configtooldeliverysudouser'] = 'Sudo username if sudo enabled (note that sudo user must have access to the whole delivery commands with NOPASSWD tag AND has write access to all the moodle files)';
$string['configtooldirectdeliverytools'] = 'If checked, the delivery framework expects having tools in the immediate location given by the Path to Delivery Commands parameter. Tjhis is usefull when using a tool set located elsewhere then inthe delivery toolset.';
$string['continuesession'] = 'Continue last session';
$string['cvs'] = 'CVS';
$string['dateend'] = 'End date';
$string['datestart'] = 'Start date';
$string['delivery'] = 'Code delivery';
$string['deliveryoptions'] = 'Delivery Settings';
$string['deliveryreport'] = 'Delivery Session Report';
$string['deliverysessions'] = 'Delivery sessions';
$string['deliverystate'] = 'Delivery State';
$string['deliverytools'] = 'Delivery Tools';
$string['errornotexecutable'] = 'Error : tools are not executable ({$a})';
$string['errornotfound'] = 'Error : tools are not found ({$a})';
$string['followup'] = 'Follow up';
$string['goback'] = 'Plug out';
$string['impact'] = 'Impact';
$string['newdeliverysession'] = 'New delivery session';
$string['nosessions'] = 'No delivery sessions';
$string['opensession'] = 'Open new session';
$string['outputstatus'] = 'Output state';
$string['pluginname'] = 'Code Delivery Tools';
$string['privacy:metadata'] = "The Code Delivery tool does not store any data belonging to users";

$string['productionstate'] = 'Production State';
$string['reports'] = 'Reports';
$string['reporttitle'] = 'Code delivery report';
$string['run'] = 'Run';
$string['save'] = 'Save';
$string['saveandclose'] = 'Save and close';
$string['savesessiondata'] = 'Save session information';
$string['security'] = 'Access security';
$string['sessionclosing'] = 'Closing delivery session on {$a}';
$string['sessionend'] = 'Session end';
$string['sessionlogs'] = 'Session logs';
$string['sessionopening'] = 'Opening delivery session on {$a}';
$string['sessionstart'] = 'Session start';
$string['sessiontitle'] = 'Session title';
$string['sudomodeon'] = 'Sudo Mode: On';
$string['summary'] = 'Summary';
$string['supersyncback'] = 'Synchronize safe and supersafe codebase';
$string['svn'] = 'SVN';
$string['syncback'] = 'Synchronize safe codebase';
$string['time'] = 'Time';
$string['tooldeliverydir'] = 'Delivery dir radical';
$string['tooldeliveryenablesessions'] = 'Enable delivery sessions';
$string['tooldeliverymethod'] = 'Delivery method';
$string['tooldeliveryprodscriptpath'] = 'Path to delivery commands';
$string['tooldeliveryreportlogo'] = 'Delivery Report Logo';
$string['tooldeliverysessionopenrecipients'] = 'Recipients for session opening';
$string['tooldeliverysudo'] = 'Delivery uses sudo';
$string['tooldeliverysudouser'] = 'User for sudo';
$string['tooldirectdeliverytools'] = 'Direct path to delivery tools';
$string['update'] = 'Update code';
$string['updatesession'] = 'Update session';

