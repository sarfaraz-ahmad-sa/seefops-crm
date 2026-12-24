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
 * SEEF Ops Lead Engine — Phase 3: routing rules, roster and simulator.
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
if (!$user->hasRight('seefops', 'lead', 'assign') && !$user->hasRight('seefops', 'rule', 'write')) {
	accessforbidden();
}

$canWrite = (bool) $user->hasRight('seefops', 'rule', 'write');
$canAssign = (bool) $user->hasRight('seefops', 'lead', 'assign');

$action = GETPOST('action', 'aZ09');
$id = GETPOSTINT('id');
$rosterId = GETPOSTINT('rosterid');
$tab = GETPOST('tab', 'aZ09');
if (empty($tab)) {
	$tab = 'rules';
}

$lead = new SeefopsLead($db);

/**
 * Label of a Dolibarr team (user group)
 *
 * @param DoliDB $db  Database handler
 * @param int    $id  Group id
 * @return string
 */
function seefops_group_label($db, $id)
{
	$sql = "SELECT nom FROM ".MAIN_DB_PREFIX."usergroup WHERE rowid = ".((int) $id);
	$resql = $db->query($sql);

	if ($resql) {
		$obj = $db->fetch_object($resql);
		$db->free($resql);

		if ($obj) {
			return (string) $obj->nom;
		}
	}

	return '#'.$id;
}

/**
 * Select box of Dolibarr teams (user groups)
 *
 * @param DoliDB $db       Database handler
 * @param string $htmlname Field name
 * @param int    $selected Currently selected group
 * @return string          HTML select, or a note when no team exists
 */
function seefops_group_select($db, $htmlname, $selected = 0)
{
	$out = '<select class="flat minwidth200" name="'.dol_escape_htmltag($htmlname).'">';
	$out .= '<option value="0">'.dol_escape_htmltag($GLOBALS['langs']->trans('None')).'</option>';

	$sql = "SELECT rowid, nom FROM ".MAIN_DB_PREFIX."usergroup ORDER BY nom ASC";
	$resql = $db->query($sql);
	$found = 0;

	if ($resql) {
		$num = $db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$obj = $db->fetch_object($resql);
			$found++;
			$out .= '<option value="'.((int) $obj->rowid).'"'.((int) $selected === (int) $obj->rowid ? ' selected' : '').'>'.dol_escape_htmltag($obj->nom).'</option>';
			$i++;
		}
		$db->free($resql);
	}

	$out .= '</select>';

	if ($found === 0) {
		$out .= ' <span class="seefops-quiet">'.$GLOBALS['langs']->trans('NoTeamsYet').' '
			.'<a href="'.DOL_URL_ROOT.'/user/group/card.php?action=create&token='.newToken().'">'.$GLOBALS['langs']->trans('NewGroup').'</a></span>';
	}

	return $out;
}

/**
 * Normalise a dictionary code coming from a select: '' , '-1' means "any"
 *
 * @param string $key Field name
 * @return string
 */
function seefops_rule_code($key)
{
	$value = GETPOST($key, 'alphanohtml');

	if ($value === '' || $value === '-1') {
		return '';
	}

	return preg_replace('/[^a-zA-Z0-9_]/', '', (string) $value);
}

/*
 * Actions — rules
 */
if ($action === 'createrule' && $canWrite) {
	$rule = array(
		'label' => GETPOST('label', 'alphanohtml'),
		'position' => GETPOSTINT('position'),
		'match_source' => seefops_rule_code('match_source'),
		'match_campaign' => seefops_rule_code('match_campaign'),
		'match_project' => seefops_rule_code('match_project'),
		'match_city' => GETPOST('match_city', 'alphanohtml'),
		'assign_mode' => GETPOST('assign_mode', 'aZ09'),
		'fk_user_target' => GETPOSTINT('fk_user_target'),
		'fk_team_target' => GETPOSTINT('fk_team_target'),
		'fk_user_fallback' => GETPOSTINT('fk_user_fallback'),
		'max_per_day' => GETPOSTINT('max_per_day'),
		'max_open' => GETPOSTINT('max_open'),
		'note' => GETPOST('note', 'alphanohtml'),
	);

	if ($rule['label'] === '') {
		setEventMessages($langs->trans('ErrorFieldRequired', $langs->trans('RuleLabel')), null, 'errors');
	} else {
		if ($rule['assign_mode'] !== 'team') {
			$rule['assign_mode'] = 'user';
		}

		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_rule";
		$sql .= " (entity, label, position, active, match_source, match_campaign, match_project, match_city,";
		$sql .= " assign_mode, fk_user_target, fk_team_target, fk_user_fallback, max_per_day, max_open, note, datec)";
		$sql .= " VALUES (".((int) $conf->entity);
		$sql .= ", '".$db->escape($rule['label'])."'";
		$sql .= ", ".((int) ($rule['position'] > 0 ? $rule['position'] : 10));
		$sql .= ", 1";
		$sql .= ", ".($rule['match_source'] ? "'".$db->escape($rule['match_source'])."'" : "NULL");
		$sql .= ", ".($rule['match_campaign'] ? "'".$db->escape($rule['match_campaign'])."'" : "NULL");
		$sql .= ", ".($rule['match_project'] ? "'".$db->escape($rule['match_project'])."'" : "NULL");
		$sql .= ", ".($rule['match_city'] ? "'".$db->escape($rule['match_city'])."'" : "NULL");
		$sql .= ", '".$db->escape($rule['assign_mode'])."'";
		$sql .= ", ".($rule['fk_user_target'] > 0 ? ((int) $rule['fk_user_target']) : "NULL");
		$sql .= ", ".($rule['fk_team_target'] > 0 ? ((int) $rule['fk_team_target']) : "NULL");
		$sql .= ", ".($rule['fk_user_fallback'] > 0 ? ((int) $rule['fk_user_fallback']) : "NULL");
		$sql .= ", ".((int) $rule['max_per_day']);
		$sql .= ", ".((int) $rule['max_open']);
		$sql .= ", ".($rule['note'] ? "'".$db->escape($rule['note'])."'" : "NULL");
		$sql .= ", '".$db->idate(dol_now())."')";

		if ($db->query($sql)) {
			setEventMessages($langs->trans('RuleCreated'), null, 'mesgs');
		} else {
			setEventMessages($db->lasterror(), null, 'errors');
		}
	}

	header('Location: '.$_SERVER['PHP_SELF'].'?tab=rules');
	exit;
}

if ($action === 'togglerule' && $canWrite && $id > 0) {
	$sql = "UPDATE ".MAIN_DB_PREFIX."seefops_rule SET active = CASE WHEN active = 1 THEN 0 ELSE 1 END";
	$sql .= " WHERE rowid = ".((int) $id);
	if ($db->query($sql)) {
		setEventMessages($langs->trans('Saved'), null, 'mesgs');
	} else {
		setEventMessages($db->lasterror(), null, 'errors');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=rules');
	exit;
}

if ($action === 'deleterule' && $canWrite && $id > 0) {
	$sql = "DELETE FROM ".MAIN_DB_PREFIX."seefops_rule WHERE rowid = ".((int) $id);
	if ($db->query($sql)) {
		setEventMessages($langs->trans('Deleted'), null, 'mesgs');
	} else {
		setEventMessages($db->lasterror(), null, 'errors');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=rules');
	exit;
}

if ($action === 'moverule' && $canWrite && $id > 0) {
	$delta = (GETPOST('delta', 'aZ09') === 'up' ? -15 : 15);

	$sql = "UPDATE ".MAIN_DB_PREFIX."seefops_rule SET position = position + ".((int) $delta);
	$sql .= " WHERE rowid = ".((int) $id);
	if ($db->query($sql)) {
		setEventMessages($langs->trans('Saved'), null, 'mesgs');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=rules');
	exit;
}

/*
 * Actions — roster
 */
if ($action === 'addroster' && $canWrite) {
	$rosterUser = GETPOSTINT('rosteruser');
	$day = GETPOSTINT('dayofweek');
	$from = GETPOST('hour_from', 'alpha');
	$to = GETPOST('hour_to', 'alpha');

	$from = preg_match('/^\d{2}:\d{2}$/', (string) $from) ? $from : '09:00';
	$to = preg_match('/^\d{2}:\d{2}$/', (string) $to) ? $to : '18:00';

	if ($rosterUser <= 0) {
		setEventMessages($langs->trans('ErrorFieldRequired', $langs->trans('Marketer')), null, 'errors');
	} elseif ($from >= $to) {
		setEventMessages($langs->trans('RosterFromAfterTo'), null, 'errors');
	} else {
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_roster";
		$sql .= " (entity, fk_user, dayofweek, hour_from, hour_to, label, active, datec) VALUES (";
		$sql .= ((int) $conf->entity).", ".((int) $rosterUser).", ".((int) $day);
		$sql .= ", '".$db->escape($from)."', '".$db->escape($to)."'";
		$sql .= ", '".$db->escape(GETPOST('rosterlabel', 'alphanohtml'))."', 1, '".$db->idate(dol_now())."')";

		if ($db->query($sql)) {
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($db->lasterror(), null, 'errors');
		}
	}

	header('Location: '.$_SERVER['PHP_SELF'].'?tab=roster');
	exit;
}

if ($action === 'deleteroster' && $canWrite && $rosterId > 0) {
	$sql = "DELETE FROM ".MAIN_DB_PREFIX."seefops_roster WHERE rowid = ".((int) $rosterId);
	if ($db->query($sql)) {
		setEventMessages($langs->trans('Deleted'), null, 'mesgs');
	}
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=roster');
	exit;
}

/*
 * Simulation — no data is changed
 */
$simulation = null;
if ($action === 'simulate') {
	$simValues = array(
		'source_code' => seefops_rule_code('sim_source'),
		'campaign_code' => seefops_rule_code('sim_campaign'),
		'project_code' => seefops_rule_code('sim_project'),
		'industry' => GETPOST('sim_industry', 'alphanohtml'),
		'city' => GETPOST('sim_city', 'alphanohtml'),
	);

	$simulation = $lead->explainRouting($simValues, GETPOST('sim_mode', 'aZ09'));
	$simulation['input'] = $simValues;
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsRules');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-rules');
seefops_page_open();

$form = new Form($db);

$sourceLabels = SeefopsLead::getDictionary('source');
$campaignLabels = SeefopsLead::getDictionary('campaign');
$projectLabels = SeefopsLead::getDictionary('project');

$defaultMode = getDolGlobalString('SEEFOPS_DISTRIBUTION_MODE', 'roundrobin');
if (!in_array($defaultMode, array('roundrobin', 'loadbalance', 'dailylimit'), true)) {
	$defaultMode = 'roundrobin';
}

$modeLabelKeys = array(
	'roundrobin' => 'DistributionModeRoundRobin',
	'loadbalance' => 'DistributionModeLoadBalance',
	'dailylimit' => 'DistributionModeDailyLimit',
);
$modeLabelKey = isset($modeLabelKeys[$defaultMode]) ? $modeLabelKeys[$defaultMode] : 'DistributionModeRoundRobin';

$headActions = '<span class="seefops-chip is-on">'.$langs->trans('RoutingStrategy').': '.$langs->trans($modeLabelKey).'</span>';
$headActions .= '<a href="'.dol_buildpath('/seefops/leads/distribution.php', 1).'">'.$langs->trans('SEEFOpsDistribution').'</a>';
$headActions .= '<a href="'.dol_buildpath('/seefops/admin/setup.php', 1).'">'.$langs->trans('Setup').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsRules'),
	$langs->trans('RulesHelp'),
	array(array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)), array('label' => $langs->trans('SEEFOpsRules'))),
	$headActions, 'route');

seefops_tabs(array(
	array('code' => 'rules', 'icon' => 'route', 'label' => $langs->trans('RoutingRules'), 'url' => $_SERVER['PHP_SELF'].'?tab=rules'),
	array('code' => 'roster', 'icon' => 'users', 'label' => $langs->trans('MarketerRoster'), 'url' => $_SERVER['PHP_SELF'].'?tab=roster'),
	array('code' => 'simulate', 'icon' => 'lightning', 'label' => $langs->trans('RoutingSimulator'), 'url' => $_SERVER['PHP_SELF'].'?tab=simulate'),
), $tab);

/*
 * ---------------------------------------------------------------- rules tab
 */
if ($tab === 'rules') {
	$rules = $lead->getRules();

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('RoutingRules').' ('.count($rules).')</span>';
	print '<span class="seefops-quiet">'.$langs->trans('RulesOrderHelp').'</span>';
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Position').'</th>';
	print '<th>'.$langs->trans('RuleLabel').'</th>';
	print '<th>'.$langs->trans('MatchOn').'</th>';
	print '<th>'.$langs->trans('AssignTo').'</th>';
	print '<th class="right">'.$langs->trans('MaxPerDay').'</th>';
	print '<th class="right">'.$langs->trans('MaxOpen').'</th>';
	print '<th>'.$langs->trans('Status').'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	if (empty($rules)) {
		print '<tr><td colspan="8" class="opacitymedium center">'.$langs->trans('NoRulesYet').'</td></tr>';
	}

	foreach ($rules as $rule) {
		$match = array();
		if (!empty($rule['match_source'])) {
			$match[] = $langs->trans('LeadSource').': '.SeefopsLead::dictLabel('source', $rule['match_source']);
		}
		if (!empty($rule['match_campaign'])) {
			$match[] = $langs->trans('LeadByCampaign').': '.SeefopsLead::dictLabel('campaign', $rule['match_campaign']);
		}
		if (!empty($rule['match_project'])) {
			$match[] = $langs->trans('LeadByProject').': '.SeefopsLead::dictLabel('project', $rule['match_project']);
		}
		if (!empty($rule['match_city'])) {
			$match[] = $langs->trans('City').': '.$rule['match_city'];
		}

		$targetTxt = '';
		if ($rule['assign_mode'] === 'team' && !empty($rule['fk_team_target'])) {
			$targetTxt = $langs->trans('Team').': '.dol_escape_htmltag(seefops_group_label($db, (int) $rule['fk_team_target']));
		} elseif (!empty($rule['fk_user_target'])) {
			$targetUser = new User($db);
			$targetUser->fetch((int) $rule['fk_user_target']);
			$targetTxt = $targetUser->getNomUrl(-1);
		}

		if (!empty($rule['fk_user_fallback'])) {
			$fallbackUser = new User($db);
			$fallbackUser->fetch((int) $rule['fk_user_fallback']);
			$targetTxt .= '<br><span class="seefops-quiet">'.$langs->trans('Fallback').': '.$fallbackUser->getNomUrl(-1).'</span>';
		}

		print '<tr class="oddeven">';
		print '<td>'.$rule['position'].'</td>';
		print '<td class="nowraponall"><strong>'.dol_escape_htmltag($rule['label']).'</strong>';
		if (!empty($rule['note'])) {
			print '<br><span class="seefops-quiet">'.dol_escape_htmltag($rule['note']).'</span>';
		}
		print '</td>';
		print '<td>'.(!empty($match) ? dol_escape_htmltag(implode(' + ', array_map('strip_tags', $match))) : '<span class="opacitymedium">'.$langs->trans('MatchesEverything').'</span>').'</td>';
		print '<td class="nowraponall">'.($targetTxt !== '' ? $targetTxt : '<span class="opacitymedium">'.$langs->trans('TeamCandidates').'</span>').'</td>';
		print '<td class="right">'.($rule['max_per_day'] > 0 ? (int) $rule['max_per_day'] : '-').'</td>';
		print '<td class="right">'.($rule['max_open'] > 0 ? (int) $rule['max_open'] : '-').'</td>';
		print '<td><span class="seefops-badge'.($rule['active'] ? ' seefops-badge-won' : '').'">'
			.($rule['active'] ? $langs->trans('Enabled') : $langs->trans('Disabled')).'</span></td>';

		if ($canWrite) {
			$base = $_SERVER['PHP_SELF'].'?id='.((int) $rule['rowid']).'&token='.newToken();
			print '<td class="right nowraponall">';
			print '<a class="butAction" href="'.$base.'&action=moverule&delta=up">&#9650;</a>';
			print '<a class="butAction" href="'.$base.'&action=moverule&delta=down">&#9660;</a>';
			print '<a class="butAction" href="'.$base.'&action=togglerule">'.($rule['active'] ? $langs->trans('Disable') : $langs->trans('Enable')).'</a>';
			print '<a class="butActionDelete" href="'.$base.'&action=deleterule">'.$langs->trans('Delete').'</a>';
			print '</td>';
		} else {
			print '<td></td>';
		}

		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';

	// Create form
	if ($canWrite) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('AddRule').'</span></div>';

		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="createrule">';
		print '<input type="hidden" name="tab" value="rules">';

		print '<table class="border centpercent tableforfield">';

		print '<tr><td class="titlefield fieldrequired">'.$langs->trans('RuleLabel').'</td>';
		print '<td><input type="text" class="flat minwidth300" name="label" required placeholder="'.dol_escape_htmltag($langs->trans('RuleLabelPlaceholder')).'"></td>';
		print '<td>'.$langs->trans('Position').'</td>';
		print '<td><input type="number" class="flat width75" name="position" value="10" min="1"></td></tr>';

		print '<tr><td>'.$langs->trans('LeadBySource').'</td>';
		print '<td>'.$form->selectarray('match_source', $sourceLabels, '', 1).'</td>';
		print '<td>'.$langs->trans('LeadByCampaign').'</td>';
		print '<td>'.$form->selectarray('match_campaign', $campaignLabels, '', 1).'</td></tr>';

		print '<tr><td>'.$langs->trans('LeadByProject').'</td>';
		print '<td>'.$form->selectarray('match_project', $projectLabels, '', 1).'</td>';
		print '<td>'.$langs->trans('City').'</td>';
		print '<td><input type="text" class="flat minwidth200" name="match_city" placeholder="'.dol_escape_htmltag($langs->trans('AnyCity')).'"></td></tr>';

		print '<tr><td>'.$langs->trans('AssignMode').'</td>';
		print '<td><select name="assign_mode" class="flat">';
		print '<option value="user">'.$langs->trans('AssignFixedUser').'</option>';
		print '<option value="team">'.$langs->trans('AssignTeamCandidates').'</option>';
		print '</select></td>';
		print '<td>'.$langs->trans('AssignTo').'</td>';
		print '<td>'.$form->select_dolusers('', 'fk_user_target', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200').'</td></tr>';

		print '<tr><td>'.$langs->trans('Team').'</td>';
		print '<td>'.seefops_group_select($db, 'fk_team_target', 0).'</td>';
		print '<td>'.$langs->trans('Fallback').'</td>';
		print '<td>'.$form->select_dolusers('', 'fk_user_fallback', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200').'</td></tr>';

		print '<tr><td>'.$langs->trans('MaxPerDay').'</td>';
		print '<td><input type="number" class="flat width75" name="max_per_day" value="0" min="0"> <span class="seefops-quiet">0 = '.$langs->trans('NoLimit').'</span></td>';
		print '<td>'.$langs->trans('MaxOpen').'</td>';
		print '<td><input type="number" class="flat width75" name="max_open" value="0" min="0"> <span class="seefops-quiet">0 = '.$langs->trans('NoLimit').'</span></td></tr>';

		print '<tr><td>'.$langs->trans('Note').'</td>';
		print '<td colspan="3"><input type="text" class="flat minwidth500" name="note"></td></tr>';

		print '</table>';
		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('AddRule').'"></div>';
		print '</form>';
		print '</div>';
	}
}

/*
 * --------------------------------------------------------------- roster tab
 */
if ($tab === 'roster') {
	$roster = $lead->getRoster();

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('MarketerRoster').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('RosterHelp').'</span>';
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Marketer').'</th>';
	print '<th>'.$langs->trans('Day').'</th>';
	print '<th>'.$langs->trans('From').'</th>';
	print '<th>'.$langs->trans('To').'</th>';
	print '<th>'.$langs->trans('Label').'</th>';
	print '<th>'.$langs->trans('OnShiftNow').'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	$dayNames = array(1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday');

	if (empty($roster)) {
		print '<tr><td colspan="7" class="opacitymedium center">'.$langs->trans('NoRosterYet').'</td></tr>';
	}

	foreach ($roster as $userId => $days) {
		$rosterUser = new User($db);
		$rosterUser->fetch($userId);

		$onShift = $lead->isOnShift($userId, $roster);

		foreach ($days as $day => $slots) {
			foreach ($slots as $slot) {
				print '<tr class="oddeven">';
				print '<td class="nowraponall">'.$rosterUser->getNomUrl(-1).'</td>';
				print '<td>'.(isset($dayNames[$day]) ? $langs->trans($dayNames[$day]) : $day).'</td>';
				print '<td>'.dol_escape_htmltag($slot['from']).'</td>';
				print '<td>'.dol_escape_htmltag($slot['to']).'</td>';
				print '<td>'.dol_escape_htmltag((string) $slot['label']).'</td>';
				print '<td>'.($onShift ? '<span class="seefops-badge seefops-badge-won">'.$langs->trans('Yes').'</span>' : '<span class="seefops-badge">'.$langs->trans('No').'</span>').'</td>';
				print '<td class="right">';
				if ($canWrite) {
					print '<a class="butActionDelete" href="'.$_SERVER['PHP_SELF'].'?tab=roster&rosterid='.((int) $slot['rowid']).'&token='.newToken().'&action=deleteroster">'.$langs->trans('Delete').'</a>';
				}
				print '</td>';
				print '</tr>';
			}
		}
	}

	print '</table>';
	print '</div>';
	print '</div>';

	if ($canWrite) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('AddShift').'</span></div>';
		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="addroster">';
		print '<input type="hidden" name="tab" value="roster">';
		print '<table class="border centpercent tableforfield">';
		print '<tr><td class="titlefield fieldrequired">'.$langs->trans('Marketer').'</td>';
		print '<td>'.$form->select_dolusers('', 'rosteruser', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200').'</td>';
		print '<td>'.$langs->trans('Day').'</td>';
		print '<td><select name="dayofweek" class="flat">';
		foreach ($dayNames as $num => $name) {
			print '<option value="'.$num.'">'.$langs->trans($name).'</option>';
		}
		print '</select></td></tr>';
		print '<tr><td>'.$langs->trans('From').'</td>';
		print '<td><input type="text" class="flat width75" name="hour_from" value="09:00" pattern="[0-9]{2}:[0-9]{2}"></td>';
		print '<td>'.$langs->trans('To').'</td>';
		print '<td><input type="text" class="flat width75" name="hour_to" value="18:00" pattern="[0-9]{2}:[0-9]{2}"></td></tr>';
		print '<tr><td>'.$langs->trans('Label').'</td>';
		print '<td colspan="3"><input type="text" class="flat minwidth300" name="rosterlabel" placeholder="'.dol_escape_htmltag($langs->trans('ShiftLabelPlaceholder')).'"></td></tr>';
		print '</table>';
		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('AddShift').'"></div>';
		print '</form>';
		print '</div>';
	}
}

/*
 * ----------------------------------------------------------- simulator tab
 */
if ($tab === 'simulate') {
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('RoutingSimulator').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('SimulatorHelp').'</span>';
	print '</div>';

	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="simulate">';
	print '<input type="hidden" name="tab" value="simulate">';

	$simSource = ($simulation ? $simulation['input']['source_code'] : '');
	$simCampaign = ($simulation ? $simulation['input']['campaign_code'] : '');
	$simProject = ($simulation ? $simulation['input']['project_code'] : '');

	print '<table class="border centpercent tableforfield">';
	print '<tr><td class="titlefield">'.$langs->trans('LeadBySource').'</td><td>'.$form->selectarray('sim_source', $sourceLabels, $simSource, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByCampaign').'</td><td>'.$form->selectarray('sim_campaign', $campaignLabels, $simCampaign, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByProject').'</td><td>'.$form->selectarray('sim_project', $projectLabels, $simProject, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('City').'</td><td><input type="text" class="flat minwidth200" name="sim_city" value="'.dol_escape_htmltag($simulation ? $simulation['input']['city'] : '').'"></td></tr>';
	print '<tr><td>'.$langs->trans('RoutingStrategy').'</td><td><select name="sim_mode" class="flat">';

	foreach (array('roundrobin' => 'DistributionModeRoundRobin', 'loadbalance' => 'DistributionModeLoadBalance', 'dailylimit' => 'DistributionModeDailyLimit') as $code => $labelKey) {
		$selected = (GETPOST('sim_mode', 'aZ09') === $code ? ' selected' : '');
		print '<option value="'.$code.'"'.$selected.'>'.$langs->trans($labelKey).'</option>';
	}

	print '</select></td></tr>';
	print '</table>';
	print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('RunSimulation').'"></div>';
	print '</form>';
	print '</div>';

	if ($simulation) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('SimulationResult').'</span></div>';

		if ($simulation['userid'] > 0) {
			$winner = new User($db);
			$winner->fetch($simulation['userid']);

			print '<div class="seefops-target-line">'.$langs->trans('WouldBeAssignedTo').': <strong>'.$winner->getNomUrl(-1).'</strong></div>';
		} else {
			print '<div class="warning">'.$langs->trans('SimulationNoCandidate').'</div>';
		}

		print '<table class="border centpercent tableforfield">';
		print '<tr><td class="titlefield">'.$langs->trans('MatchedRule').'</td><td>';
		print (!empty($simulation['rule']) ? '<strong>'.dol_escape_htmltag($simulation['rule']['label']).'</strong>' : '<span class="opacitymedium">'.$langs->trans('NoRuleMatched').'</span>');
		print '</td></tr>';
		print '<tr><td>'.$langs->trans('StrategyUsed').'</td><td>'.dol_escape_htmltag($simulation['strategy']).'</td></tr>';
		print '</table>';
		print '</div>';
	}
}

seefops_page_close();

llxFooter();
$db->close();
