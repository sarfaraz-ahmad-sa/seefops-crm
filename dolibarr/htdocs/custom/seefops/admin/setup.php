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
 * SEEF Ops Lead Engine — module setup page.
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

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('admin', 'seefops@seefops'));

if (!$user->admin) {
	accessforbidden();
}

$action = GETPOST('action', 'aZ09');

$consts = array(
	'SEEFOPS_DUPLICATE_CHECK_ON' => '1',
	'SEEFOPS_DISTRIBUTION_MODE' => 'manual',
	'SEEFOPS_STALE_DAYS' => '3',
	'SEEFOPS_RECENT_DAYS' => '2',
	'SEEFOPS_LOCATION_STRICT' => '0',
	'SEEFOPS_UI_DENSITY' => 'comfortable',
	'SEEFOPS_UI_ACCENT' => 'graphite',
);

/*
 * Actions
 */
if ($action === 'save') {
	$error = 0;

	foreach (array('SEEFOPS_DUPLICATE_CHECK_ON', 'SEEFOPS_DISTRIBUTION_MODE', 'SEEFOPS_STALE_DAYS', 'SEEFOPS_RECENT_DAYS', 'SEEFOPS_LOCATION_STRICT', 'SEEFOPS_UI_DENSITY', 'SEEFOPS_UI_ACCENT') as $key) {
		$value = GETPOST($key, 'alphanohtml');

		if ($key === 'SEEFOPS_DISTRIBUTION_MODE') {
			if (!in_array($value, array('manual', 'roundrobin', 'loadbalance'), true)) {
				$value = 'manual';
			}
		}
		if (in_array($key, array('SEEFOPS_STALE_DAYS', 'SEEFOPS_RECENT_DAYS'), true)) {
			$value = (string) max(0, (int) $value);
		}
		if ($key === 'SEEFOPS_UI_DENSITY') {
			if (!in_array($value, array('comfortable', 'compact'), true)) {
				$value = 'comfortable';
			}
		}
		if ($key === 'SEEFOPS_UI_ACCENT') {
			if (!in_array($value, array('graphite', 'blue', 'teal', 'amber'), true)) {
				$value = 'graphite';
			}
		}
		if ($key === 'SEEFOPS_DUPLICATE_CHECK_ON' || $key === 'SEEFOPS_LOCATION_STRICT') {
			$value = ($value === '1' ? '1' : '0');
		}

		if (dolibarr_set_const($db, $key, $value, 'chaine', 0, '', $conf->entity) < 0) {
			$error++;
		}
	}

	if (!$error) {
		setEventMessages($langs->trans('SetupSaved'), null, 'mesgs');
	} else {
		setEventMessages($db->lasterror(), null, 'errors');
	}

	header('Location: '.$_SERVER['PHP_SELF']);
	exit;
}

/*
 * View
 */
llxHeader('', $langs->trans('SEEFOpsSetup'), '', '', 0, 0, '', '', '', 'mod-seefops page-admin-setup');
seefops_page_open();

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans('BackToModuleList').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsSetup'),
	$langs->trans('SetupHelp'),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('Setup')),
	),
	'<a href="'.DOL_URL_ROOT.'/admin/dict.php">'.$langs->trans('Dictionaries').'</a>'
	.'<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>'
	.'<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans('BackToModuleList').'</a>', 'sliders');

print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="save">';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre"><td>'.$langs->trans('Parameter').'</td><td>'.$langs->trans('Value').'</td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('DuplicateCheckOn').'<br><span class="opacitymedium">'.$langs->trans('DuplicateCheckOnHelp').'</span></td><td>';
print '<select name="SEEFOPS_DUPLICATE_CHECK_ON" class="flat">';
print '<option value="0"'.(getDolGlobalString('SEEFOPS_DUPLICATE_CHECK_ON') === '0' ? ' selected' : '').'>'.$langs->trans('Disabled').'</option>';
print '<option value="1"'.(getDolGlobalString('SEEFOPS_DUPLICATE_CHECK_ON', '1') === '1' ? ' selected' : '').'>'.$langs->trans('Enabled').'</option>';
print '</select></td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('DistributionModeSetup').'</td><td>';
print '<select name="SEEFOPS_DISTRIBUTION_MODE" class="flat">';
foreach (array('manual' => 'DistributionModeManual', 'roundrobin' => 'DistributionModeRoundRobin', 'loadbalance' => 'DistributionModeLoadBalance') as $code => $labelKey) {
	print '<option value="'.dol_escape_htmltag($code).'"'.(getDolGlobalString('SEEFOPS_DISTRIBUTION_MODE', 'manual') === $code ? ' selected' : '').'>'.$langs->trans($labelKey).'</option>';
}
print '</select></td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('StaleDays').'</td><td>';
print '<input type="number" class="flat width75" name="SEEFOPS_STALE_DAYS" value="'.dol_escape_htmltag(getDolGlobalString('SEEFOPS_STALE_DAYS', '3')).'" min="1">';
print '</td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('RecentDays').'</td><td>';
print '<input type="number" class="flat width75" name="SEEFOPS_RECENT_DAYS" value="'.dol_escape_htmltag(getDolGlobalString('SEEFOPS_RECENT_DAYS', '2')).'" min="0">';
print '</td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('LocationScope').'<br><span class="opacitymedium">'.$langs->trans('StrictModeHelp').'</span></td><td>';
print '<select name="SEEFOPS_LOCATION_STRICT" class="flat">';
print '<option value="0"'.(getDolGlobalString('SEEFOPS_LOCATION_STRICT', '0') === '1' ? '' : ' selected').'>'.$langs->trans('Disabled').'</option>';
print '<option value="1"'.(getDolGlobalString('SEEFOPS_LOCATION_STRICT', '0') === '1' ? ' selected' : '').'>'.$langs->trans('Enabled').'</option>';
print '</select>';
print ' <a href="'.dol_buildpath('/seefops/acl.php', 1).'">'.$langs->trans('UserLocations').'</a>';
print '</td></tr>';

print '</table>';

/*
 * Appearance
 */
print '<br>';
print load_fiche_titre($langs->trans('SEEFOpsAppearance'), '', 'title_setup');
print '<p class="opacitymedium">'.$langs->trans('SEEFOpsAppearanceHelp').'</p>';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre"><td>'.$langs->trans('Parameter').'</td><td>'.$langs->trans('Value').'</td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('UIDensity').'</td><td>';
print '<select name="SEEFOPS_UI_DENSITY" class="flat">';
foreach (array('comfortable' => 'UIDensityComfortable', 'compact' => 'UIDensityCompact') as $code => $labelKey) {
	print '<option value="'.$code.'"'.(getDolGlobalString('SEEFOPS_UI_DENSITY', 'comfortable') === $code ? ' selected' : '').'>'.$langs->trans($labelKey).'</option>';
}
print '</select></td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('UIAccent').'</td><td>';
print '<select name="SEEFOPS_UI_ACCENT" class="flat">';
foreach (array('graphite' => 'UIAccentGraphite', 'blue' => 'UIAccentBlue', 'teal' => 'UIAccentTeal', 'amber' => 'UIAccentAmber') as $code => $labelKey) {
	print '<option value="'.$code.'"'.(getDolGlobalString('SEEFOPS_UI_ACCENT', 'graphite') === $code ? ' selected' : '').'>'.$langs->trans($labelKey).'</option>';
}
print '</select></td></tr>';

print '<tr class="oddeven"><td>'.$langs->trans('ThemePalette').'<br><span class="opacitymedium">'.$langs->trans('ThemePaletteHelp').'</span></td><td>';
print '<a href="'.DOL_URL_ROOT.'/admin/ihm.php">'.$langs->trans('DisplaySetup').'</a>';
print '</td></tr>';

print '</table>';

print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('Save').'"></div>';
print '</form>';

/*
 * Brand preview
 */
print '<br>';
print load_fiche_titre($langs->trans('BrandPreview'), '', 'object_generic');
print '<p class="opacitymedium">'.$langs->trans('UIBrandingHelp').'</p>';
print '<div class="seefops-panel"><div class="seefops-chart-grid">';
print '<div><img src="'.dol_buildpath('/seefops/img/seefops-logo.svg', 1).'" alt="SEEF Ops logo" style="max-width:260px;height:auto;display:block;margin-bottom:10px;">';
print '<img src="'.dol_buildpath('/seefops/img/seefops-favicon.svg', 1).'" alt="SEEF Ops favicon" style="width:48px;height:48px;display:block;"></div>';
print '<div><div class="seefops-card-row" style="margin:0;">';
seefops_kpi_card('UIAccent', '18181B', 'Graphite', 'neutral');
seefops_kpi_card('PrimaryAction', '18181B', 'Near black', 'neutral');
seefops_kpi_card('Success', '16A34A', 'Positive', 'good');
seefops_kpi_card('Alert', 'DC2626', 'Attention', 'bad');
print '</div></div>';
print '</div></div>';

/*
 * Module information
 */
load_fiche_titre($langs->trans('About'), '', 'object_generic');
print '<p class="opacitymedium">'.$langs->trans('SEEFOpsAboutText').'</p>';

seefops_page_close();

llxFooter();
$db->close();
