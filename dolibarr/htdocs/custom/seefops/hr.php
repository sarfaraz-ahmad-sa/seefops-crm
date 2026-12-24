<?php
/* Copyright (C) 2026 SEEF Systems. All rights reserved.
 *
 * This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
 * SEEF Ops is free software: you can redistribute it and/or modify it under the
 * terms of the GNU General Public License as published by the Free Software
 * Foundation, either version 3 of the License, or (at your option) any later version.
 * SEEF Ops is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR
 * PURPOSE. See the GNU General Public License for more details: <https://www.gnu.org/licenses/>.
 *
 * SEEF Ops Lead Engine — Phase 5: attendance register and payroll.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 */

$res = 0;
if (!$res && file_exists("../../main.inc.php")) {
	$res = include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = include "../../../main.inc.php";
}
if (!$res && file_exists("../../../../main.inc.php")) {
	$res = include "../../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}

require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/date.lib.php';
dol_include_once('/seefops/class/seefopshr.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies', 'users', 'hrm'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'hr', 'read') && !$user->hasRight('seefops', 'hr', 'write')) {
	accessforbidden();
}

$canWrite = (bool) $user->hasRight('seefops', 'hr', 'write');

$action = GETPOST('action', 'aZ09');
$tab = GETPOST('tab', 'aZ09');
if (empty($tab)) {
	$tab = 'attendance';
}

$now = dol_now();
$month = GETPOSTINT('month');
if ($month < 1 || $month > 12) {
	$month = (int) dol_print_date($now, '%m');
}
$year = GETPOSTINT('year');
if ($year < 2000 || $year > 2100) {
	$year = (int) dol_print_date($now, '%Y');
}

$hr = new SeefopsHr($db);
$statuses = $hr->getAttendanceStatuses();
$payrollTypes = SeefopsHr::getPayrollTypes();

$importResult = null;

/*
 * Actions
 */
if ($action === 'markday' && $canWrite) {
	$markDay = GETPOSTINT('markday');
	$markMonth = GETPOSTINT('markmonth');
	$markYear = GETPOSTINT('markyear');

	$markTs = dol_mktime(0, 0, 0, $markMonth, $markDay, $markYear);
	$date = ($markTs > 0 ? dol_print_date($markTs, '%Y-%m-%d') : '');

	$statusInput = GETPOST('status', 'array');
	$timeInInput = GETPOST('time_in', 'array');
	$timeOutInput = GETPOST('time_out', 'array');

	$marked = 0;

	if ($date === '') {
		setEventMessages($langs->trans('ErrorFieldRequired', $langs->trans('Date')), null, 'errors');
		header('Location: '.$_SERVER['PHP_SELF'].'?tab=attendance&month='.$month.'&year='.$year);
		exit;
	}

	if (is_array($statusInput)) {
		foreach ($statusInput as $employeeId => $statusCode) {
			$employeeId = (int) $employeeId;
			if ($employeeId <= 0) {
				continue;
			}

			$timeIn = (is_array($timeInInput) && isset($timeInInput[$employeeId]) ? trim((string) $timeInInput[$employeeId]) : '');
			$timeOut = (is_array($timeOutInput) && isset($timeOutInput[$employeeId]) ? trim((string) $timeOutInput[$employeeId]) : '');

			if ($hr->upsertAttendance($user, $employeeId, $date, $statusCode, $timeIn, $timeOut) > 0) {
				$marked++;
			}
		}
	}

	setEventMessages($langs->trans('AttendanceMarked', $marked), null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=attendance&month='.$month.'&year='.$year);
	exit;
}

if ($action === 'importatt' && $canWrite) {
	$csv = GETPOST('csvdata', 'restricthtml');

	if (trim($csv) === '') {
		setEventMessages($langs->trans('CsvEmpty'), null, 'errors');
	} else {
		$importResult = $hr->importAttendanceCsv($user, $csv);

		$msg = $langs->trans('AttendanceImported', $importResult['imported'], $importResult['skipped']);
		setEventMessages($msg, $importResult['errors'], ($importResult['skipped'] > 0 ? 'warnings' : 'mesgs'));
	}

	$tab = 'import';
}

if ($action === 'addpayroll' && $canWrite) {
	$result = $hr->addPayrollItem(
		$user,
		GETPOSTINT('payrolluser'),
		GETPOST('payrolltype', 'aZ09'),
		GETPOST('payrolllabel', 'alphanohtml'),
		(float) price2num(GETPOST('payrollamount', 'alphanohtml')),
		GETPOSTINT('payrollmonth'),
		GETPOSTINT('payrollyear'),
		GETPOST('payrollnote', 'alphanohtml')
	);

	if ($result > 0) {
		setEventMessages($langs->trans('PayrollItemSaved'), null, 'mesgs');
	} else {
		setEventMessages($hr->error, null, 'errors');
	}

	$tab = 'payroll';
}

if ($action === 'deletepayroll' && $canWrite) {
	if ($hr->deletePayrollItem(GETPOSTINT('rowid')) > 0) {
		setEventMessages($langs->trans('Deleted'), null, 'mesgs');
	} else {
		setEventMessages($hr->error, null, 'errors');
	}

	$tab = 'payroll';
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsHr');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-hr');
seefops_page_open();

$form = new Form($db);

$employees = $hr->getEmployees();
$employeeIds = array();
foreach ($employees as $employee) {
	$employeeIds[] = (int) $employee['rowid'];
}

$headActions = '<a href="'.DOL_URL_ROOT.'/hrm/index.php">'.$langs->trans('DolibarrHrm').'</a>';
$headActions .= '<a href="'.DOL_URL_ROOT.'/holiday/list.php">'.$langs->trans('LeaveRequests').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsHr'),
	$langs->trans('HrHelp').'  |  '.dol_print_date(dol_mktime(0, 0, 0, $month, 1, $year), 'month').' '.$year,
	array(array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)), array('label' => $langs->trans('SEEFOpsHr'))),
	$headActions, 'users');

seefops_tabs(array(
	array('code' => 'attendance', 'icon' => 'calendar', 'label' => $langs->trans('AttendanceRegister'), 'url' => $_SERVER['PHP_SELF'].'?tab=attendance&month='.$month.'&year='.$year.''),
	array('code' => 'payroll', 'icon' => 'money', 'label' => $langs->trans('Payroll'), 'url' => $_SERVER['PHP_SELF'].'?tab=payroll&month='.$month.'&year='.$year.''),
	array('code' => 'import', 'icon' => 'import', 'label' => $langs->trans('AttendanceImport'), 'url' => $_SERVER['PHP_SELF'].'?tab=import&month='.$month.'&year='.$year.''),
	array('code' => 'dashboard', 'icon' => 'chart', 'label' => $langs->trans('HrDashboard'), 'url' => $_SERVER['PHP_SELF'].'?tab=dashboard&month='.$month.'&year='.$year.''),
), $tab);

/*
 * ------------------------------------------------------------ attendance tab
 */
if ($tab === 'attendance') {
	$grid = $hr->getAttendanceGrid($month, $year, $employeeIds);
	$summary = $hr->getAttendanceSummary($month, $year, $employeeIds);

	$daysInMonth = (int) date('t', dol_mktime(0, 0, 0, $month, 1, $year));

	// Month navigation
	$prevMonth = $month - 1;
	$prevYear = $year;
	if ($prevMonth < 1) {
		$prevMonth = 12;
		$prevYear--;
	}
	$nextMonth = $month + 1;
	$nextYear = $year;
	if ($nextMonth > 12) {
		$nextMonth = 1;
		$nextYear++;
	}

	print '<div class="seefops-toolbar">';
	print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?tab=attendance&month='.$prevMonth.'&year='.$prevYear.'">&laquo; '.dol_print_date(dol_mktime(0, 0, 0, $prevMonth, 1, $prevYear), 'month').'</a>';
	print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?tab=attendance&month='.$nextMonth.'&year='.$nextYear.'">'.dol_print_date(dol_mktime(0, 0, 0, $nextMonth, 1, $nextYear), 'month').' &raquo;</a>';

	print '<form method="GET" action="'.$_SERVER['PHP_SELF'].'" class="seefops-inline-form">';
	print '<input type="hidden" name="tab" value="attendance">';
	$months = array();
	for ($m = 1; $m <= 12; $m++) {
		$months[$m] = dol_print_date(dol_mktime(0, 0, 0, $m, 1, $year), 'month');
	}
	print $form->selectarray('month', $months, $month, 0, 0, 0, '', 0, 0, 0, '', 'widthauto');
	print '<input type="number" class="flat width75" name="year" value="'.$year.'" min="2000" max="2100">';
	print '<input type="submit" class="button" value="'.$langs->trans('Show').'">';
	print '</form>';
	print '</div>';

	// Mark-a-day form
	if ($canWrite && !empty($employees)) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('MarkAttendance').'</span>';
		print '<span class="seefops-quiet">'.$langs->trans('MarkAttendanceHelp').'</span></div>';

		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="markday">';
		print '<input type="hidden" name="tab" value="attendance">';
		print '<input type="hidden" name="month" value="'.$month.'">';
		print '<input type="hidden" name="year" value="'.$year.'">';

		print '<table class="noborder centpercent seefops-table">';
		print '<tr class="liste_titre">';
		print '<th>'.$langs->trans('Employee').'</th>';
		print '<th>'.$langs->trans('Status').'</th>';
		print '<th>'.$langs->trans('TimeIn').'</th>';
		print '<th>'.$langs->trans('TimeOut').'</th>';
		print '<th class="right">'.$langs->trans('Hours').'</th>';
		print '</tr>';

		foreach ($employees as $employee) {
			$employeeId = (int) $employee['rowid'];
			$employeeName = trim($employee['lastname'].' '.$employee['firstname']);
			if ($employeeName === '') {
				$employeeName = $employee['login'];
			}

			print '<tr class="oddeven">';
			print '<td class="nowraponall">'.dol_escape_htmltag($employeeName).'</td>';
			print '<td><select name="status['.$employeeId.']" class="flat">';
			foreach ($statuses as $code => $info) {
				print '<option value="'.dol_escape_htmltag($code).'">'.dol_escape_htmltag($info['label']).'</option>';
			}
			print '</select></td>';
			print '<td><input type="text" class="flat width75" name="time_in['.$employeeId.']" placeholder="09:00"></td>';
			print '<td><input type="text" class="flat width75" name="time_out['.$employeeId.']" placeholder="18:00"></td>';
			print '<td class="right"><input type="hidden" name="ignore['.$employeeId.']" value="1"><span class="seefops-quiet">'.$langs->trans('Auto').'</span></td>';
			print '</tr>';
		}

		print '</table>';

		print '<div class="seefops-toolbar" style="margin-top:10px;">';
		print '<span>'.$langs->trans('Date').':</span>';
		print $form->selectDate(dol_mktime(0, 0, 0, $month, (int) dol_print_date($now, '%d'), $year), 'mark', 0, 0, 1, '', 1, 1, 0, '', '', '', '', 1, 1);
		print '<input type="submit" class="button" value="'.$langs->trans('SaveAttendance').'">';
		print '</div>';

		print '</form>';
		print '</div>';
	}

	// Month grid
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('AttendanceRegister').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('RegisterLegend').'</span></div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Employee').'</th>';
	for ($d = 1; $d <= $daysInMonth; $d++) {
		print '<th class="center">'.$d.'</th>';
	}
	print '<th class="right">'.$langs->trans('Present').'</th>';
	print '<th class="right">'.$langs->trans('Absent').'</th>';
	print '<th class="right">'.$langs->trans('Hours').'</th>';
	print '<th class="right">'.$langs->trans('AttendanceRate').'</th>';
	print '</tr>';

	if (empty($employees)) {
		print '<tr><td colspan="'.($daysInMonth + 5).'" class="opacitymedium center">'.$langs->trans('NoEmployees').'</td></tr>';
	}

	foreach ($employees as $employee) {
		$employeeId = (int) $employee['rowid'];
		$employeeName = trim($employee['lastname'].' '.$employee['firstname']);
		if ($employeeName === '') {
			$employeeName = $employee['login'];
		}

		$rowSummary = isset($summary[$employeeId]) ? $summary[$employeeId] : array('present' => 0, 'absent' => 0, 'hours' => 0, 'attendanceRate' => 0);

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_escape_htmltag($employeeName).'</td>';

		for ($d = 1; $d <= $daysInMonth; $d++) {
			$cell = (isset($grid[$employeeId][$d]) ? $grid[$employeeId][$d] : null);

			$chipClass = 'seefops-badge';
			$chipText = '&middot;';

			if ($cell !== null) {
				$code = $cell['status'];
				$chipText = isset($statuses[$code]) ? substr($statuses[$code]['label'], 0, 1) : '?';

				if (in_array($code, array('present', 'remote', 'holiday'), true)) {
					$chipClass .= ' seefops-badge-won';
				} elseif ($code === 'absent') {
					$chipClass .= ' seefops-badge-junk';
				} elseif ($code === 'leave' || $code === 'weekend') {
					$chipClass .= ' seefops-badge-dead';
				} elseif ($code === 'late' || $code === 'half') {
					$chipClass .= ' seefops-badge-dup';
				}
			}

			if ($cell !== null && !empty($cell['time_in']) && !empty($cell['time_out'])) {
				$chipTitle = $cell['time_in'].'-'.$cell['time_out'].' ('.$cell['hours'].'h)';
			} else {
				$chipTitle = ($cell !== null && isset($statuses[$cell['status']]) ? $statuses[$cell['status']]['label'] : $langs->trans('NotMarked'));
			}

			print '<td class="center"><span class="'.$chipClass.'" title="'.dol_escape_htmltag($chipTitle).'">'.$chipText.'</span></td>';
		}

		print '<td class="right">'.$rowSummary['present'].'</td>';
		print '<td class="right">'.$rowSummary['absent'].'</td>';
		print '<td class="right">'.round($rowSummary['hours'], 1).'</td>';
		print '<td class="right">'.$rowSummary['attendanceRate'].'%</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '<p class="seefops-quiet">'.$langs->trans('RegisterLegendHelp').'</p>';
	print '</div>';
}

/*
 * --------------------------------------------------------------- payroll tab
 */
if ($tab === 'payroll') {
	$items = $hr->getPayrollItems($month, $year);
	$payrollSummary = $hr->getPayrollSummary($month, $year);

	$totalEarnings = 0.0;
	$totalDeductions = 0.0;
	foreach ($payrollSummary as $row) {
		$totalEarnings += $row['earnings'];
		$totalDeductions += $row['deductions'];
	}

	print '<div class="seefops-card-row">';
	print '<div class="seefops-kpi">'.seefops_icon('money', 20).'<span class="seefops-kpi-label">'.$langs->trans('PayrollEarnings').'</span><span class="seefops-kpi-value">'.price($totalEarnings).'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('minus', 20).'<span class="seefops-kpi-label">'.$langs->trans('PayrollDeductions').'</span><span class="seefops-kpi-value">'.price($totalDeductions).'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('money', 20).'<span class="seefops-kpi-label">'.$langs->trans('PayrollNet').'</span><span class="seefops-kpi-value">'.price($totalEarnings - $totalDeductions).'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('users', 20).'<span class="seefops-kpi-label">'.$langs->trans('Employees').'</span><span class="seefops-kpi-value">'.count($employees).'</span></div>';
	print '</div>';

	if ($canWrite && !empty($employees)) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('AddPayrollItem').'</span></div>';
		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="addpayroll">';
		print '<input type="hidden" name="tab" value="payroll">';

		print '<table class="border centpercent tableforfield">';
		print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('Employee').'</td>';
		print '<td><select name="payrolluser" class="flat minwidth200" required><option value="0">&nbsp;</option>';
		foreach ($employees as $employee) {
			$employeeName = trim($employee['lastname'].' '.$employee['firstname']);
			if ($employeeName === '') {
				$employeeName = $employee['login'];
			}
			print '<option value="'.((int) $employee['rowid']).'">'.dol_escape_htmltag($employeeName).'</option>';
		}
		print '</select></td>';
		print '<td class="fieldrequired">'.$langs->trans('PayrollComponent').'</td>';
		print '<td><select name="payrolltype" class="flat">';
		foreach ($payrollTypes as $code => $labelKey) {
			print '<option value="'.dol_escape_htmltag($code).'">'.$langs->trans($labelKey).'</option>';
		}
		print '</select></td></tr>';

		print '<tr><td>'.$langs->trans('Amount').'</td>';
		print '<td><input type="text" class="flat width100 right" name="payrollamount" placeholder="0.00" required></td>';
		print '<td>'.$langs->trans('Label').'</td>';
		print '<td><input type="text" class="flat minwidth300" name="payrolllabel" placeholder="'.dol_escape_htmltag($langs->trans('PayrollLabelPlaceholder')).'"></td></tr>';

		print '<tr><td>'.$langs->trans('Period').'</td>';
		print '<td><select name="payrollmonth" class="flat">';
		for ($m = 1; $m <= 12; $m++) {
			$selected = ($m === $month ? ' selected' : '');
			print '<option value="'.$m.'"'.$selected.'>'.dol_print_date(dol_mktime(0, 0, 0, $m, 1, $year), 'month').'</option>';
		}
		print '</select> <input type="number" class="flat width75" name="payrollyear" value="'.$year.'" min="2000" max="2100"></td>';
		print '<td>'.$langs->trans('Note').'</td>';
		print '<td><input type="text" class="flat minwidth300" name="payrollnote"></td></tr>';

		print '</table>';
		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('AddPayrollItem').'"></div>';
		print '</form>';
		print '</div>';
	}

	// Per-employee summary
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('PayrollSummary').'</span></div>';
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Employee').'</th>';
	foreach ($payrollTypes as $code => $labelKey) {
		print '<th class="right">'.$langs->trans($labelKey).'</th>';
	}
	print '<th class="right">'.$langs->trans('PayrollEarnings').'</th>';
	print '<th class="right">'.$langs->trans('PayrollDeductions').'</th>';
	print '<th class="right">'.$langs->trans('PayrollNet').'</th>';
	print '<th class="right">'.$langs->trans('AdvanceBalance').'</th>';
	print '</tr>';

	if (empty($payrollSummary)) {
		print '<tr><td colspan="'.(count($payrollTypes) + 5).'" class="opacitymedium center">'.$langs->trans('NoPayrollYet').'</td></tr>';
	}

	foreach ($payrollSummary as $userId => $row) {
		$employeeUser = new User($db);
		$employeeUser->fetch($userId);

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.$employeeUser->getNomUrl(-1).'</td>';
		foreach ($payrollTypes as $code => $labelKey) {
			$value = (isset($row['byType'][$code]) ? $row['byType'][$code] : 0);
			print '<td class="right">'.($value > 0 ? price($value) : '<span class="opacitymedium">-</span>').'</td>';
		}
		print '<td class="right">'.price($row['earnings']).'</td>';
		print '<td class="right">'.price($row['deductions']).'</td>';
		print '<td class="right"><strong>'.price($row['net']).'</strong></td>';
		print '<td class="right">'.price($hr->getAdvanceBalance($userId)).'</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';

	// Item detail
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('PayrollItems').' ('.count($items).')</span></div>';
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Employee').'</th>';
	print '<th>'.$langs->trans('PayrollComponent').'</th>';
	print '<th>'.$langs->trans('Label').'</th>';
	print '<th class="right">'.$langs->trans('Amount').'</th>';
	print '<th>'.$langs->trans('Note').'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	if (empty($items)) {
		print '<tr><td colspan="6" class="opacitymedium center">'.$langs->trans('NoPayrollYet').'</td></tr>';
	}

	foreach ($items as $item) {
		$employeeUser = new User($db);
		$employeeUser->fetch((int) $item['fk_user']);

		$typeKey = isset($payrollTypes[$item['type']]) ? $payrollTypes[$item['type']] : $item['type'];
		$isNegative = in_array($item['type'], SeefopsHr::getNegativeTypes(), true);

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.$employeeUser->getNomUrl(-1).'</td>';
		print '<td>'.dol_escape_htmltag($langs->trans($typeKey)).'</td>';
		print '<td>'.dol_escape_htmltag((string) $item['label']).'</td>';
		print '<td class="right">'.($isNegative ? '<span class="seefops-badge seefops-badge-junk">-'.price($item['amount']).'</span>' : price($item['amount'])).'</td>';
		print '<td>'.dol_escape_htmltag((string) $item['note']).'</td>';
		print '<td class="right">';
		if ($canWrite) {
			print '<a class="butActionDelete" href="'.$_SERVER['PHP_SELF'].'?tab=payroll&month='.$month.'&year='.$year.'&action=deletepayroll&rowid='.((int) $item['rowid']).'&token='.newToken().'">'.$langs->trans('Delete').'</a>';
		}
		print '</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';
}

/*
 * ----------------------------------------------------------------- import tab
 */
if ($tab === 'import') {
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('AttendanceImport').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('AttendanceImportHelp').'</span></div>';

	if ($canWrite) {
		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="importatt">';
		print '<input type="hidden" name="tab" value="import">';

		print '<table class="border centpercent tableforfield">';
		print '<tr><td class="titlefield">'.$langs->trans('CsvData').'</td>';
		print '<td><textarea class="flat centpercent" name="csvdata" rows="12" placeholder="'.dol_escape_htmltag("employee,date,status,time_in,time_out,note\nmarketer.marketer,2026-12-01,present,09:00,18:00,").'"></textarea></td></tr>';
		print '</table>';

		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('ImportAttendance').'"></div>';
		print '</form>';

		print '<p class="seefops-quiet">'.$langs->trans('AttendanceImportColumns').'</p>';
		print '<p class="seefops-quiet">'.$langs->trans('AttendanceImportIdempotent').'</p>';
	} else {
		print '<p class="opacitymedium">'.$langs->trans('NotEnoughPermissions').'</p>';
	}

	print '</div>';
}

/*
 * -------------------------------------------------------------- dashboard tab
 */
if ($tab === 'dashboard') {
	$summary = $hr->getAttendanceSummary($month, $year, $employeeIds);
	$today = $hr->getDayAttendance(dol_print_date($now, '%Y-%m-%d'));
	$payrollSummary = $hr->getPayrollSummary($month, $year);

	$totalPresent = 0;
	$totalAbsent = 0;
	$totalHours = 0.0;
	$totalOvertime = 0.0;
	$rateSum = 0.0;
	$rateCount = 0;

	foreach ($summary as $row) {
		$totalPresent += $row['present'];
		$totalAbsent += $row['absent'];
		$totalHours += $row['hours'];
		$totalOvertime += $row['overtime'];
		if ($row['marked'] > 0) {
			$rateSum += $row['attendanceRate'];
			$rateCount++;
		}
	}

	$avgRate = ($rateCount > 0 ? round($rateSum / $rateCount, 1) : 0);

	$netPayroll = 0.0;
	foreach ($payrollSummary as $row) {
		$netPayroll += $row['net'];
	}

	print '<div class="seefops-card-row">';
	print '<div class="seefops-kpi">'.seefops_icon('calendar', 20).'<span class="seefops-kpi-label">'.$langs->trans('MarkedToday').'</span><span class="seefops-kpi-value">'.array_sum($today).'</span><span class="seefops-quiet">'.dol_print_date($now, 'day').'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('check-circle', 20).'<span class="seefops-kpi-label">'.$langs->trans('Present').'</span><span class="seefops-kpi-value">'.$totalPresent.'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('x-circle', 20).'<span class="seefops-kpi-label">'.$langs->trans('Absent').'</span><span class="seefops-kpi-value">'.$totalAbsent.'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('percent', 20).'<span class="seefops-kpi-label">'.$langs->trans('AttendanceRate').'</span><span class="seefops-kpi-value">'.$avgRate.'%</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('timer', 20).'<span class="seefops-kpi-label">'.$langs->trans('HoursWorked').'</span><span class="seefops-kpi-value">'.round($totalHours, 1).'</span><span class="seefops-quiet">'.$langs->trans('Overtime').': '.round($totalOvertime, 1).'</span></div>';
	print '<div class="seefops-kpi">'.seefops_icon('money', 20).'<span class="seefops-kpi-label">'.$langs->trans('PayrollNet').'</span><span class="seefops-kpi-value">'.price($netPayroll).'</span></div>';
	print '</div>';

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('TodayByStatus').'</span></div>';
	print '<div class="seefops-alerts">';

	if (empty($today)) {
		print '<p class="opacitymedium">'.$langs->trans('NothingMarkedToday').'</p>';
	}

	foreach ($statuses as $code => $info) {
		$count = (isset($today[$code]) ? $today[$code] : 0);
		print '<span class="seefops-alert"><span class="seefops-alert-value seefops-badge">'.$count.'</span><span class="seefops-alert-label">'.dol_escape_htmltag($info['label']).'</span></span>';
	}

	print '</div>';
	print '</div>';

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('EmployeeAttendance').'</span></div>';
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Employee').'</th>';
	print '<th class="right">'.$langs->trans('MarkedDays').'</th>';
	print '<th class="right">'.$langs->trans('Present').'</th>';
	print '<th class="right">'.$langs->trans('Absent').'</th>';
	print '<th class="right">'.$langs->trans('Late').'</th>';
	print '<th class="right">'.$langs->trans('Hours').'</th>';
	print '<th class="right">'.$langs->trans('Overtime').'</th>';
	print '<th>'.$langs->trans('AttendanceRate').'</th>';
	print '<th class="right">'.$langs->trans('PayrollNet').'</th>';
	print '<th class="right">'.$langs->trans('AdvanceBalance').'</th>';
	print '</tr>';

	if (empty($employees)) {
		print '<tr><td colspan="10" class="opacitymedium center">'.$langs->trans('NoEmployees').'</td></tr>';
	}

	foreach ($employees as $employee) {
		$employeeId = (int) $employee['rowid'];
		$employeeName = trim($employee['lastname'].' '.$employee['firstname']);
		if ($employeeName === '') {
			$employeeName = $employee['login'];
		}

		$row = (isset($summary[$employeeId]) ? $summary[$employeeId] : array(
			'marked' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'hours' => 0, 'overtime' => 0, 'attendanceRate' => 0,
		));

		$pay = (isset($payrollSummary[$employeeId]) ? $payrollSummary[$employeeId] : array('net' => 0));

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_escape_htmltag($employeeName).'</td>';
		print '<td class="right">'.$row['marked'].'</td>';
		print '<td class="right">'.$row['present'].'</td>';
		print '<td class="right">'.$row['absent'].'</td>';
		print '<td class="right">'.$row['late'].'</td>';
		print '<td class="right">'.round($row['hours'], 1).'</td>';
		print '<td class="right">'.round($row['overtime'], 1).'</td>';
		print '<td><div class="seefops-bar"><div class="seefops-bar-fill'.($row['attendanceRate'] >= 90 ? ' is-good' : ($row['attendanceRate'] < 60 ? ' is-bad' : ' is-warn')).'" style="width:'.min(100, $row['attendanceRate']).'%;"></div></div></td>';
		print '<td class="right">'.price($pay['net']).'</td>';
		print '<td class="right">'.price($hr->getAdvanceBalance($employeeId)).'</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';
}

seefops_page_close();

llxFooter();
$db->close();
