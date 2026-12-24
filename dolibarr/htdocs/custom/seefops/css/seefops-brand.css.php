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
 * SEEF Ops brand layer.
 *
 * Loaded on EVERY page of the application through the module CSS hook
 * (module_parts['css']), so it always loads after the active Dolibarr theme.
 * It only changes appearance: colours, spacing, borders, radius, shadows and
 * typography. No Dolibarr core file is touched.
 *
 * Design language: clean flat surface, hairline borders, near black primary
 * actions, blue links, small radii, generous whitespace. The palette is
 * declared as tokens once and every rule below reads from it, so a reskin is a
 * matter of editing the :root block.
 *
 * It is a .php stylesheet because dark mode in Dolibarr is a constant, not a
 * class on the body, so the palette has to be decided server side.
 */

if (!defined('NOREQUIRESOC')) {
	define('NOREQUIRESOC', '1');
}
if (!defined('NOCSRFCHECK')) {
	define('NOCSRFCHECK', 1);
}
if (!defined('NOTOKENRENEWAL')) {
	define('NOTOKENRENEWAL', 1);
}
if (!defined('NOLOGIN')) {
	define('NOLOGIN', 1);
}
if (!defined('NOREQUIREHTML')) {
	define('NOREQUIREHTML', 1);
}
if (!defined('NOREQUIREAJAX')) {
	define('NOREQUIREAJAX', '1');
}

require_once __DIR__.'/../../../main.inc.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/functions2.lib.php';

top_httphead('text/css');
header('Cache-Control: max-age=3600, public, must-revalidate');

$sfDark = (getDolGlobalInt('THEME_DARKMODEENABLED') ? true : false);
$sfDensity = getDolGlobalString('SEEFOPS_UI_DENSITY', 'comfortable');
$sfAccent = getDolGlobalString('SEEFOPS_UI_ACCENT', 'graphite');

/* The accent is deliberately restrained: it is used for the focus ring, the
   selected tab marker and the brand mark only. Primary actions stay near black
   so the interface reads as calm as a desktop tool should. */
$sfAccents = array(
	'graphite' => array('500' => '#18181B', '600' => '#09090B', 'soft' => '#F4F4F5', 'ring' => 'rgba(24, 24, 27, .12)'),
	'blue' => array('500' => '#2B7FFF', '600' => '#1D5FD6', 'soft' => '#EFF6FF', 'ring' => 'rgba(43, 127, 255, .18)'),
	'teal' => array('500' => '#0D9488', '600' => '#0B7C72', 'soft' => '#F0FDFA', 'ring' => 'rgba(13, 148, 136, .18)'),
	'amber' => array('500' => '#D97706', '600' => '#B45309', 'soft' => '#FFFBEB', 'ring' => 'rgba(217, 119, 6, .18)'),
);
$sfA = isset($sfAccents[$sfAccent]) ? $sfAccents[$sfAccent] : $sfAccents['graphite'];
?>
/* ==========================================================================
   SEEF Ops — brand and interface layer
   Loaded after the Dolibarr theme on every page.
   ========================================================================== */

/* --------------------------------------------------------------------------
   Bundled typeface. Instrument Sans, variable weight 400-700, latin subsets.
   Served from this module so no request leaves the server.
   -------------------------------------------------------------------------- */

@font-face {
	font-family: 'Instrument Sans';
	font-style: normal;
	font-weight: 400 700;
	font-display: swap;
	src: url('<?php echo dol_buildpath('/seefops/img/font/instrument-sans-latin.woff2', 1); ?>') format('woff2');
	unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

@font-face {
	font-family: 'Instrument Sans';
	font-style: normal;
	font-weight: 400 700;
	font-display: swap;
	src: url('<?php echo dol_buildpath('/seefops/img/font/instrument-sans-latin-ext.woff2', 1); ?>') format('woff2');
	unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF;
}

:root {
	/* Surfaces */
	--sf-canvas: #FFFFFF;
	--sf-surface: #FFFFFF;
	--sf-surface-muted: #FAFAFA;
	--sf-surface-inset: #F4F4F5;
	--sf-overlay: rgba(9, 9, 11, .45);

	/* Hairlines. Everything is separated by a 1px line, never by a heavy border. */
	--sf-line: rgba(9, 9, 11, .10);
	--sf-line-strong: rgba(9, 9, 11, .18);

	/* Type */
	--sf-text: #09090B;
	--sf-text-soft: #52525B;
	--sf-text-muted: #71717A;
	--sf-text-faint: #A1A1AA;
	--sf-text-invert: #FAFAFA;

	/* Brand accent, kept for focus, selection and the mark */
	--sf-accent-500: <?php echo $sfA['500']; ?>;
	--sf-accent-600: <?php echo $sfA['600']; ?>;
	--sf-accent-soft: <?php echo $sfA['soft']; ?>;
	--sf-accent-ring: <?php echo $sfA['ring']; ?>;

	/* Primary action: near black, exactly like a modern desktop tool */
	--sf-primary: #18181B;
	--sf-primary-hover: #27272A;
	--sf-primary-fg: #FFFFFF;

	/* Semantic */
	--sf-green: #16A34A;
	--sf-green-soft: #F0FDF4;
	--sf-green-line: rgba(22, 163, 74, .28);
	--sf-red: #DC2626;
	--sf-red-soft: #FEF2F2;
	--sf-red-line: rgba(220, 38, 38, .28);
	--sf-amber: #D97706;
	--sf-amber-soft: #FFFBEB;
	--sf-amber-line: rgba(217, 119, 6, .28);
	--sf-blue: #2563EB;
	--sf-blue-soft: #EFF6FF;
	--sf-blue-line: rgba(37, 99, 235, .28);
	--sf-violet: #7C3AED;
	--sf-violet-soft: #F5F3FF;
	--sf-violet-line: rgba(124, 58, 237, .28);

	--sf-link: #2B7FFF;
	--sf-link-hover: #1D5FD6;

	/* Shape */
	--sf-r-xs: 4px;
	--sf-r-sm: 6px;
	--sf-r: 8px;
	--sf-r-lg: 12px;
	--sf-r-pill: 999px;
	--sf-control-r: 7px;

	/* Elevation, kept very light */
	--sf-sh-xs: 0 1px 2px rgba(9, 9, 11, .05);
	--sf-sh-sm: 0 1px 3px rgba(9, 9, 11, .08), 0 1px 2px rgba(9, 9, 11, .04);
	--sf-sh-md: 0 4px 12px rgba(9, 9, 11, .08), 0 2px 4px rgba(9, 9, 11, .04);
	--sf-sh-lg: 0 16px 40px rgba(9, 9, 11, .14);

	--sf-font: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
	--sf-mono: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace;

	--sf-s1: 4px;
	--sf-s2: 8px;
	--sf-s3: 12px;
	--sf-s4: 16px;
	--sf-s5: 24px;
	--sf-s6: 32px;

	--sf-t: .15s cubic-bezier(.4, 0, .2, 1);
}

<?php if ($sfDark) { ?>
:root {
	--sf-canvas: #09090B;
	--sf-surface: #121214;
	--sf-surface-muted: #18181B;
	--sf-surface-inset: #1F1F23;
	--sf-line: rgba(250, 250, 250, .12);
	--sf-line-strong: rgba(250, 250, 250, .22);
	--sf-text: #FAFAFA;
	--sf-text-soft: #D4D4D8;
	--sf-text-muted: #A1A1AA;
	--sf-text-faint: #71717A;
	--sf-text-invert: #09090B;
	--sf-primary: #FAFAFA;
	--sf-primary-hover: #E4E4E7;
	--sf-primary-fg: #09090B;
	--sf-accent-soft: rgba(255, 255, 255, .08);
	--sf-accent-ring: rgba(255, 255, 255, .22);
	--sf-green-soft: rgba(22, 163, 74, .16);
	--sf-red-soft: rgba(220, 38, 38, .16);
	--sf-amber-soft: rgba(217, 119, 6, .16);
	--sf-blue-soft: rgba(37, 99, 235, .18);
	--sf-violet-soft: rgba(124, 58, 237, .18);
	--sf-link: #6EA8FF;
	--sf-link-hover: #9CC4FF;
	--sf-sh-xs: 0 1px 2px rgba(0, 0, 0, .5);
	--sf-sh-sm: 0 1px 3px rgba(0, 0, 0, .5);
	--sf-sh-md: 0 4px 14px rgba(0, 0, 0, .55);
	--sf-sh-lg: 0 18px 44px rgba(0, 0, 0, .65);
}
<?php } ?>

/* --------------------------------------------------------------------------
   Base
   -------------------------------------------------------------------------- */

body {
	background: var(--sf-canvas);
	color: var(--sf-text);
	font-family: var(--sf-font);
	font-size: 14px;
	line-height: 1.55;
	-webkit-font-smoothing: antialiased;
	-moz-osx-font-smoothing: grayscale;
	text-rendering: optimizeLegibility;
}

a, a:link, a:visited {
	color: var(--sf-link);
	text-decoration: none;
	transition: color var(--sf-t);
}

a:hover, a:focus {
	color: var(--sf-link-hover);
	text-decoration: underline;
	text-underline-offset: 2px;
}

a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible,
[tabindex]:focus-visible {
	outline: 2px solid var(--sf-accent-500);
	outline-offset: 1px;
	border-radius: var(--sf-r-xs);
}

h1, h2, h3, h4, h5, h6 {
	font-weight: 600;
	letter-spacing: -.011em;
	color: var(--sf-text);
}

h1 { font-size: 20px; font-weight: 500; }
h2 { font-size: 17px; }
h3 { font-size: 15px; }
h4 { font-size: 14px; }

hr {
	border: 0;
	border-top: 1px solid var(--sf-line);
	margin: var(--sf-s5) 0;
}

small, .small { font-size: 12px; color: var(--sf-text-muted); }

code, kbd, pre, samp {
	font-family: var(--sf-mono);
	font-size: .9em;
	background: var(--sf-surface-inset);
	border-radius: var(--sf-r-xs);
	padding: 1px 5px;
}

pre { padding: 12px 14px; overflow-x: auto; border: 1px solid var(--sf-line); }

::-webkit-scrollbar { width: 10px; height: 10px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb {
	background: var(--sf-line-strong);
	border: 3px solid var(--sf-canvas);
	border-radius: var(--sf-r-pill);
}
::-webkit-scrollbar-thumb:hover { background: var(--sf-text-faint); }

::selection { background: var(--sf-accent-ring); }

/* --------------------------------------------------------------------------
   Top menu — a flat white bar with a hairline underneath.
   Dolibarr 24 renders it as ul.tmenu with li.tmenu items and a.tmenu anchors;
   the selected module carries the tmenusel class.
   -------------------------------------------------------------------------- */

ul.tmenu,
ul.tmenu > li.tmenu,
#id-container > ul.tmenu {
	background: var(--sf-surface) !important;
	border-bottom: 1px solid var(--sf-line);
	box-shadow: none !important;
}

ul.tmenu > li.tmenu {
	border-color: transparent;
}

ul.tmenu a.tmenu,
ul.tmenu .mainmenu {
	color: var(--sf-text-soft) !important;
	font-weight: 500;
	transition: background var(--sf-t), color var(--sf-t);
}

ul.tmenu a.tmenu:hover,
ul.tmenu li.tmenu:hover {
	background: var(--sf-surface-inset) !important;
	color: var(--sf-text) !important;
	text-decoration: none;
}

ul.tmenu a.tmenu.tmenusel,
ul.tmenu li.tmenusel,
ul.tmenu a.tmenu[aria-current="page"] {
	background: var(--sf-surface-inset) !important;
	color: var(--sf-text) !important;
	font-weight: 600;
	box-shadow: inset 0 -2px 0 var(--sf-primary);
}

ul.tmenu .fas,
ul.tmenu .far {
	color: var(--sf-text-muted);
}

ul.tmenu a.tmenu.tmenusel .fas,
ul.tmenu li.tmenusel .fas {
	color: var(--sf-text);
}

/* Collapsed module bar and its dropdown */
#tmenu_tooltip,
#tmenu_tooltip ul,
.tmenudiv {
	background: var(--sf-surface);
	border: 1px solid var(--sf-line);
	border-radius: var(--sf-r);
	box-shadow: var(--sf-sh-md);
}

#tmenu_tooltip a,
.tmenudiv a {
	color: var(--sf-text-soft);
}

#tmenu_tooltip a:hover,
.tmenudiv a:hover {
	background: var(--sf-surface-inset);
	color: var(--sf-text);
}

/* --------------------------------------------------------------------------
   Left menu
   -------------------------------------------------------------------------- */

#id-left,
div.vmenu {
	background: var(--sf-surface);
	border-right: 1px solid var(--sf-line);
}

#id-left .menu_titre,
div.vmenu .menu_titre {
	background: transparent;
	color: var(--sf-text-faint);
	border-radius: 0;
	letter-spacing: .06em;
	text-transform: uppercase;
	font-size: 11px;
	font-weight: 600;
	padding: 16px 12px 6px 12px;
	border-bottom: 0;
}

#id-left .menu_contenu,
div.vmenu .menu_contenu {
	border-radius: var(--sf-r-sm);
	border-left: 0;
	margin: 1px 6px;
	transition: background var(--sf-t), color var(--sf-t);
}

#id-left .menu_contenu:hover,
div.vmenu .menu_contenu:hover {
	background: var(--sf-surface-inset);
}

#id-left .menu_contenu:hover a,
div.vmenu .menu_contenu:hover a {
	color: var(--sf-text) !important;
	text-decoration: none;
}

#id-left a.vmenu,
#id-left a.vsmenu,
div.vmenu a.vmenu,
div.vmenu a.vsmenu {
	color: var(--sf-text-soft);
	font-size: 13.5px;
	transition: color var(--sf-t);
}

#id-left a.vsmenu,
div.vmenu a.vsmenu {
	color: var(--sf-text-soft);
}

#id-left .vsmenudisabled,
div.vmenu .vsmenudisabled {
	color: var(--sf-text-faint);
}

/* The "Search" box above the menu */
#id-left input.flat,
#id-left select.flat {
	font-size: 13px;
}

/* --------------------------------------------------------------------------
   Page frame
   -------------------------------------------------------------------------- */

#id-right { padding-top: 6px; }

div.fiche,
div.fichecenter,
div.fichethirdleft,
div.fichetwothirdright { background: transparent; }

/* Titles produced by load_fiche_titre() */
table.centpercent > tbody > tr.liste_titre > td.tabTitle,
tr.liste_titre td.tabTitle {
	background: transparent;
	color: var(--sf-text);
	font-weight: 600;
}

/* --------------------------------------------------------------------------
   Tabs — a segmented control, the active item is a raised white pill.
   -------------------------------------------------------------------------- */

div.tabs,
div.tabsAction,
div.tabsActionNoBottom {
	background: var(--sf-surface-inset);
	border: 1px solid var(--sf-line);
	border-radius: var(--sf-r);
	padding: 3px;
	gap: 2px;
	display: inline-flex;
	flex-wrap: wrap;
	margin-bottom: 12px;
}

div.tabs a,
div.tabsAction a,
div.tabsActionNoBottom a {
	border: 0;
	border-radius: var(--sf-r-sm);
	padding: 6px 14px;
	color: var(--sf-text-soft);
	font-weight: 500;
	font-size: 13.5px;
	transition: background var(--sf-t), color var(--sf-t), box-shadow var(--sf-t);
}

div.tabs a:hover,
div.tabsAction a:hover,
div.tabsActionNoBottom a:hover {
	background: rgba(255, 255, 255, .7);
	color: var(--sf-text);
	text-decoration: none;
}

div.tabs a.tabactive,
div.tabsAction a.tabactive,
div.tabsActionNoBottom a.tabactive,
div.tabs a.tabactive:hover {
	background: var(--sf-surface);
	border: 0;
	margin-bottom: 0;
	color: var(--sf-text) !important;
	font-weight: 600;
	box-shadow: var(--sf-sh-xs);
}

<?php if ($sfDark) { ?>
div.tabs a:hover,
div.tabsAction a:hover,
div.tabsActionNoBottom a:hover { background: rgba(255, 255, 255, .06); }
div.tabs a.tabactive,
div.tabsAction a.tabactive,
div.tabsActionNoBottom a.tabactive,
div.tabs a.tabactive:hover { background: #26262B; }
<?php } ?>

/* --------------------------------------------------------------------------
   Buttons
   -------------------------------------------------------------------------- */

input.button,
button.button,
a.button,
input.butAction,
button.butAction,
a.butAction,
input.butActionDelete,
a.butActionDelete,
input.butActionNew,
a.butActionNew,
.butAction,
.button {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 6px;
	border-radius: var(--sf-control-r);
	border: 1px solid var(--sf-line-strong);
	background: var(--sf-surface);
	color: var(--sf-text) !important;
	font-family: inherit;
	font-size: 13.5px;
	font-weight: 500;
	line-height: 1.35;
	padding: 6px 13px;
	box-shadow: var(--sf-sh-xs);
	transition: background var(--sf-t), border-color var(--sf-t), box-shadow var(--sf-t), color var(--sf-t);
	cursor: pointer;
	text-decoration: none;
}

input.button:hover,
button.button:hover,
a.button:hover,
.butAction:hover,
.button:hover {
	background: var(--sf-surface-inset);
	border-color: var(--sf-line-strong);
	text-decoration: none;
}

input.button:active,
button.button:active,
a.button:active,
.butAction:active {
	box-shadow: none;
	transform: translateY(.5px);
}

/* Primary action */
input.butAction,
button.butAction,
a.butAction,
input.butActionNew,
a.butActionNew {
	background: var(--sf-primary);
	border-color: var(--sf-primary);
	color: var(--sf-primary-fg) !important;
	font-weight: 550;
}

input.butAction:hover,
button.butAction:hover,
a.butAction:hover,
input.butActionNew:hover,
a.butActionNew:hover {
	background: var(--sf-primary-hover);
	border-color: var(--sf-primary-hover);
	color: var(--sf-primary-fg) !important;
}

/* Destructive action */
input.butActionDelete,
button.butActionDelete,
a.butActionDelete {
	background: var(--sf-surface);
	border-color: var(--sf-red-line);
	color: var(--sf-red) !important;
}

input.butActionDelete:hover,
button.butActionDelete:hover,
a.butActionDelete:hover {
	background: var(--sf-red-soft);
	border-color: var(--sf-red);
	color: var(--sf-red) !important;
}

/* Disabled */
input.button:disabled,
button.button:disabled,
input.butAction:disabled,
.butAction.disabled,
.butActionRefused,
button:disabled {
	opacity: .5;
	cursor: not-allowed;
	box-shadow: none;
	transform: none;
	background: var(--sf-surface);
	color: var(--sf-text-muted) !important;
}

/* --------------------------------------------------------------------------
   Forms
   -------------------------------------------------------------------------- */

input.flat,
select.flat,
textarea.flat,
input[type="text"].flat,
input[type="password"].flat,
input[type="number"].flat,
input[type="email"].flat,
input[type="date"].flat,
input[type="datetime-local"].flat,
input[type="search"].flat,
input[type="tel"].flat,
input[type="url"].flat,
input[type="time"].flat,
.flat:not(.button):not(.butAction):not(.badge) {
	background: var(--sf-surface);
	border: 1px solid var(--sf-line-strong);
	border-radius: var(--sf-control-r);
	color: var(--sf-text);
	font-family: inherit;
	font-size: 13.5px;
	min-height: 34px;
	padding: 5px 10px;
	transition: border-color var(--sf-t), box-shadow var(--sf-t);
}

input.flat:hover,
select.flat:hover,
textarea.flat:hover {
	border-color: var(--sf-text-faint);
}

input.flat:focus,
select.flat:focus,
textarea.flat:focus {
	border-color: var(--sf-primary);
	box-shadow: 0 0 0 3px var(--sf-accent-ring);
	outline: none;
}

input.flat:disabled,
select.flat:disabled,
textarea.flat:disabled,
input.flat[readonly] {
	background: var(--sf-surface-muted);
	color: var(--sf-text-muted);
	cursor: not-allowed;
}

textarea.flat { min-height: 72px; padding: 8px 10px; line-height: 1.5; }

input[type="checkbox"],
input[type="radio"] {
	accent-color: var(--sf-primary);
	width: 15px;
	height: 15px;
	vertical-align: -2px;
	cursor: pointer;
}

select.flat {
	appearance: none;
	-webkit-appearance: none;
	background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%2371717A' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M4 6.5 8 10.5l4-4'/%3E%3C/svg%3E");
	background-position: right 8px center;
	background-size: 15px 15px;
	background-repeat: no-repeat;
	padding-right: 30px;
}

select.flat[multiple] {
	background-image: none;
	padding-right: 8px;
}

.fieldrequired,
td.fieldrequired { color: var(--sf-red); background: transparent; }
.fieldrequired:after { color: var(--sf-red); }

/* Dolibarr's select2 replacement */
.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
	background: var(--sf-surface);
	border: 1px solid var(--sf-line-strong);
	border-radius: var(--sf-control-r);
	min-height: 34px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 32px; color: var(--sf-text); }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 32px; }

.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--focus .select2-selection--multiple {
	border-color: var(--sf-primary);
	box-shadow: 0 0 0 3px var(--sf-accent-ring);
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
	background: var(--sf-primary);
	color: var(--sf-primary-fg);
}

.select2-dropdown {
	border: 1px solid var(--sf-line);
	border-radius: var(--sf-r);
	box-shadow: var(--sf-sh-md);
	overflow: hidden;
}

/* --------------------------------------------------------------------------
   Tables — a quiet muted header, hairline rows, no heavy chrome.
   -------------------------------------------------------------------------- */

table.border,
table.noborder {
	border-radius: var(--sf-r-sm);
	border-color: var(--sf-line);
}

table.border td,
table.border th,
table.noborder td,
table.noborder th {
	border-color: var(--sf-line);
	padding: 8px 10px;
	vertical-align: middle;
}

tr.liste_titre td,
tr.liste_titre th,
.liste_titre {
	background: var(--sf-surface-muted);
	color: var(--sf-text-muted);
	font-weight: 600;
	font-size: 11.5px;
	letter-spacing: .05em;
	text-transform: uppercase;
	border-color: var(--sf-line);
	border-bottom: 1px solid var(--sf-line);
}

tr.liste_titre a,
.liste_titre a { color: var(--sf-text-soft) !important; }
tr.liste_titre a:hover { color: var(--sf-text) !important; }

/* Title rows that are not column headers keep normal case */
tr.liste_titre td.tabTitle,
tr.liste_titre td.titre { text-transform: none; letter-spacing: 0; font-size: 14px; }

tr.oddeven:nth-child(odd) td { background: var(--sf-surface); }
tr.oddeven:nth-child(even) td { background: var(--sf-surface); }

tr.oddeven:hover td { background: var(--sf-surface-muted) !important; }

tr.liste_titre_sel td,
tr.liste_titre_sel th { background: var(--sf-surface-inset) !important; }

tr.liste_total td,
.liste_total {
	background: var(--sf-surface-muted);
	font-weight: 600;
	border-top: 1px solid var(--sf-line-strong);
}

table.border tr td:first-child,
table.border tr th:first-child { border-left: 0; }
table.border tr td:last-child,
table.border tr th:last-child { border-right: 0; }

/* --------------------------------------------------------------------------
   Info blocks
   -------------------------------------------------------------------------- */

div.info, div.infooccupy {
	background: var(--sf-blue-soft);
	border: 1px solid var(--sf-blue-line);
	border-radius: var(--sf-r);
	color: var(--sf-text);
	padding: 10px 13px;
}

div.warning {
	background: var(--sf-amber-soft);
	border: 1px solid var(--sf-amber-line);
	border-radius: var(--sf-r);
	padding: 10px 13px;
}

div.error {
	background: var(--sf-red-soft);
	border: 1px solid var(--sf-red-line);
	border-radius: var(--sf-r);
	padding: 10px 13px;
}

div.ok {
	background: var(--sf-green-soft);
	border: 1px solid var(--sf-green-line);
	border-radius: var(--sf-r);
	padding: 10px 13px;
}

/* --------------------------------------------------------------------------
   Badges and tags
   -------------------------------------------------------------------------- */

.badge,
span.badge {
	border-radius: var(--sf-r-pill);
	font-weight: 550;
	font-size: 11.5px;
	letter-spacing: .01em;
	padding: 2px 9px;
	border: 1px solid var(--sf-line);
	background: var(--sf-surface-muted);
	color: var(--sf-text-soft);
}

.badge-status0, .badge-status1 { background: var(--sf-surface-inset); color: var(--sf-text-soft); }
.badge-status2, .badge-status3 { background: var(--sf-blue-soft); color: var(--sf-blue); border-color: var(--sf-blue-line); }
.badge-status4 { background: var(--sf-green-soft); color: var(--sf-green); border-color: var(--sf-green-line); }
.badge-status5 { background: var(--sf-red-soft); color: var(--sf-red); border-color: var(--sf-red-line); }
.badge-status6, .badge-status7, .badge-status8 { background: var(--sf-amber-soft); color: var(--sf-amber); border-color: var(--sf-amber-line); }
.badge-status9 { background: var(--sf-violet-soft); color: var(--sf-violet); border-color: var(--sf-violet-line); }

.tag,
span.tag {
	border-radius: var(--sf-r-xs);
	background: var(--sf-surface-inset);
	border: 1px solid var(--sf-line);
	color: var(--sf-text-soft);
}

/* --------------------------------------------------------------------------
   Pagination, dropdowns, dialogs, notifications
   -------------------------------------------------------------------------- */

.pagination li a,
.pagination li span,
ul.pagination li a {
	border-radius: var(--sf-control-r) !important;
	border-color: var(--sf-line-strong) !important;
	background: var(--sf-surface) !important;
	color: var(--sf-text) !important;
	margin: 0 2px;
	font-size: 13px;
}

.pagination li.active a,
ul.pagination li.active a {
	background: var(--sf-primary) !important;
	border-color: var(--sf-primary) !important;
	color: var(--sf-primary-fg) !important;
	font-weight: 600;
}

.pagination li a:hover { background: var(--sf-surface-inset) !important; }

.dropdown-menu,
ul.dropdown-menu {
	border: 1px solid var(--sf-line);
	border-radius: var(--sf-r);
	box-shadow: var(--sf-sh-md);
	padding: 5px;
	background: var(--sf-surface);
}

.dropdown-menu > li > a {
	border-radius: var(--sf-r-sm);
	padding: 7px 11px;
	font-size: 13.5px;
	color: var(--sf-text-soft);
}

.dropdown-menu > li > a:hover {
	background: var(--sf-surface-inset);
	color: var(--sf-text);
}

.ui-dialog {
	border-radius: var(--sf-r-lg);
	box-shadow: var(--sf-sh-lg);
	border: 1px solid var(--sf-line);
	overflow: hidden;
}

.ui-dialog .ui-dialog-titlebar {
	background: var(--sf-surface);
	color: var(--sf-text);
	border: 0;
	border-bottom: 1px solid var(--sf-line);
	border-radius: 0;
	font-weight: 600;
}

.jnotify-container { border-radius: var(--sf-r); box-shadow: var(--sf-sh-lg); }
div.jnotify-message, .jnotify-message { border-radius: var(--sf-r-sm); }

/* Dolibarr's own toast messages */
div.jnotify-container div.jnotify-message { font-family: var(--sf-font); }

/* --------------------------------------------------------------------------
   Login page — a light canvas with one centred card.
   -------------------------------------------------------------------------- */

body.login,
body.bodylogin,
#login,
div.login {
	background: var(--sf-surface-muted);
}

div.login_table,
table.login_table,
#login .login_table {
	background: var(--sf-surface);
	border: 1px solid var(--sf-line);
	border-radius: var(--sf-r-lg);
	box-shadow: var(--sf-sh-md);
	padding: 10px;
}

body.login div.login_table td,
body.bodylogin div.login_table td { color: var(--sf-text); }

body.login a,
body.bodylogin a { color: var(--sf-link); }
body.login a:hover,
body.bodylogin a:hover { color: var(--sf-link-hover); }

/* --------------------------------------------------------------------------
   Density
   -------------------------------------------------------------------------- */

<?php if ($sfDensity === 'compact') { ?>
body { font-size: 13px; }

table.border td, table.border th,
table.noborder td, table.noborder th { padding: 4px 7px !important; }

div.tabs a, div.tabsAction a, div.tabsActionNoBottom a { padding: 4px 11px; }

input.flat, select.flat, textarea.flat,
input.button, button.button, input.butAction, button.butAction {
	min-height: 30px;
	padding-top: 3px;
	padding-bottom: 3px;
}

#id-left a.vmenu, #id-left a.vsmenu { font-size: 13px; }
<?php } ?>

/* --------------------------------------------------------------------------
   Accessibility
   -------------------------------------------------------------------------- */

@media (prefers-reduced-motion: reduce) {
	* { animation-duration: .001ms !important; transition-duration: .001ms !important; }
}

.sf-sr-only {
	position: absolute;
	width: 1px;
	height: 1px;
	padding: 0;
	margin: -1px;
	overflow: hidden;
	clip: rect(0, 0, 0, 0);
	white-space: nowrap;
	border: 0;
}

.sf-skip-link {
	position: absolute;
	left: -9999px;
	top: 0;
	z-index: 9999;
	background: var(--sf-primary);
	color: var(--sf-primary-fg);
	padding: 8px 14px;
	border-radius: 0 0 var(--sf-r) 0;
	font-weight: 600;
	font-size: 13px;
}

.sf-skip-link:focus { left: 0; }
