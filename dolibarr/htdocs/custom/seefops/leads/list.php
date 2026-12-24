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
 * SEEF Ops Lead Engine — pipeline screen.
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
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');
dol_include_once('/seefops/class/seefopsacl.class.php');

$langs->loadLangs(array('seefops@seefops', 'companies'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'lead', 'read') && !$user->hasRight('seefops', 'leadall', 'read')) {
	accessforbidden();
}

$canWrite = (bool) $user->hasRight('seefops', 'lead', 'write');
$canAssign = (bool) $user->hasRight('seefops', 'lead', 'assign');
$canReadAll = (bool) $user->hasRight('seefops', 'leadall', 'read');

$action = GETPOST('action', 'aZ09');
$massaction = GETPOST('massaction', 'aZ09');
$socid = GETPOSTINT('socid');

$stage = GETPOST('stage', 'alphanohtml');
$source = GETPOST('source', 'alphanohtml');
$locationFilter = GETPOST('location', 'alphanohtml');
$campaign = GETPOST('campaign', 'alphanohtml');
$project = GETPOST('project', 'alphanohtml');
$outcome = GETPOST('outcome', 'alphanohtml');
$ownerFilter = GETPOSTINT('owner');
$search = GETPOST('search', 'alphanohtml');
$datestart = GETPOST('datestart', 'alphanohtml');
$dateend = GETPOST('dateend', 'alphanohtml');

$sortfield = GETPOST('sortfield', 'aZ09comma');
$sortorder = GETPOST('sortorder', 'aZ09comma');
if (empty($sortfield)) {
	$sortfield = 't.datec';
}
if (empty($sortorder)) {
	$sortorder = 'DESC';
}

$limit = GETPOSTINT('limit');
if ($limit <= 0) {
	$limit = (int) getDolGlobalString('SEEFOPS_PAGE_SIZE', '25');
}
$page = GETPOSTINT('page');
if ($page <= 0) {
	$page = 1;
}
$offset = ($page - 1) * $limit;

/*
 * Actions
 */
if ($action === 'refreshduplicates' && $canReadAll) {
	$lead = new SeefopsLead($db);
	$nb = $lead->refreshDuplicates((int) getDolGlobalString('SEEFOPS_RECENT_DAYS', '2'), 1);
	if ($nb >= 0) {
		setEventMessages($langs->trans('DuplicatesFound').': '.$nb, null, 'mesgs');
	} else {
		setEventMessages($lead->error, null, 'errors');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?'.http_build_query(array_filter(array(
		'stage' => $stage, 'source' => $source, 'campaign' => $campaign,
		'project' => $project, 'outcome' => $outcome,
	))));
	exit;
}

if ($action === 'movestage' && $canWrite) {
	$id = GETPOSTINT('id');
	$targetStage = GETPOST('targetstage', 'alphanohtml');
	$lead = new SeefopsLead($db);
	if ($lead->fetch($id) > 0) {
		if ($lead->setStage($user, $targetStage) > 0) {
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($lead->error, null, 'errors');
		}
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?'.http_build_query(array_filter(array(
		'stage' => $stage, 'source' => $source, 'campaign' => $campaign,
		'project' => $project, 'outcome' => $outcome, 'page' => $page,
	))));
	exit;
}

if ($action === 'assign' && $canAssign) {
	$id = GETPOSTINT('id');
	$targetUser = GETPOSTINT('targetuser');
	$lead = new SeefopsLead($db);
	if ($lead->fetch($id) > 0 && $targetUser > 0) {
		if ($lead->assignTo($user, $targetUser, 'manual') > 0) {
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($lead->error, null, 'errors');
		}
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?'.http_build_query(array_filter(array(
		'stage' => $stage, 'source' => $source, 'campaign' => $campaign,
		'project' => $project, 'outcome' => $outcome, 'page' => $page,
	))));
	exit;
}

if ($massaction === 'assign' && $canAssign) {
	$targetUser = GETPOSTINT('massactiontargetuser');
	$toselect = GETPOST('toselect', 'array');
	$nb = 0;
	if ($targetUser > 0 && is_array($toselect)) {
		foreach ($toselect as $leadId) {
			$lead = new SeefopsLead($db);
			if ($lead->fetch((int) $leadId) > 0) {
				if ($lead->assignTo($user, $targetUser, 'manual') > 0) {
					$nb++;
				}
			}
		}
	}
	setEventMessages($langs->trans('Saved').' ('.$nb.')', null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?'.http_build_query(array_filter(array('stage' => $stage))));
	exit;
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsPipeline');
if ($stage) {
	$stageLabels = SeefopsLead::getStages();
	$title = isset($stageLabels[$stage]) ? $stageLabels[$stage] : $title;
}

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-lead-list');
seefops_page_open();

$form = new Form($db);

$lead = new SeefopsLead($db);

$stageCounts = $lead->countByStage($canReadAll ? 0 : $user->id);
$stageLabels = SeefopsLead::getStages();
$sourceLabels = SeefopsLead::getDictionary('source');
$acl = new SeefopsAcl($db);
$locationLabels = $acl->getLocations();
$campaignLabels = SeefopsLead::getDictionary('campaign');
$outcomeLabels = SeefopsLead::getDictionary('outcome');
$projectLabels = SeefopsLead::getDictionary('project');

$totalActive = 0;
foreach ($stageCounts as $st => $nb) {
	if (!in_array($st, array('won', 'junk', 'dead'), true)) {
		$totalActive += $nb;
	}
}
$nbWon = isset($stageCounts['won']) ? $stageCounts['won'] : 0;

$headActions = '';
if ($canWrite) {
	$headActions .= '<a class="butActionNew" href="'.dol_buildpath('/seefops/leads/card.php', 1).'?action=create'.($socid ? '&socid='.((int) $socid) : '').'&token='.newToken().'">'.$langs->trans('AddNewLead').'</a>';
}
if ($canReadAll) {
	$headActions .= '<a href="'.$_SERVER['PHP_SELF'].'?action=refreshduplicates&token='.newToken().'">'.$langs->trans('FlagDuplicates').'</a>';
	$headActions .= '<a href="'.dol_buildpath('/seefops/leads/databank.php', 1).'">'.$langs->trans('SEEFOpsDataBank').'</a>';
}
$headActions .= '<a href="'.dol_buildpath('/seefops/leads/todayswork.php', 1).'">'.$langs->trans('SEEFOpsTodaysWork').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsPipeline'),
	$langs->trans('PipelineHelp'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('SEEFOpsPipeline')),
	),
	$headActions, 'funnel');

// KPI row
print '<div class="seefops-card-row">';
seefops_kpi_card($langs->trans('TotalLeads'), (string) array_sum($stageCounts), $langs->trans('LeadsCaptured'), 'info');
seefops_kpi_card($langs->trans('Pipeline'), (string) $totalActive, $langs->trans('LeadsOpen'), 'warn');
seefops_kpi_card($langs->trans('Won'), (string) $nbWon, $langs->trans('WonDeals'), $nbWon > 0 ? 'good' : 'neutral');
seefops_kpi_card($langs->trans('NewLeadsThisMonth'), (string) (int) $lead->countCreatedThisMonth($canReadAll ? 0 : $user->id), $langs->trans('ThisMonth'), 'neutral');
print '</div>';

// Pipeline stage strip
print '<div class="seefops-pipeline">';
foreach ($stageLabels as $code => $label) {
	$nb = isset($stageCounts[$code]) ? $stageCounts[$code] : 0;
	$isActive = ($stage === $code) ? ' is-active' : '';
	$url = $_SERVER['PHP_SELF'].'?stage='.urlencode($code);
	print '<a class="seefops-stage'.$isActive.'" href="'.dol_escape_htmltag($url).'">';
	print '<span class="seefops-stage-count">'.$nb.'</span>';
	print '<span class="seefops-stage-label">'.dol_escape_htmltag($label).'</span>';
	print '</a>';
}
$urlAll = $_SERVER['PHP_SELF'];
print '<a class="seefops-stage'.(empty($stage) ? ' is-active' : '').'" href="'.$urlAll.'">';
print '<span class="seefops-stage-count">'.array_sum($stageCounts).'</span>';
print '<span class="seefops-stage-label">'.$langs->trans('AllSources').'</span></a>';
print '</div>';


// Filter & segment
print '<form method="GET" action="'.$_SERVER['PHP_SELF'].'" class="seefops-toolbar">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="stage" value="'.dol_escape_htmltag($stage).'">';

seefops_field_open('LeadBySource', 'seefops-source');
print $form->selectarray('source', $sourceLabels, $source, 1, 0, 0, '', 0, 0, 0, '', 'minwidth200');
seefops_field_close();

seefops_field_open('LeadByCampaign', 'seefops-campaign');
print $form->selectarray('campaign', $campaignLabels, $campaign, 1, 0, 0, '', 0, 0, 0, '', 'minwidth200');
seefops_field_close();

seefops_field_open('LeadByOutcome', 'seefops-outcome');
print $form->selectarray('outcome', $outcomeLabels, $outcome, 1, 0, 0, '', 0, 0, 0, '', 'minwidth200');
seefops_field_close();

seefops_field_open('LeadByProject', 'seefops-project');
print $form->selectarray('project', $projectLabels, $project, 1, 0, 0, '', 0, 0, 0, '', 'minwidth200');
seefops_field_close();

seefops_field_open('SEEFOpsLocation', 'seefops-location');
print $form->selectarray('location', $locationLabels, $locationFilter, 1, 0, 0, '', 0, 0, 0, '', 'minwidth160');
seefops_field_close();

if ($canReadAll) {
	seefops_field_open('AssignedTo', 'seefops-owner');
	print $form->select_dolusers($ownerFilter, 'owner', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200');
	seefops_field_close();
}

seefops_field_open('DateRange', 'seefops-datestart');
print '<span class="seefops-inline-form">';
print '<input type="date" class="flat" id="seefops-datestart" name="datestart" value="'.dol_escape_htmltag($datestart).'">';
print '<span class="seefops-quiet">&rarr;</span>';
print '<input type="date" class="flat" name="dateend" value="'.dol_escape_htmltag($dateend).'">';
print '</span>';
seefops_field_close();

seefops_field_open('Search', 'seefops-search');
print '<input type="text" class="flat minwidth200" id="seefops-search" name="search" placeholder="'.$langs->trans('Search').'" value="'.dol_escape_htmltag($search).'">';
seefops_field_close();

print '<div class="seefops-toolbar-actions">';
print '<input type="submit" class="button" value="'.$langs->trans('Filter').'">';
print '<a class="seefops-btn is-ghost" href="'.$_SERVER['PHP_SELF'].'">'.$langs->trans('ResetFilters').'</a>';
print '</div>';
print '</form>';

$filters = array(
	'stage' => $stage,
	'source' => $source,
	'campaign' => $campaign,
	'project' => $project,
	'outcome' => $outcome,
	'owner' => $canReadAll ? $ownerFilter : $user->id,
	'socid' => $socid,
	'search' => $search,
	'location' => $locationFilter,
);
if ($datestart) {
	$filters['date_start'] = dol_stringtotime($datestart);
}
if ($dateend) {
	$filters['date_end'] = dol_stringtotime($dateend) + 86399;
}

$result = $lead->fetchList($filters, $sortfield, $sortorder, $limit, $offset);
$items = $result['items'];
$total = $result['total'];

print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="stage" value="'.dol_escape_htmltag($stage).'">';

print '<div class="seefops-toolbar is-sticky">';
print '<span class="seefops-quiet">'.$total.' '.$langs->trans('LeadsFound').'</span>';
print '<button type="button" class="butAction" onclick="jQuery(\'.seefops-leadcheck\').prop(\'checked\', true); return false;">'.$langs->trans('SelectAll').'</button>';
print '<button type="button" class="butAction" onclick="jQuery(\'.seefops-leadcheck\').prop(\'checked\', false); return false;">'.$langs->trans('Deselect').'</button>';
print '<button type="button" class="butAction" onclick="jQuery(\'.seefops-leadcheck\').each(function(){ this.checked = !this.checked; }); return false;">'.$langs->trans('Invert').'</button>';
if ($canAssign) {
	print '<span class="seefops-quiet">'.$langs->trans('BulkAction').':</span>';
	print '<select name="massaction" class="flat">';
	print '<option value="assign">'.$langs->trans('AssignSelected').'</option>';
	print '</select>';
	print $form->select_dolusers('', 'massactiontargetuser', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200');
	print '<input type="submit" class="button" value="'.$langs->trans('Save').'">';
}
print '</div>';

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table is-stack">';
print '<tr class="liste_titre">';
if ($canAssign) {
	print '<th width="20"></th>';
}
print '<th>'.$langs->trans('Ref').'</th>';
print '<th>'.$langs->trans('LeadName').'</th>';
print '<th>'.$langs->trans('Company').'</th>';
print '<th>'.$langs->trans('Phone').'</th>';
print '<th>'.$langs->trans('LeadBySource').'</th>';
print '<th>'.$langs->trans('SEEFOpsLocation').'</th>';
print '<th>'.$langs->trans('Stage').'</th>';
print '<th>'.$langs->trans('Outcome').'</th>';
print '<th>'.$langs->trans('AssignedTo').'</th>';
print '<th>'.$langs->trans('DateAdded').'</th>';
print '<th>'.$langs->trans('LastFollowUp').'</th>';
print '<th>'.$langs->trans('NextFollowUp').'</th>';
print '<th class="right">'.$langs->trans('Revenue').'</th>';
print '<th class="right">'.$langs->trans('Actions').'</th>';
print '</tr>';

if (empty($items)) {
	print '<tr><td colspan="'.($canAssign ? 15 : 14).'">';
	seefops_empty_state(
		$langs->trans('NoResults'),
		$langs->trans('NoResultsHelp'),
		($canWrite ? '<a class="seefops-btn is-primary" href="'.dol_buildpath('/seefops/leads/card.php', 1).'?action=create&token='.newToken().'">'.$langs->trans('AddNewLead').'</a>' : '')
		.'<a class="seefops-btn" href="'.$_SERVER['PHP_SELF'].'">'.$langs->trans('ClearFilters').'</a>',
		'&#9737;'
	);
	print '</td></tr>';
}

$staleDays = (int) getDolGlobalString('SEEFOPS_STALE_DAYS', '3');
$now = dol_now();

foreach ($items as $item) {
	$leadUrl = dol_buildpath('/seefops/leads/card.php', 1).'?id='.((int) $item->rowid);
	$stageClass = 'seefops-badge';
	if ($item->stage_code === 'won') {
		$stageClass .= ' seefops-badge-won';
	} elseif ($item->stage_code === 'junk') {
		$stageClass .= ' seefops-badge-junk';
	} elseif ($item->stage_code === 'dead') {
		$stageClass .= ' seefops-badge-dead';
	} else {
		$stageClass .= ' seefops-badge-new';
	}

	$isStale = (!empty($item->date_last_followup) && ($item->date_last_followup < ($now - $staleDays * 86400)))
		&& !in_array($item->stage_code, array('won', 'junk', 'dead'), true);

	print '<tr class="oddeven">';
	if ($canAssign) {
		print '<td><input type="checkbox" class="seefops-leadcheck" name="toselect[]" value="'.((int) $item->rowid).'"></td>';
	}
	print '<td class="nowraponall" data-label="' . $langs->trans('Ref.') . '">'.($item->is_duplicate ? '<span class="seefops-badge seefops-badge-dup">DUP</span> ' : '').dol_escape_htmltag($item->ref).'</td>';
	print '<td class="nowraponall" data-label="'.$langs->trans('LeadName').'"><a href="'.dol_escape_htmltag($leadUrl).'">'.dol_escape_htmltag($item->name).'</a>';
	if ($isStale) {
		print ' <span class="seefops-badge seefops-badge-stale">'.$langs->trans('Stale').'</span>';
	}
	print '</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('Company') . '">'.dol_escape_htmltag((string) $item->company).'</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('Phone') . '">'.dol_escape_htmltag((string) $item->phone).'</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('LeadBySource') . '">'.dol_escape_htmltag(isset($sourceLabels[$item->source_code]) ? $sourceLabels[$item->source_code] : '').'</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('SEEFOpsLocation') . '">'.dol_escape_htmltag(isset($locationLabels[$item->location_code]) ? $locationLabels[$item->location_code]['label'] : '').'</td>';
	print '<td data-label="' . $langs->trans('Stage') . '"><span class="'.$stageClass.'">'.dol_escape_htmltag(isset($stageLabels[$item->stage_code]) ? $stageLabels[$item->stage_code] : $item->stage_code).'</span></td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('Outcome') . '">'.dol_escape_htmltag(isset($outcomeLabels[$item->outcome_code]) ? $outcomeLabels[$item->outcome_code] : '').'</td>';

	$ownerUser = new User($db);
	if ($item->fk_user_owner && $ownerUser->fetch($item->fk_user_owner) > 0) {
		print '<td class="nowraponall" data-label="'.$langs->trans('AssignedTo').'">'.$ownerUser->getNomUrl(-1).'</td>';
	} else {
		print '<td class="opacitymedium" data-label="'.$langs->trans('AssignedTo').'">'.$langs->trans('Unassigned').'</td>';
	}

	print '<td class="nowraponall" data-label="' . $langs->trans('DateAdded') . '">'.dol_print_date($item->datec, 'day').'</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('LastFollowUp') . '">'.($item->date_last_followup ? dol_print_date($item->date_last_followup, 'day') : '<span class="opacitymedium">-</span>').'</td>';
	print '<td class="nowraponall" data-label="' . $langs->trans('NextFollowUp') . '">'.($item->date_next_followup ? dol_print_date($item->date_next_followup, 'day') : '<span class="opacitymedium">-</span>').'</td>';
	print '<td class="right nowraponall is-num" data-label="'.$langs->trans('Revenue').'">'.($item->revenue > 0 ? price($item->revenue) : '<span class="opacitymedium">-</span>').'</td>';

	print '<td class="right seefops-actions" data-label="'.$langs->trans('Actions').'">';
	print '<a class="butActionDelete" href="'.dol_escape_htmltag($leadUrl).'">'.$langs->trans('LeadResponse').'</a>';
	print '</td>';
	print '</tr>';
}

print '</table>';
print '</div>';
print '</form>';

// Pagination
$nbPages = ($limit > 0 ? (int) ceil($total / $limit) : 1);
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
