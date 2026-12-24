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
 * SEEF Ops Lead Engine — a Dolibarr custom module.
 * This file is original work by SEEF Systems and is not part of the Dolibarr core.
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Description and activation class for module SEEF Ops Lead Engine
 */
class modSeefops extends DolibarrModules
{
	/**
	 * Constructor. Define names, constants, directories, boxes, permissions
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		global $conf;

		$this->db = $db;

		// Unique module id (must not collide with any other module)
		$this->numero = 105401;

		$this->rights_class = 'seefops';

		// Family groups modules in the module setup page
		$this->family = "crm";

		$this->module_position = '70';

		$this->name = preg_replace('/^mod/i', '', get_class($this));

		$this->description = "SEEF Ops Lead Engine";
		$this->descriptionlong = "Advanced multi-stage lead pipeline, lead data bank, duplicate detection, ".
			"lead distribution, follow-up worklist and team performance analytics.";

		$this->version = '1.0.0';

		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);

		$this->picto = 'object_generic';  // legacy Dolibarr picto, still used by the module list page

		$this->module_parts = array(
			'triggers' => 0,
			'login' => 0,
			'substitutions' => 0,
			'menus' => 0,
			'tpl' => 0,
			'barcode' => 0,
			'models' => 1, // This module provides its own PDF models for proposal, order and invoice
			'printing' => 0,
			'theme' => 0,
			'css' => array('/custom/seefops/css/seefops-brand.css.php', '/seefops/css/seefops.css'),
			'js' => array(),
			'hooks' => array(),
			'moduleforexternal' => 0,
		);

		$this->dirs = array("/seefops/temp");

		$this->config_page_url = array("setup.php@seefops");

		$this->hidden = false;
		$this->depends = array();
		$this->requiredby = array();
		$this->conflictwith = array();

		$this->langfiles = array("seefops@seefops");

		$this->phpmin = array(8, 1);
		$this->need_dolibarr_version = array(18, 0);

		$this->warnings_activation = array();
		$this->warnings_activation_ext = array();

		// Constants created when the module is activated
		$this->const = array(
			0 => array('SEEFOPS_DUPLICATE_CHECK_ON', 'chaine', '1', 'Detect duplicate leads by phone/email', 1),
			1 => array('SEEFOPS_DISTRIBUTION_MODE', 'chaine', 'manual', 'Lead distribution mode: manual, roundrobin or loadbalance', 1),
			2 => array('SEEFOPS_STALE_DAYS', 'chaine', '3', 'Days without activity before a lead is flagged stale', 1),
			3 => array('SEEFOPS_RECENT_DAYS', 'chaine', '2', 'Days treated as recent when removing duplicates', 1),
			4 => array('SEEFOPS_LOCATION_STRICT', 'chaine', '0', 'Restrict users without an assigned location to no data at all', 1),
			5 => array('MAIN_APPLICATION_TITLE', 'chaine', 'SEEF Ops', 'Application name shown in the browser title and on the login page', 1),
			6 => array('MAIN_FAVICON_URL', 'chaine', '/custom/seefops/img/seefops-favicon.svg', 'SEEF Ops favicon', 1),
			// Palette handed to the Dolibarr theme engine so its own generated CSS matches.
			7 => array('THEME_ELDY_TOPMENU_BACK1', 'chaine', '255,255,255', 'SEEF Ops top menu colour', 1),
			8 => array('THEME_ELDY_BACKTITLE1', 'chaine', '250,250,250', 'SEEF Ops title bar colour', 1),
			9 => array('THEME_ELDY_BTNACTION', 'chaine', '18181B', 'SEEF Ops primary button colour', 1),
			10 => array('THEME_ELDY_TEXTBTNACTION', 'chaine', 'FFFFFF', 'SEEF Ops primary button text colour', 1),
			11 => array('THEME_ELDY_TEXTLINK', 'chaine', '2B7FFF', 'SEEF Ops link colour', 1),
			12 => array('THEME_ELDY_BACKBODY', 'chaine', '255,255,255', 'SEEF Ops page background colour', 1),
			13 => array('SEEFOPS_UI_DENSITY', 'chaine', 'comfortable', 'Interface density: comfortable or compact', 1),
			14 => array('SEEFOPS_UI_ACCENT', 'chaine', 'graphite', 'Interface accent colour: graphite, blue, teal or amber', 1),
			// PDF letterhead
			15 => array('SEEFOPS_COMPANY_NTN', 'chaine', '', 'National Tax Number printed on the generated PDF documents', 1),
			16 => array('SEEFOPS_COMPANY_STRN', 'chaine', '', 'Sales Tax Registration Number printed on the generated PDF documents', 1),
			17 => array('SEEFOPS_PDF_TERMS', 'chaine', '', 'Terms and conditions printed at the bottom of the generated PDF documents', 1),
			18 => array('SEEFOPS_PDF_MODEL_ON', 'chaine', '1', 'Use the SEEF Ops letterhead PDF model by default', 1),
		);

		if (!isset($conf->seefops) || !isset($conf->seefops->enabled)) {
			$conf->seefops = new stdClass();
			$conf->seefops->enabled = 0;
		}

		$this->tabs = array(
			array('data' => 'thirdparty:+seefopsleads:SEEFOpsLeads:seefops@seefops:$user->hasRight("seefops","leadall","read"):/seefops/leads/list.php?socid=__ID__'),
			array('data' => 'user:+seefopsperf:SEEFOpsPerformance:seefops@seefops:$user->hasRight("seefops","performance","read"):/seefops/leads/performance.php?userid=__ID__'),
		);

		// Editable dictionaries (available under Setup > Dictionaries)
		$this->dictionaries = array(
			'langs' => 'seefops@seefops',
			'tabname' => array(
				MAIN_DB_PREFIX."c_seefops_stage",
				MAIN_DB_PREFIX."c_seefops_source",
				MAIN_DB_PREFIX."c_seefops_campaign",
				MAIN_DB_PREFIX."c_seefops_outcome",
				MAIN_DB_PREFIX."c_seefops_junkreason",
				MAIN_DB_PREFIX."c_seefops_project",
				MAIN_DB_PREFIX."c_seefops_attstatus",
				MAIN_DB_PREFIX."c_seefops_location",
			),
			'tablib' => array("SEEFOpsPipelineStages", "SEEFOpsLeadSources", "SEEFOpsLeadCampaigns", "SEEFOpsLeadOutcomes", "SEEFOpsJunkReasons", "SEEFOpsLeadProjects", "SEEFOpsAttendanceStatuses", "SEEFOpsLocations"),
			'tabsql' => array(
				'SELECT f.rowid, f.code, f.label, f.position, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_stage as f',
				'SELECT f.rowid, f.code, f.label, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_source as f',
				'SELECT f.rowid, f.code, f.label, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_campaign as f',
				'SELECT f.rowid, f.code, f.label, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_outcome as f',
				'SELECT f.rowid, f.code, f.label, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_junkreason as f',
				'SELECT f.rowid, f.code, f.label, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_project as f',
				'SELECT f.rowid, f.code, f.label, f.default_hours, f.counts_as_present, f.position, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_attstatus as f',
				'SELECT f.rowid, f.code, f.label, f.city, f.active FROM '.MAIN_DB_PREFIX.'c_seefops_location as f',
			),
			'tabsqlsort' => array("position ASC", "label ASC", "label ASC", "label ASC", "label ASC", "label ASC", "position ASC", "label ASC"),
			'tabfield' => array("code,label,position", "code,label", "code,label", "code,label", "code,label", "code,label", "code,label,default_hours,counts_as_present,position", "code,label,city"),
			'tabfieldvalue' => array("code,label,position", "code,label", "code,label", "code,label", "code,label", "code,label", "code,label,default_hours,counts_as_present,position", "code,label,city"),
			'tabfieldinsert' => array("code,label,position", "code,label", "code,label", "code,label", "code,label", "code,label", "code,label,default_hours,counts_as_present,position", "code,label,city"),
			'tabrowid' => array("rowid", "rowid", "rowid", "rowid", "rowid", "rowid", "rowid", "rowid"),
			'tabcond' => array(
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
				'$conf->seefops->enabled',
			),
			'tabhelp' => array("", "", "", "", "", "", "", ""),
		);

		$this->boxes = array();
		$this->cronjobs = array();

		// Permissions
		$this->rights = array();
		$r = 0;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read own leads';
		$this->rights[$r][4] = 'lead';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Create and update leads';
		$this->rights[$r][4] = 'lead';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Delete leads';
		$this->rights[$r][4] = 'lead';
		$this->rights[$r][5] = 'delete';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read all leads (data bank)';
		$this->rights[$r][4] = 'leadall';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Distribute and reassign leads';
		$this->rights[$r][4] = 'lead';
		$this->rights[$r][5] = 'assign';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read team performance analytics';
		$this->rights[$r][4] = 'performance';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read sales dashboard';
		$this->rights[$r][4] = 'dashboard';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Set monthly targets and acquisition costs';
		$this->rights[$r][4] = 'kpi';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Manage routing rules and marketer roster';
		$this->rights[$r][4] = 'rule';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read machinery sales screens';
		$this->rights[$r][4] = 'sales';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Create machinery quotations and equipment';
		$this->rights[$r][4] = 'sales';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Read attendance and payroll';
		$this->rights[$r][4] = 'hr';
		$this->rights[$r][5] = 'read';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Mark attendance and manage payroll items';
		$this->rights[$r][4] = 'hr';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->rights[$r][0] = $this->numero + $r + 1;
		$this->rights[$r][1] = 'Manage locations and role profiles';
		$this->rights[$r][4] = 'acl';
		$this->rights[$r][5] = 'write';
		$r++;

		// Menus
		$this->menu = array();
		$r = 0;

		$this->menu[$r++] = array(
			'fk_menu' => '',
			'type' => 'top',
			'titre' => 'SEEFOpsTopMenu',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-grid"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => '',
			'url' => '/seefops/dashboard.php',
			'langs' => 'seefops@seefops',
			'position' => 1000 + $r,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "lead", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsDashboard',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-dashboard"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_dashboard',
			'url' => '/seefops/dashboard.php',
			'langs' => 'seefops@seefops',
			'position' => 1005,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "dashboard", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsPipeline',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-funnel"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_pipeline',
			'url' => '/seefops/leads/list.php',
			'langs' => 'seefops@seefops',
			'position' => 1010,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "lead", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsTodaysWork',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-clock"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_todayswork',
			'url' => '/seefops/leads/todayswork.php',
			'langs' => 'seefops@seefops',
			'position' => 1020,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "lead", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsDataBank',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-database"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_databank',
			'url' => '/seefops/leads/databank.php',
			'langs' => 'seefops@seefops',
			'position' => 1030,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "leadall", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsDuplicates',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-copy"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_duplicates',
			'url' => '/seefops/leads/databank.php?filter=duplicates',
			'langs' => 'seefops@seefops',
			'position' => 1040,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "leadall", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsDistribution',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-shuffle"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_distribution',
			'url' => '/seefops/leads/distribution.php',
			'langs' => 'seefops@seefops',
			'position' => 1050,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "lead", "assign")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsSales',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-tag"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_sales',
			'url' => '/seefops/sales.php',
			'langs' => 'seefops@seefops',
			'position' => 1052,
			'enabled' => '$conf->seefops->enabled && $conf->propale->enabled',
			'perms' => '$user->hasRight("seefops", "sales", "read")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsHr',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-users"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_hr',
			'url' => '/seefops/hr.php',
			'langs' => 'seefops@seefops',
			'position' => 1057,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "hr", "read") || $user->hasRight("seefops", "hr", "write")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsAcl',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-shield"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_acl',
			'url' => '/seefops/acl.php',
			'langs' => 'seefops@seefops',
			'position' => 1058,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "acl", "write") || $user->admin',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsRules',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-route"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_rules',
			'url' => '/seefops/admin/rules.php',
			'langs' => 'seefops@seefops',
			'position' => 1055,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "lead", "assign") || $user->hasRight("seefops", "rule", "write")',
			'target' => '',
			'user' => 2,
		);

		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=seefops',
			'type' => 'left',
			'titre' => 'SEEFOpsPerformance',
			'prefix' => '<span class="tmenuimageforpng sf-mi sf-mi-chart"></span>',
			'mainmenu' => 'seefops',
			'leftmenu' => 'seefops_performance',
			'url' => '/seefops/leads/performance.php',
			'langs' => 'seefops@seefops',
			'position' => 1060,
			'enabled' => '$conf->seefops->enabled',
			'perms' => '$user->hasRight("seefops", "performance", "read")',
			'target' => '',
			'user' => 2,
		);
	}

	/**
	 * Function called when module is enabled.
	 *
	 * @param string $options Options when enabling module ('', 'noboxes')
	 * @return int            1 if OK, 0 if KO
	 */
	public function init($options = '')
	{
		global $conf, $langs;

		$result = $this->_load_tables('/seefops/sql/');
		if ($result < 0) {
			return -1;
		}

		// Sieve out the tests we already registered
		$this->addExtraFields();

		$this->remove($options);

		// Dolibarr discovers the PDF models of a module through llx_document_model,
		// so the three SEEF Ops models are declared here. Delete then insert keeps
		// re-activation idempotent.
		$sql = array(
			"DELETE FROM ".MAIN_DB_PREFIX."document_model WHERE nom = 'seefops' AND type = 'propal' AND entity = ".((int) $conf->entity),
			"INSERT INTO ".MAIN_DB_PREFIX."document_model (nom, type, entity, libelle) VALUES ('seefops', 'propal', ".((int) $conf->entity).", 'SEEF Ops quotation')",
			"DELETE FROM ".MAIN_DB_PREFIX."document_model WHERE nom = 'seefops' AND type = 'order' AND entity = ".((int) $conf->entity),
			"INSERT INTO ".MAIN_DB_PREFIX."document_model (nom, type, entity, libelle) VALUES ('seefops', 'order', ".((int) $conf->entity).", 'SEEF Ops order')",
			"DELETE FROM ".MAIN_DB_PREFIX."document_model WHERE nom = 'seefops' AND type = 'invoice' AND entity = ".((int) $conf->entity),
			"INSERT INTO ".MAIN_DB_PREFIX."document_model (nom, type, entity, libelle) VALUES ('seefops', 'invoice', ".((int) $conf->entity).", 'SEEF Ops invoice')",
		);

		return $this->_init($sql, $options);
	}

	/**
	 * Function called when module is disabled.
	 *
	 * @param string $options Options when disabling module ('', 'noboxes')
	 * @return int            1 if OK, 0 if KO
	 */
	public function remove($options = '')
	{
		$sql = array();

		return $this->_remove($sql, $options);
	}

	/**
	 * Register the SEEF Ops extra fields used by the machinery sales screens.
	 * Safe to call repeatedly: an attribute that already exists is left untouched.
	 *
	 * @return int Number of attributes added
	 */
	private function addExtraFields()
	{
		require_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';

		$extrafields = new ExtraFields($this->db);

		// attrname, label, type, position, size, element, unique, required, default, param
		$attributes = array(
			// Machinery master data on a product or service
			array('seefops_equipment', 'SEEFOpsEquipment', 'boolean', 100, 1, 'product', 0, 0, '0', ''),
			array('seefops_model', 'SEEFOpsEquipmentModel', 'varchar', 101, 64, 'product', 0, 0, '', ''),
			array('seefops_capacity', 'SEEFOpsCapacity', 'varchar', 102, 64, 'product', 0, 0, '', ''),
			array('seefops_rate_day', 'SEEFOpsRatePerDay', 'price', 103, 24, 'product', 0, 0, '', ''),
			array('seefops_rate_hour', 'SEEFOpsRatePerHour', 'price', 104, 24, 'product', 0, 0, '', ''),
			array('seefops_serial', 'SEEFOpsSerialNumber', 'varchar', 105, 64, 'product', 0, 0, '', ''),

			// Rental context carried on the commercial documents
			array('seefops_site', 'SEEFOpsSiteLocation', 'varchar', 200, 255, 'propal', 0, 0, '', ''),
			array('seefops_rental_start', 'SEEFOpsRentalStart', 'date', 201, 0, 'propal', 0, 0, '', ''),
			array('seefops_rental_end', 'SEEFOpsRentalEnd', 'date', 202, 0, 'propal', 0, 0, '', ''),
			array('seefops_operator', 'SEEFOpsOperatorRequired', 'boolean', 203, 1, 'propal', 0, 0, '0', ''),
			array('seefops_delivery', 'SEEFOpsDeliveryIncluded', 'boolean', 204, 1, 'propal', 0, 0, '0', ''),

			array('seefops_location', 'SEEFOpsLocation', 'varchar', 199, 32, 'propal', 0, 0, '', ''),
			array('seefops_location', 'SEEFOpsLocation', 'varchar', 199, 32, 'commande', 0, 0, '', ''),
			array('seefops_location', 'SEEFOpsLocation', 'varchar', 199, 32, 'facture', 0, 0, '', ''),

			array('seefops_site', 'SEEFOpsSiteLocation', 'varchar', 200, 255, 'commande', 0, 0, '', ''),
			array('seefops_rental_start', 'SEEFOpsRentalStart', 'date', 201, 0, 'commande', 0, 0, '', ''),
			array('seefops_rental_end', 'SEEFOpsRentalEnd', 'date', 202, 0, 'commande', 0, 0, '', ''),
			array('seefops_serial', 'SEEFOpsSerialNumber', 'varchar', 205, 64, 'commande', 0, 0, '', ''),
			array('seefops_site_delivered', 'SEEFOpsSiteDelivered', 'boolean', 206, 1, 'commande', 0, 0, '0', ''),
		);

		$added = 0;

		foreach ($attributes as $attribute) {
			list($attrname, $label, $type, $pos, $size, $elementtype, $unique, $required, $default, $param) = $attribute;

			// Column lives in <element>_extrafields; skip when it is already there
			$table = MAIN_DB_PREFIX.$elementtype.'_extrafields';
			$sql = "SELECT COUNT(*) as nb FROM information_schema.columns";
			$sql .= " WHERE table_schema = DATABASE() AND table_name = '".$this->db->escape($table)."'";
			$sql .= " AND column_name = '".$this->db->escape($attrname)."'";

			$resql = $this->db->query($sql);
			if ($resql) {
				$obj = $this->db->fetch_object($resql);
				$this->db->free($resql);

				if ($obj && (int) $obj->nb > 0) {
					continue;
				}
			}

			$result = $extrafields->addExtraField(
				$attrname,
				$label,
				$type,
				$pos,
				$size,
				$elementtype,
				$unique,
				$required,
				$default,
				$param,
				1,          // alwayseditable
				'',         // perms
				'-1',       // list
				'',         // help
				'',         // computed
				'',         // entity
				'seefops@seefops'
			);

			if ($result > 0) {
				$added++;
			}
		}

		return $added;
	}
}
