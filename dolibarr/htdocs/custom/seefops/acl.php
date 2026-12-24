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
 * SEEF Ops Lead Engine — Phase 6: locations and role based menu profiles.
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
dol_include_once('/seefops/class/seefopsacl.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies', 'users', 'admin'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'acl', 'write') && !$user->admin) {
	accessforbidden();
}

$action = GETPOST('action', 'aZ09');
$tab = GETPOST('tab', 'aZ09');
if (empty($tab)) {
	$tab = 'locations';
}

$acl = new SeefopsAcl($db);

$locations = $acl->getLocations();
$groups = $acl->getGroups();

/*
 * Actions
 */
if ($action === 'savelocations' && (GETPOSTINT('targetuser') > 0)) {
	$codes = GETPOST('userloc', 'array');

	$result = $acl->setUserLocations($user, GETPOSTINT('targetuser'), (is_array($codes) ? $codes : array()));

	if ($result > 0) {
		setEventMessages($langs->trans('LocationsSaved'), null, 'mesgs');
	} else {
		setEventMessages($acl->error, null, 'errors');
	}

	header('Location: '.$_SERVER['PHP_SELF'].'?tab=users');
	exit;
}

if ($action === 'savestrict') {
	$strict = (GETPOST('strictmode', 'aZ09') === 'yes' ? '1' : '0');
	dolibarr_set_const($db, 'SEEFOPS_LOCATION_STRICT', $strict, 'chaine', 0, '', $conf->entity);

	setEventMessages($langs->trans('SetupSaved'), null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?tab=users');
	exit;
}

if ($action === 'savegroup' && GETPOSTINT('groupid') > 0) {
	$rights = GETPOST('rights', 'array');

	$result = $acl->setGroupRights(GETPOSTINT('groupid'), (is_array($rights) ? $rights : array()));

	if ($result > 0) {
		setEventMessages($langs->trans('ProfileSaved'), null, 'mesgs');
	} else {
		setEventMessages($acl->error, null, 'errors');
	}

	header('Location: '.$_SERVER['PHP_SELF'].'?tab=profiles&groupid='.GETPOSTINT('groupid'));
	exit;
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsAcl');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-acl');
seefops_page_open();

$form = new Form($db);

$scopeActive = $acl->isScopeActive();
$strict = (getDolGlobalString('SEEFOPS_LOCATION_STRICT', '0') === '1');

$headActions = '<span class="seefops-chip '.($scopeActive ? 'is-on' : '').'">'.$langs->trans('LocationScope').': '.($scopeActive ? $langs->trans('Active') : $langs->trans('NotInUse')).'</span>';
$headActions .= '<a href="'.DOL_URL_ROOT.'/admin/dict.php">'.$langs->trans('Dictionaries').'</a>';
$headActions .= '<a href="'.DOL_URL_ROOT.'/user/group/card.php?action=create&token='.newToken().'">'.$langs->trans('NewGroup').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsAcl'),
	$langs->trans('AclHelp'),
	array(array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)), array('label' => $langs->trans('SEEFOpsAcl'))),
	$headActions, 'shield');

seefops_tabs(array(
	array('code' => 'locations', 'icon' => 'pin', 'label' => $langs->trans('LocationMaster'), 'url' => $_SERVER['PHP_SELF'].'?tab=locations'),
	array('code' => 'users', 'icon' => 'user', 'label' => $langs->trans('UserLocations'), 'url' => $_SERVER['PHP_SELF'].'?tab=users'),
	array('code' => 'profiles', 'icon' => 'shield', 'label' => $langs->trans('RoleProfiles'), 'url' => $_SERVER['PHP_SELF'].'?tab=profiles'),
), $tab);

/*
 * ------------------------------------------------------------- locations tab
 */
if ($tab === 'locations') {
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('LocationMaster').' ('.count($locations).')</span>';
	print '<span class="seefops-quiet">'.$langs->trans('LocationMasterHelp').'</span>';
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Code').'</th>';
	print '<th>'.$langs->trans('Label').'</th>';
	print '<th>'.$langs->trans('City').'</th>';
	print '<th class="right">'.$langs->trans('LeadsHere').'</th>';
	print '<th class="right">'.$langs->trans('UsersHere').'</th>';
	print '</tr>';

	if (empty($locations)) {
		print '<tr><td colspan="5" class="opacitymedium center">'.$langs->trans('NoLocationsYet').'</td></tr>';
	}

	$assignments = $acl->getAllAssignments();

	foreach ($locations as $code => $info) {
		// leads + documents tagged with this location
		$leadCount = 0;
		$sql = "SELECT COUNT(rowid) as nb FROM ".MAIN_DB_PREFIX."seefops_lead";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').") AND location_code = '".$db->escape($code)."'";
		$resql = $db->query($sql);
		if ($resql) {
			$obj = $db->fetch_object($resql);
			$leadCount = (int) $obj->nb;
			$db->free($resql);
		}

		$userCount = 0;
		foreach ($assignments as $assignedCodes) {
			if (in_array($code, $assignedCodes, true)) {
				$userCount++;
			}
		}

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_escape_htmltag($code).'</td>';
		print '<td>'.dol_escape_htmltag($info['label']).'</td>';
		print '<td>'.dol_escape_htmltag((string) $info['city']).'</td>';
		print '<td class="right">'.$leadCount.'</td>';
		print '<td class="right">'.$userCount.'</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('LocationScope').'</span></div>';
	print '<p class="seefops-quiet">'.$langs->trans('LocationRulesHelp').'</p>';
	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'" class="seefops-inline-form">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="savestrict">';
	print '<input type="hidden" name="tab" value="users">';
	print '<label><input type="checkbox" name="strictmode" value="yes"'.($strict ? ' checked' : '').'> '.$langs->trans('StrictModeHelp').'</label> ';
	print '<input type="submit" class="button" value="'.$langs->trans('Save').'">';
	print '</form>';
	print '</div>';
}

/*
 * ----------------------------------------------------------------- users tab
 */
if ($tab === 'users') {
	$employees = array();

	$sql = "SELECT u.rowid, u.login, u.lastname, u.firstname, u.admin, u.statut";
	$sql .= " FROM ".MAIN_DB_PREFIX."user as u";
	$sql .= " WHERE u.entity IN (".getEntity('user').")";
	$sql .= " AND u.statut = 1";
	$sql .= " ORDER BY u.lastname ASC, u.firstname ASC";

	$resql = $db->query($sql);
	if ($resql) {
		$num = $db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$employees[] = (array) $db->fetch_object($resql);
			$i++;
		}
		$db->free($resql);
	}

	$assignments = $acl->getAllAssignments();

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('UserLocations').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('UserLocationsHelp').'</span></div>';

	if (empty($locations)) {
		print '<p class="opacitymedium">'.$langs->trans('NoLocationsYet').' '
			.'<a href="'.DOL_URL_ROOT.'/admin/dict.php">'.$langs->trans('Dictionaries').'</a></p>';
	} else {
		foreach ($employees as $employee) {
			$employeeId = (int) $employee['rowid'];
			$employeeName = trim($employee['lastname'].' '.$employee['firstname']);
			if ($employeeName === '') {
				$employeeName = $employee['login'];
			}

			$own = (isset($assignments[$employeeId]) ? $assignments[$employeeId] : array());

			print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
			print '<input type="hidden" name="token" value="'.newToken().'">';
			print '<input type="hidden" name="action" value="savelocations">';
			print '<input type="hidden" name="tab" value="users">';
			print '<input type="hidden" name="targetuser" value="'.$employeeId.'">';

			print '<table class="border centpercent tableforfield" style="margin-bottom:10px;">';
			print '<tr><td class="titlefield">'.dol_escape_htmltag($employeeName).'</td>';
			print '<td>';

			foreach ($locations as $code => $info) {
				$checked = (in_array($code, $own, true) ? ' checked' : '');
				print '<label class="paddingright" style="margin-right:14px;"><input type="checkbox" name="userloc[]" value="'.dol_escape_htmltag($code).'"'.$checked.'> '
					.dol_escape_htmltag($info['label']).'</label>';
			}

			if (empty($own) && !$scopeActive) {
				print ' <span class="seefops-badge">'.$langs->trans('Unrestricted').'</span>';
			} elseif (empty($own)) {
				print ' <span class="seefops-badge seefops-badge-junk">'.$langs->trans('NoLocationAssigned').'</span>';
			}

			print '</td>';
			print '<td class="right" width="120"><input type="submit" class="button" value="'.$langs->trans('Save').'"></td>';
			print '</tr>';
			print '</table>';
			print '</form>';
		}
	}

	print '</div>';
}

/*
 * -------------------------------------------------------------- profiles tab
 */
if ($tab === 'profiles') {
	$selectedGroup = GETPOSTINT('groupid');
	if ($selectedGroup <= 0 && !empty($groups)) {
		$selectedGroup = (int) array_key_first($groups);
	}

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('RoleProfiles').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('RoleProfilesHelp').'</span></div>';

	if (empty($groups)) {
		print '<p class="opacitymedium">'.$langs->trans('NoTeamsYet').' '
			.'<a href="'.DOL_URL_ROOT.'/user/group/card.php?action=create&token='.newToken().'">'.$langs->trans('NewGroup').'</a></p>';
	} else {
		print '<form method="GET" action="'.$_SERVER['PHP_SELF'].'" class="seefops-inline-form" style="margin-bottom:12px;">';
		print '<input type="hidden" name="tab" value="profiles">';
		print '<span>'.$langs->trans('Team').':</span> ';
		print '<select name="groupid" class="flat minwidth200" onchange="this.form.submit();">';
		foreach ($groups as $groupId => $groupName) {
			$selected = ($groupId === $selectedGroup ? ' selected' : '');
			print '<option value="'.$groupId.'"'.$selected.'>'.dol_escape_htmltag($groupName).'</option>';
		}
		print '</select>';
		print '<noscript><input type="submit" class="button" value="'.$langs->trans('Show').'"></noscript>';
		print '</form>';

		if ($selectedGroup > 0) {
			$granted = $acl->getGroupRights($selectedGroup);
			$tree = $acl->getPermissionTree();

			print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
			print '<input type="hidden" name="token" value="'.newToken().'">';
			print '<input type="hidden" name="action" value="savegroup">';
			print '<input type="hidden" name="tab" value="profiles">';
			print '<input type="hidden" name="groupid" value="'.((int) $selectedGroup).'">';

			print '<p class="seefops-quiet">'.$langs->trans('RoleProfilesNote').'</p>';

			// SEEF Ops first, then the rest
			$moduleOrder = array_keys($tree);
			usort($moduleOrder, function ($a, $b) {
				if ($a === 'seefops') {
					return -1;
				}
				if ($b === 'seefops') {
					return 1;
				}
				return strcmp($a, $b);
			});

			foreach ($moduleOrder as $module) {
				$isOurs = ($module === 'seefops');

				print '<table class="border centpercent seefops-table" style="margin-bottom:12px;">';
				print '<tr class="liste_titre"><td colspan="3">'.dol_escape_htmltag($module).($isOurs ? ' - SEEF Ops' : '').'</td></tr>';

				foreach ($tree[$module] as $perms => $subpermsList) {
					foreach ($subpermsList as $subperms => $info) {
						$checked = (in_array($info['id'], $granted) ? ' checked' : '');

						print '<tr class="oddeven">';
						print '<td width="60"><input type="checkbox" name="rights[]" value="'.$info['id'].'"'.$checked.'></td>';
						print '<td class="nowraponall">'.dol_escape_htmltag($perms).($subperms !== '0' ? ' &raquo; '.dol_escape_htmltag($subperms) : '').'</td>';
						print '<td>'.dol_escape_htmltag($info['label']).'</td>';
						print '</tr>';
					}
				}

				print '</table>';
			}

			print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('SaveProfile').'"></div>';
			print '</form>';
		}
	}

	print '</div>';
}

seefops_page_close();

llxFooter();
$db->close();
