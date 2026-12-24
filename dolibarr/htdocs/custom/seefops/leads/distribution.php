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
 * SEEF Ops Lead Engine — lead distribution and load balancing.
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
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'lead', 'assign')) {
	accessforbidden();
}

$action = GETPOST('action', 'aZ09');
$mode = GETPOST('mode', 'aZ09');
if (empty($mode)) {
	$mode = getDolGlobalString('SEEFOPS_DISTRIBUTION_MODE', 'manual');
}

$lead = new SeefopsLead($db);

/*
 * Actions
 */
if ($action === 'autodistribute') {
	$candidates = GETPOST('candidates', 'array');
	$candidateIds = array();
	if (is_array($candidates)) {
		foreach ($candidates as $uid) {
			$candidateIds[] = (int) $uid;
		}
	}

	$dryRun = (GETPOST('dryrun', 'aZ09') === 'yes');
	$scope = GETPOST('atlscope', 'aZ09');
	if (empty($scope)) {
		$scope = 'unassigned';
	}

	$filters = array();
	if ($scope === 'unassigned') {
		$filters['owner'] = -1;
	} elseif ($scope === 'stale') {
		$filters['filter'] = 'stale';
	}

	// Routing is a global operation, so the location scope is intentionally bypassed here
	$lead->locationScopeDisabled = true;

	$outcome = $lead->runAutoDistribution($user, $filters, $mode, $dryRun);

	$message = $langs->trans('DistributionRunSummary', $outcome['assigned'], $outcome['skipped'], $outcome['noCandidate']);

	if ($dryRun) {
		$message = $langs->trans('DistributionDryRunSummary', $outcome['assigned'], $outcome['skipped'], $outcome['noCandidate']);
	}

	setEventMessages($message, null, ($outcome['noCandidate'] > 0 ? 'warnings' : 'mesgs'));

	// Keep the per-lead outcome for the operator
	$_SESSION['seefops_distribution_details'] = array_slice($outcome['details'], 0, 100);
	$_SESSION['seefops_distribution_dryrun'] = $dryRun;

	header('Location: '.$_SERVER['PHP_SELF'].'?mode='.urlencode($mode));
	exit;
}

if ($action === 'savemode') {
	dolibarr_set_const($db, 'SEEFOPS_DISTRIBUTION_MODE', $mode, 'chaine', 0, '', $conf->entity);
	setEventMessages($langs->trans('SetupSaved'), null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF']);
	exit;
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsDistribution');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-distribution');
seefops_page_open();

$form = new Form($db);

$ownerLoad = $lead->countByOwner('active');
$stageLabels = SeefopsLead::getStages();

$nbUnassigned = 0;
$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX."seefops_lead as t";
$sql .= " WHERE t.entity IN (".getEntity('seefops_lead').") AND (t.fk_user_owner IS NULL OR t.fk_user_owner = 0)";
$sql .= " AND t.stage_code NOT IN ('won','junk','dead')";
$resql = $db->query($sql);
if ($resql) {
	$obj = $db->fetch_object($resql);
	$nbUnassigned = (int) $obj->nb;
	$db->free($resql);
}

$modeLabelKeys = array(
	'roundrobin' => 'DistributionModeRoundRobin',
	'loadbalance' => 'DistributionModeLoadBalance',
	'dailylimit' => 'DistributionModeDailyLimit',
	'manual' => 'DistributionModeManual',
);
$modeLabel = $langs->trans(isset($modeLabelKeys[$mode]) ? $modeLabelKeys[$mode] : 'DistributionModeManual');

$headActions = '<a href="'.dol_buildpath('/seefops/admin/rules.php', 1).'">'.$langs->trans('RoutingRules').'</a>';
$headActions .= '<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsDistribution'),
	$langs->trans('DistributionHelp'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('SEEFOpsDistribution')),
	),
	$headActions, 'shuffle');

print '<div class="seefops-card-row">';
seefops_kpi_card($langs->trans('UnassignedLeads'), (string) $nbUnassigned, $langs->trans('WaitingForAnOwner'), $nbUnassigned > 0 ? 'warn' : 'good');
seefops_kpi_card($langs->trans('Marketer'), (string) count($ownerLoad), $langs->trans('WithActiveLeads'), 'info');
seefops_kpi_card($langs->trans('DistributionMode'), $modeLabel, $langs->trans('DefaultStrategy'), 'neutral');
print '</div>';

/*
 * Automatic distribution
 */
print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="autodistribute">';

print '<table class="border centpercent">';
print '<tr class="liste_titre"><td colspan="2">'.$langs->trans('RunDistribution').'</td></tr>';

print '<tr><td class="titlefield">'.$langs->trans('RoutingStrategy').'</td><td>';
print '<select name="mode" class="flat">';
foreach (array('roundrobin' => 'DistributionModeRoundRobin', 'loadbalance' => 'DistributionModeLoadBalance', 'dailylimit' => 'DistributionModeDailyLimit') as $code => $labelKey) {
	print '<option value="'.$code.'"'.($mode === $code ? ' selected' : '').'>'.$langs->trans($labelKey).'</option>';
}
print '</select>';
print ' <a class="seefops-chip" href="'.dol_buildpath('/seefops/admin/rules.php', 1).'">'.$langs->trans('SEEFOpsRules').'</a>';
print '</td></tr>';

print '<tr><td>'.$langs->trans('LeadsToProcess').'</td><td>';
print '<select name="atlscope" class="flat">';
foreach (array('unassigned' => 'OnlyUnassigned', 'stale' => 'OnlyStale', 'all' => 'AllOpenLeads') as $code => $labelKey) {
	print '<option value="'.$code.'">'.$langs->trans($labelKey).'</option>';
}
print '</select>';
print '</td></tr>';

print '<tr><td>'.$langs->trans('DryRun').'</td><td>';
print '<label><input type="checkbox" name="dryrun" value="yes"> '.$langs->trans('DryRunHelp').'</label>';
print '</td></tr>';

print '<tr><td></td><td><input type="submit" class="button" value="'.$langs->trans('RunDistribution').'"></td></tr>';
print '</table>';
print '</form>';

/*
 * Outcome of the last run, kept in session so a redirect does not lose it
 */
if (!empty($_SESSION['seefops_distribution_details'])) {
	$details = $_SESSION['seefops_distribution_details'];
	$wasDryRun = !empty($_SESSION['seefops_distribution_dryrun']);

	unset($_SESSION['seefops_distribution_details']);
	unset($_SESSION['seefops_distribution_dryrun']);

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('LastRunDetails').'</span>';
	print ($wasDryRun ? '<span class="seefops-badge seefops-badge-dup">'.$langs->trans('DryRun').'</span>' : '');
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('SEEFOpsLead').'</th>';
	print '<th>'.$langs->trans('Rule').'</th>';
	print '<th>'.$langs->trans('AssignTo').'</th>';
	print '<th>'.$langs->trans('Outcome').'</th>';
	print '</tr>';

	foreach ($details as $detail) {
		$targetUser = new User($db);
		$targetTxt = '-';
		if (!empty($detail['target']) && $targetUser->fetch((int) $detail['target']) > 0) {
			$targetTxt = $targetUser->getNomUrl(-1);
		}

		$leadUrl = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $detail['lead']);

		print '<tr class="oddeven">';
		print '<td class="nowraponall"><a href="'.dol_escape_htmltag($leadUrl).'">'.dol_escape_htmltag($detail['ref']).'</a></td>';
		print '<td>'.(!empty($detail['rule']) ? dol_escape_htmltag($detail['rule']) : '<span class="opacitymedium">-</span>').'</td>';
		print '<td class="nowraponall">'.$targetTxt.'</td>';
		print '<td>'.dol_escape_htmltag($detail['outcome']).'</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';
}

/*
 * Load per marketer
 */
load_fiche_titre($langs->trans('Marketer').' - '.$langs->trans('Pipeline'), '', 'object_generic');

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('Marketer').'</th>';
print '<th class="right">'.$langs->trans('Pipeline').'</th>';
print '<th class="right">'.$langs->trans('Share').'</th>';
print '<th>'.$langs->trans('LoadBar').'</th>';
print '</tr>';

$totalLoad = array_sum($ownerLoad);
if (empty($ownerLoad)) {
	print '<tr><td colspan="4" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

arsort($ownerLoad);
foreach ($ownerLoad as $uid => $nb) {
	$u = new User($db);
	if ($u->fetch($uid) <= 0) {
		continue;
	}
	$pct = ($totalLoad > 0 ? round($nb * 100 / $totalLoad, 1) : 0);

	print '<tr class="oddeven">';
	print '<td class="nowraponall">'.$u->getNomUrl(-1).'</td>';
	print '<td class="right">'.$nb.'</td>';
	print '<td class="right">'.$pct.'%</td>';
	print '<td><div style="background:#e3e7ed;height:10px;border-radius:5px;"><div style="background:#2f6fa7;height:10px;border-radius:5px;width:'.$pct.'%;"></div></div></td>';
	print '</tr>';
}
print '</table>';
print '</div>';

/*
 * Recent distribution history
 */
load_fiche_titre($langs->trans('DistributionHistory'), '', 'object_generic');

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('Date').'</th>';
print '<th>'.$langs->trans('SEEFOpsLead').'</th>';
print '<th>'.$langs->trans('DistributedFrom').'</th>';
print '<th>'.$langs->trans('DistributedTo').'</th>';
print '<th>'.$langs->trans('DistributionMode').'</th>';
print '<th>'.$langs->trans('DistributionReason').'</th>';
print '</tr>';

$sql = "SELECT d.rowid, d.fk_lead, d.fk_user_from, d.fk_user_to, d.mode, d.reason, d.datec";
$sql .= " FROM ".MAIN_DB_PREFIX."seefops_distribution as d";
$sql .= " WHERE d.entity IN (".getEntity('seefops_lead').")";
$sql .= " ORDER BY d.datec DESC";
$sql .= " LIMIT 50";

$resql = $db->query($sql);
$rows = array();
if ($resql) {
	$num = $db->num_rows($resql);
	$i = 0;
	while ($i < $num) {
		$rows[] = $db->fetch_object($resql);
		$i++;
	}
	$db->free($resql);
}

if (empty($rows)) {
	print '<tr><td colspan="6" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

foreach ($rows as $row) {
	$fromUser = new User($db);
	$toUser = new User($db);
	$fromTxt = $fromUser->fetch($row->fk_user_from) > 0 ? $fromUser->getNomUrl(-1) : '-';
	$toTxt = $toUser->fetch($row->fk_user_to) > 0 ? $toUser->getNomUrl(-1) : '-';

	$leadUrl = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $row->fk_lead);

	print '<tr class="oddeven">';
	print '<td class="nowraponall">'.dol_print_date($db->jdate($row->datec), 'dayhour').'</td>';
	print '<td class="nowraponall"><a href="'.dol_escape_htmltag($leadUrl).'">#'.((int) $row->fk_lead).'</a></td>';
	print '<td class="nowraponall">'.$fromTxt.'</td>';
	print '<td class="nowraponall">'.$toTxt.'</td>';
	print '<td>'.dol_escape_htmltag($row->mode).'</td>';
	print '<td>'.dol_escape_htmltag((string) $row->reason).'</td>';
	print '</tr>';
}

print '</table>';
print '</div>';

seefops_page_close();

llxFooter();
$db->close();
