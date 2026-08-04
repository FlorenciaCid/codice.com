<?php 
/*
 * @component SQL 2 Excel Pro Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */
 
defined('_JEXEC') or die('Restricted access'); 


JHTML::_('behavior.tooltip');

?>

<p>The Scheduler in <a href="http://joomla-r-us.com/sql2excelpro"><b>SQL 2 Excel Pro</b></a> allows you to define tasks that will be automatically excuted at given times / intervals:</a>

<ul>
	<li>Send emails with attached Excel Spreadsheets. Deliver reports to managers, sales updates etc automatically.</li>
	<li>Send emails with links to your Excel reports</li>
	<li>Send emails  (no attachments)</li>
	<li>Update the cached version of a specific or all reports.</li>
	<li>Run your custom SQL script on a schedule. The SQL can cleanup old records, delete user accounts for users who never have logged in etc etc. The query can be executed on the Joomla database, or on any of your other defined databases.</li>
</ul>

You can schedule these tasks:
<ul>
	<li>Hourly</li>
	<li>Daily</li>
	<li>Weekly</li>
	<li>Monthly</li>
	<li>Yearly</li>
	<li>Or based on your own custom rule</li>
</ul>

<p>On Success / On Failure handlers can perform SQL queries/updates in youir database as well as send you notificatin emails.</p>

<a href="http://joomla-r-us.com/sql2excelscheduler"><h3>Read More</h3></a>