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
 * SEEF Ops Lead Engine — lead data bank and duplicate review.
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
dol_include_once('/seefops/class/seefopsacl.class.php');

$langs->loadLangs(array('seefops@seefops', 'companies'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'leadall', 'read')) {
	accessforbidden();
}

$acl = new SeefopsAcl($db);
$canWrite = (bool) $user->hasRight('seefops', 'lead', 'write');
$canDelete = (bool) $user->hasRight('seefops', 'lead', 'delete');

$action = GETPOST('action', 'aZ09');
$filter = GETPOST('filter', 'aZ09');
if (empty($filter)) {
	$filter = 'all';
}

$source = GETPOST('source', 'alphanohtml');
$campaign = GETPOST('campaign', 'alphanohtml');
$project = GETPOST('project', 'alphanohtml');
$stage = GETPOST('stage', 'alphanohtml');
$outcome = GETPOST('outcome', 'alphanohtml');
$search = GETPOST('search', 'alphanohtml');

$limit = GETPOSTINT('limit');
if ($limit <= 0) {
	$limit = 50;
}
$page = GETPOSTINT('page');
if ($page <= 0) {
	$page = 1;
}
$offset = ($page - 1) * $limit;

$lead = new SeefopsLead($db);

/*
 * Actions
 */
if ($action === 'refreshduplicates' && $canWrite) {
	$nb = $lead->refreshDuplicates((int) getDolGlobalString('SEEFOPS_RECENT_DAYS', '2'), 1);
	if ($nb >= 0) {
		setEventMessages($langs->trans('DuplicatesFound').': '.$nb, null, 'mesgs');
	} else {
		setEventMessages($lead->error, null, 'errors');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?filter=duplicates');
	exit;
}

if ($action === 'deleteselected' && $canDelete) {
	$toselect = GETPOST('toselect', 'array');
	$nb = 0;
	if (is_array($toselect)) {
		foreach ($toselect as $leadId) {
			$victim = new SeefopsLead($db);
			if ($victim->fetch((int) $leadId) > 0 && $victim->delete($user) > 0) {
				$nb++;
			}
		}
	}
	setEventMessages($langs->trans('Deleted').' ('.$nb.')', null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?filter='.urlencode($filter));
	exit;
}

/*
 * View
 */
$title = ($filter === 'duplicates') ? $langs->trans('SEEFOpsDuplicates') : $langs->trans('SEEFOpsDataBank');

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-lead-databank');
seefops_page_open();

$form = new Form($db);

$filterDef = array();
if ($filter === 'duplicates') {
	$filterDef['filter'] = 'duplicates';
} elseif ($filter === 'stale') {
	$filterDef['filter'] = 'stale';
} elseif ($filter === 'unassigned') {
	$filterDef['owner'] = -1;
}

$stageCounts = $lead->countByStage();
$sourceLabels = SeefopsLead::getDictionary('source');
$campaignLabels = SeefopsLead::getDictionary('campaign');
$outcomeLabels = SeefopsLead::getDictionary('outcome');
$projectLabels = SeefopsLead::getDictionary('project');
$stageLabels = SeefopsLead::getStages();

// KPI row: data bank health
$total = array_sum($stageCounts);
$prevResult = $lead->fetchList(array_merge($filterDef, array('filter' => 'duplicates')), 't.datec', 'DESC', 0, 0);
$nbDuplicates = $prevResult['total'];
$ownerLoad = $lead->countByOwner('all');
$nbUnassigned = 0;
$sqlUnassigned = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX."seefops_lead as t";
$sqlUnassigned .= " WHERE t.entity IN (".getEntity('seefops_lead').") AND (t.fk_user_owner IS NULL OR t.fk_user_owner = 0)";
$sqlUnassigned .= $acl->locationWhere($user, 't', 'location_code');
$resql = $db->query($sqlUnassigned);
if ($resql) {
	$obj = $db->fetch_object($resql);
	$nbUnassigned = (int) $obj->nb;
	$db->free($resql);
}

$headActions = '<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';
$headActions .= '<a href="'.$_SERVER['PHP_SELF'].'?action=refreshduplicates&token='.newToken().'">'.$langs->trans('RecheckDuplicates').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsDataBank'),
	$langs->trans('DataBankHelp'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('SEEFOpsPipeline'), 'url' => dol_buildpath('/seefops/leads/list.php', 1)),
		array('label' => $langs->trans('SEEFOpsDataBank')),
	),
	$headActions, 'database');

print '<div class="seefops-card-row">';
seefops_kpi_card($langs->trans('TotalLeads'), (string) $total, $langs->trans('LeadsCaptured'), 'info');
seefops_kpi_card($langs->trans('DuplicateLeads'), (string) $nbDuplicates, $langs->trans('DuplicateLeadsHelp'), $nbDuplicates > 0 ? 'warn' : 'good');
seefops_kpi_card($langs->trans('UnassignedLeads'), (string) $nbUnassigned, $langs->trans('UnassignedLeadsHelp'), $nbUnassigned > 0 ? 'warn' : 'good');
print '<div class="seefops-kpi">'.seefops_icon('user', 20).'<span class="seefops-kpi-label">'.$langs->trans('Marketer').'</span><span class="seefops-kpi-value">'.count($ownerLoad).'</span></div>';
print '</div>';

load_fiche_titre($title, '', 'object_company');

print '<div class="seefops-toolbar">';
print '<a class="butAction'.($filter === 'all' ? ' butActionRefused' : '').'" href="'.$_SERVER['PHP_SELF'].'">'.$langs->trans('AllSources').'</a>';
print '<a class="butAction'.($filter === 'duplicates' ? ' butActionRefused' : '').'" href="'.$_SERVER['PHP_SELF'].'?filter=duplicates">'.$langs->trans('SEEFOpsDuplicates').'</a>';
print '<a class="butAction'.($filter === 'stale' ? ' butActionRefused' : '').'" href="'.$_SERVER['PHP_SELF'].'?filter=stale">'.$langs->trans('StaleLeads').'</a>';
if ($canWrite) {
	print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?action=refreshduplicates&token='.newToken().'">'.$langs->trans('FlagDuplicates').'</a>';
}
print '<a class="butAction" href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';
print '</div>';

// Filters
print '<div class="div-table-responsive-no-min">';
print '<form method="GET" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="filter" value="'.dol_escape_htmltag($filter).'">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre"><td colspan="4">'.$langs->trans('FilterAndSegment').'</td></tr>';
print '<tr><td class="titlefield">'.$langs->trans('LeadByStatus').'</td><td>'.$form->selectarray('stage', $stageLabels, $stage, 1).'</td>';
print '<td>'.$langs->trans('LeadBySource').'</td><td>'.$form->selectarray('source', $sourceLabels, $source, 1).'</td></tr>';
print '<tr><td>'.$langs->trans('LeadByCampaign').'</td><td>'.$form->selectarray('campaign', $campaignLabels, $campaign, 1).'</td>';
print '<td>'.$langs->trans('LeadByProject').'</td><td>'.$form->selectarray('project', $projectLabels, $project, 1).'</td></tr>';
print '<tr><td>'.$langs->trans('Search').'</td><td><input type="text" class="flat minwidth200" name="search" value="'.dol_escape_htmltag($search).'"></td>';
print '<td></td><td class="right"><input type="submit" class="button" value="'.$langs->trans('Filter').'"> <a class="button" href="'.$_SERVER['PHP_SELF'].'?filter='.urlencode($filter).'">'.$langs->trans('Reset').'</a></td></tr>';
print '</table>';
print '</form>';
print '</div>';

$filters = array_merge($filterDef, array(
	'stage' => $stage,
	'source' => $source,
	'campaign' => $campaign,
	'project' => $project,
	'outcome' => $outcome,
	'search' => $search,
));

$result = $lead->fetchList($filters, 't.datec', 'DESC', $limit, $offset);
$items = $result['items'];
$totalFound = $result['total'];

print '</br>';
print '<div class="seefops-toolbar">';
print '<span class="seefops-quiet">'.$totalFound.' '.$langs->trans('LeadsFound').'</span>';
print '</div>';

print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="filter" value="'.dol_escape_htmltag($filter).'">';
print '<div class="seefops-toolbar">';
print '<button type="button" class="butAction" onclick="jQuery(\'.seefops-leadcheck\').prop(\'checked\', true); return false;">'.$langs->trans('SelectAll').'</button>';
print '<button type="button" class="butAction" onclick="jQuery(\'.seefops-leadcheck\').prop(\'checked\', false); return false;">'.$langs->trans('Deselect').'</button>';
if ($canDelete) {
	print '<button type="submit" class="butActionDelete" name="action" value="deleteselected">'.$langs->trans('Delete').'</button>';
}
print '</div>';

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th width="20"></th>';
print '<th>'.$langs->trans('LeadName').'</th>';
print '<th>'.$langs->trans('Phone').'</th>';
print '<th>'.$langs->trans('DateAdded').'</th>';
print '<th>'.$langs->trans('NextFollowUp').'</th>';
print '<th>'.$langs->trans('LastFollowUp').'</th>';
print '<th>'.$langs->trans('LeadBySource').'</th>';
print '<th>'.$langs->trans('LeadByCampaign').'</th>';
print '<th>'.$langs->trans('Stage').'</th>';
print '<th>'.$langs->trans('Outcome').'</th>';
print '<th>'.$langs->trans('AssignedTo').'</th>';
print '<th>'.$langs->trans('DuplicateOf').'</th>';
print '</tr>';

if (empty($items)) {
	print '<tr><td colspan="12" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

$now = dol_now();
$staleDays = (int) getDolGlobalString('SEEFOPS_STALE_DAYS', '3');

foreach ($items as $item) {
	$url = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $item->rowid);

	print '<tr class="oddeven">';
	print '<td><input type="checkbox" class="seefops-leadcheck" name="toselect[]" value="'.((int) $item->rowid).'"></td>';
	print '<td class="nowraponall"><a href="'.dol_escape_htmltag($url).'">'.dol_escape_htmltag($item->name).'</a> <span class="seefops-quiet">'.dol_escape_htmltag($item->ref).'</span></td>';
	print '<td class="nowraponall">'.dol_escape_htmltag((string) $item->phone).'</td>';
	print '<td class="nowraponall">'.dol_print_date($item->datec, 'day').'</td>';
	print '<td class="nowraponall">'.($item->date_next_followup ? dol_print_date($item->date_next_followup, 'day') : '-').'</td>';
	print '<td class="nowraponall">'.($item->date_last_followup ? dol_print_date($item->date_last_followup, 'day') : '-').'</td>';
	print '<td class="nowraponall">'.dol_escape_htmltag(isset($sourceLabels[$item->source_code]) ? $sourceLabels[$item->source_code] : '').'</td>';
	print '<td class="nowraponall">'.dol_escape_htmltag(isset($campaignLabels[$item->campaign_code]) ? $campaignLabels[$item->campaign_code] : '').'</td>';
	print '<td class="nowraponall"><span class="seefops-badge seefops-badge-new">'.dol_escape_htmltag(isset($stageLabels[$item->stage_code]) ? $stageLabels[$item->stage_code] : $item->stage_code).'</span></td>';
	print '<td class="nowraponall">'.dol_escape_htmltag(isset($outcomeLabels[$item->outcome_code]) ? $outcomeLabels[$item->outcome_code] : '').'</td>';

	$ownerUser = new User($db);
	if ($item->fk_user_owner && $ownerUser->fetch($item->fk_user_owner) > 0) {
		print '<td class="nowraponall">'.$ownerUser->getNomUrl(-1).'</td>';
	} else {
		print '<td class="opacitymedium">'.$langs->trans('Unassigned').'</td>';
	}

	if ($item->is_duplicate) {
		$masterUrl = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $item->fk_lead_duplicate_of);
		print '<td class="nowraponall"><a href="'.dol_escape_htmltag($masterUrl).'">#'.((int) $item->fk_lead_duplicate_of).'</a></td>';
	} else {
		print '<td class="opacitymedium">'.$langs->trans('NoDuplicate').'</td>';
	}

	print '</tr>';
}

print '</table>';
print '</div>';
print '</form>';

$nbPages = ($limit > 0 ? (int) ceil($totalFound / $limit) : 1);
if ($nbPages > 1) {
	$query = $_GET;
	print '<div class="center">';
	for ($i = 1; $i <= $nbPages; $i++) {
		$query['page'] = $i;
		$class = ($i === $page ? 'butAction' : 'butActionRefused');
		print '<a class="'.$class.'" href="'.dol_escape_htmltag($_SERVER['PHP_SELF'].'?'.http_build_query($query)).'">'.$i.'</a> ';
		if ($i > 20 && $i < $nbPages - 1) {
			print '... ';
			$i = $nbPages - 1;
		}
	}
	print '</div>';
}

seefops_page_close();

llxFooter();
$db->close();
