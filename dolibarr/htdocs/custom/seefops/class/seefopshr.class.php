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
 * SEEF Ops Lead Engine — Phase 5 HR: attendance register and payroll items.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 */

require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';

/**
 * Attendance and payroll helper for SEEF Ops
 */
class SeefopsHr
{
	/** @var DoliDB Database handler */
	public $db;

	/** @var string Last error */
	public $error = '';

	/** @var string[] Errors */
	public $errors = array();

	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}

	/**
	 * Payroll component types
	 *
	 * @return array<string,string> code => label key
	 */
	public static function getPayrollTypes()
	{
		return array(
			'salary' => 'PayrollSalary',
			'advance' => 'PayrollAdvance',
			'loan' => 'PayrollLoan',
			'loan_repay' => 'PayrollLoanRepayment',
			'bonus' => 'PayrollBonus',
			'overtime' => 'PayrollOvertime',
			'grant' => 'PayrollGrant',
			'eot' => 'PayrollEOT',
			'deduction' => 'PayrollDeduction',
		);
	}

	/**
	 * Types that reduce the payable amount
	 *
	 * @return string[]
	 */
	public static function getNegativeTypes()
	{
		return array('advance', 'loan', 'deduction');
	}

	/**
	 * Attendance statuses from the dictionary
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function getAttendanceStatuses()
	{
		$out = array();

		$sql = "SELECT code, label, default_hours, counts_as_present, position";
		$sql .= " FROM ".MAIN_DB_PREFIX."c_seefops_attstatus";
		$sql .= " WHERE active = 1";
		$sql .= " ORDER BY position ASC, rowid ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[$obj->code] = array(
					'label' => $obj->label,
					'default_hours' => (float) $obj->default_hours,
					'counts_as_present' => (int) $obj->counts_as_present,
				);
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Active employees
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public function getEmployees()
	{
		$out = array();

		$sql = "SELECT u.rowid, u.login, u.lastname, u.firstname, u.employee, u.statut, u.weeklyhours";
		$sql .= " FROM ".MAIN_DB_PREFIX."user as u";
		$sql .= " WHERE u.entity IN (".getEntity('user').")";
		$sql .= " AND u.employee = 1";
		$sql .= " AND u.statut = 1";
		$sql .= " ORDER BY u.lastname ASC, u.firstname ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$out[] = (array) $this->db->fetch_object($resql);
				$i++;
			}
			$this->db->free($resql);
		} else {
			$this->error = $this->db->lasterror();
		}

		return $out;
	}

	/**
	 * Compute worked hours from clock times, or fall back to the status default
	 *
	 * @param string $timeIn  HH:MM
	 * @param string $timeOut HH:MM
	 * @param float  $default Hours to use when no times are given
	 * @return array{hours:float,late:float}
	 */
	public function computeHours($timeIn, $timeOut, $default = 0.0)
	{
		$hours = 0.0;
		$late = 0.0;

		if ($timeIn !== '' && $timeOut !== '' && preg_match('/^\d{1,2}:\d{2}$/', $timeIn) && preg_match('/^\d{1,2}:\d{2}$/', $timeOut)) {
			list($inH, $inM) = array_map('intval', explode(':', $timeIn));
			list($outH, $outM) = array_map('intval', explode(':', $timeOut));

			$minutes = (($outH * 60) + $outM) - (($inH * 60) + $inM);

			if ($minutes < 0) {
				// Shift crossing midnight
				$minutes += 24 * 60;
			}

			$hours = round($minutes / 60, 2);
		} elseif ($default > 0) {
			$hours = $default;
		}

		return array('hours' => $hours, 'late' => $late);
	}

	/**
	 * Insert or update one attendance row
	 *
	 * @param User   $author  User doing the change
	 * @param int    $userId  Employee
	 * @param string $date    YYYY-MM-DD
	 * @param string $status  Status code
	 * @param string $timeIn  HH:MM
	 * @param string $timeOut HH:MM
	 * @param string $note    Note
	 * @return int            >0 if OK, <0 if KO
	 */
	public function upsertAttendance($author, $userId, $date, $status, $timeIn = '', $timeOut = '', $note = '')
	{
		if ($userId <= 0) {
			$this->error = 'Employee is required';
			return -1;
		}

		$dateTs = dol_stringtotime($date);
		if ($dateTs <= 0) {
			$this->error = 'Invalid date';
			return -1;
		}

		$statuses = $this->getAttendanceStatuses();
		if (!isset($statuses[$status])) {
			$status = 'present';
		}

		$computed = $this->computeHours($timeIn, $timeOut, $statuses[$status]['default_hours']);

		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_attendance";
		$sql .= " (entity, fk_user, date_att, status, time_in, time_out, hours_worked, note, fk_user_author, datec)";
		$sql .= " VALUES (".((int) $GLOBALS['conf']->entity).", ".((int) $userId);
		$sql .= ", '".$this->db->idate($dateTs)."'";
		$sql .= ", '".$this->db->escape($status)."'";
		$sql .= ", ".($timeIn !== '' ? "'".$this->db->escape($timeIn)."'" : "NULL");
		$sql .= ", ".($timeOut !== '' ? "'".$this->db->escape($timeOut)."'" : "NULL");
		$sql .= ", ".((float) $computed['hours']);
		$sql .= ", ".($note !== '' ? "'".$this->db->escape($note)."'" : "NULL");
		$sql .= ", ".((int) $author->id).", '".$this->db->idate(dol_now())."')";
		$sql .= " ON DUPLICATE KEY UPDATE";
		$sql .= " status = VALUES(status), time_in = VALUES(time_in), time_out = VALUES(time_out),";
		$sql .= " hours_worked = VALUES(hours_worked), note = VALUES(note),";
		$sql .= " fk_user_author = VALUES(fk_user_author)";

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return 1;
	}

	/**
	 * Attendance rows for a period
	 *
	 * @param int   $month      Month
	 * @param int   $year       Year
	 * @param int[] $userIds    Empty for all employees
	 * @return array<int,array<string,array<string,mixed>>> userid => date => row
	 */
	public function getAttendanceGrid($month, $year, $userIds = array())
	{
		$out = array();

		$from = dol_mktime(0, 0, 0, $month, 1, $year);
		$to = dol_mktime(23, 59, 59, $month, (int) date('t', $from), $year);

		$sql = "SELECT a.rowid, a.fk_user, a.date_att, a.status, a.time_in, a.time_out,";
		$sql .= " a.hours_worked, a.overtime_hours, a.late_minutes, a.note";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_attendance as a";
		$sql .= " WHERE a.entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND a.date_att >= '".$this->db->idate($from)."'";
		$sql .= " AND a.date_att <= '".$this->db->idate($to)."'";

		if (!empty($userIds)) {
			$sql .= " AND a.fk_user IN (".implode(',', array_map('intval', $userIds)).")";
		}

		$sql .= " ORDER BY a.fk_user ASC, a.date_att ASC";

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return $out;
		}

		$num = $this->db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$obj = $this->db->fetch_object($resql);

			$day = dol_print_date($this->db->jdate($obj->date_att), '%d');

			$out[(int) $obj->fk_user][(int) $day] = array(
				'rowid' => (int) $obj->rowid,
				'status' => (string) $obj->status,
				'time_in' => (string) $obj->time_in,
				'time_out' => (string) $obj->time_out,
				'hours' => (float) $obj->hours_worked,
				'overtime' => (float) $obj->overtime_hours,
				'late' => (int) $obj->late_minutes,
				'note' => (string) $obj->note,
			);

			$i++;
		}
		$this->db->free($resql);

		return $out;
	}

	/**
	 * Summarise attendance for a period
	 *
	 * @param int   $month   Month
	 * @param int   $year    Year
	 * @param int[] $userIds Empty for all
	 * @return array<int,array<string,mixed>> userid => totals
	 */
	public function getAttendanceSummary($month, $year, $userIds = array())
	{
		$statuses = $this->getAttendanceStatuses();

		// default hours per status, for rows stored without explicit hours
		$hourHints = array();
		$presentCodes = array();
		foreach ($statuses as $code => $info) {
			$hourHints[$code] = (float) $info['default_hours'];
			if (!empty($info['counts_as_present'])) {
				$presentCodes[] = "'".$this->db->escape($code)."'";
			}
		}

		if (empty($presentCodes)) {
			$presentCodes[] = "'present'";
		}

		$presentSql = implode(',', $presentCodes);

		$from = dol_mktime(0, 0, 0, $month, 1, $year);
		$to = dol_mktime(23, 59, 59, $month, (int) date('t', $from), $year);

		$out = array();

		$sql = "SELECT a.fk_user, COUNT(a.rowid) as marked,";
		$sql .= " SUM(CASE WHEN a.status IN (".$presentSql.") THEN 1 ELSE 0 END) as present,";
		$sql .= " SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,";
		$sql .= " SUM(CASE WHEN a.status = 'leave' THEN 1 ELSE 0 END) as leavecnt,";
		$sql .= " SUM(CASE WHEN a.status = 'half' THEN 1 ELSE 0 END) as halfcnt,";
		$sql .= " SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as latecnt,";
		$sql .= " SUM(a.hours_worked) as hours,";
		$sql .= " SUM(a.overtime_hours) as overtime,";
		$sql .= " SUM(a.late_minutes) as lateminutes";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_attendance as a";
		$sql .= " WHERE a.entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND a.date_att >= '".$this->db->idate($from)."'";
		$sql .= " AND a.date_att <= '".$this->db->idate($to)."'";

		if (!empty($userIds)) {
			$sql .= " AND a.fk_user IN (".implode(',', array_map('intval', $userIds)).")";
		}

		$sql .= " GROUP BY a.fk_user";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);

				$marked = (int) $obj->marked;
				$present = (int) $obj->present;

				$out[(int) $obj->fk_user] = array(
					'marked' => $marked,
					'present' => $present,
					'absent' => (int) $obj->absent,
					'leave' => (int) $obj->leavecnt,
					'half' => (int) $obj->halfcnt,
					'late' => (int) $obj->latecnt,
					'hours' => (float) $obj->hours,
					'overtime' => (float) $obj->overtime,
					'lateMinutes' => (int) $obj->lateminutes,
					'attendanceRate' => ($marked > 0 ? round($present * 100 / $marked, 1) : 0),
				);

				$i++;
			}
			$this->db->free($resql);
		} else {
			$this->error = $this->db->lasterror();
		}

		return $out;
	}

	/**
	 * Import attendance rows from a CSV body
	 *
	 * Expected header: employee,date,status,time_in,time_out,note
	 * The employee column accepts a login or "Lastname Firstname".
	 *
	 * @param User   $author User performing the import
	 * @param string $csv    Raw CSV text
	 * @return array{imported:int,skipped:int,errors:string[]}
	 */
	public function importAttendanceCsv($author, $csv)
	{
		$imported = 0;
		$skipped = 0;
		$errors = array();

		$employees = $this->getEmployees();

		// Build lookup maps so the file can reference a login or a full name
		$byLogin = array();
		$byName = array();
		foreach ($employees as $employee) {
			$byLogin[strtolower($employee['login'])] = (int) $employee['rowid'];
			$fullName = strtolower(trim($employee['lastname'].' '.$employee['firstname']));
			$byName[$fullName] = (int) $employee['rowid'];
		}

		$lines = preg_split('/\r\n|\r|\n/', (string) $csv);
		$rowNumber = 0;

		foreach ($lines as $line) {
			$rowNumber++;

			if (trim($line) === '') {
				continue;
			}

			$cells = str_getcsv($line);
			$cells = array_map('trim', $cells);

			// Skip an obvious header row
			if ($rowNumber === 1 && !empty($cells[0]) && stripos($cells[0], 'employee') !== false) {
				continue;
			}

			$who = isset($cells[0]) ? $cells[0] : '';
			$date = isset($cells[1]) ? $cells[1] : '';
			$status = isset($cells[2]) ? $cells[2] : 'present';
			$timeIn = isset($cells[3]) ? $cells[3] : '';
			$timeOut = isset($cells[4]) ? $cells[4] : '';
			$note = isset($cells[5]) ? $cells[5] : '';

			$userId = 0;
			$lookup = strtolower($who);
			if (isset($byLogin[$lookup])) {
				$userId = $byLogin[$lookup];
			} elseif (isset($byName[$lookup])) {
				$userId = $byName[$lookup];
			}

			if ($userId <= 0) {
				$skipped++;
				$errors[] = 'Row '.$rowNumber.': unknown employee "'.$who.'"';
				continue;
			}

			if (dol_stringtotime($date) <= 0) {
				$skipped++;
				$errors[] = 'Row '.$rowNumber.': invalid date "'.$date.'"';
				continue;
			}

			if ($this->upsertAttendance($author, $userId, $date, $status, $timeIn, $timeOut, $note) > 0) {
				$imported++;
			} else {
				$skipped++;
				$errors[] = 'Row '.$rowNumber.': '.$this->error;
			}
		}

		return array('imported' => $imported, 'skipped' => $skipped, 'errors' => $errors);
	}

	/**
	 * Add a payroll component
	 *
	 * @param User   $author User performing the change
	 * @param int    $userId Employee
	 * @param string $type   Component type
	 * @param string $label  Label
	 * @param float  $amount Amount
	 * @param int    $month  Month
	 * @param int    $year   Year
	 * @param string $note   Note
	 * @return int           >0 if OK, <0 if KO
	 */
	public function addPayrollItem($author, $userId, $type, $label, $amount, $month, $year, $note = '')
	{
		if ($userId <= 0) {
			$this->error = 'Employee is required';
			return -1;
		}

		$types = self::getPayrollTypes();
		if (!isset($types[$type])) {
			$this->error = 'Unknown payroll component';
			return -1;
		}

		if ($amount <= 0) {
			$this->error = 'Amount must be greater than zero';
			return -1;
		}

		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_payroll";
		$sql .= " (entity, fk_user, type, label, amount, period_month, period_year, date_applied, status, note, fk_user_author, datec)";
		$sql .= " VALUES (".((int) $GLOBALS['conf']->entity).", ".((int) $userId);
		$sql .= ", '".$this->db->escape($type)."'";
		$sql .= ", ".($label !== '' ? "'".$this->db->escape($label)."'" : "NULL");
		$sql .= ", ".((float) $amount);
		$sql .= ", ".((int) $month).", ".((int) $year);
		$sql .= ", '".$this->db->idate(dol_mktime(0, 0, 0, (int) $month, 1, (int) $year))."'";
		$sql .= ", 1";
		$sql .= ", ".($note !== '' ? "'".$this->db->escape($note)."'" : "NULL");
		$sql .= ", ".((int) $author->id).", '".$this->db->idate(dol_now())."')";

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return $this->db->last_insert_id(MAIN_DB_PREFIX.'seefops_payroll');
	}

	/**
	 * Delete a payroll component
	 *
	 * @param int $rowid Row id
	 * @return int        >0 if OK, <0 if KO
	 */
	public function deletePayrollItem($rowid)
	{
		$sql = "DELETE FROM ".MAIN_DB_PREFIX."seefops_payroll WHERE rowid = ".((int) $rowid);

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return 1;
	}

	/**
	 * Payroll items for a period
	 *
	 * @param int $month  Month
	 * @param int $year   Year
	 * @param int $userId 0 for all
	 * @return array<int,array<string,mixed>>
	 */
	public function getPayrollItems($month, $year, $userId = 0)
	{
		$out = array();

		$sql = "SELECT p.rowid, p.fk_user, p.type, p.label, p.amount, p.period_month, p.period_year, p.note, p.datec";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_payroll as p";
		$sql .= " WHERE p.entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND p.period_month = ".((int) $month);
		$sql .= " AND p.period_year = ".((int) $year);

		if ($userId > 0) {
			$sql .= " AND p.fk_user = ".((int) $userId);
		}

		$sql .= " ORDER BY p.fk_user ASC, p.type ASC, p.rowid ASC";

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return $out;
		}

		$num = $this->db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$out[] = (array) $this->db->fetch_object($resql);
			$i++;
		}
		$this->db->free($resql);

		return $out;
	}

	/**
	 * Payroll totals per employee for a period
	 *
	 * @param int $month Month
	 * @param int $year  Year
	 * @return array<int,array<string,mixed>> userid => per type totals and net
	 */
	public function getPayrollSummary($month, $year)
	{
		$types = self::getPayrollTypes();
		$negative = self::getNegativeTypes();

		$out = array();

		$items = $this->getPayrollItems($month, $year);

		foreach ($items as $item) {
			$userId = (int) $item['fk_user'];

			if (!isset($out[$userId])) {
				$out[$userId] = array(
					'userid' => $userId,
					'earnings' => 0.0,
					'deductions' => 0.0,
					'net' => 0.0,
					'byType' => array(),
				);

				foreach ($types as $code => $labelKey) {
					$out[$userId]['byType'][$code] = 0.0;
				}
			}

			$amount = (float) $item['amount'];
			$type = (string) $item['type'];

			$out[$userId]['byType'][$type] = (isset($out[$userId]['byType'][$type]) ? $out[$userId]['byType'][$type] : 0) + $amount;

			if (in_array($type, $negative, true)) {
				$out[$userId]['deductions'] += $amount;
			} else {
				$out[$userId]['earnings'] += $amount;
			}
		}

		foreach ($out as $userId => $row) {
			$out[$userId]['net'] = $row['earnings'] - $row['deductions'];
		}

		return $out;
	}

	/**
	 * Outstanding advances and loans for an employee
	 *
	 * @param int $userId Employee
	 * @return float
	 */
	public function getAdvanceBalance($userId)
	{
		$sql = "SELECT SUM(CASE WHEN type IN ('advance','loan') THEN amount ELSE 0 END) as taken,";
		$sql .= " SUM(CASE WHEN type = 'loan_repay' THEN amount ELSE 0 END) as repaid";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_payroll";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND fk_user = ".((int) $userId);

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (float) $obj->taken - (float) $obj->repaid;
		}

		return 0.0;
	}

	/**
	 * Attendance totals for a single day, used by the HR dashboard
	 *
	 * @param string $date YYYY-MM-DD
	 * @return array<string,int>
	 */
	public function getDayAttendance($date)
	{
		$out = array();

		$dateTs = dol_stringtotime($date);
		if ($dateTs <= 0) {
			return $out;
		}

		$sql = "SELECT a.status, COUNT(a.rowid) as nb";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_attendance as a";
		$sql .= " WHERE a.entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND a.date_att = '".$this->db->idate($dateTs)."'";
		$sql .= " GROUP BY a.status";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[$obj->status] = (int) $obj->nb;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}
}
