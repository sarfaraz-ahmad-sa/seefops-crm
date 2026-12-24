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
 * SEEF Ops Lead Engine — team and marketer performance matrix.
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
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'performance', 'read')) {
	accessforbidden();
}

$userid = GETPOSTINT('userid');
$period = GETPOST('period', 'aZ09');
if (empty($period)) {
	$period = 'month';
}

$lead = new SeefopsLead($db);

llxHeader('', $langs->trans('TeamPerformanceMatrix'), '', '', 0, 0, '', '', '', 'mod-seefops page-performance');
seefops_page_open();

$form = new Form($db);

$today = dol_now();
$month = (int) dol_print_date($today, '%m');
$year = (int) dol_print_date($today, '%Y');

if ($period === 'today') {
	$fromDate = dol_mktime(0, 0, 0, $month, (int) dol_print_date($today, '%d'), $year);
	$toDate = dol_mktime(23, 59, 59, $month, (int) dol_print_date($today, '%d'), $year);
	$periodLabel = $langs->trans('Today');
} else {
	if ($period === 'year') {
		$startMonth = 1;
		$endMonth = 12;
	} elseif ($period === 'quarter') {
		$q = (int) ceil($month / 3);
		$startMonth = ($q - 1) * 3 + 1;
		$endMonth = $q * 3;
		$periodLabel = 'Q'.$q.' '.$year;
	} else {
		$startMonth = $month;
		$endMonth = $month;
	}

	$fromDate = dol_mktime(0, 0, 0, $startMonth, 1, $year);
	$toDate = dol_mktime(23, 59, 59, $endMonth, (int) date('t', $fromDate), $year);

	if (empty($periodLabel)) {
		$periodLabel = dol_print_date($fromDate, 'month');
	}
}

/*
 * Headline KPIs
 */
$won = $lead->countWon($fromDate, $toDate, 0);
$createdThisPeriod = $lead->fetchList(array('date_start' => $fromDate, 'date_end' => $toDate), 't.datec', 'DESC', 0, 0);
$stageCounts = $lead->countByStage();
$pipelineTotal = 0;
foreach ($stageCounts as $st => $nb) {
	if (!in_array($st, array('won', 'junk', 'dead'), true)) {
		$pipelineTotal += $nb;
	}
}
$conversion = ($createdThisPeriod['total'] > 0 ? round($won['nb'] * 100 / $createdThisPeriod['total'], 1) : 0);
$avgDeal = ($won['nb'] > 0 ? $won['total'] / $won['nb'] : 0);

seefops_page_header(
	$langs->trans('TeamPerformanceMatrix'),
	$langs->trans('PerformanceHelp'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('TeamPerformanceMatrix')),
	), '', 'chart');

print '<div class="seefops-card-row">';
print '<div class="seefops-kpi">'.seefops_icon('user-plus', 20).'<span class="seefops-kpi-label">'.$langs->trans('NewLeadsThisMonth').'</span><span class="seefops-kpi-value">'.$createdThisPeriod['total'].'</span><span class="seefops-quiet">'.$periodLabel.'</span></div>';
print '<div class="seefops-kpi">'.seefops_icon('check-circle', 20).'<span class="seefops-kpi-label">'.$langs->trans('WonDeals').'</span><span class="seefops-kpi-value">'.$won['nb'].'</span></div>';
print '<div class="seefops-kpi">'.seefops_icon('percent', 20).'<span class="seefops-kpi-label">'.$langs->trans('ConversionRate').'</span><span class="seefops-kpi-value">'.$conversion.'%</span></div>';
print '<div class="seefops-kpi">'.seefops_icon('money', 20).'<span class="seefops-kpi-label">'.$langs->trans('AverageRevenue').'</span><span class="seefops-kpi-value">'.price($avgDeal).'</span></div>';
print '<div class="seefops-kpi">'.seefops_icon('funnel', 20).'<span class="seefops-kpi-label">'.$langs->trans('Pipeline').'</span><span class="seefops-kpi-value">'.$pipelineTotal.'</span></div>';
print '</div>';

load_fiche_titre($langs->trans('TeamPerformanceMatrix'), '', 'object_generic');

print '<div class="seefops-toolbar">';
foreach (array('today' => 'Today', 'month' => 'ThisMonth', 'quarter' => 'ThisQuarter', 'year' => 'ThisYear') as $code => $labelKey) {
	$class = ($period === $code ? 'butActionRefused' : 'butAction');
	print '<a class="'.$class.'" href="'.$_SERVER['PHP_SELF'].'?period='.urlencode($code).'">'.$langs->trans($labelKey).'</a>';
}
print '</div>';

/*
 * Per-user matrix: one row per active user with lead activity
 */
$sql = "SELECT u.rowid as userid, u.lastname, u.firstname, u.login,";
$sql .= " COUNT(DISTINCT t.rowid) as total, ";
$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won, ";
$sql .= " SUM(CASE WHEN t.stage_code = 'junk' THEN 1 ELSE 0 END) as junk, ";
$sql .= " SUM(CASE WHEN t.stage_code = 'dead' THEN 1 ELSE 0 END) as dead, ";
$sql .= " SUM(CASE WHEN t.stage_code = 'negotiation' THEN 1 ELSE 0 END) as negotiation, ";
$sql .= " SUM(CASE WHEN t.stage_code NOT IN ('won','junk','dead') THEN 1 ELSE 0 END) as active, ";
$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as revenue";
$sql .= " FROM ".MAIN_DB_PREFIX."user as u";
$sql .= " INNER JOIN ".MAIN_DB_PREFIX."seefops_lead as t ON t.fk_user_owner = u.rowid";
$sql .= " WHERE t.entity IN (".getEntity('seefops_lead').")";
if ($userid > 0) {
	$sql .= " AND u.rowid = ".((int) $userid);
}
$sql .= " GROUP BY u.rowid, u.lastname, u.firstname, u.login";
$sql .= " ORDER BY won DESC, total DESC";

$resql = $db->query($sql);
$matrix = array();
if ($resql) {
	$num = $db->num_rows($resql);
	$i = 0;
	while ($i < $num) {
		$matrix[] = $db->fetch_object($resql);
		$i++;
	}
	$db->free($resql);
}

$totalRow = array('total' => 0, 'won' => 0, 'junk' => 0, 'dead' => 0, 'negotiation' => 0, 'active' => 0, 'revenue' => 0.0);

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('Marketer').'</th>';
print '<th class="right">'.$langs->trans('TotalLeads').'</th>';
print '<th class="right">'.$langs->trans('Pipeline').'</th>';
print '<th class="right">'.$langs->trans('Negotiations').'</th>';
print '<th class="right">'.$langs->trans('Won').'</th>';
print '<th class="right">'.$langs->trans('Junk').'</th>';
print '<th class="right">'.$langs->trans('Dead').'</th>';
print '<th class="right">'.$langs->trans('ConversionRate').'</th>';
print '<th class="right">'.$langs->trans('Revenue').'</th>';
print '<th>'.$langs->trans('Performance').'</th>';
print '</tr>';

if (empty($matrix)) {
	print '<tr><td colspan="10" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

foreach ($matrix as $row) {
	$u = new User($db);
	$u->fetch($row->userid);

	$conv = ($row->total > 0 ? round($row->won * 100 / $row->total, 1) : 0);

	$totalRow['total'] += (int) $row->total;
	$totalRow['won'] += (int) $row->won;
	$totalRow['junk'] += (int) $row->junk;
	$totalRow['dead'] += (int) $row->dead;
	$totalRow['negotiation'] += (int) $row->negotiation;
	$totalRow['active'] += (int) $row->active;
	$totalRow['revenue'] += (float) $row->revenue;

	$barColor = '#2f6fa7';
	if ($conv >= 50) {
		$barColor = '#1d8f3a';
	} elseif ($conv < 15 && $row->total > 5) {
		$barColor = '#b34747';
	}

	print '<tr class="oddeven">';
	print '<td class="nowraponall">'.$u->getNomUrl(-1).'</td>';
	print '<td class="right">'.((int) $row->total).'</td>';
	print '<td class="right">'.((int) $row->active).'</td>';
	print '<td class="right">'.((int) $row->negotiation).'</td>';
	print '<td class="right">'.((int) $row->won).'</td>';
	print '<td class="right">'.((int) $row->junk).'</td>';
	print '<td class="right">'.((int) $row->dead).'</td>';
	print '<td class="right">'.$conv.'%</td>';
	print '<td class="right">'.price((float) $row->revenue).'</td>';
	print '<td><div style="background:#e3e7ed;height:10px;border-radius:5px;min-width:80px;"><div style="background:'.$barColor.';height:10px;border-radius:5px;width:'.$conv.'%;"></div></div></td>';
	print '</tr>';
}

if (!empty($matrix)) {
	$totalConv = ($totalRow['total'] > 0 ? round($totalRow['won'] * 100 / $totalRow['total'], 1) : 0);
	print '<tr class="liste_total">';
	print '<td>'.$langs->trans('TotalLeads').'</td>';
	print '<td class="right">'.$totalRow['total'].'</td>';
	print '<td class="right">'.$totalRow['active'].'</td>';
	print '<td class="right">'.$totalRow['negotiation'].'</td>';
	print '<td class="right">'.$totalRow['won'].'</td>';
	print '<td class="right">'.$totalRow['junk'].'</td>';
	print '<td class="right">'.$totalRow['dead'].'</td>';
	print '<td class="right">'.$totalConv.'%</td>';
	print '<td class="right">'.price($totalRow['revenue']).'</td>';
	print '<td></td>';
	print '</tr>';
}

print '</table>';
print '</div>';

/*
 * Pipeline distribution for the period
 */
load_fiche_titre($langs->trans('Pipeline'), '', 'object_generic');

$stageLabels = SeefopsLead::getStages();
$maxStage = max(array_merge(array(1), array_values($stageCounts)));

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre"><th>'.$langs->trans('Stage').'</th><th class="right">'.$langs->trans('TotalLeads').'</th><th>'.$langs->trans('Share').'</th></tr>';
foreach ($stageLabels as $code => $label) {
	$nb = isset($stageCounts[$code]) ? $stageCounts[$code] : 0;
	$pct = round($nb * 100 / $maxStage);
	print '<tr class="oddeven">';
	print '<td>'.dol_escape_htmltag($label).'</td>';
	print '<td class="right">'.$nb.'</td>';
	print '<td><div style="background:#e3e7ed;height:10px;border-radius:5px;"><div style="background:#2f6fa7;height:10px;border-radius:5px;width:'.$pct.'%;"></div></div></td>';
	print '</tr>';
}
print '</table>';
print '</div>';

seefops_page_close();

llxFooter();
$db->close();
