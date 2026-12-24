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
 * SEEF Ops Lead Engine — Phase 2 sales dashboard.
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
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'dashboard', 'read') && !$user->hasRight('seefops', 'lead', 'read')) {
	accessforbidden();
}

$canSeeAll = (bool) $user->hasRight('seefops', 'leadall', 'read');
$canSetKpi = (bool) $user->hasRight('seefops', 'kpi', 'write');
$canWrite = (bool) $user->hasRight('seefops', 'lead', 'write');

$action = GETPOST('action', 'aZ09');
$scope = GETPOST('scope', 'aZ09');
if (empty($scope)) {
	$scope = $canSeeAll ? 'team' : 'mine';
}
$period = GETPOST('period', 'aZ09');
if (empty($period)) {
	$period = 'month';
}

$lead = new SeefopsLead($db);

/**
 * Turn a validated period code into a date range
 *
 * @param string $period today|week|month|quarter|year
 * @return array{0:int,1:int}
 */
function seefops_dashboard_range($period)
{
	$now = dol_now();
	$day = (int) dol_print_date($now, '%d');
	$month = (int) dol_print_date($now, '%m');
	$year = (int) dol_print_date($now, '%Y');

	if ($period === 'today') {
		return array(
			dol_mktime(0, 0, 0, $month, $day, $year),
			dol_mktime(23, 59, 59, $month, $day, $year),
		);
	}

	if ($period === 'week') {
		$from = dol_mktime(0, 0, 0, $month, $day, $year) - (6 * 86400);

		return array($from, dol_mktime(23, 59, 59, $month, $day, $year));
	}

	if ($period === 'quarter') {
		$q = (int) ceil($month / 3);
		$startMonth = ($q - 1) * 3 + 1;
		$endMonth = $q * 3;
	} elseif ($period === 'year') {
		$startMonth = 1;
		$endMonth = 12;
	} else {
		$startMonth = $month;
		$endMonth = $month;
	}

	$from = dol_mktime(0, 0, 0, $startMonth, 1, $year);
	$to = dol_mktime(23, 59, 59, $endMonth, (int) date('t', $from), $year);

	return array($from, $to);
}

/*
 * Actions — target and acquisition cost, guarded by the kpi permission
 */
if ($action === 'savetarget' && $canSetKpi) {
	$target = price2num(GETPOST('seefops_target', 'alphanohtml'));
	dolibarr_set_const($db, 'SEEFOPS_MONTHLY_TARGET', (string) ((float) $target), 'chaine', 0, '', $conf->entity);
	setEventMessages($langs->trans('SetupSaved'), null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?period='.urlencode($period).'&scope='.urlencode($scope));
	exit;
}

if ($action === 'savecosts' && $canSetKpi) {
	$costs = GETPOST('cost', 'array');
	$saved = 0;

	if (is_array($costs)) {
		foreach ($costs as $sourceCode => $costValue) {
			$cleanCode = preg_replace('/[^a-z0-9_]/i', '', (string) $sourceCode);
			if ($cleanCode === '') {
				continue;
			}

			$sql = "UPDATE ".MAIN_DB_PREFIX."c_seefops_source SET cost_per_lead = ".((float) price2num($costValue));
			$sql .= " WHERE code = '".$db->escape($cleanCode)."'";

			if ($db->query($sql)) {
				$saved++;
			}
		}
	}

	setEventMessages($langs->trans('SetupSaved').' ('.$saved.')', null, 'mesgs');
	header('Location: '.$_SERVER['PHP_SELF'].'?period='.urlencode($period).'&scope='.urlencode($scope));
	exit;
}

/*
 * View
 */
list($fromDate, $toDate) = seefops_dashboard_range($period);

$userId = ($scope === 'team' && $canSeeAll) ? 0 : $user->id;

$data = $lead->getDashboardData($fromDate, $toDate, $userId);

$totals = $data['totals'];
$target = $data['target'];
$forecast = $data['forecast'];
$targetGap = ($target > 0 ? $totals['wonrevenue'] - $target : 0);
$targetPct = ($target > 0 ? round($totals['wonrevenue'] * 100 / $target, 1) : 0);

$title = $langs->trans('SEEFOpsDashboard');

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-dashboard');

$form = new Form($db);

seefops_page_open();

/*
 * Header strip
 */
$headActions = '';
if ($canWrite) {
	$headActions .= '<a class="butActionNew" href="'.dol_buildpath('/seefops/leads/card.php', 1).'?action=create&token='.newToken().'">'.$langs->trans('NewLead').'</a>';
}
$headActions .= '<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('Pipeline').'</a>';
$headActions .= '<a href="'.dol_buildpath('/seefops/leads/todayswork.php', 1).'">'.$langs->trans('SEEFOpsTodaysWork').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsDashboard'),
	dol_print_date($fromDate, 'day').' - '.dol_print_date($toDate, 'day').'  |  '.$langs->trans($scope === 'mine' ? 'MyPipeline' : 'AllUsers'),
	array(array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1))),
	$headActions, 'dashboard');

seefops_toolbar_open();
print '<div class="seefops-field"><span class="seefops-field-label">'.$langs->trans('Period').'</span><span>';
foreach (array('today' => 'Today', 'week' => 'Last7Days', 'month' => 'ThisMonth', 'quarter' => 'ThisQuarter', 'year' => 'ThisYear') as $code => $labelKey) {
	$class = ($period === $code ? 'seefops-chip is-on' : 'seefops-chip');
	print '<a class="'.$class.'" href="'.$_SERVER['PHP_SELF'].'?period='.urlencode($code).'&scope='.urlencode($scope).'">'.$langs->trans($labelKey).'</a> ';
}
print '</span></div>';

if ($canSeeAll) {
	print '<span class="seefops-toolbar-sep"></span>';
	print '<div class="seefops-field"><span class="seefops-field-label">'.$langs->trans('Scope').'</span><span>';
	$classAll = ($scope === 'team' ? 'seefops-chip is-on' : 'seefops-chip');
	$classMine = ($scope === 'mine' ? 'seefops-chip is-on' : 'seefops-chip');
	print '<a class="'.$classAll.'" href="'.$_SERVER['PHP_SELF'].'?period='.urlencode($period).'&scope=team">'.$langs->trans('AllUsers').'</a> ';
	print '<a class="'.$classMine.'" href="'.$_SERVER['PHP_SELF'].'?period='.urlencode($period).'&scope=mine">'.$langs->trans('MyPipeline').'</a>';
	print '</span></div>';
}
seefops_toolbar_close();

/*
 * KPI cards
 */
print '<div class="seefops-card-row">';

seefops_kpi_card($langs->trans('TotalLeads'), (string) $totals['leads'], $langs->trans('LeadsCaptured'), 'info');

seefops_kpi_card(
	$langs->trans('WonDeals'),
	(string) $totals['won'],
	$langs->trans('ConversionRate').' '.$totals['conversion'].'%',
	$totals['won'] > 0 ? 'good' : 'neutral'
);

seefops_kpi_card(
	$langs->trans('Revenue'),
	price($totals['wonrevenue']),
	$langs->trans('AverageRevenue').' '.price($totals['avgDeal']),
	$totals['wonrevenue'] > 0 ? 'good' : 'neutral'
);

seefops_kpi_card($langs->trans('WeightedPipeline'), price($forecast), $langs->trans('WeightedPipelineHelp'), 'warn');

seefops_kpi_card(
	$langs->trans('OpenPipeline'),
	price($totals['openrevenue']),
	$totals['open'].' '.$langs->trans('LeadsOpen'),
	'neutral'
);

print '</div>';

/*
 * Target tracker
 */
print '<div class="seefops-panel">';
print '<div class="seefops-panel-head">';
print '<span>'.$langs->trans('MonthlyTarget').'</span>';
if ($canSetKpi) {
	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'" class="seefops-inline-form">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="savetarget">';
	print '<input type="hidden" name="period" value="'.dol_escape_htmltag($period).'">';
	print '<input type="hidden" name="scope" value="'.dol_escape_htmltag($scope).'">';
	print '<input type="text" class="flat width100 right" name="seefops_target" value="'.($target > 0 ? price($target) : '').'" placeholder="0.00">';
	print '<input type="submit" class="button" value="'.$langs->trans('SetTarget').'">';
	print '</form>';
}
print '</div>';

if ($target > 0) {
	$barPct = min(100, max(0, $targetPct));
	$barClass = 'seefops-bar-fill';
	if ($targetPct >= 100) {
		$barClass .= ' is-good';
	} elseif ($targetPct < 40) {
		$barClass .= ' is-bad';
	} else {
		$barClass .= ' is-warn';
	}

	print '<div class="seefops-target-line">';
	print '<strong>'.price($totals['wonrevenue']).'</strong> / '.price($target);
	print ' <span class="seefops-badge">'.$targetPct.'%</span>';
	print ($targetGap >= 0
		? ' <span class="seefops-badge seefops-badge-won">+'.price($targetGap).'</span>'
		: ' <span class="seefops-badge seefops-badge-junk">-'.price(abs($targetGap)).'</span>');
	print '</div>';
	print '<div class="seefops-bar"><div class="'.$barClass.'" style="width:'.$barPct.'%;"></div></div>';
} else {
	print '<p class="opacitymedium">'.$langs->trans('NoTargetSetHelp').'</p>';
}
print '</div>';

/*
 * Mermaid charts
 */
$sankey = array();
$sankey[] = 'sankey-beta';
$sankey[] = $langs->trans('Team').','.$langs->trans('LeadSource').','.max(1, $totals['leads']);

foreach ($data['sources'] as $source) {
	if ($source['leads'] <= 0) {
		continue;
	}
	$safeLabel = str_replace(',', ' ', $source['label']);
	$sankey[] = $langs->trans('LeadSource').','.$safeLabel.','.$source['leads'];
}

foreach ($data['sources'] as $source) {
	if ($source['won'] <= 0 && $source['revenue'] <= 0) {
		continue;
	}
	$safeLabel = str_replace(',', ' ', $source['label']);
	if ($source['won'] > 0) {
		$sankey[] = $safeLabel.','.$langs->trans('Won').','.$source['won'];
	}
	if ($source['leads'] - $source['won'] - $source['lost'] > 0) {
		$sankey[] = $safeLabel.','.$langs->trans('LeadsOpen').','.($source['leads'] - $source['won'] - $source['lost']);
	}
	if ($source['lost'] > 0) {
		$sankey[] = $safeLabel.','.$langs->trans('Lost').','.$source['lost'];
	}
}

$sankeyCode = implode("\n", $sankey);

$monotone = array();
$monotone[] = 'xychart-beta';
$monotone[] = '    title "'.str_replace('"', '', $langs->trans('MonthlyRevenueTrend')).'"';
$monotone[] = '    x-axis ['.implode(', ', array_map(function ($row) {
	return '"'.str_replace('"', '', $row['label']).'"';
}, $data['trend'])).']';
$monotone[] = '    y-axis "'.str_replace('"', '', $langs->trans('Revenue')).'"';

$maxTrend = 1.0;
foreach ($data['trend'] as $row) {
	if ($row['revenue'] > $maxTrend) {
		$maxTrend = $row['revenue'];
	}
}

$monotone[] = '    bar ['.implode(', ', array_map(function ($row) {
	return round($row['revenue'], 2);
}, $data['trend'])).']';
$monotone[] = '    line ['.implode(', ', array_map(function ($row) {
	return round($row['conversion'], 2);
}, $data['trend'])).']';

$monotoneCode = implode("\n", $monotone);

// Mermaid needs balanced brackets and a non-empty dataset
if (count($data['trend']) < 2) {
	$monotoneCode = '';
}

print '<div class="seefops-chart-grid">';

if ($sankeyCode !== '' && $totals['leads'] > 0) {
	print '<div class="seefops-panel seefops-chart">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('LeadSourceFlow').'</span></div>';
	// Newlines must survive: mermaid needs them. Escape only the HTML metacharacters.
print '<pre class="mermaid">'.dol_htmlentities($sankeyCode, ENT_COMPAT, 'UTF-8', false).'</pre>';
	print '</div>';
}

if ($monotoneCode !== '') {
	print '<div class="seefops-panel seefops-chart">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('MonthlyRevenueTrend').'</span></div>';
	print '<pre class="mermaid">'.dol_htmlentities($monotoneCode, ENT_COMPAT, 'UTF-8', false).'</pre>';
	print '</div>';
}

print '</div>';

/*
 * Mermaid is not shipped with Dolibarr, so the module bundles it and loads it
 * only on this page. Mermaid is MIT licensed (see the module NOTICE).
 */
if ($sankeyCode !== '' || $monotoneCode !== '') {
	$mermaidScript = dol_buildpath('/seefops/js/vendor/mermaid.min.js', 1);

	print '<script src="'.dol_escape_htmltag($mermaidScript).'"></script>';
	print '<script>
	(function () {
		if (typeof mermaid === "undefined") { return; }
		mermaid.initialize({
			startOnLoad: true,
			securityLevel: "strict",
			fontFamily: "inherit",
			theme: "base",
			themeVariables: {
				primaryColor: "#eaf2fa",
				primaryTextColor: "#1f2328",
				primaryBorderColor: "#2f6fa7",
				lineColor: "#2f6fa7",
				secondaryColor: "#f7f9fc",
				tertiaryColor: "#ffffff",
				fontSize: "12px"
			}
		});
	})();
	</script>';
}

/*
 * Funnel
 */
print '<div class="seefops-panel">';
print '<div class="seefops-panel-head"><span>'.$langs->trans('Funnel').'</span><span class="seefops-quiet">'.$langs->trans('FunnelHelp').'</span></div>';
print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('Stage').'</th>';
print '<th class="right">'.$langs->trans('Reached').'</th>';
print '<th class="right">'.$langs->trans('InStage').'</th>';
print '<th class="right">'.$langs->trans('ReachRate').'</th>';
print '<th class="right">'.$langs->trans('Probability').'</th>';
print '<th class="right">'.$langs->trans('StageValue').'</th>';
print '<th class="right">'.$langs->trans('WeightedValue').'</th>';
print '<th>'.$langs->trans('Distribution').'</th>';
print '</tr>';

foreach ($data['funnel'] as $row) {
	print '<tr class="oddeven">';
	print '<td class="nowraponall"><span class="seefops-badge seefops-badge-new">'.dol_escape_htmltag($row['label']).'</span></td>';
	print '<td class="right">'.$row['count'].'</td>';
	print '<td class="right">'.$row['stageCount'].'</td>';
	print '<td class="right">'.$row['reach'].'%</td>';
	print '<td class="right">'.$row['probability'].'%</td>';
	print '<td class="right">'.($row['stageRevenue'] > 0 ? price($row['stageRevenue']) : '-').'</td>';
	print '<td class="right">'.($row['weighted'] > 0 ? price($row['weighted']) : '-').'</td>';
	print '<td><div class="seefops-bar"><div class="seefops-bar-fill" style="width:'.$row['width'].'%;"></div></div></td>';
	print '</tr>';
}

print '<tr class="liste_total">';
print '<td>'.$langs->trans('WeightedPipeline').'</td>';
print '<td colspan="5"></td>';
print '<td class="right"><strong>'.price($forecast).'</strong></td>';
print '<td></td>';
print '</tr>';
print '</table>';
print '</div>';
print '</div>';

/*
 * Source ROI
 */
print '<div class="seefops-panel">';
print '<div class="seefops-panel-head">';
print '<span>'.$langs->trans('SourceRoi').'</span>';
print '<span class="seefops-quiet">'.$langs->trans('SourceRoiHelp').'</span>';
print '</div>';

// One form wraps the toolbar button and the inline cost inputs, so a single submit saves them all.
print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'" id="seefops-costform">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="savecosts">';
print '<input type="hidden" name="period" value="'.dol_escape_htmltag($period).'">';
print '<input type="hidden" name="scope" value="'.dol_escape_htmltag($scope).'">';

if ($canSetKpi) {
	print '<button type="submit" class="button" style="margin-bottom:8px;">'.$langs->trans('SaveAcquisitionCosts').'</button>';
}

print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('LeadSource').'</th>';
print '<th class="right">'.$langs->trans('TotalLeads').'</th>';
print '<th class="right">'.$langs->trans('Won').'</th>';
print '<th class="right">'.$langs->trans('Lost').'</th>';
print '<th class="right">'.$langs->trans('ConversionRate').'</th>';
print '<th class="right">'.$langs->trans('Revenue').'</th>';
print '<th class="right">'.$langs->trans('CostPerLead').'</th>';
print '<th class="right">'.$langs->trans('Spend').'</th>';
print '<th class="right">'.$langs->trans('CostPerWon').'</th>';
print '<th class="right">'.$langs->trans('Profit').'</th>';
print '<th class="right">'.$langs->trans('Roi').'</th>';
print '</tr>';

if (empty($data['sources'])) {
	print '<tr><td colspan="11" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

foreach ($data['sources'] as $source) {
	print '<tr class="oddeven">';
	print '<td class="nowraponall">'.dol_escape_htmltag($source['label']).'</td>';
	print '<td class="right">'.$source['leads'].'</td>';
	print '<td class="right">'.$source['won'].'</td>';
	print '<td class="right">'.$source['lost'].'</td>';
	print '<td class="right">'.$source['conversion'].'%</td>';
	print '<td class="right">'.($source['revenue'] > 0 ? price($source['revenue']) : '-').'</td>';

	if ($canSetKpi) {
		print '<td class="right"><input type="text" class="flat width75 right" name="cost['.dol_escape_htmltag($source['code']).']" value="'.($source['costPerLead'] > 0 ? price($source['costPerLead']) : '').'" placeholder="0"></td>';
	} else {
		print '<td class="right">'.($source['costPerLead'] > 0 ? price($source['costPerLead']) : '-').'</td>';
	}

	print '<td class="right">'.($source['spend'] > 0 ? price($source['spend']) : '-').'</td>';
	print '<td class="right">'.($source['cpa'] > 0 ? price($source['cpa']) : '-').'</td>';
	print '<td class="right">'.($source['spend'] > 0 ? price($source['revenue'] - $source['spend']) : '-').'</td>';

	if ($source['roi'] === null) {
		print '<td class="right"><span class="seefops-quiet">'.$langs->trans('NoCostSet').'</span></td>';
	} else {
		$roiClass = ($source['roi'] >= 0 ? 'seefops-badge seefops-badge-won' : 'seefops-badge seefops-badge-junk');
		print '<td class="right"><span class="'.$roiClass.'">'.$source['roi'].'%</span></td>';
	}

	print '</tr>';
}
print '</table>';
print '</div>';

print '</form>';

print '<p class="seefops-quiet">'.$langs->trans('SourceCostSetupHint').' '
	.$data['activeSources']['configured'].'/'.$data['activeSources']['total'].' '
	.$langs->trans('SourcesConfigured').' - <a href="'.DOL_URL_ROOT.'/admin/dict.php">'.$langs->trans('Dictionaries').'</a></p>';

print '</div>';

/*
 * Campaign performance
 */
print '<div class="seefops-panel">';
print '<div class="seefops-panel-head"><span>'.$langs->trans('CampaignPerformance').'</span></div>';

if (empty($data['campaigns'])) {
	print '<p class="opacitymedium">'.$langs->trans('NoCampaignData').'</p>';
} else {
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('LeadByCampaign').'</th>';
	print '<th class="right">'.$langs->trans('TotalLeads').'</th>';
	print '<th class="right">'.$langs->trans('LeadsOpen').'</th>';
	print '<th class="right">'.$langs->trans('Won').'</th>';
	print '<th class="right">'.$langs->trans('Lost').'</th>';
	print '<th class="right">'.$langs->trans('ConversionRate').'</th>';
	print '<th class="right">'.$langs->trans('Revenue').'</th>';
	print '<th>'.$langs->trans('Distribution').'</th>';
	print '</tr>';

	$maxCampaignLeads = 1;
	foreach ($data['campaigns'] as $campaign) {
		if ($campaign['leads'] > $maxCampaignLeads) {
			$maxCampaignLeads = $campaign['leads'];
		}
	}

	foreach ($data['campaigns'] as $campaign) {
		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_escape_htmltag($campaign['label']).'</td>';
		print '<td class="right">'.$campaign['leads'].'</td>';
		print '<td class="right">'.$campaign['open'].'</td>';
		print '<td class="right">'.$campaign['won'].'</td>';
		print '<td class="right">'.$campaign['lost'].'</td>';
		print '<td class="right">'.$campaign['conversion'].'%</td>';
		print '<td class="right">'.($campaign['revenue'] > 0 ? price($campaign['revenue']) : '-').'</td>';
		print '<td><div class="seefops-bar"><div class="seefops-bar-fill" style="width:'.round($campaign['leads'] * 100 / $maxCampaignLeads).'%;"></div></div></td>';
		print '</tr>';
	}
	print '</table>';
	print '</div>';
}

print '</div>';

/*
 * Leaderboard + alerts
 */
print '<div class="seefops-chart-grid">';

print '<div class="seefops-panel">';
print '<div class="seefops-panel-head"><span>'.$langs->trans('Leaderboard').'</span></div>';
print '<div class="div-table-responsive">';
print '<table class="noborder centpercent seefops-table">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans('Marketer').'</th>';
print '<th class="right">'.$langs->trans('Won').'</th>';
print '<th class="right">'.$langs->trans('ConversionRate').'</th>';
print '<th class="right">'.$langs->trans('Revenue').'</th>';
print '<th class="right">'.$langs->trans('OpenPipeline').'</th>';
print '</tr>';

if (empty($data['owners'])) {
	print '<tr><td colspan="5" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
}

foreach (array_slice($data['owners'], 0, 10) as $owner) {
	$ownerUser = new User($db);
	$ownerUser->fetch($owner['userid']);

	print '<tr class="oddeven">';
	print '<td class="nowraponall">'.$ownerUser->getNomUrl(-1).'</td>';
	print '<td class="right">'.$owner['won'].'</td>';
	print '<td class="right">'.$owner['conversion'].'%</td>';
	print '<td class="right">'.($owner['revenue'] > 0 ? price($owner['revenue']) : '-').'</td>';
	print '<td class="right">'.$owner['open'].'</td>';
	print '</tr>';
}
print '</table>';
print '</div>';
print '</div>';

print '<div class="seefops-panel">';
print '<div class="seefops-panel-head"><span>'.$langs->trans('AlertsAndThreats').'</span></div>';
print '<div class="seefops-alerts">';

$alertRows = array(
	array('label' => $langs->trans('OverdueFollowUps'), 'value' => $data['alerts']['overdue'], 'level' => 'bad', 'url' => dol_buildpath('/seefops/leads/todayswork.php', 1)),
	array('label' => $langs->trans('StaleLeads'), 'value' => $data['alerts']['stale'], 'level' => 'warn', 'url' => dol_buildpath('/seefops/leads/databank.php', 1).'?filter=stale'),
	array('label' => $langs->trans('StuckEarlyStage'), 'value' => $data['alerts']['tooEarly'], 'level' => 'warn', 'url' => dol_buildpath('/seefops/leads/list.php', 1).'?stage=new'),
	array('label' => $langs->trans('UnassignedLeads'), 'value' => $data['alerts']['unassigned'], 'level' => 'bad', 'url' => dol_buildpath('/seefops/leads/distribution.php', 1)),
	array('label' => $langs->trans('DuplicateLeads'), 'value' => $data['alerts']['duplicates'], 'level' => 'info', 'url' => dol_buildpath('/seefops/leads/databank.php', 1).'?filter=duplicates'),
	array('label' => $langs->trans('TodaysFollowUps'), 'value' => $data['alerts']['today'], 'level' => 'ok', 'url' => dol_buildpath('/seefops/leads/todayswork.php', 1)),
);

foreach ($alertRows as $alert) {
	$badgeClass = 'seefops-badge';
	if ($alert['value'] > 0) {
		if ($alert['level'] === 'bad') {
			$badgeClass .= ' seefops-badge-junk';
		} elseif ($alert['level'] === 'warn') {
			$badgeClass .= ' seefops-badge-dup';
		}
	}

	print '<a class="seefops-alert" href="'.dol_escape_htmltag($alert['url']).'">';
	print '<span class="seefops-alert-value '.$badgeClass.'">'.$alert['value'].'</span>';
	print '<span class="seefops-alert-label">'.$alert['label'].'</span>';
	print '</a>';
}

print '</div>';
print '<p class="seefops-quiet" style="margin-top:10px;">'.$langs->trans('StaleDays').': '.$data['alerts']['staleDays'].' - '
	.'<a href="'.dol_buildpath('/seefops/admin/rules.php', 1).'">'.$langs->trans('SEEFOpsRules').'</a></p>';
print '</div>';

print '</div>';

if ($canWrite && $totals['leads'] === 0) {
	print '<div class="warning">'.$langs->trans('DashboardNoDataHelp').' '
		.'<a href="'.dol_buildpath('/seefops/leads/card.php', 1).'?action=create&token='.newToken().'">'.$langs->trans('AddNewLead').'</a></div>';
}

seefops_page_close();

llxFooter();
$db->close();
