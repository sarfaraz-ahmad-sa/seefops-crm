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
 * SEEF Ops Lead Engine — today's work list (follow-ups and meetings).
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
if (!$user->hasRight('seefops', 'lead', 'read') && !$user->hasRight('seefops', 'leadall', 'read')) {
	accessforbidden();
}

$canReadAll = (bool) $user->hasRight('seefops', 'leadall', 'read');
$canWrite = (bool) $user->hasRight('seefops', 'lead', 'write');

$action = GETPOST('action', 'aZ09');
$scope = GETPOST('scope', 'aZ09');
if (empty($scope)) {
	$scope = $canReadAll ? 'team' : 'mine';
}

$lead = new SeefopsLead($db);

if ($action === 'movestage' && $canWrite) {
	$id = GETPOSTINT('id');
	$targetStage = GETPOST('targetstage', 'alphanohtml');
	$victim = new SeefopsLead($db);
	if ($victim->fetch($id) > 0 && $victim->setStage($user, $targetStage) > 0) {
		setEventMessages($langs->trans('Saved'), null, 'mesgs');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?scope='.urlencode($scope));
	exit;
}

$title = $langs->trans('SEEFOpsTodaysWork');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-todayswork');
seefops_page_open();

$form = new Form($db);

$ownerId = ($scope === 'team' && $canReadAll) ? 0 : $user->id;

$stageLabels = SeefopsLead::getStages();
$sourceLabels = SeefopsLead::getDictionary('source');
$outcomeLabels = SeefopsLead::getDictionary('outcome');

$today = $lead->fetchList(array('filter' => 'today', 'owner' => $ownerId), 't.date_next_followup', 'ASC', 0, 0);
$overdue = $lead->fetchList(array('filter' => 'overdue', 'owner' => $ownerId), 't.date_next_followup', 'ASC', 0, 0);
$stale = $lead->fetchList(array('filter' => 'stale', 'owner' => $ownerId), 't.date_last_followup', 'ASC', 0, 0);

$headActions = '<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsTodaysWork'),
	dol_print_date(dol_now(), 'day').'  |  '.$langs->trans($scope === 'mine' ? 'MyPipeline' : 'AllUsers'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('SEEFOpsTodaysWork')),
	),
	$headActions, 'clock');

print '<div class="seefops-card-row">';
seefops_kpi_card($langs->trans('TodaysFollowUps'), (string) $today['total'], $langs->trans('PlannedForToday'), 'info');
seefops_kpi_card($langs->trans('OverdueFollowUps'), (string) $overdue['total'], $langs->trans('NeedsAttention'), $overdue['total'] > 0 ? 'bad' : 'good');
seefops_kpi_card($langs->trans('StaleLeads'), (string) $stale['total'], $langs->trans('NoActivityRecently'), $stale['total'] > 0 ? 'warn' : 'good');
print '</div>';

if ($canReadAll) {
	seefops_toolbar_open();
	print '<div class="seefops-field"><span class="seefops-field-label">'.$langs->trans('Scope').'</span><span>';
	print '<a class="seefops-chip'.($scope === 'team' ? ' is-on' : '').'" href="'.$_SERVER['PHP_SELF'].'?scope=team">'.$langs->trans('AllUsers').'</a> ';
	print '<a class="seefops-chip'.($scope === 'mine' ? ' is-on' : '').'" href="'.$_SERVER['PHP_SELF'].'?scope=mine">'.$langs->trans('AssignedTo').' '.$user->getFullName($langs).'</a>';
	print '</span></div>';
	seefops_toolbar_close();
}

/**
 * Render one worklist table
 *
 * @param string $sectionTitle Title
 * @param array  $items        Rows
 * @param array  $stageLabels  Stage labels
 * @param array  $outcomeLabels Outcome labels
 * @param User   $user         Current user
 * @param bool   $canWrite     Write permission
 * @param string $dateField    Date column to show
 * @return void
 */
function seefops_render_worklist($sectionTitle, $items, $stageLabels, $outcomeLabels, $user, $canWrite, $dateField = 'date_next_followup')
{
	global $langs, $db;

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre"><td colspan="7">'.$sectionTitle.'</td></tr>';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('LeadName').'</th>';
	print '<th>'.$langs->trans('Phone').'</th>';
	print '<th>'.$langs->trans('LeadBySource').'</th>';
	print '<th>'.$langs->trans('Stage').'</th>';
	print '<th>'.$langs->trans('Outcome').'</th>';
	print '<th>'.($dateField === 'date_next_followup' ? $langs->trans('NextFollowUp') : $langs->trans('LastFollowUp')).'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	if (empty($items)) {
		print '<tr><td colspan="7" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
	}

	foreach ($items as $item) {
		$url = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $item->rowid);
		$dateValue = ($dateField === 'date_next_followup' ? $item->date_next_followup : $item->date_last_followup);

		print '<tr class="oddeven">';
		print '<td class="nowraponall"><a href="'.dol_escape_htmltag($url).'">'.dol_escape_htmltag($item->name).'</a> <span class="seefops-quiet">'.dol_escape_htmltag($item->ref).'</span></td>';
		print '<td class="nowraponall">'.dol_escape_htmltag((string) $item->phone).'</td>';
		print '<td class="nowraponall">'.dol_escape_htmltag(isset($sourceLabels[$item->source_code]) ? $sourceLabels[$item->source_code] : '').'</td>';
		print '<td class="nowraponall"><span class="seefops-badge seefops-badge-new">'.dol_escape_htmltag(isset($stageLabels[$item->stage_code]) ? $stageLabels[$item->stage_code] : $item->stage_code).'</span></td>';
		print '<td class="nowraponall">'.dol_escape_htmltag(isset($outcomeLabels[$item->outcome_code]) ? $outcomeLabels[$item->outcome_code] : '').'</td>';
		print '<td class="nowraponall">'.($dateValue ? dol_print_date($dateValue, 'day') : '-').'</td>';

		print '<td class="right nowraponall">';
		print '<a class="butAction" href="'.dol_escape_htmltag($url).'&action=addresponse&token='.newToken().'">'.$langs->trans('LeadResponse').'</a>';
		if ($canWrite) {
			print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'" style="display:inline-block;margin-left:4px;">';
			print '<input type="hidden" name="token" value="'.newToken().'">';
			print '<input type="hidden" name="action" value="movestage">';
			print '<input type="hidden" name="id" value="'.((int) $item->rowid).'">';
			print '<select name="targetstage" class="flat">';
			foreach ($stageLabels as $code => $label) {
				$selected = ($code === $item->stage_code) ? ' selected' : '';
				print '<option value="'.dol_escape_htmltag($code).'"'.$selected.'>'.dol_escape_htmltag($label).'</option>';
			}
			print '</select> ';
			print '<input type="submit" class="button" value="'.$langs->trans('StageMove').'">';
			print '</form>';
		}
		print '</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
}

print load_fiche_titre($langs->trans('TodaysFollowUps'), '', 'object_generic');
seefops_render_worklist($langs->trans('TodaysFollowUps'), $today['items'], $stageLabels, $outcomeLabels, $user, $canWrite, 'date_next_followup');

print load_fiche_titre($langs->trans('OverdueFollowUps'), '', 'object_generic');
seefops_render_worklist($langs->trans('OverdueFollowUps'), $overdue['items'], $stageLabels, $outcomeLabels, $user, $canWrite, 'date_next_followup');

print load_fiche_titre($langs->trans('StaleLeads'), '', 'object_generic');
seefops_render_worklist($langs->trans('StaleLeads'), $stale['items'], $stageLabels, $outcomeLabels, $user, $canWrite, 'date_last_followup');

seefops_page_close();

llxFooter();
$db->close();
