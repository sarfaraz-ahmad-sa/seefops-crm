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
 * SEEF Ops Lead Engine — shared user interface helpers.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 *
 * Every screen of the module builds its chrome from these helpers so that the
 * header, tabs, toolbars, KPI cards and empty states stay identical everywhere.
 * All output is escaped here; callers pass plain text.
 */

/**
 * SEEF Ops icon set.
 *
 * A small, self-contained line-icon library (20x20 grid, 1.5px stroke,
 * round caps, single colour) so every screen uses one visual language instead
 * of mixing Dolibarr pictograms with Font Awesome glyphs. The shapes follow the
 * same principles as the Shopify Polaris icons: one grid, one weight, no fills,
 * no colour of their own - they take the colour of their context.
 *
 * @return array<string,string> Icon name => SVG children markup
 */
function seefops_icon_paths()
{
	return array(
		// Navigation
		'dashboard' => '<rect x="3.5" y="4" width="13" height="12" rx="2.5"/><path d="M6.8 12.6l2.8-3 2.4 2 3.6-4.1"/>',
		'funnel' => '<path d="M3.5 4.5h13l-5 6v5.3l-3-1.6v-3.7z"/>',
		'clock' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.6V10l2.6 1.6"/>',
		'database' => '<ellipse cx="10" cy="5.6" rx="5.5" ry="2.2"/><path d="M4.5 5.6v8.8c0 1.2 2.5 2.2 5.5 2.2s5.5-1 5.5-2.2V5.6"/><path d="M4.5 10.2c0 1.2 2.5 2.2 5.5 2.2s5.5-1 5.5-2.2"/>',
		'copy' => '<rect x="7.5" y="7.5" width="9" height="9" rx="2"/><path d="M12.5 7.5V5.5a2 2 0 0 0-2-2h-5a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h2"/>',
		'shuffle' => '<path d="M3.5 6H7l6 8h3"/><path d="M13.4 4.6 16.4 6l-3 1.4"/><path d="M3.5 14H7l1.7-2.2"/><path d="M13.4 12.6 16.4 14l-3 1.4"/>',
		'tag' => '<path d="M3.5 4.5H9l7 7-4.5 4.5-7-7z"/><circle cx="6.9" cy="7.9" r="1.1"/>',
		'users' => '<circle cx="8" cy="7.6" r="2.6"/><path d="M3.5 16.5c0-2.8 2-4.6 4.5-4.6s4.5 1.8 4.5 4.6"/><path d="M13.4 5.7a2.6 2.6 0 0 1 0 3.8"/><path d="M14.2 12.6c1.5.7 2.3 2.1 2.3 3.9"/>',
		'user' => '<circle cx="10" cy="7.6" r="2.8"/><path d="M4.5 16.5c0-3 2.4-5 5.5-5s5.5 2 5.5 5"/>',
		'user-plus' => '<circle cx="8" cy="7.6" r="2.8"/><path d="M3.5 16.5c0-3 2-5 4.5-5 .9 0 1.7.2 2.4.6"/><path d="M15 10.5v5M12.5 13h5"/>',
		'building' => '<rect x="4.5" y="3.5" width="8" height="13" rx="1.5"/><path d="M12.5 8.5h3v8h-3"/><path d="M7 7h3M7 10h3M7 13h3"/>',
		'shield' => '<path d="M10 3.2 16 5v5.2c0 3.3-2.4 5.7-6 6.6-3.6-.9-6-3.3-6-6.6V5z"/><path d="M7.6 9.8 9.4 11.6l3.2-3.4"/>',
		'lock' => '<rect x="4.6" y="8.6" width="10.8" height="7.4" rx="2"/><path d="M6.9 8.6V6.7a3.1 3.1 0 0 1 6.2 0v1.9"/>',
		'sliders' => '<path d="M3.5 6.5h13M3.5 10h13M3.5 13.5h13"/><circle cx="8" cy="6.5" r="1.7"/><circle cx="13" cy="10" r="1.7"/><circle cx="7" cy="13.5" r="1.7"/>',
		'route' => '<circle cx="5.5" cy="5.5" r="2"/><circle cx="14.5" cy="14.5" r="2"/><path d="M7.5 5.5h5a2 2 0 0 1 2 2v5"/>',
		'grid' => '<rect x="3.5" y="3.5" width="5.6" height="5.6" rx="1.6"/><rect x="10.9" y="3.5" width="5.6" height="5.6" rx="1.6"/><rect x="3.5" y="10.9" width="5.6" height="5.6" rx="1.6"/><rect x="10.9" y="10.9" width="5.6" height="5.6" rx="1.6"/>',

		// Sales and CRM
		'target' => '<circle cx="10" cy="10" r="6.3"/><circle cx="10" cy="10" r="3"/><circle cx="10" cy="10" r=".9"/>',
		'trending-up' => '<path d="M3.5 13.5 8 9l3 3 5.5-5.5"/><path d="M12.5 6.5h4v4"/>',
		'trending-down' => '<path d="M3.5 6.5 8 11l3-3 5.5 5.5"/><path d="M12.5 13.5h4v-4"/>',
		'money' => '<rect x="3" y="5.6" width="14" height="8.8" rx="2"/><circle cx="10" cy="10" r="2.3"/>',
		'percent' => '<path d="M5.6 5.6l8.8 8.8"/><circle cx="6.4" cy="6.4" r="1.9"/><circle cx="13.6" cy="13.6" r="1.9"/>',
		'timer' => '<circle cx="10" cy="11.5" r="5.5"/><path d="M10 9v2.8l2 1.2M7.5 3.5h5M10 3.5v2.1"/>',
		'receipt' => '<path d="M5.5 3.5h9v13l-1.8-1.3-1.7 1.3-1.9-1.3-1.7 1.3-1.9-1.3z"/><path d="M8 7.5h4M8 10.5h4"/>',
		'file' => '<path d="M11.5 3.5H6.5A1.5 1.5 0 0 0 5 5v10a1.5 1.5 0 0 0 1.5 1.5h7A1.5 1.5 0 0 0 15 15V7z"/><path d="M11.5 3.5V7H15"/>',
		'box' => '<path d="M10 3.5 16.5 7v6L10 16.5 3.5 13V7z"/><path d="M3.5 7 10 10.5 16.5 7M10 10.5v6"/>',
		'calendar' => '<rect x="3.5" y="5" width="13" height="11.5" rx="2"/><path d="M3.5 8.5h13M7 3.5V6M13 3.5V6"/>',
		'pin' => '<path d="M10 17.4s5.5-5.2 5.5-9.2A5.5 5.5 0 0 0 4.5 8.2c0 4 5.5 9.2 5.5 9.2z"/><circle cx="10" cy="8.2" r="2"/>',
		'phone' => '<path d="M5.8 3.5h2.4l1.2 3.1-1.9 1.2a9 9 0 0 0 4.2 4.2l1.2-1.9 3.1 1.2v2.4c0 1-.8 1.8-1.8 1.8-5.2-.3-9.4-4.5-9.7-9.7 0-1 .8-1.8 1.8-1.8z"/>',
		'mail' => '<rect x="3" y="5" width="14" height="10" rx="2"/><path d="M3.9 6.4 10 11l6.1-4.6"/>',
		'message' => '<path d="M4 5.5h12v8H9.2L5.4 16.5v-3H4z"/>',
		'bell' => '<path d="M6.3 8.2a3.7 3.7 0 0 1 7.4 0c0 3.3 1.4 4.5 1.4 4.5H4.9s1.4-1.2 1.4-4.5z"/><path d="M8.4 15.4a1.7 1.7 0 0 0 3.2 0"/>',
		'star' => '<path d="M10 3.6l1.9 4 4.3.5-3.1 2.9.8 4.3-3.9-2.2-3.9 2.2.8-4.3L4 8.1l4.3-.5z"/>',
		'flag' => '<path d="M5.5 3.5V17"/><path d="M5.5 4.5h8.4l-1.6 3.2L14 11H5.5"/>',
		'lightning' => '<path d="M11.2 3.5 5.6 11H9l-1 5.5L14.4 9H11z"/>',
		'sparkle' => '<path d="M9.6 3.6l1.5 3.7 3.7 1.5-3.7 1.5-1.5 3.7-1.5-3.7L4.4 8.8l3.7-1.5z"/><path d="M15.3 13.4l.7 1.6 1.6.7-1.6.7-.7 1.6-.7-1.6-1.6-.7 1.6-.7z"/>',

		// States
		'check' => '<path d="M3.8 10.6 7.8 14.8l8.4-10"/>',
		'check-circle' => '<circle cx="10" cy="10" r="6.5"/><path d="M7.2 10.3 9.2 12.3l3.7-4"/>',
		'x' => '<path d="M4.8 4.8l10.4 10.4M15.2 4.8 4.8 15.2"/>',
		'x-circle' => '<circle cx="10" cy="10" r="6.5"/><path d="M7.9 7.9l4.2 4.2M12.1 7.9l-4.2 4.2"/>',
		'alert' => '<path d="M10 3.6 16.8 15.8H3.2z"/><path d="M10 8.4v3.2"/><circle cx="10" cy="13.8" r=".7"/>',
		'info' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 9.3v3.9"/><circle cx="10" cy="6.9" r=".7"/>',
		'dot' => '<circle cx="10" cy="10" r="3.6"/>',

		'home' => '<path d="M3.5 9.8 10 4.2l6.5 5.6V16a1.5 1.5 0 0 1-1.5 1.5h-3v-4.4H8v4.4H5A1.5 1.5 0 0 1 3.5 16z"/>',
		'folder' => '<path d="M3.5 6.2A1.7 1.7 0 0 1 5.2 4.5h2.6l1.5 1.8h5.4a1.7 1.7 0 0 1 1.7 1.7v6.3a1.7 1.7 0 0 1-1.7 1.7H5.2a1.7 1.7 0 0 1-1.7-1.7z"/>',
		'ledger' => '<rect x="4.5" y="3.5" width="11" height="13" rx="1.7"/><path d="M7.5 3.5v13M10.5 7.5h3M10.5 10.5h3"/>',
		'ticket' => '<path d="M4 6.5h12v2.2a1.3 1.3 0 0 0 0 2.6v2.2H4v-2.2a1.3 1.3 0 0 0 0-2.6z"/><path d="M9 6.5v7"/>',

		// Actions
		'plus' => '<path d="M10 4.5v11M4.5 10h11"/>',
		'minus' => '<path d="M4.5 10h11"/>',
		'pencil' => '<path d="M13.2 3.6 16.4 6.8 7.6 15.6H4.4v-3.2z"/><path d="M11.6 5.2l3.2 3.2"/>',
		'trash' => '<path d="M4.5 6.5h11M8.5 6.5v-2h3v2"/><path d="M6.6 6.5l.7 9.2a1 1 0 0 0 1 .9h3.4a1 1 0 0 0 1-.9l.7-9.2"/><path d="M8.7 9.5v4.4M11.3 9.5v4.4"/>',
		'refresh' => '<path d="M16 10a6 6 0 1 1-1.9-4.4"/><path d="M16.2 3.8v3.7h-3.7"/>',
		'filter' => '<path d="M3.5 4.5h13l-5 6v5.3l-3-1.6v-3.7z"/>',
		'search' => '<circle cx="9" cy="9" r="4.8"/><path d="M12.6 12.6 16.4 16.4"/>',
		'export' => '<path d="M10 3.5v9"/><path d="M6.6 9.4 10 12.8l3.4-3.4"/><path d="M4 16.5h12"/>',
		'import' => '<path d="M10 12.8v-9"/><path d="M6.6 7.2 10 3.8l3.4 3.4"/><path d="M4 16.5h12"/>',
		'print' => '<path d="M6.6 8V3.5h6.8V8"/><rect x="3.5" y="8" width="13" height="6" rx="1.5"/><path d="M6.6 11.6h6.8v4.9H6.6z"/>',
		'external' => '<path d="M8.5 5.5H5.6a1.6 1.6 0 0 0-1.6 1.6v7.3a1.6 1.6 0 0 0 1.6 1.6h7.3a1.6 1.6 0 0 0 1.6-1.6v-2.9"/><path d="M11.6 3.5h4.9v4.9"/><path d="M16.2 3.8 10.6 9.4"/>',
		'more' => '<circle cx="5.5" cy="10" r="1"/><circle cx="10" cy="10" r="1"/><circle cx="14.5" cy="10" r="1"/>',
		'arrow-right' => '<path d="M4 10h11"/><path d="M11.2 6.2 15 10l-3.8 3.8"/>',
		'arrow-up-right' => '<path d="M5 15 15 5"/><path d="M7.6 5h7.4v7.4"/>',
		'chevron-right' => '<path d="M8.2 5.6 12.6 10l-4.4 4.4"/>',
		'chevron-down' => '<path d="M5.6 8.2 10 12.6l4.4-4.4"/>',

		// Data display
		'chart' => '<path d="M4 16V10M10 16V4.5M16 16v-8"/>',
		'pie' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 3.5V10h6.5"/>',
		'list' => '<path d="M4 6h12M4 10h12M4 14h7"/>',
		'table' => '<rect x="3.5" y="4.5" width="13" height="11" rx="1.5"/><path d="M3.5 8.5h13M8.4 8.5v7"/>',
	);
}

/**
 * Render one icon of the SEEF Ops icon set.
 *
 * @param string $name  Icon name (unknown names fall back to a soft dot)
 * @param int    $size  Pixel size, square
 * @param string $class Extra CSS classes
 * @return string       Inline SVG markup
 */
function seefops_icon($name, $size = 20, $class = '')
{
	static $cache = array();

	if ($cache === array()) {
		$cache = seefops_icon_paths();
	}

	$name = (string) $name;
	$size = (int) $size;
	if ($size < 8 || $size > 96) {
		$size = 20;
	}
	$body = isset($cache[$name]) ? $cache[$name] : $cache['dot'];
	$classes = trim('seefops-icon '.$class);

	return '<svg class="'.$classes.'" width="'.$size.'" height="'.$size.'" viewBox="0 0 20 20" fill="none"'
		.' stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"'
		.' aria-hidden="true" focusable="false">'.$body.'</svg>';
}

/**
 * Pick the icon that belongs to a status tone.
 *
 * @param string $tone Tone name used by badges and callouts
 * @return string      Icon name
 */
function seefops_tone_icon($tone)
{
	$map = array(
		'ok' => 'check-circle',
		'good' => 'check-circle',
		'warn' => 'alert',
		'danger' => 'x-circle',
		'bad' => 'x-circle',
		'info' => 'info',
		'accent' => 'lightning',
		'muted' => 'dot',
	);

	return isset($map[$tone]) ? $map[$tone] : 'dot';
}

/**
 * Pick an icon from a KPI label, so every card gets a sensible icon without
 * the caller having to know the icon names. Falls back to the chart icon.
 *
 * @param string $label KPI label, already translated
 * @return string       Icon name
 */
function seefops_icon_for_label($label)
{
	$needle = mb_strtolower(strip_tags((string) $label), 'UTF-8');

	$rules = array(
		// Negative or attention states first: they must win over the noun that follows them
		// ("stale leads" is about being stale, not about leads).
		'x-circle' => array('junk', 'lost', 'dead', 'rejected', 'refused'),
		'alert' => array('stale', 'overdue', 'duplicate', 'late', 'pending', 'warning'),
		'check-circle' => array('won', 'converted', 'closed', 'completed', 'done'),
		'clock' => array('follow', 'today', 'due', 'waiting', 'agenda', 'reminder'),
		'timer' => array('hour', 'time', 'duration', 'effort', 'worked'),
		'money' => array('revenue', 'payroll', 'salary', 'amount', 'value', 'cost', 'net', 'earnings', 'turnover'),
		'percent' => array('conversion', 'rate', 'ratio', 'percent', 'margin'),
		'target' => array('target', 'quota', 'goal', 'forecast', 'budget'),
		'tag' => array('source', 'campaign', 'channel', 'medium'),
		'pin' => array('location', 'city', 'region', 'area', 'branch'),
		'box' => array('equipment', 'machine', 'crane', 'stock', 'product', 'item'),
		'receipt' => array('invoice', 'quotation', 'quote', 'proposal', 'order'),
		'calendar' => array('attendance', 'present', 'absent', 'leave', 'holiday'),
		'users' => array('team', 'marketer', 'staff', 'headcount', 'employee', 'user'),
		'funnel' => array('pipeline', 'funnel', 'stage'),
		'file' => array('document', 'report', 'contract'),
		'shuffle' => array('distribution', 'routed', 'assigned'),
		'pie' => array('share', 'split', 'mix'),
		'trending-up' => array('growth', 'trend', 'delta'),
		'user-plus' => array('lead', 'prospect', 'captured', 'new'),
	);

	foreach ($rules as $icon => $keywords) {
		foreach ($keywords as $keyword) {
			if (mb_strpos($needle, $keyword, 0, 'UTF-8') !== false) {
				return $icon;
			}
		}
	}

	return 'chart';
}

/**
 * Return the brand mark as inline SVG.
 *
 * Inline (rather than an <img>) so it inherits the current colour and works on
 * the dark header without an extra request.
 *
 * @param int $size Pixel size of the square mark
 * @return string       SVG markup
 */
function seefops_brand_mark($size = 28)
{
	$size = (int) $size;

	return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 64 64" aria-hidden="true" focusable="false">'
		.'<path d="M32 10a7.5 7.5 0 0 0-7.5 7.5V22h-3.4a2.2 2.2 0 0 0 0 4.4h3.4v4.1c0 7.2 5.1 13.1 12.3 14.2v3.6a2.2 2.2 0 0 0 4.4 0v-3.7c6.4-1.4 11.2-7 11.2-13.9a2.2 2.2 0 0 0-4.4 0c0 5.4-4.4 9.8-9.8 9.8s-9.8-4.4-9.8-9.8v-4.3h7.1a2.2 2.2 0 0 0 0-4.4h-7.1v-4.5a3.1 3.1 0 1 1 6.2 0 2.2 2.2 0 0 0 4.4 0A7.5 7.5 0 0 0 32 10z" fill="currentColor"/>'
		.'<rect x="29.8" y="44.4" width="4.4" height="9.4" rx="2.2" fill="currentColor" opacity=".55"/></svg>';
}

/**
 * Open the module page wrapper. Must be paired with seefops_page_close().
 *
 * @return void
 */
function seefops_page_open()
{
	global $langs;

	// Keyboard users can jump straight past the two menus.
	print '<a class="sf-skip-link" href="#seefops-content">'.$langs->trans('SkipToContent').'</a>'."\n";
	print '<div class="seefops-page" id="seefops-content">'."\n";
}

/**
 * Close the module page wrapper and print the brand footer.
 *
 * @return void
 */
function seefops_page_close()
{
	global $langs;

	print '<div class="seefops-footnote">';
	print '<span>'.seefops_brand_mark(14).' '.dol_escape_htmltag(getDolGlobalString('MAIN_APPLICATION_TITLE', 'SEEF Ops')).'</span>';
	print '<span>&copy; 2026 SEEF Systems. '.$langs->trans('AllRightsReserved').'</span>';
	print '<span>'.$langs->trans('SEEFOpsProductLine').'</span>';
	print '</div>'."\n";
	print '</div>'."\n";
}

/**
 * Print the branded page header.
 *
 * @param string $title   Page title
 * @param string $sub     Optional subtitle line
 * @param array  $crumbs  Optional array of array('label'=>..,'url'=>..) for the breadcrumb
 * @param string $actions Optional raw HTML for the right hand action buttons
 * @param string $icon    Optional icon name of the set for this screen; the brand mark is used when empty
 * @return void
 */
function seefops_page_header($title, $sub = '', $crumbs = array(), $actions = '', $icon = '')
{
	print '<div class="seefops-pagehead">'."\n";
	if ($icon !== '') {
		print '<div class="seefops-pagehead-mark is-icon" aria-hidden="true">'.seefops_icon($icon, 24).'</div>'."\n";
	} else {
		print '<div class="seefops-pagehead-mark">'.seefops_brand_mark(28).'</div>'."\n";
	}
	print '<div class="seefops-pagehead-text">'."\n";

	if (!empty($crumbs)) {
		print '<p class="seefops-pagehead-crumb">';
		$parts = array();
		foreach ($crumbs as $crumb) {
			$label = dol_escape_htmltag($crumb['label']);
			$parts[] = (empty($crumb['url']) ? $label : '<a href="'.dol_escape_htmltag($crumb['url']).'">'.$label.'</a>');
		}
		print implode(' <span aria-hidden="true">&rsaquo;</span> ', $parts);
		print '</p>'."\n";
	}

	print '<h1 class="seefops-pagehead-title">'.dol_escape_htmltag($title).'</h1>';
	if ($sub !== '') {
		print '<p class="seefops-pagehead-sub">'.dol_escape_htmltag($sub).'</p>';
	}
	print '</div>'."\n";

	if ($actions !== '') {
		print '<div class="seefops-pagehead-actions">'.$actions.'</div>'."\n";
	}
	print '</div>'."\n";
}

/**
 * Print a pill tab strip.
 *
 * @param array  $tabs    array of array('code'=>..,'label'=>..,'url'=>..,'count'=>..,'icon'=>..)
 * @param string $current Code of the active tab
 * @return void
 */
function seefops_tabs($tabs, $current)
{
	print '<nav class="seefops-tabs" role="tablist">'."\n";
	foreach ($tabs as $tab) {
		$on = ((string) $tab['code'] === (string) $current);
		print '<a href="'.dol_escape_htmltag($tab['url']).'" role="tab"'
			.($on ? ' class="is-on" aria-current="page"' : '')
			.'>';
		if (!empty($tab['icon'])) {
			print seefops_icon($tab['icon'], 16);
		}
		print dol_escape_htmltag($tab['label']);
		if (isset($tab['count'])) {
			print ' <span class="seefops-tab-count">'.((int) $tab['count']).'</span>';
		}
		print '</a>'."\n";
	}
	print '</nav>'."\n";
}

/**
 * Print one KPI card.
 *
 * @param string $label Card label
 * @param string $value Main value, already formatted
 * @param string $hint  Optional small line under the value
 * @param string $tone  neutral|good|warn|bad|info
 * @param array  $delta Optional array('value'=>'+12%','dir'=>'up|down|flat')
 * @param string $icon  Optional icon name; guessed from the label when empty
 * @return void
 */
function seefops_kpi_card($label, $value, $hint = '', $tone = 'neutral', $delta = array(), $icon = '')
{
	$tone = in_array($tone, array('good', 'warn', 'bad', 'info', 'neutral'), true) ? $tone : 'neutral';
	if ($icon === '') {
		$icon = seefops_icon_for_label($label);
	}

	print '<div class="seefops-kpi is-'.$tone.'">';
	print '<span class="seefops-kpi-icon" aria-hidden="true">'.seefops_icon($icon, 20).'</span>';
	print '<span class="seefops-kpi-label">'.dol_escape_htmltag($label).'</span>';
	print '<span class="seefops-kpi-value">'.dol_escape_htmltag($value).'</span>';
	if (!empty($delta)) {
		$dir = (isset($delta['dir']) && in_array($delta['dir'], array('up', 'down', 'flat'), true) ? $delta['dir'] : 'flat');
		print '<span class="seefops-kpi-delta is-'.$dir.'">'.dol_escape_htmltag($delta['value']).'</span>';
	}
	if ($hint !== '') {
		print '<span class="seefops-kpi-hint">'.dol_escape_htmltag($hint).'</span>';
	}
	print '</div>'."\n";
}

/**
 * Print a small status badge.
 *
 * @param string $label Badge text
 * @param string $tone  muted|info|ok|warn|danger|accent
 * @param string $icon  Icon name; automatically chosen from the tone when null, pass '' for text only
 * @return void
 */
function seefops_badge($label, $tone = 'muted', $icon = null)
{
	$tone = in_array($tone, array('muted', 'info', 'ok', 'warn', 'danger', 'accent'), true) ? $tone : 'muted';
	if ($icon === null) {
		$icon = seefops_tone_icon($tone);
	}
	print '<span class="seefops-badge seefops-badge-'.$tone.'">';
	if ($icon !== '') {
		print seefops_icon($icon, 14);
	}
	print dol_escape_htmltag($label).'</span>';
}

/**
 * Print an inline callout box.
 *
 * @param string $text  Message
 * @param string $tone  info|warn|danger|good
 * @param string $icon  Icon name, or raw markup; automatically chosen from the tone when null
 * @return void
 */
function seefops_callout($text, $tone = 'info', $icon = null)
{
	$tone = in_array($tone, array('info', 'warn', 'danger', 'good'), true) ? $tone : 'info';
	if ($icon === null) {
		$icon = seefops_tone_icon($tone);
	}

	print '<div class="seefops-callout'.($tone !== 'info' ? ' is-'.$tone : '').'">';
	if ($icon !== '') {
		$markup = (strpbrk((string) $icon, '<&') !== false ? (string) $icon : seefops_icon($icon, 18));
		print '<span class="seefops-callout-icon" aria-hidden="true">'.$markup.'</span>';
	}
	print '<div>'.$text.'</div>';
	print '</div>'."\n";
}

/**
 * Print an empty state block with optional call to action buttons.
 *
 * @param string $title   Short headline
 * @param string $text    Explanation
 * @param string $actions Raw HTML for the buttons
 * @param string $mark    Icon name, or raw markup; defaults to a search icon
 * @return void
 */
function seefops_empty_state($title, $text = '', $actions = '', $mark = null)
{
	if ($mark === null) {
		$mark = 'search';
	}
	$markup = (strpbrk((string) $mark, '<&') !== false ? (string) $mark : seefops_icon($mark, 24));

	print '<div class="seefops-empty">';
	print '<div class="seefops-empty-mark" aria-hidden="true">'.$markup.'</div>';
	print '<div class="seefops-empty-title">'.dol_escape_htmltag($title).'</div>';
	if ($text !== '') {
		print '<p class="seefops-empty-text">'.dol_escape_htmltag($text).'</p>';
	}
	if ($actions !== '') {
		print '<div class="seefops-empty-actions">'.$actions.'</div>';
	}
	print '</div>'."\n";
}

/**
 * Build the two letter initials used by the avatar chips.
 *
 * @param string $name Full name
 * @return string      Up to two upper case letters
 */
function seefops_initials($name)
{
	$name = trim((string) $name);
	if ($name === '') {
		return '?';
	}
	$parts = preg_split('/\s+/', $name);
	$out = '';
	foreach ($parts as $part) {
		if ($part === '') {
			continue;
		}
		$out .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
		if (mb_strlen($out, 'UTF-8') >= 2) {
			break;
		}
	}

	return $out;
}

/**
 * Print an avatar chip followed by the user name.
 *
 * @param string $name User display name
 * @return void
 */
function seefops_person($name)
{
	if (trim((string) $name) === '') {
		print '<span class="seefops-quiet">-</span>';

		return;
	}
	print '<span class="seefops-person"><span class="seefops-avatar" aria-hidden="true">'
		.dol_escape_htmltag(seefops_initials($name)).'</span>'
		.dol_escape_htmltag($name).'</span>';
}

/**
 * Turn a status code into the badge tone used by the module.
 *
 * @param string $code Status code
 * @return string      muted|info|ok|warn|danger|accent
 */
function seefops_status_tone($code)
{
	$map = array(
		'won' => 'ok',
		'junk' => 'danger',
		'dead' => 'muted',
		'duplicate' => 'warn',
		'stale' => 'warn',
		'new' => 'info',
	);
	$code = strtolower((string) $code);

	return isset($map[$code]) ? $map[$code] : 'muted';
}

/**
 * Open a sticky filter toolbar. Pair with seefops_toolbar_close().
 *
 * @param bool $sticky True to keep it pinned while scrolling
 * @return void
 */
function seefops_toolbar_open($sticky = false)
{
	print '<div class="seefops-toolbar'.($sticky ? ' is-sticky' : '').'">'."\n";
}

/**
 * Close a filter toolbar.
 *
 * @return void
 */
function seefops_toolbar_close()
{
	print '</div>'."\n";
}

/**
 * Open a labelled form field. Pair with seefops_field_close().
 *
 * @param string $label    Field label
 * @param string $for      Optional id of the input
 * @param string $help     Optional helper text
 * @param bool   $required True to mark the field required
 * @return void
 */
function seefops_field_open($label, $for = '', $help = '', $required = false)
{
	print '<div class="seefops-field">';
	print '<label'.($for !== '' ? ' for="'.dol_escape_htmltag($for).'"' : '').'>'.dol_escape_htmltag($label);
	if ($required) {
		print ' <span class="seefops-required" aria-hidden="true">*</span>';
	}
	print '</label>';
	if ($help !== '') {
		print '<span class="seefops-help">'.dol_escape_htmltag($help).'</span>';
	}
}

/**
 * Close a labelled form field.
 *
 * @return void
 */
function seefops_field_close()
{
	print '</div>'."\n";
}

/**
 * Open a panel. Pair with seefops_panel_close().
 *
 * @param string $title Panel heading
 * @param string $tools Raw HTML for the heading tools
 * @param string $extra Extra classes: flush|accent|quiet
 * @return void
 */
function seefops_panel_open($title = '', $tools = '', $extra = '')
{
	$classes = 'seefops-panel';
	foreach (preg_split('/\s+/', trim($extra)) as $bit) {
		if (in_array($bit, array('flush', 'accent', 'quiet'), true)) {
			$classes .= ' is-'.$bit;
		}
	}
	print '<div class="'.$classes.'">'."\n";
	if ($title !== '' || $tools !== '') {
		print '<div class="seefops-panel-head"><span>'.dol_escape_htmltag($title).'</span>';
		if ($tools !== '') {
			print '<span class="seefops-panel-tools">'.$tools.'</span>';
		}
		print '</div>'."\n";
	}
}

/**
 * Close a panel.
 *
 * @return void
 */
function seefops_panel_close()
{
	print '</div>'."\n";
}
