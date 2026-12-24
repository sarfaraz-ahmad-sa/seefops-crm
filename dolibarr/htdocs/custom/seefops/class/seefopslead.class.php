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
 * SEEF Ops Lead Engine — lead object.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for SEEF Ops lead
 */
class SeefopsLead extends CommonObject
{
	/** @var string */
	public $element = 'seefops_lead';

	/** @var string */
	public $table_element = 'seefops_lead';

	/** @var string */
	public $picto = 'object_generic';

	/** @var int Multi entity management */
	public $ismultientitymanaged = 1;

	/** @var int Set to 1 to manage extra fields */
	public $isextrafieldmanaged = 0;

	/** @var string[] Status list */
	public $statuts = array();

	/**
	 * @var array<string,array<string,mixed>> Object fields
	 */
	public $fields = array(
		'rowid' => array('type' => 'integer', 'label' => 'TechnicalID', 'enabled' => 1, 'visible' => -2, 'notnull' => 1, 'index' => 1, 'position' => 1),
		'ref' => array('type' => 'varchar(30)', 'label' => 'Ref', 'enabled' => 1, 'visible' => 1, 'notnull' => 1, 'position' => 20),
		'name' => array('type' => 'varchar(160)', 'label' => 'Name', 'enabled' => 1, 'visible' => 1, 'notnull' => 1, 'position' => 25),
		'company' => array('type' => 'varchar(160)', 'label' => 'Company', 'enabled' => 1, 'visible' => 1, 'position' => 30),
		'phone' => array('type' => 'varchar(30)', 'label' => 'Phone', 'enabled' => 1, 'visible' => 1, 'position' => 35),
		'email' => array('type' => 'varchar(160)', 'label' => 'Email', 'enabled' => 1, 'visible' => 1, 'position' => 40),
		'source_code' => array('type' => 'varchar(32)', 'label' => 'Source', 'enabled' => 1, 'visible' => 1, 'position' => 45),
		'campaign_code' => array('type' => 'varchar(32)', 'label' => 'Campaign', 'enabled' => 1, 'visible' => 1, 'position' => 50),
		'project_code' => array('type' => 'varchar(32)', 'label' => 'Project', 'enabled' => 1, 'visible' => 1, 'position' => 55),
		'industry' => array('type' => 'varchar(64)', 'label' => 'Industry', 'enabled' => 1, 'visible' => 1, 'position' => 60),
		'city' => array('type' => 'varchar(64)', 'label' => 'City', 'enabled' => 1, 'visible' => 1, 'position' => 65),
		'location_code' => array('type' => 'varchar(32)', 'label' => 'SEEFOpsLocation', 'enabled' => 1, 'visible' => 1, 'position' => 68),
		'address' => array('type' => 'varchar(255)', 'label' => 'Address', 'enabled' => 1, 'visible' => 1, 'position' => 70),
		'stage_code' => array('type' => 'varchar(32)', 'label' => 'Stage', 'enabled' => 1, 'visible' => 1, 'notnull' => 1, 'position' => 75),
		'outcome_code' => array('type' => 'varchar(32)', 'label' => 'Outcome', 'enabled' => 1, 'visible' => 1, 'position' => 80),
		'junk_reason_code' => array('type' => 'varchar(32)', 'label' => 'JunkReason', 'enabled' => 1, 'visible' => 1, 'position' => 85),
		'revenue' => array('type' => 'double(24,8)', 'label' => 'Revenue', 'enabled' => 1, 'visible' => 1, 'position' => 90),
		'fk_soc' => array('type' => 'integer: Societe: societe/class/societe.class.php', 'label' => 'ThirdParty', 'enabled' => 1, 'visible' => 1, 'position' => 95),
		'fk_user_owner' => array('type' => 'integer:User:user/class/user.class.php', 'label' => 'AssignedTo', 'enabled' => 1, 'visible' => 1, 'position' => 100),
		'fk_user_creator' => array('type' => 'integer:User:user/class/user.class.php', 'label' => 'CreatedBy', 'enabled' => 1, 'visible' => -2, 'position' => 105),
		'fk_user_modifier' => array('type' => 'integer:User:user/class/user.class.php', 'label' => 'ModifiedBy', 'enabled' => 1, 'visible' => -2, 'position' => 110),
		'date_contacted' => array('type' => 'datetime', 'label' => 'DateContacted', 'enabled' => 1, 'visible' => 1, 'position' => 115),
		'date_last_followup' => array('type' => 'datetime', 'label' => 'LastFollowUp', 'enabled' => 1, 'visible' => 1, 'position' => 120),
		'date_next_followup' => array('type' => 'datetime', 'label' => 'NextFollowUp', 'enabled' => 1, 'visible' => 1, 'position' => 125),
		'date_won' => array('type' => 'datetime', 'label' => 'DateWon', 'enabled' => 1, 'visible' => 1, 'position' => 130),
		'duration_call' => array('type' => 'integer', 'label' => 'CallDuration', 'enabled' => 1, 'visible' => 1, 'position' => 135),
		'recording_url' => array('type' => 'varchar(255)', 'label' => 'Recording', 'enabled' => 1, 'visible' => 1, 'position' => 140),
		'is_duplicate' => array('type' => 'integer', 'label' => 'IsDuplicate', 'enabled' => 1, 'visible' => 1, 'position' => 145),
		'fk_lead_duplicate_of' => array('type' => 'integer', 'label' => 'DuplicateOf', 'enabled' => 1, 'visible' => 1, 'position' => 150),
		'note_private' => array('type' => 'text', 'label' => 'NotePrivate', 'enabled' => 1, 'visible' => 1, 'position' => 155),
		'note_public' => array('type' => 'text', 'label' => 'NotePublic', 'enabled' => 1, 'visible' => 1, 'position' => 160),
		'status' => array('type' => 'integer', 'label' => 'Status', 'enabled' => 1, 'visible' => 1, 'notnull' => 1, 'position' => 165),
		'datec' => array('type' => 'datetime', 'label' => 'DateCreation', 'enabled' => 1, 'visible' => 1, 'position' => 170),
		'tms' => array('type' => 'timestamp', 'label' => 'DateModification', 'enabled' => 1, 'visible' => -2, 'notnull' => 1, 'position' => 175),
	);

	/** @var int */
	public $rowid;
	/** @var string */
	public $ref;
	/** @var string */
	public $name;
	/** @var string */
	public $company;
	/** @var string */
	public $phone;
	/** @var string */
	public $email;
	/** @var string */
	public $source_code;
	/** @var string */
	public $campaign_code;
	/** @var string */
	public $project_code;
	/** @var string */
	public $industry;
	/** @var string */
	public $city;
	/** @var string */
	public $location_code;
	/** @var string */
	public $address;
	/** @var string */
	public $stage_code;
	/** @var string */
	public $outcome_code;
	/** @var string */
	public $junk_reason_code;
	/** @var float */
	public $revenue;
	/** @var int */
	public $fk_soc;
	/** @var int */
	public $fk_user_owner;
	/** @var int */
	public $fk_user_creator;
	/** @var int */
	public $fk_user_modifier;
	/** @var int */
	public $date_contacted;
	/** @var int */
	public $date_last_followup;
	/** @var int */
	public $date_next_followup;
	/** @var int */
	public $date_won;
	/** @var int */
	public $duration_call;
	/** @var string */
	public $recording_url;
	/** @var int */
	public $is_duplicate;
	/** @var int */
	public $fk_lead_duplicate_of;
	/** @var string */
	public $note_private;
	/** @var string */
	public $note_public;
	/** @var int */
	public $status;
	/** @var int */
	public $datec;
	/** @var int */
	public $tms;

	/** @var SeefopsLeadNote[] Notes / follow-up lines */
	public $lines = array();

	/** @var int Number of notes */
	public $line_count = 0;

	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;

		$this->statuts[1] = 'Active';
		$this->statuts[0] = 'Archived';

		$this->status = 1;
		$this->stage_code = 'new';
		$this->is_duplicate = 0;
		$this->revenue = 0;
	}

	/**
	 * Return the reference of the object
	 *
	 * @param int $mode 0=auto, 1=...
	 * @return string
	 */
	public function getRef()
	{
		return $this->ref;
	}

	/**
	 * Return clicable link of object
	 *
	 * @param int    $withpicto 0=No picto, 1=Include picto into link, 2=Only picto
	 * @param string $option    'nolink' to not add link
	 * @param int    $notooltip 1=Disable tooltip
	 * @param string $morecss   More CSS
	 * @return string
	 */
	public function getNomUrl($withpicto = 0, $option = '', $notooltip = 0, $morecss = '')
	{
		global $langs;

		$result = '';
		$label = img_picto('', $this->picto).' <u>'.$langs->trans("SEEFOpsLead").'</u><br>';
		$label .= '<b>'.$langs->trans('Ref').':</b> '.$this->ref;
		if ($this->name) {
			$label .= '<br><b>'.$langs->trans('Name').':</b> '.$this->name;
		}
		if ($this->phone) {
			$label .= '<br><b>'.$langs->trans('Phone').':</b> '.$this->phone;
		}

		$url = dol_buildpath('/seefops/leads/card.php', 1).'?id='.$this->rowid;

		if ($option == 'nolink') {
			$linkclose = '';
		} else {
			$linkclose = ' title="'.dol_escape_htmltag($label, 1).'" class="classfortooltip'.($morecss ? ' '.$morecss : '').'"';
		}

		if ($option == 'nolink') {
			$result = $this->ref;
		} else {
			$result = '<a href="'.$url.'"'.$linkclose.'>';
		}

		if ($withpicto) {
			$result .= img_picto($langs->trans("SEEFOpsLead"), $this->picto, 'class="paddingright"');
		}
		if ($withpicto != 2) {
			$result .= ($option == 'nolink' ? $this->ref : $this->ref);
		}
		if ($option != 'nolink') {
			$result .= '</a>';
		}

		return $result;
	}

	/**
	 * Create the lead in database
	 *
	 * @param User $user      User that creates
	 * @param int  $notrigger 0=launch triggers after, 1=disable triggers
	 * @return int            New id if OK, <0 if KO
	 */
	public function create($user, $notrigger = 0)
	{
		global $conf, $langs;

		$this->db->begin();

		$now = dol_now();

		if (empty($this->datec)) {
			$this->datec = $now;
		}
		if (empty($this->fk_user_creator)) {
			$this->fk_user_creator = $user->id;
		}
		if (empty($this->fk_user_owner)) {
			$this->fk_user_owner = $user->id;
		}
		if (empty($this->stage_code)) {
			$this->stage_code = 'new';
		}
		if (empty($this->status)) {
			$this->status = 1;
		}

		// Reference generation
		if (empty($this->ref)) {
			$this->ref = $this->getNextRef();
		}

		$error = 0;

		if (empty($this->name)) {
			$this->error = $langs->trans('ErrorFieldRequired', $langs->trans('Name'));
			$this->db->rollback();
			return -1;
		}

		$sql = "INSERT INTO ".MAIN_DB_PREFIX.$this->table_element." (";
		$sql .= "entity, ref, name, company, phone, email, source_code, campaign_code, project_code,";
		$sql .= " industry, city, address, location_code, stage_code, outcome_code, junk_reason_code, revenue,";
		$sql .= " fk_user_owner, fk_user_creator, date_contacted, date_last_followup, date_next_followup,";
		$sql .= " is_duplicate, fk_lead_duplicate_of, status, datec";
		$sql .= ") VALUES (";
		$sql .= ((int) $conf->entity);
		$sql .= ", '".$this->db->escape($this->ref)."'";
		$sql .= ", '".$this->db->escape($this->name)."'";
		$sql .= ", ".($this->company !== '' && $this->company !== null ? "'".$this->db->escape($this->company)."'" : "NULL");
		$sql .= ", ".($this->phone !== '' && $this->phone !== null ? "'".$this->db->escape($this->phone)."'" : "NULL");
		$sql .= ", ".($this->email !== '' && $this->email !== null ? "'".$this->db->escape($this->email)."'" : "NULL");
		$sql .= ", ".($this->source_code ? "'".$this->db->escape($this->source_code)."'" : "NULL");
		$sql .= ", ".($this->campaign_code ? "'".$this->db->escape($this->campaign_code)."'" : "NULL");
		$sql .= ", ".($this->project_code ? "'".$this->db->escape($this->project_code)."'" : "NULL");
		$sql .= ", ".($this->industry ? "'".$this->db->escape($this->industry)."'" : "NULL");
		$sql .= ", ".($this->city ? "'".$this->db->escape($this->city)."'" : "NULL");
		$sql .= ", ".($this->address ? "'".$this->db->escape($this->address)."'" : "NULL");
		$sql .= ", ".($this->location_code ? "'".$this->db->escape($this->location_code)."'" : "NULL");
		$sql .= ", '".$this->db->escape($this->stage_code)."'";
		$sql .= ", ".($this->outcome_code ? "'".$this->db->escape($this->outcome_code)."'" : "NULL");
		$sql .= ", ".($this->junk_reason_code ? "'".$this->db->escape($this->junk_reason_code)."'" : "NULL");
		$sql .= ", ".((float) $this->revenue);
		$sql .= ", ".((int) $this->fk_user_owner);
		$sql .= ", ".((int) $this->fk_user_creator);
		$sql .= ", ".($this->date_contacted ? "'".$this->db->idate($this->date_contacted)."'" : "NULL");
		$sql .= ", ".($this->date_last_followup ? "'".$this->db->idate($this->date_last_followup)."'" : "NULL");
		$sql .= ", ".($this->date_next_followup ? "'".$this->db->idate($this->date_next_followup)."'" : "NULL");
		$sql .= ", ".((int) $this->is_duplicate);
		$sql .= ", ".($this->fk_lead_duplicate_of ? ((int) $this->fk_lead_duplicate_of) : "NULL");
		$sql .= ", ".((int) $this->status);
		$sql .= ", '".$this->db->idate($this->datec)."'";
		$sql .= ")";

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			$error++;
		}

		if (!$error) {
			$this->rowid = $this->db->last_insert_id(MAIN_DB_PREFIX.$this->table_element);
		}

		// Notes
		if (!$error && !empty($this->note_private)) {
			$this->updateNote($user);
		}

		if (!$error && !$notrigger && empty($conf->global->MAIN_DISABLE_TRIGGERS)) {
			$this->call_trigger('SEEFOPS_LEAD_CREATE', $user);
			if ($this->error) {
				$error++;
			}
		}

		if ($error) {
			$this->db->rollback();
			return -1;
		}

		$this->db->commit();
		return $this->rowid;
	}

	/**
	 * Build the next lead reference
	 *
	 * @return string
	 */
	public function getNextRef()
	{
		$prefix = 'LD-'.dol_print_date(dol_now(), '%y%m').'-';

		$sql = "SELECT MAX(ref) as maxref FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE ref LIKE '".$this->db->escape($prefix)."%'";

		$resql = $this->db->query($sql);
		$num = 0;
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			if ($obj && $obj->maxref) {
				$num = (int) substr($obj->maxref, strlen($prefix));
			}
		}

		return $prefix.str_pad((string) ($num + 1), 5, '0', STR_PAD_LEFT);
	}

	/**
	 * Load object in memory from the database
	 *
	 * @param int    $id  Id of lead
	 * @param string $ref Ref of lead
	 * @return int        >0 if OK, 0 if not found, <0 if KO
	 */
	public function fetch($id, $ref = '')
	{
		global $conf;

		$sql = "SELECT t.rowid, t.entity, t.ref, t.name, t.company, t.phone, t.email,";
		$sql .= " t.source_code, t.campaign_code, t.project_code, t.industry, t.city, t.address, t.location_code,";
		$sql .= " t.stage_code, t.outcome_code, t.junk_reason_code, t.revenue, t.fk_soc,";
		$sql .= " t.fk_user_owner, t.fk_user_creator, t.fk_user_modifier,";
		$sql .= " t.date_contacted, t.date_last_followup, t.date_next_followup, t.date_won,";
		$sql .= " t.duration_call, t.recording_url, t.is_duplicate, t.fk_lead_duplicate_of,";
		$sql .= " t.note_private, t.note_public, t.status, t.datec, t.tms";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		if ($ref) {
			$sql .= " AND t.ref = '".$this->db->escape($ref)."'";
		} else {
			$sql .= " AND t.rowid = ".((int) $id);
		}

		$resql = $this->db->query($sql);
		if ($resql) {
			if ($this->db->num_rows($resql)) {
				$obj = $this->db->fetch_object($resql);

				$this->id = $obj->rowid;
				$this->rowid = $obj->rowid;
				$this->entity = $obj->entity;
				$this->ref = $obj->ref;
				$this->name = $obj->name;
				$this->company = $obj->company;
				$this->phone = $obj->phone;
				$this->email = $obj->email;
				$this->source_code = $obj->source_code;
				$this->campaign_code = $obj->campaign_code;
				$this->project_code = $obj->project_code;
				$this->industry = $obj->industry;
				$this->city = $obj->city;
				$this->location_code = (isset($obj->location_code) ? $obj->location_code : '');
				$this->address = $obj->address;
				$this->stage_code = $obj->stage_code;
				$this->outcome_code = $obj->outcome_code;
				$this->junk_reason_code = $obj->junk_reason_code;
				$this->revenue = $obj->revenue;
				$this->fk_soc = $obj->fk_soc;
				$this->fk_user_owner = $obj->fk_user_owner;
				$this->fk_user_creator = $obj->fk_user_creator;
				$this->fk_user_modifier = $obj->fk_user_modifier;
				$this->date_contacted = $this->db->jdate($obj->date_contacted);
				$this->date_last_followup = $this->db->jdate($obj->date_last_followup);
				$this->date_next_followup = $this->db->jdate($obj->date_next_followup);
				$this->date_won = $this->db->jdate($obj->date_won);
				$this->duration_call = $obj->duration_call;
				$this->recording_url = $obj->recording_url;
				$this->is_duplicate = $obj->is_duplicate;
				$this->fk_lead_duplicate_of = $obj->fk_lead_duplicate_of;
				$this->note_private = $obj->note_private;
				$this->note_public = $obj->note_public;
				$this->status = $obj->status;
				$this->datec = $this->db->jdate($obj->datec);
				$this->tms = $this->db->jdate($obj->tms);

				$this->db->free($resql);

				return 1;
			}

			$this->db->free($resql);
			return 0;
		}

		$this->error = $this->db->lasterror();
		return -1;
	}

	/**
	 * Update the lead
	 *
	 * @param User $user      User that updates
	 * @param int  $notrigger 0=launch triggers after, 1=disable triggers
	 * @return int            >0 if OK, <0 if KO
	 */
	public function update($user, $notrigger = 0)
	{
		global $conf;

		$this->db->begin();

		$error = 0;

		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " name = '".$this->db->escape($this->name)."'";
		$sql .= ", company = ".($this->company !== '' && $this->company !== null ? "'".$this->db->escape($this->company)."'" : "NULL");
		$sql .= ", phone = ".($this->phone !== '' && $this->phone !== null ? "'".$this->db->escape($this->phone)."'" : "NULL");
		$sql .= ", email = ".($this->email !== '' && $this->email !== null ? "'".$this->db->escape($this->email)."'" : "NULL");
		$sql .= ", source_code = ".($this->source_code ? "'".$this->db->escape($this->source_code)."'" : "NULL");
		$sql .= ", campaign_code = ".($this->campaign_code ? "'".$this->db->escape($this->campaign_code)."'" : "NULL");
		$sql .= ", project_code = ".($this->project_code ? "'".$this->db->escape($this->project_code)."'" : "NULL");
		$sql .= ", industry = ".($this->industry ? "'".$this->db->escape($this->industry)."'" : "NULL");
		$sql .= ", city = ".($this->city ? "'".$this->db->escape($this->city)."'" : "NULL");
		$sql .= ", address = ".($this->address ? "'".$this->db->escape($this->address)."'" : "NULL");
		$sql .= ", location_code = ".($this->location_code ? "'".$this->db->escape($this->location_code)."'" : "NULL");
		$sql .= ", stage_code = '".$this->db->escape($this->stage_code)."'";
		$sql .= ", outcome_code = ".($this->outcome_code ? "'".$this->db->escape($this->outcome_code)."'" : "NULL");
		$sql .= ", junk_reason_code = ".($this->junk_reason_code ? "'".$this->db->escape($this->junk_reason_code)."'" : "NULL");
		$sql .= ", revenue = ".((float) $this->revenue);
		$sql .= ", fk_soc = ".($this->fk_soc ? ((int) $this->fk_soc) : "NULL");
		$sql .= ", fk_user_owner = ".((int) $this->fk_user_owner);
		$sql .= ", date_contacted = ".($this->date_contacted ? "'".$this->db->idate($this->date_contacted)."'" : "NULL");
		$sql .= ", date_last_followup = ".($this->date_last_followup ? "'".$this->db->idate($this->date_last_followup)."'" : "NULL");
		$sql .= ", date_next_followup = ".($this->date_next_followup ? "'".$this->db->idate($this->date_next_followup)."'" : "NULL");
		$sql .= ", date_won = ".($this->date_won ? "'".$this->db->idate($this->date_won)."'" : "NULL");
		$sql .= ", duration_call = ".((int) $this->duration_call);
		$sql .= ", recording_url = ".($this->recording_url ? "'".$this->db->escape($this->recording_url)."'" : "NULL");
		$sql .= ", is_duplicate = ".((int) $this->is_duplicate);
		$sql .= ", fk_lead_duplicate_of = ".($this->fk_lead_duplicate_of ? ((int) $this->fk_lead_duplicate_of) : "NULL");
		$sql .= ", status = ".((int) $this->status);
		$sql .= ", fk_user_modifier = ".((int) $user->id);
		$sql .= " WHERE rowid = ".((int) $this->id);

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			$error++;
		}

		if (!$error && !$notrigger && empty($conf->global->MAIN_DISABLE_TRIGGERS)) {
			$this->call_trigger('SEEFOPS_LEAD_UPDATE', $user);
			if ($this->error) {
				$error++;
			}
		}

		if ($error) {
			$this->db->rollback();
			return -1;
		}

		$this->db->commit();
		return 1;
	}

	/**
	 * Update only the private/public note fields
	 *
	 * @param User $user User that updates
	 * @return int       >0 if OK, <0 if KO
	 */
	public function updateNote($user)
	{
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " note_private = ".($this->note_private !== null ? "'".$this->db->escape($this->note_private)."'" : "NULL");
		$sql .= ", note_public = ".($this->note_public !== null ? "'".$this->db->escape($this->note_public)."'" : "NULL");
		$sql .= ", fk_user_modifier = ".((int) $user->id);
		$sql .= " WHERE rowid = ".((int) $this->id);

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return 1;
	}

	/**
	 * Delete the lead and its notes
	 *
	 * @param User $user      User that deletes
	 * @param int  $notrigger 0=launch triggers after, 1=disable triggers
	 * @return int            >0 if OK, <0 if KO
	 */
	public function delete($user, $notrigger = 0)
	{
		global $conf;

		$this->db->begin();

		$error = 0;

		$sql = "DELETE FROM ".MAIN_DB_PREFIX."seefops_leadnote WHERE fk_lead = ".((int) $this->id);
		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			$error++;
		}

		if (!$error) {
			$sql = "DELETE FROM ".MAIN_DB_PREFIX.$this->table_element." WHERE rowid = ".((int) $this->id);
			if (!$this->db->query($sql)) {
				$this->error = $this->db->lasterror();
				$error++;
			}
		}

		if (!$error && !$notrigger && empty($conf->global->MAIN_DISABLE_TRIGGERS)) {
			$this->call_trigger('SEEFOPS_LEAD_DELETE', $user);
			if ($this->error) {
				$error++;
			}
		}

		if ($error) {
			$this->db->rollback();
			return -1;
		}

		$this->db->commit();
		return 1;
	}

	/**
	 * Move a lead to another stage and/or record an outcome
	 *
	 * @param User   $user        User that moves the lead
	 * @param string $stageCode   Target stage code
	 * @param string $outcomeCode Optional outcome code
	 * @param string $junkReason  Optional junk reason code
	 * @return int                >0 if OK, <0 if KO
	 */
	public function setStage($user, $stageCode, $outcomeCode = '', $junkReason = '')
	{
		$allowed = SeefopsLead::getStages();
		if (!isset($allowed[$stageCode])) {
			$this->error = 'Unknown stage code '.$stageCode;
			return -1;
		}

		$this->stage_code = $stageCode;
		if ($outcomeCode !== '') {
			$this->outcome_code = $outcomeCode;
		}
		if ($junkReason !== '') {
			$this->junk_reason_code = $junkReason;
		}
		if ($stageCode === 'won') {
			$this->date_won = dol_now();
		}
		if (in_array($stageCode, array('contacted', 'visit_scheduled', 'visit_completed', 'negotiation', 'won'), true) && empty($this->date_contacted)) {
			$this->date_contacted = dol_now();
		}
		if (in_array($stageCode, array('junk', 'dead'), true)) {
			$this->status = 1;
		}

		return $this->update($user, 1);
	}

	/**
	 * Assign a lead to a user and trace the move
	 *
	 * @param User   $user       User doing the assignment
	 * @param int    $targetUserId Target user id
	 * @param string $mode       'manual' or 'auto'
	 * @param string $reason     Free text reason
	 * @return int               >0 if OK, <0 if KO
	 */
	public function assignTo($user, $targetUserId, $mode = 'manual', $reason = '')
	{
		$from = $this->fk_user_owner;

		$this->fk_user_owner = $targetUserId;

		$res = $this->update($user, 1);
		if ($res < 0) {
			return -1;
		}

		$this->recordDistribution($user, $from, $targetUserId, $mode, $reason);

		return 1;
	}

	/**
	 * Log a distribution event
	 *
	 * @param User   $user   Author
	 * @param int    $from   Previous owner
	 * @param int    $to     New owner
	 * @param string $mode   manual|auto
	 * @param string $reason Reason
	 * @return int           >0 if OK, <0 if KO
	 */
	public function recordDistribution($user, $from, $to, $mode = 'manual', $reason = '')
	{
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_distribution (entity, fk_lead, fk_user_from, fk_user_to, mode, reason, fk_user_author, datec)";
		$sql .= " VALUES (".((int) $this->entity).", ".((int) $this->id).", ".($from ? ((int) $from) : "NULL").", ".((int) $to);
		$sql .= ", '".$this->db->escape($mode)."', ".($reason ? "'".$this->db->escape($reason)."'" : "NULL");
		$sql .= ", ".((int) $user->id).", '".$this->db->idate(dol_now())."')";

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return 1;
	}

	/**
	 * Add an activity / follow-up note to the lead and refresh follow-up dates
	 *
	 * @param User   $user       Author
	 * @param string $noteType   call|meeting|visit|message|whatsapp|email|note
	 * @param string $note       Note text
	 * @param string $outcome    Outcome code
	 * @param int    $nextFollowUp Timestamp of next follow-up, or 0
	 * @param string $message    Optional outbound message text
	 * @param float  $revenue    Optional revenue amount
	 * @param string $recording  Optional call recording URL
	 * @param int    $duration   Optional call duration in seconds
	 * @return int               >0 if OK, <0 if KO
	 */
	public function addNote($user, $noteType, $note, $outcome = '', $nextFollowUp = 0, $message = '', $revenue = 0, $recording = '', $duration = 0)
	{
		$now = dol_now();

		$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_leadnote (entity, fk_lead, note_type, outcome_code, note, message, revenue, duration_call, recording_url, date_action, date_next_followup, fk_user_author, status, datec)";
		$sql .= " VALUES (".((int) $this->entity).", ".((int) $this->id).", '".$this->db->escape($noteType)."'";
		$sql .= ", ".($outcome ? "'".$this->db->escape($outcome)."'" : "NULL");
		$sql .= ", ".($note !== '' ? "'".$this->db->escape($note)."'" : "NULL");
		$sql .= ", ".($message !== '' ? "'".$this->db->escape($message)."'" : "NULL");
		$sql .= ", ".((float) $revenue);
		$sql .= ", ".((int) $duration);
		$sql .= ", ".($recording !== '' ? "'".$this->db->escape($recording)."'" : "NULL");
		$sql .= ", '".$this->db->idate($now)."'";
		$sql .= ", ".($nextFollowUp ? "'".$this->db->idate($nextFollowUp)."'" : "NULL");
		$sql .= ", ".((int) $user->id).", 1, '".$this->db->idate($now)."')";

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		// Keep the lead aggregate dates in sync
		$this->date_last_followup = $now;
		if ($nextFollowUp) {
			$this->date_next_followup = $nextFollowUp;
		}
		if ($outcome) {
			$this->outcome_code = $outcome;
		}
		if (in_array($noteType, array('call', 'whatsapp', 'email', 'message'), true) && empty($this->date_contacted)) {
			$this->date_contacted = $now;
		}
		if ($revenue > 0) {
			$this->revenue = $revenue;
		} else {
			$revenue = (float) $this->revenue;
		}
		$this->revenue = $revenue;

		$sqlupd = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sqlupd .= " date_last_followup = '".$this->db->idate($this->date_last_followup)."'";
		$sqlupd .= ", date_next_followup = ".($this->date_next_followup ? "'".$this->db->idate($this->date_next_followup)."'" : "NULL");
		$sqlupd .= ", outcome_code = ".($this->outcome_code ? "'".$this->db->escape($this->outcome_code)."'" : "NULL");
		$sqlupd .= ", revenue = ".((float) $this->revenue);
		$sqlupd .= ", date_contacted = ".($this->date_contacted ? "'".$this->db->idate($this->date_contacted)."'" : "NULL");
		$sqlupd .= ", fk_user_modifier = ".((int) $user->id);
		$sqlupd .= " WHERE rowid = ".((int) $this->id);

		if (!$this->db->query($sqlupd)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		return 1;
	}

	/**
	 * Load the lead activity notes
	 *
	 * @return int >0 if OK, <0 if KO
	 */
	public function fetchNotes()
	{
		$this->lines = array();
		$this->line_count = 0;

		$sql = "SELECT n.rowid, n.note_type, n.outcome_code, n.note, n.message, n.revenue, n.duration_call, n.recording_url, n.date_action, n.date_next_followup, n.fk_user_author, n.datec";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_leadnote as n";
		$sql .= " WHERE n.fk_lead = ".((int) $this->id);
		$sql .= " ORDER BY n.datec DESC, n.rowid DESC";

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		$num = $this->db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$obj = $this->db->fetch_object($resql);

			$line = new stdClass();
			$line->id = $obj->rowid;
			$line->note_type = $obj->note_type;
			$line->outcome_code = $obj->outcome_code;
			$line->note = $obj->note;
			$line->message = $obj->message;
			$line->revenue = $obj->revenue;
			$line->duration_call = $obj->duration_call;
			$line->recording_url = $obj->recording_url;
			$line->date_action = $this->db->jdate($obj->date_action);
			$line->date_next_followup = $this->db->jdate($obj->date_next_followup);
			$line->fk_user_author = $obj->fk_user_author;
			$line->datec = $this->db->jdate($obj->datec);

			$this->lines[] = $line;
			$i++;
		}

		$this->line_count = $num;
		$this->db->free($resql);

		return 1;
	}

	/**
	 * Find existing leads matching the same phone or email
	 *
	 * @param string $phone Phone number
	 * @param string $email Email address
	 * @param int    $excludeId Id to exclude (the current lead)
	 * @return int[]            Array of matching lead ids
	 */
	public function findDuplicates($phone, $email, $excludeId = 0)
	{
		$found = array();

		if (empty($phone) && empty($email)) {
			return $found;
		}

		$where = array();
		if (!empty($phone)) {
			$digits = preg_replace('/[^0-9]/', '', (string) $phone);
			if ($digits !== '') {
				$where[] = "REPLACE(REPLACE(REPLACE(t.phone,' ',''),'-',''),'+','') LIKE '%".$this->db->escape($digits)."%'";
			}
		}
		if (!empty($email)) {
			$where[] = "LOWER(t.email) = '".$this->db->escape(strtolower($email))."'";
		}

		if (empty($where)) {
			return $found;
		}

		$sql = "SELECT t.rowid FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		if ($excludeId) {
			$sql .= " AND t.rowid <> ".((int) $excludeId);
		}
		$sql .= " AND (".implode(" OR ", $where).")";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$found[] = (int) $obj->rowid;
				$i++;
			}
			$this->db->free($resql);
		}

		return $found;
	}

	/**
	 * SQL fragment restricting a query to the locations the current user may see.
	 * Returns '' for administrators, unrestricted users, and when the caller
	 * explicitly disabled the scope (the routing engine must route across sites).
	 *
	 * @param string $alias Table alias used in the query
	 * @return string ' AND (...)' or ''
	 */
	private function locationScopeSql($alias = 't')
	{
		if ($this->locationScopeDisabled) {
			return '';
		}
		require_once __DIR__.'/seefopsacl.class.php';
		$acl = new SeefopsAcl($this->db);

		return $acl->locationWhere($GLOBALS['user'], $alias, 'location_code');
	}

	/**
	 * Count leads per pipeline stage
	 *
	 * @param int $onlyUserId 0 for all users, otherwise restrict to one owner
	 * @return array<string,int> Stage code => count
	 */
	public function countByStage($onlyUserId = 0)
	{
		global $conf;

		$result = array();

		$sql = "SELECT t.stage_code, COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		if ($onlyUserId) {
			$sql .= " AND t.fk_user_owner = ".((int) $onlyUserId);
		}
		$sql .= " GROUP BY t.stage_code";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$result[$obj->stage_code] = (int) $obj->nb;
				$i++;
			}
			$this->db->free($resql);
		}

		return $result;
	}

	/**
	 * Count leads created during the current calendar month
	 *
	 * @param int $onlyUserId 0 for all users, otherwise restrict to one owner
	 * @return int            Number of leads
	 */
	public function countCreatedThisMonth($onlyUserId = 0)
	{
		$start = dol_mktime(0, 0, 0, (int) dol_print_date(dol_now(), '%m'), 1, (int) dol_print_date(dol_now(), '%Y'));

		$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		$sql .= " AND t.datec >= '".$this->db->idate($start)."'";
		$sql .= $this->locationScopeSql('t');
		if ($onlyUserId) {
			$sql .= " AND t.fk_user_owner = ".((int) $onlyUserId);
		}

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (int) $obj->nb;
		}

		return 0;
	}

	/**
	 * Count won leads and total revenue for a period
	 *
	 * @param int $fromDate Timestamp start, 0 for no limit
	 * @param int $toDate   Timestamp end, 0 for no limit
	 * @param int $onlyUserId 0 for all users
	 * @return array{nb:int,total:float}
	 */
	public function countWon($fromDate = 0, $toDate = 0, $onlyUserId = 0)
	{
		$sql = "SELECT COUNT(t.rowid) as nb, SUM(t.revenue) as total FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= " AND t.stage_code = 'won'";
		$sql .= $this->locationScopeSql('t');
		if ($fromDate) {
			$sql .= " AND t.date_won >= '".$this->db->idate($fromDate)."'";
		}
		if ($toDate) {
			$sql .= " AND t.date_won <= '".$this->db->idate($toDate)."'";
		}
		if ($onlyUserId) {
			$sql .= " AND t.fk_user_owner = ".((int) $onlyUserId);
		}

		$nb = 0;
		$total = 0.0;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$nb = (int) $obj->nb;
			$total = (float) $obj->total;
			$this->db->free($resql);
		}

		return array('nb' => $nb, 'total' => $total);
	}

	/**
	 * Count leads per owner, useful for the distribution load view
	 *
	 * @param string $mode 'active' or 'all'
	 * @return array<int,int> User id => lead count
	 */
	public function countByOwner($mode = 'active')
	{
		$out = array();

		$sql = "SELECT t.fk_user_owner, COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= " AND t.fk_user_owner IS NOT NULL";
		$sql .= $this->locationScopeSql('t');
		if ($mode === 'active') {
			$sql .= " AND t.stage_code NOT IN ('won','junk','dead')";
		}
		$sql .= " GROUP BY t.fk_user_owner";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[(int) $obj->fk_user_owner] = (int) $obj->nb;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * List pipeline stages, ordered
	 *
	 * @return array<string,string> code => label
	 */
	public static function getStages()
	{
		global $db, $conf;

		$out = array();

		$sql = "SELECT code, label FROM ".MAIN_DB_PREFIX."c_seefops_stage WHERE active = 1 ORDER BY position ASC, rowid ASC";
		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				$out[$obj->code] = $obj->label;
				$i++;
			}
			$db->free($resql);
		}

		return $out;
	}

	/**
	 * List values of a SEEF Ops dictionary
	 *
	 * @param string $dict stage|source|campaign|outcome|junkreason|project
	 * @return array<string,string> code => label
	 */
	public static function getDictionary($dict)
	{
		global $db;

		$allowed = array('stage', 'source', 'campaign', 'outcome', 'junkreason', 'project');
		if (!in_array($dict, $allowed, true)) {
			return array();
		}

		$out = array();

		$sql = "SELECT code, label FROM ".MAIN_DB_PREFIX."c_seefops_".$dict." WHERE active = 1";
		$sql .= ($dict === 'stage' ? " ORDER BY position ASC, rowid ASC" : " ORDER BY label ASC");

		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				$out[$obj->code] = $obj->label;
				$i++;
			}
			$db->free($resql);
		}

		return $out;
	}

	/**
	 * Fetch a page of leads for list screens
	 *
	 * @param array<string,mixed> $filters Filters: stage, source, campaign, project, outcome, owner, socid, filter(duplicates|stale|today), date_start, date_end, search
	 * @param string              $sortfield Sort column
	 * @param string              $sortorder Sort direction
	 * @param int                 $limit     Page size
	 * @param int                 $offset    Offset
	 * @return array{items:array<int,stdClass>,total:int}
	 */
	public function fetchList($filters = array(), $sortfield = 't.datec', $sortorder = 'DESC', $limit = 25, $offset = 0)
	{
		global $conf;

		$allowedSort = array('t.ref', 't.name', 't.company', 't.phone', 't.source_code', 't.stage_code', 't.datec', 't.date_last_followup', 't.date_next_followup', 't.revenue');
		if (!in_array($sortfield, $allowedSort, true)) {
			$sortfield = 't.datec';
		}
		$sortorder = (strtoupper($sortorder) === 'ASC' ? 'ASC' : 'DESC');

		$where = array("t.entity IN (".getEntity($this->element).")");

		// Location scope. Admin and unrestricted users get an empty fragment.
		$whereSqlScope = $this->locationScopeSql('t');
		if ($whereSqlScope !== '') {
			$where[] = ltrim(str_replace(' AND ', '', $whereSqlScope));
		}

		if (!empty($filters['stage'])) {
			$where[] = "t.stage_code = '".$this->db->escape($filters['stage'])."'";
		}
		if (!empty($filters['source'])) {
			$where[] = "t.source_code = '".$this->db->escape($filters['source'])."'";
		}
		if (!empty($filters['campaign'])) {
			$where[] = "t.campaign_code = '".$this->db->escape($filters['campaign'])."'";
		}
		if (!empty($filters['project'])) {
			$where[] = "t.project_code = '".$this->db->escape($filters['project'])."'";
		}
		if (!empty($filters['outcome'])) {
			$where[] = "t.outcome_code = '".$this->db->escape($filters['outcome'])."'";
		}
		if (isset($filters['owner']) && $filters['owner'] === -1) {
			// Sentinel used by the distribution screen: leads nobody owns
			$where[] = "(t.fk_user_owner IS NULL OR t.fk_user_owner = 0)";
		} elseif (!empty($filters['owner'])) {
			$where[] = "t.fk_user_owner = ".((int) $filters['owner']);
		}
		if (!empty($filters['socid'])) {
			$where[] = "t.fk_soc = ".((int) $filters['socid']);
		}
		if (!empty($filters['location'])) {
			$where[] = "t.location_code = '".$this->db->escape($filters['location'])."'";
		}
		if (!empty($filters['search'])) {
			$s = $this->db->escape($filters['search']);
			$where[] = "(t.name LIKE '%".$s."%' OR t.ref LIKE '%".$s."%' OR t.company LIKE '%".$s."%' OR t.phone LIKE '%".$s."%' OR t.email LIKE '%".$s."%')";
		}
		if (!empty($filters['date_start'])) {
			$where[] = "t.datec >= '".$this->db->idate($filters['date_start'])."'";
		}
		if (!empty($filters['date_end'])) {
			$where[] = "t.datec <= '".$this->db->idate($filters['date_end'])."'";
		}

		if (!empty($filters['filter']) && $filters['filter'] === 'duplicates') {
			$where[] = "t.is_duplicate = 1";
		}
		if (!empty($filters['filter']) && $filters['filter'] === 'stale') {
			$days = (int) getDolGlobalString('SEEFOPS_STALE_DAYS', '3');
			if ($days < 1) {
				$days = 3;
			}
			$where[] = "(t.date_last_followup IS NULL OR t.date_last_followup < '".$this->db->idate(dol_now() - ($days * 86400))."')";
			$where[] = "t.stage_code NOT IN ('won','junk','dead')";
		}
		if (!empty($filters['filter']) && $filters['filter'] === 'today') {
			$where[] = "DATE(t.date_next_followup) = '".dol_print_date(dol_now(), '%Y-%m-%d')."'";
		}
		if (!empty($filters['filter']) && $filters['filter'] === 'overdue') {
			$where[] = "DATE(t.date_next_followup) < '".dol_print_date(dol_now(), '%Y-%m-%d')."'";
			$where[] = "t.stage_code NOT IN ('won','junk','dead')";
		}

		$whereSql = implode(" AND ", $where);

		$total = 0;
		$sqlCount = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t WHERE ".$whereSql;
		$resql = $this->db->query($sqlCount);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$total = (int) $obj->nb;
			$this->db->free($resql);
		}

		$items = array();

		$sql = "SELECT t.rowid, t.ref, t.name, t.company, t.phone, t.email, t.source_code, t.campaign_code,";
		$sql .= " t.project_code, t.industry, t.city, t.location_code, t.stage_code, t.outcome_code, t.revenue, t.fk_user_owner,";
		$sql .= " t.datec, t.date_last_followup, t.date_next_followup, t.is_duplicate, t.fk_lead_duplicate_of, t.status";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$whereSql;
		$sql .= " ORDER BY ".$sortfield." ".$sortorder;
		if ($limit > 0) {
			$sql .= " LIMIT ".((int) $limit)." OFFSET ".((int) $offset);
		}

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$obj->datec = $this->db->jdate($obj->datec);
				$obj->date_last_followup = $this->db->jdate($obj->date_last_followup);
				$obj->date_next_followup = $this->db->jdate($obj->date_next_followup);
				$items[] = $obj;
				$i++;
			}
			$this->db->free($resql);
		}

		return array('items' => $items, 'total' => $total);
	}

	/**
	 * Recompute the duplicate flag for every lead of the entity
	 *
	 * @param int $recentDays 0 to check all leads, otherwise only leads younger than this
	 * @param int $keepOldest  1 = keep oldest lead and mark newer ones, 0 = keep newest
	 * @return int Number of leads flagged as duplicate, -1 on error
	 */
	public function refreshDuplicates($recentDays = 0, $keepOldest = 1)
	{
		global $conf;

		$flagged = 0;

		$sql = "SELECT t.rowid, t.phone, t.email, t.datec FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		if ($recentDays > 0) {
			$sql .= " AND t.datec >= '".$this->db->idate(dol_now() - ($recentDays * 86400))."'";
		}
		$sql .= " ORDER BY t.datec ".($keepOldest ? "ASC" : "DESC");

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		$seen = array();
		$rows = array();
		$num = $this->db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$obj = $this->db->fetch_object($resql);
			$rows[] = $obj;
			$i++;
		}
		$this->db->free($resql);

		$updates = array();

		foreach ($rows as $row) {
			$key = '';

			$digits = preg_replace('/[^0-9]/', '', (string) $row->phone);
			if (strlen($digits) >= 7) {
				// Last 9 digits are a safe national-number key across formats
				$key = 'p:'.substr($digits, -9);
			} elseif (!empty($row->email)) {
				$key = 'e:'.strtolower(trim((string) $row->email));
			}

			if ($key === '') {
				continue;
			}

			if (!isset($seen[$key])) {
				$seen[$key] = (int) $row->rowid;
				$updates[(int) $row->rowid] = array('dup' => 0, 'master' => 0);
			} else {
				$updates[(int) $row->rowid] = array('dup' => 1, 'master' => $seen[$key]);
				$flagged++;
			}
		}

		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET is_duplicate = 0, fk_lead_duplicate_of = NULL";
		$sql .= " WHERE entity IN (".getEntity($this->element).")";
		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			return -1;
		}

		foreach ($updates as $leadId => $info) {
			if (!$info['dup']) {
				continue;
			}
			$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element;
			$sql .= " SET is_duplicate = 1, fk_lead_duplicate_of = ".((int) $info['master']);
			$sql .= " WHERE rowid = ".((int) $leadId);
			if (!$this->db->query($sql)) {
				$this->error = $this->db->lasterror();
				return -1;
			}
		}

		return $flagged;
	}

	/**
	 * Return the label of a dictionary code
	 *
	 * @param string $dict Dictionary name
	 * @param string $code Code
	 * @return string
	 */
	public static function dictLabel($dict, $code)
	{
		$dicts = SeefopsLead::getDictionary($dict);

		return isset($dicts[$code]) ? $dicts[$code] : $code;
	}

	/**
	 * Pick the next user for automatic lead distribution
	 *
	 * @param array<int,int> $candidateIds User ids eligible
	 * @param string         $mode         roundrobin|loadbalance
	 * @return int                         User id, 0 if none
	 */
	public function getNextOwner($candidateIds, $mode = 'roundrobin')
	{
		global $conf;

		if (empty($candidateIds)) {
			return 0;
		}

		if ($mode === 'loadbalance') {
			$sql = "SELECT t.fk_user_owner, COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
			$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
			$sql .= " AND t.stage_code NOT IN ('won','junk','dead')";
			$sql .= " AND t.fk_user_owner IN (".implode(',', array_map('intval', $candidateIds)).")";
			$sql .= " GROUP BY t.fk_user_owner";

			$load = array();
			foreach ($candidateIds as $uid) {
				$load[$uid] = 0;
			}

			$resql = $this->db->query($sql);
			if ($resql) {
				$num = $this->db->num_rows($resql);
				$i = 0;
				while ($i < $num) {
					$obj = $this->db->fetch_object($resql);
					$load[(int) $obj->fk_user_owner] = (int) $obj->nb;
					$i++;
				}
				$this->db->free($resql);
			}

			asort($load);
			reset($load);

			return (int) key($load);
		}

		// round robin: user with the oldest last assignment
		$sql = "SELECT t.fk_user_owner, MAX(d.datec) as lastassigned FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."seefops_distribution as d ON d.fk_lead = t.rowid AND d.fk_user_to = t.fk_user_owner";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= " AND t.fk_user_owner IN (".implode(',', array_map('intval', $candidateIds)).")";
		$sql .= " GROUP BY t.fk_user_owner";

		$last = array();
		foreach ($candidateIds as $uid) {
			$last[$uid] = '';
		}

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$last[(int) $obj->fk_user_owner] = (string) $obj->lastassigned;
				$i++;
			}
			$this->db->free($resql);
		}

		asort($last);
		reset($last);

		return (int) key($last);
	}

	/*
	 * ---------------------------------------------------------------------
	 * Phase 2 — analytics used by the dashboard
	 * ---------------------------------------------------------------------
	 */

	/**
	 * Return the stage codes mapped to their win probability (percent)
	 *
	 * @return array<string,int> code => probability
	 */
	public function getStageProbabilities()
	{
		global $db;

		$out = array();

		$sql = "SELECT code, probability FROM ".MAIN_DB_PREFIX."c_seefops_stage";
		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				$out[$obj->code] = (int) $obj->probability;
				$i++;
			}
			$db->free($resql);
		}

		return $out;
	}

	/**
	 * Build the full dashboard dataset.
	 *
	 * @param int $fromDate Start timestamp
	 * @param int $toDate   End timestamp
	 * @param int $userId   0 for the whole team
	 * @return array<string,mixed>
	 */
	public function getDashboardData($fromDate, $toDate, $userId = 0)
	{
		$probs = $this->getStageProbabilities();

		$data = array();
		$data['from'] = $fromDate;
		$data['to'] = $toDate;
		$data['stages'] = $this->getStageAggregates($fromDate, $toDate, $userId, $probs);
		$data['funnel'] = $this->getFunnelStages($fromDate, $toDate, $userId, $probs);
		$data['sources'] = $this->getSourceAggregates($fromDate, $toDate, $userId);
		$data['campaigns'] = $this->getCampaignAggregates($fromDate, $toDate, $userId);
		$data['trend'] = $this->getMonthlyTrend(6, $userId);
		$data['owners'] = $this->getOwnerAggregates($fromDate, $toDate);
		$data['alerts'] = $this->getAlerts($userId);

		$data['tooEarlyStages'] = $this->getTooEarlyStages();
		$data['untouchedStages'] = $this->getUntouchedStages();

		$data['totals'] = $this->getKpiTotals($fromDate, $toDate, $userId);
		$data['weightedPipeline'] = 0.0;

		foreach ($data['funnel'] as $row) {
			$data['weightedPipeline'] += $row['weighted'];
		}

		$data['forecast'] = $data['weightedPipeline'];

		$data['target'] = $this->getMonthlyTarget();
		$data['activeSources'] = $this->getActiveSourceCount();

		return $data;
	}

	/**
	 * Aggregate leads per stage for the period
	 *
	 * @param int                 $fromDate Start
	 * @param int                 $toDate   End
	 * @param int                 $userId   0 for all
	 * @param array<string,int>   $probs    Stage probabilities
	 * @return array<int,array<string,mixed>>
	 */
	private function getStageAggregates($fromDate, $toDate, $userId, $probs)
	{
		$rows = array();
		$stageLabels = self::getStages();

		$where = $this->analyticsWhere($fromDate, $toDate, $userId);

		$sql = "SELECT t.stage_code, COUNT(t.rowid) as nb, SUM(t.revenue) as wonrevenue,";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;
		$sql .= " GROUP BY t.stage_code";

		$counts = array();
		$wonRevenue = array();

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$counts[$obj->stage_code] = (int) $obj->nb;
				$wonRevenue[$obj->stage_code] = (float) $obj->wonrevenue;
				$i++;
			}
			$this->db->free($resql);
		}

		$maxNb = max(array_merge(array(1), array_values($counts)));

		$total = array_sum($counts);

		foreach ($stageLabels as $code => $label) {
			$nb = isset($counts[$code]) ? $counts[$code] : 0;
			$prob = isset($probs[$code]) ? $probs[$code] : 0;

			$rows[] = array(
				'code' => $code,
				'label' => $label,
				'count' => $nb,
				'share' => ($total > 0 ? round($nb * 100 / $total, 1) : 0),
				'width' => round($nb * 100 / $maxNb),
				'probability' => $prob,
				'wonrevenue' => isset($wonRevenue[$code]) ? $wonRevenue[$code] : 0.0,
			);
		}

		return $rows;
	}

	/**
	 * Funnel view: count per stage, reach rate, weighted and expected value
	 *
	 * @param int               $fromDate Start
	 * @param int               $toDate   End
	 * @param int               $userId   0 for all
	 * @param array<string,int> $probs    Stage probabilities
	 * @return array<int,array<string,mixed>>
	 */
	private function getFunnelStages($fromDate, $toDate, $userId, $probs)
	{
		global $langs;

		$stageLabels = self::getStages();
		// junk / dead are closed-lost branches and "unreachable" is a side branch,
		// so none of them are steps a lead progresses through.
		$excluded = array('junk', 'dead', 'unreachable');

		// Work on all leads of the period, so the funnel can be cumulative
		$where = $this->analyticsWhere($fromDate, $toDate, $userId);
		$where .= " AND t.stage_code NOT IN ('junk','dead')";

		$counts = array();
		$revenues = array();

		$sql = "SELECT t.stage_code, COUNT(t.rowid) as nb, SUM(t.revenue) as rev";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;
		$sql .= " GROUP BY t.stage_code";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$counts[$obj->stage_code] = (int) $obj->nb;
				$revenues[$obj->stage_code] = (float) $obj->rev;
				$i++;
			}
			$this->db->free($resql);
		}

		// Order the stages according to the dictionary position
		$ordered = array();
		foreach ($stageLabels as $code => $label) {
			if (!in_array($code, $excluded, true)) {
				$ordered[$code] = $label;
			}
		}

		// Entry point of the funnel: how many leads ever entered
		$totalEntered = 0;
		foreach ($ordered as $code => $label) {
			$totalEntered += isset($counts[$code]) ? $counts[$code] : 0;
		}

		$order = array_keys($ordered);
		$lastIndex = count($order) - 1;

		$rows = array();
		$currentIndex = 0;

		// The funnel is cumulative: a lead in a later stage has passed all earlier ones
		$cumulative = array();

		foreach ($ordered as $code => $label) {
			$cumulative[$code] = 0;
		}

		foreach ($order as $index => $code) {
			// every lead at this stage or a later stage has passed this stage
			$nb = 0;
			for ($k = $index; $k <= $lastIndex; $k++) {
				$laterCode = $order[$k];
				$nb += isset($counts[$laterCode]) ? $counts[$laterCode] : 0;
			}
			$cumulative[$code] = $nb;
		}

		$firstCount = isset($cumulative[$order[0]]) ? $cumulative[$order[0]] : 0;
		if ($firstCount < 1) {
			$firstCount = 1;
		}

		foreach ($ordered as $code => $label) {
			$nb = $cumulative[$code];
			$prevNb = ($currentIndex > 0 ? $cumulative[$order[$currentIndex - 1]] : $nb);

			$prob = isset($probs[$code]) ? $probs[$code] : 0;

			// Value sitting in THIS stage only. Summing these per-stage values gives a
			// correct weighted pipeline; summing cumulative values would double count.
			$stageRevenue = isset($revenues[$code]) ? $revenues[$code] : 0.0;

			$rows[] = array(
				'code' => $code,
				'label' => $label,
				'count' => $nb,
				'stageCount' => isset($counts[$code]) ? $counts[$code] : 0,
				'width' => ($firstCount > 0 ? round($nb * 100 / $firstCount) : 0),
				// The first stage is the base of the funnel (100%). Later stages are a
				// share of the previous stage; with no base to divide by the rate is 0.
				'reach' => ($currentIndex == 0 ? 100.0 : ($prevNb > 0 ? round($nb * 100 / $prevNb, 1) : 0.0)),
				'probability' => $prob,
				'stageRevenue' => $stageRevenue,
				'weighted' => round($stageRevenue * $prob / 100, 2),
			);

			$currentIndex++;
		}

		return $rows;
	}

	/**
	 * Source performance including acquisition cost and ROI
	 *
	 * @param int $fromDate Start
	 * @param int $toDate   End
	 * @param int $userId   0 for all
	 * @return array<int,array<string,mixed>>
	 */
	private function getSourceAggregates($fromDate, $toDate, $userId)
	{
		global $db;

		$cost = array();
		$sqlCost = "SELECT code, cost_per_lead FROM ".MAIN_DB_PREFIX."c_seefops_source";
		$resql = $db->query($sqlCost);
		if ($resql) {
			$num = $db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				$cost[$obj->code] = (float) $obj->cost_per_lead;
				$i++;
			}
			$db->free($resql);
		}

		$where = $this->analyticsWhere($fromDate, $toDate, $userId);

		$sql = "SELECT t.source_code, COUNT(t.rowid) as nb,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won,";
		$sql .= " SUM(CASE WHEN t.stage_code IN ('junk','dead') THEN 1 ELSE 0 END) as lost,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as revenue";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;
		$sql .= " GROUP BY t.source_code";
		$sql .= " ORDER BY revenue DESC, nb DESC";

		$rows = array();

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $db->fetch_object($resql);

				$nb = (int) $obj->nb;
				$won = (int) $obj->won;
				$revenue = (float) $obj->revenue;
				$cpl = isset($cost[$obj->source_code]) ? $cost[$obj->source_code] : 0.0;
				$spend = $nb * $cpl;

				$rows[] = array(
					'code' => $obj->source_code,
					'label' => self::dictLabel('source', $obj->source_code),
					'leads' => $nb,
					'won' => $won,
					'lost' => (int) $obj->lost,
					'revenue' => $revenue,
					'conversion' => ($nb > 0 ? round($won * 100 / $nb, 1) : 0),
					'costPerLead' => $cpl,
					'spend' => $spend,
					'cpa' => ($won > 0 ? round($spend / $won, 2) : 0),
					'roi' => ($spend > 0 ? round(($revenue - $spend) * 100 / $spend, 1) : null),
					'revenuePerLead' => ($nb > 0 ? round($revenue / $nb, 2) : 0),
				);

				$i++;
			}
			$this->db->free($resql);
		}

		return $rows;
	}

	/**
	 * Campaign performance
	 *
	 * @param int $fromDate Start
	 * @param int $toDate   End
	 * @param int $userId   0 for all
	 * @return array<int,array<string,mixed>>
	 */
	private function getCampaignAggregates($fromDate, $toDate, $userId)
	{
		$where = $this->analyticsWhere($fromDate, $toDate, $userId);
		$where .= " AND t.campaign_code IS NOT NULL AND t.campaign_code <> ''";

		$sql = "SELECT t.campaign_code, COUNT(t.rowid) as nb,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won,";
		$sql .= " SUM(CASE WHEN t.stage_code IN ('junk','dead') THEN 1 ELSE 0 END) as lost,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as revenue,";
		$sql .= " SUM(CASE WHEN t.stage_code NOT IN ('won','junk','dead') THEN 1 ELSE 0 END) as open";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;
		$sql .= " GROUP BY t.campaign_code";
		$sql .= " ORDER BY revenue DESC, nb DESC";

		$rows = array();

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);

				$nb = (int) $obj->nb;
				$won = (int) $obj->won;

				$rows[] = array(
					'code' => $obj->campaign_code,
					'label' => self::dictLabel('campaign', $obj->campaign_code),
					'leads' => $nb,
					'won' => $won,
					'lost' => (int) $obj->lost,
					'open' => (int) $obj->open,
					'revenue' => (float) $obj->revenue,
					'conversion' => ($nb > 0 ? round($won * 100 / $nb, 1) : 0),
				);

				$i++;
			}
			$this->db->free($resql);
		}

		return $rows;
	}

	/**
	 * Monthly leads / won / revenue trend
	 *
	 * @param int $months Number of months to look back
	 * @param int $userId 0 for all
	 * @return array<int,array<string,mixed>>
	 */
	private function getMonthlyTrend($months = 6, $userId = 0)
	{
		$rows = array();

		$startMonth = dol_print_date(dol_now(), '%m');
		$startYear = dol_print_date(dol_now(), '%Y');

		for ($i = $months - 1; $i >= 0; $i--) {
			$month = (int) $startMonth - $i;
			$year = (int) $startYear;

			while ($month < 1) {
				$month += 12;
				$year--;
			}

			$from = dol_mktime(0, 0, 0, $month, 1, $year);
			$to = dol_mktime(23, 59, 59, $month, (int) date('t', $from), $year);

			$where = $this->analyticsWhere($from, $to, $userId);

			$sql = "SELECT COUNT(t.rowid) as nb,";
			$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won,";
			$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as revenue";
			$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
			$sql .= " WHERE ".$where;

			$nb = 0;
			$won = 0;
			$revenue = 0.0;

			$resql = $this->db->query($sql);
			if ($resql) {
				$obj = $this->db->fetch_object($resql);
				$nb = (int) $obj->nb;
				$won = (int) $obj->won;
				$revenue = (float) $obj->revenue;
				$this->db->free($resql);
			}

			$rows[] = array(
				'label' => dol_print_date($from, '%b %Y'),
				'leads' => $nb,
				'won' => $won,
				'revenue' => $revenue,
				'conversion' => ($nb > 0 ? round($won * 100 / $nb, 1) : 0),
			);
		}

		return $rows;
	}

	/**
	 * Per-owner aggregates for the period, used by the leaderboard
	 *
	 * @param int $fromDate Start
	 * @param int $toDate   End
	 * @return array<int,array<string,mixed>>
	 */
	private function getOwnerAggregates($fromDate, $toDate)
	{
		$where = $this->analyticsWhere($fromDate, $toDate, 0);
		$where .= " AND t.fk_user_owner IS NOT NULL";

		$sql = "SELECT t.fk_user_owner, COUNT(t.rowid) as nb,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as revenue,";
		$sql .= " SUM(CASE WHEN t.stage_code NOT IN ('won','junk','dead') THEN 1 ELSE 0 END) as open,";
		$sql .= " SUM(CASE WHEN t.stage_code IN ('junk','dead') THEN 1 ELSE 0 END) as lost";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;
		$sql .= " GROUP BY t.fk_user_owner";
		$sql .= " ORDER BY revenue DESC, won DESC";

		$rows = array();

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);

				$nb = (int) $obj->nb;
				$won = (int) $obj->won;

				$rows[] = array(
					'userid' => (int) $obj->fk_user_owner,
					'leads' => $nb,
					'won' => $won,
					'lost' => (int) $obj->lost,
					'open' => (int) $obj->open,
					'revenue' => (float) $obj->revenue,
					'conversion' => ($nb > 0 ? round($won * 100 / $nb, 1) : 0),
				);

				$i++;
			}
			$this->db->free($resql);
		}

		return $rows;
	}

	/**
	 * Alerts and threats for the dashboard
	 *
	 * @param int $userId 0 for all
	 * @return array<string,mixed>
	 */
	public function getAlerts($userId = 0)
	{
		$staleDays = (int) getDolGlobalString('SEEFOPS_STALE_DAYS', '3');

		$stale = $this->fetchList(array('filter' => 'stale', 'owner' => $userId), 't.date_last_followup', 'ASC', 0, 0);
		$overdue = $this->fetchList(array('filter' => 'overdue', 'owner' => $userId), 't.date_next_followup', 'ASC', 0, 0);
		$duplicates = $this->fetchList(array('filter' => 'duplicates'), 't.datec', 'DESC', 0, 0);
		$today = $this->fetchList(array('filter' => 'today', 'owner' => $userId), 't.date_next_followup', 'ASC', 0, 0);

		$unassigned = 0;
		$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		$sql .= " AND (t.fk_user_owner IS NULL OR t.fk_user_owner = 0)";
		$sql .= " AND t.stage_code NOT IN ('won','junk','dead')";

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$unassigned = (int) $obj->nb;
			$this->db->free($resql);
		}

		// Leads sitting in early stages for too long
		$this->tooEarlyStages = $this->getTooEarlyStages();
		$this->untouchedStages = $this->getUntouchedStages();

		$tooEarly = $this->countTooEarly($staleDays * 2, $userId);

		return array(
			'stale' => $stale['total'],
			'overdue' => $overdue['total'],
			'today' => $today['total'],
			'duplicates' => $duplicates['total'],
			'unassigned' => $unassigned,
			'tooEarly' => $tooEarly,
			'staleDays' => $staleDays,
		);
	}

	/**
	 * Stages considered "too early" to still be sitting in after a while
	 *
	 * @return string[]
	 */
	private function getTooEarlyStages()
	{
		return array('new', 'unreachable');
	}

	/**
	 * Stages that mean the lead was never really worked
	 *
	 * @return string[]
	 */
	private function getUntouchedStages()
	{
		return array('new');
	}

	/**
	 * Count leads stuck in an early stage for more than the given number of days
	 *
	 * @param int $days   Age threshold in days
	 * @param int $userId 0 for all
	 * @return int
	 */
	public function countTooEarly($days, $userId = 0)
	{
		$early = $this->getTooEarlyStages();
		$inList = array();
		foreach ($early as $code) {
			$inList[] = "'".$this->db->escape($code)."'";
		}

		$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		$sql .= " AND t.stage_code IN (".implode(',', $inList).")";
		$sql .= " AND t.datec < '".$this->db->idate(dol_now() - (max(1, $days) * 86400))."'";
		if ($userId) {
			$sql .= " AND t.fk_user_owner = ".((int) $userId);
		}

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (int) $obj->nb;
		}

		return 0;
	}

	/**
	 * Headline totals for the period
	 *
	 * @param int $fromDate Start
	 * @param int $toDate   End
	 * @param int $userId   0 for all
	 * @return array<string,mixed>
	 */
	public function getKpiTotals($fromDate, $toDate, $userId = 0)
	{
		$where = $this->analyticsWhere($fromDate, $toDate, $userId);

		$sql = "SELECT COUNT(t.rowid) as nb,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN 1 ELSE 0 END) as won,";
		$sql .= " SUM(CASE WHEN t.stage_code IN ('junk','dead') THEN 1 ELSE 0 END) as lost,";
		$sql .= " SUM(CASE WHEN t.stage_code NOT IN ('won','junk','dead') THEN 1 ELSE 0 END) as open,";
		$sql .= " SUM(CASE WHEN t.stage_code NOT IN ('won','junk','dead') THEN t.revenue ELSE 0 END) as openrevenue,";
		$sql .= " SUM(CASE WHEN t.stage_code = 'won' THEN t.revenue ELSE 0 END) as wonrevenue,";
		$sql .= " SUM(t.revenue) as allrevenue";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE ".$where;

		$out = array(
			'leads' => 0,
			'won' => 0,
			'lost' => 0,
			'open' => 0,
			'openrevenue' => 0.0,
			'wonrevenue' => 0.0,
			'allrevenue' => 0.0,
			'conversion' => 0.0,
			'avgDeal' => 0.0,
			'lostValue' => 0.0,
		);

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$out['leads'] = (int) $obj->nb;
			$out['won'] = (int) $obj->won;
			$out['lost'] = (int) $obj->lost;
			$out['open'] = (int) $obj->open;
			$out['openrevenue'] = (float) $obj->openrevenue;
			$out['wonrevenue'] = (float) $obj->wonrevenue;
			$out['allrevenue'] = (float) $obj->allrevenue;
			$out['conversion'] = ($out['leads'] > 0 ? round($out['won'] * 100 / $out['leads'], 1) : 0);
			$out['avgDeal'] = ($out['won'] > 0 ? $out['wonrevenue'] / $out['won'] : 0);
			$out['lostValue'] = ($out['lost'] > 0 ? ($out['allrevenue'] - $out['wonrevenue'] - $out['openrevenue']) : 0);
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Monthly revenue target
	 *
	 * @return float
	 */
	public function getMonthlyTarget()
	{
		$value = getDolGlobalString('SEEFOPS_MONTHLY_TARGET', '');

		return (float) price2num($value);
	}

	/**
	 * Number of lead sources with acquisition cost filled in
	 *
	 * @return array{configured:int,total:int}
	 */
	public function getActiveSourceCount()
	{
		$total = 0;
		$configured = 0;

		$sql = "SELECT cost_per_lead FROM ".MAIN_DB_PREFIX."c_seefops_source WHERE active = 1";
		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$total++;
				if ((float) $obj->cost_per_lead > 0) {
					$configured++;
				}
				$i++;
			}
			$this->db->free($resql);
		}

		return array('configured' => $configured, 'total' => $total);
	}

	/**
	 * Build the shared WHERE clause used by the analytics queries
	 *
	 * @param int $fromDate Start
	 * @param int $toDate   End
	 * @param int $userId   0 for all
	 * @return string
	 */
	private function analyticsWhere($fromDate, $toDate, $userId = 0)
	{
		$where = "t.entity IN (".getEntity($this->element).")";
		$where .= $this->locationScopeSql('t');

		if ($fromDate) {
			$where .= " AND t.datec >= '".$this->db->idate($fromDate)."'";
		}
		if ($toDate) {
			$where .= " AND t.datec <= '".$this->db->idate($toDate)."'";
		}
		if ($userId) {
			$where .= " AND t.fk_user_owner = ".((int) $userId);
		}

		return $where;
	}

	/** @var bool Set to true to ignore the location scope for this instance */
	public $locationScopeDisabled = false;

	/** @var int[] Cache of stages considered too early */
	public $tooEarlyStages = array();

	/** @var int[] Cache of stages considered untouched */
	public $untouchedStages = array();

	/*
	 * ---------------------------------------------------------------------
	 * Phase 3 — automatic lead distribution
	 * ---------------------------------------------------------------------
	 */

	/**
	 * Load the active routing rules, ordered by position
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public function getRules()
	{
		$rows = array();

		$sql = "SELECT r.rowid, r.label, r.position, r.active,";
		$sql .= " r.match_source, r.match_campaign, r.match_project, r.match_industry, r.match_city,";
		$sql .= " r.assign_mode, r.fk_user_target, r.fk_team_target, r.fk_user_fallback,";
		$sql .= " r.max_per_day, r.max_open, r.note";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_rule as r";
		$sql .= " WHERE r.entity IN (".getEntity($this->element).")";
		$sql .= " AND r.active = 1";
		$sql .= " ORDER BY r.position ASC, r.rowid ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$rows[] = (array) $this->db->fetch_object($resql);
				$i++;
			}
			$this->db->free($resql);
		}

		return $rows;
	}

	/**
	 * Find the first rule that matches a lead
	 *
	 * @param array<string,mixed>    $lead  Lead values, keys: source_code, campaign_code, project_code, industry, city
	 * @param array<int,array>       $rules Rules from getRules()
	 * @return array<string,mixed>|null    Matching rule, or null
	 */
	public function matchRule($lead, $rules)
	{
		foreach ($rules as $rule) {
			$ok = true;

			foreach (array('source' => 'source_code', 'campaign' => 'campaign_code', 'project' => 'project_code', 'industry' => 'industry', 'city' => 'city') as $ruleKey => $leadKey) {
				$matchKey = 'match_'.$ruleKey;

				if (empty($rule[$matchKey])) {
					continue;
				}

				$leadValue = isset($lead[$leadKey]) ? trim((string) $lead[$leadKey]) : '';

				if (strcasecmp($leadValue, (string) $rule[$matchKey]) !== 0) {
					$ok = false;
					break;
				}
			}

			if ($ok) {
				return $rule;
			}
		}

		return null;
	}

	/**
	 * How many leads were assigned to a user since a timestamp
	 *
	 * @param int $userId User id
	 * @param int $since  Timestamp
	 * @return int
	 */
	public function countAssignedTo($userId, $since)
	{
		$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		$sql .= " AND t.fk_user_owner = ".((int) $userId);
		$sql .= " AND t.datec >= '".$this->db->idate($since)."'";

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (int) $obj->nb;
		}

		return 0;
	}

	/**
	 * How many leads were distributed to a user during the current calendar day
	 *
	 * @param int $userId User id
	 * @return int
	 */
	public function countDistributedToday($userId)
	{
		$now = dol_now();
		$start = dol_mktime(0, 0, 0, (int) dol_print_date($now, '%m'), (int) dol_print_date($now, '%d'), (int) dol_print_date($now, '%Y'));

		$sql = "SELECT COUNT(d.rowid) as nb FROM ".MAIN_DB_PREFIX."seefops_distribution as d";
		$sql .= " WHERE d.entity IN (".getEntity($this->element).")";
		$sql .= " AND d.fk_user_to = ".((int) $userId);
		$sql .= " AND d.datec >= '".$this->db->idate($start)."'";

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (int) $obj->nb;
		}

		return 0;
	}

	/**
	 * Open leads (not won / junk / dead) owned by a user
	 *
	 * @param int $userId User id
	 * @return int
	 */
	public function countOpenFor($userId)
	{
		$sql = "SELECT COUNT(t.rowid) as nb FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		$sql .= " WHERE t.entity IN (".getEntity($this->element).")";
		$sql .= $this->locationScopeSql('t');
		$sql .= " AND t.fk_user_owner = ".((int) $userId);
		$sql .= " AND t.stage_code NOT IN ('won','junk','dead')";

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return (int) $obj->nb;
		}

		return 0;
	}

	/**
	 * Roster for one user, grouped by weekday
	 *
	 * @param int $userId User id, 0 for everybody
	 * @return array<int,array<int,array<string,string>>> userid => dayofweek => rows
	 */
	public function getRoster($userId = 0)
	{
		$out = array();

		$sql = "SELECT r.rowid, r.fk_user, r.dayofweek, r.hour_from, r.hour_to, r.label, r.active";
		$sql .= " FROM ".MAIN_DB_PREFIX."seefops_roster as r";
		$sql .= " WHERE r.entity IN (".getEntity($this->element).")";
		$sql .= " AND r.active = 1";
		if ($userId) {
			$sql .= " AND r.fk_user = ".((int) $userId);
		}
		$sql .= " ORDER BY r.fk_user ASC, r.dayofweek ASC, r.hour_from ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[(int) $obj->fk_user][(int) $obj->dayofweek][] = array(
					'rowid' => (int) $obj->rowid,
					'from' => (string) $obj->hour_from,
					'to' => (string) $obj->hour_to,
					'label' => (string) $obj->label,
				);
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Whether a user is inside a rostered shift window right now.
	 * A user with no roster rows at all is always considered available.
	 *
	 * @param int   $userId User id
	 * @param array $roster Roster from getRoster()
	 * @return bool
	 */
	public function isOnShift($userId, $roster)
	{
		if (empty($roster[$userId])) {
			return true;
		}

		$now = dol_now();
		// Dolibarr weeks start on the configured week start day, nobody can rely on
		// PHP's default here, so we derive Sunday-based and Monday-based weekdays.
		$phpDay = (int) dol_print_date($now, '%w');
		$dolDay = ($phpDay === 0 ? 7 : $phpDay);

		$slots = array();

		foreach (array($phpDay, $dolDay) as $dayKey) {
			if (!empty($roster[$userId][$dayKey])) {
				$slots = array_merge($slots, $roster[$userId][$dayKey]);
			}
		}

		if (empty($slots)) {
			return false;
		}

		$current = dol_print_date($now, '%H:%M');

		foreach ($slots as $slot) {
			$from = ($slot['from'] !== '' ? $slot['from'] : '00:00');
			$to = ($slot['to'] !== '' ? $slot['to'] : '23:59');

			if ($current >= $from && $current <= $to) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Eligible marketers for automatic routing
	 *
	 * @param array<string,mixed>|null $rule      Matching rule, used for the team restriction
	 * @param string                   $matchMode roundrobin|loadbalance|dailylimit
	 * @param array                    $roster    Roster from getRoster()
	 * @param int                      $excludeUserId Lead owner that already had it
	 * @return array<int,array<string,mixed>> Candidate rows with userid, load, assignedToday, onShift
	 */
	public function getCandidates($rule, $matchMode = 'roundrobin', $roster = array(), $excludeUserId = 0)
	{
		$candidates = array();

		$sql = "SELECT u.rowid as userid, u.lastname, u.firstname, u.login, u.statut";
		$sql .= " FROM ".MAIN_DB_PREFIX."user as u";
		$sql .= " WHERE u.entity IN (".getEntity('user').")";
		$sql .= " AND u.statut = 1";
		$sql .= " AND u.employee = 1";

		if ($rule && !empty($rule['fk_team_target'])) {
			// Dolibarr teams are user groups: llx_usergroup + llx_usergroup_user
			$sql .= " AND u.rowid IN (";
			$sql .= "   SELECT ug.fk_user FROM ".MAIN_DB_PREFIX."usergroup_user as ug";
			$sql .= "   WHERE ug.fk_usergroup = ".((int) $rule['fk_team_target']);
			$sql .= " )";
		}

		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return $candidates;
		}

		$num = $this->db->num_rows($resql);
		$i = 0;
		while ($i < $num) {
			$obj = $this->db->fetch_object($resql);
			$userId = (int) $obj->userid;

			if ($userId === (int) $excludeUserId && $num > 1) {
				$i++;
				continue;
			}

			$candidates[] = array(
				'userid' => $userId,
				'lastname' => $obj->lastname,
				'firstname' => $obj->firstname,
				'login' => $obj->login,
				'load' => $this->countOpenFor($userId),
				'assignedToday' => $this->countDistributedToday($userId),
				'onShift' => $this->isOnShift($userId, $roster),
			);

			$i++;
		}
		$this->db->free($resql);

		// Hard filters from the rule
		$filtered = array();
		foreach ($candidates as $candidate) {
			if ($rule) {
				if (!empty($rule['max_open']) && $candidate['load'] >= (int) $rule['max_open']) {
					continue;
				}
				if (!empty($rule['max_per_day']) && $candidate['assignedToday'] >= (int) $rule['max_per_day']) {
					continue;
				}
			}
			$filtered[] = $candidate;
		}

		// Prefer marketers currently on shift, but never leave a lead unassigned
		// just because nobody is rostered this minute.
		$onShift = array();
		foreach ($filtered as $candidate) {
			if ($candidate['onShift']) {
				$onShift[] = $candidate;
			}
		}

		return (!empty($onShift) ? $onShift : $filtered);
	}

	/**
	 * Pick one candidate according to the routing strategy
	 *
	 * @param array<int,array<string,mixed>> $candidates Candidates from getCandidates()
	 * @param string                         $matchMode  roundrobin|loadbalance|dailylimit
	 * @return int                                        User id, or 0
	 */
	public function pickCandidate($candidates, $matchMode = 'roundrobin')
	{
		if (empty($candidates)) {
			return 0;
		}

		$index = array();
		foreach ($candidates as $candidate) {
			$index[] = $candidate;
		}

		usort($index, function ($a, $b) use ($matchMode) {
			if ($matchMode === 'loadbalance') {
				if ($a['load'] !== $b['load']) {
					return ($a['load'] < $b['load'] ? -1 : 1);
				}
				if ($a['assignedToday'] !== $b['assignedToday']) {
					return ($a['assignedToday'] < $b['assignedToday'] ? -1 : 1);
				}
			} else {
				// roundrobin and dailylimit both spread the day's leads evenly first,
				// then use the open load as the tie breaker.
				if ($a['assignedToday'] !== $b['assignedToday']) {
					return ($a['assignedToday'] < $b['assignedToday'] ? -1 : 1);
				}
				if ($a['load'] !== $b['load']) {
					return ($a['load'] < $b['load'] ? -1 : 1);
				}
			}

			return ($a['userid'] < $b['userid'] ? -1 : 1);
		});

		return (int) $index[0]['userid'];
	}

	/**
	 * Resolve the target user for a lead using rules, then strategies
	 *
	 * @param array<string,mixed> $lead      Lead values
	 * @param array               $roster    Roster from getRoster()
	 * @param string              $matchMode roundrobin|loadbalance|dailylimit
	 * @return array{userid:int,rule:array<string,mixed>|null,strategy:string}
	 */
	public function resolveTargetUser($lead, $roster = array(), $matchMode = 'roundrobin')
	{
		$rules = $this->getRules();
		$rule = $this->matchRule($lead, $rules);

		if ($rule) {
			// A rule may point at a fixed user
			if ($rule['assign_mode'] === 'user' && !empty($rule['fk_user_target'])) {
				$targetUser = new User($this->db);
				$targetUser->fetch((int) $rule['fk_user_target']);

				$tooManyToday = (!empty($rule['max_per_day']) && $this->countDistributedToday((int) $rule['fk_user_target']) >= (int) $rule['max_per_day']);
				$tooMuchLoad = (!empty($rule['max_open']) && $this->countOpenFor((int) $rule['fk_user_target']) >= (int) $rule['max_open']);

				if ($targetUser->id > 0 && !$tooManyToday && !$tooMuchLoad) {
					return array('userid' => (int) $rule['fk_user_target'], 'rule' => $rule, 'strategy' => 'rule-user');
				}

				if (!empty($rule['fk_user_fallback'])) {
					return array('userid' => (int) $rule['fk_user_fallback'], 'rule' => $rule, 'strategy' => 'rule-fallback');
				}
			}

			// rule pointing at a team (or a rule whose fixed user was over the limit):
			// fall through to strategy selection inside that team
			$candidates = $this->getCandidates($rule, $matchMode, $roster);
			$picked = $this->pickCandidate($candidates, $matchMode);

			if ($picked > 0) {
				return array('userid' => $picked, 'rule' => $rule, 'strategy' => 'rule-'.$matchMode);
			}
		}

		// No rule matched: fall back to the roster of all marketers
		$candidates = $this->getCandidates(null, $matchMode, $roster);
		$picked = $this->pickCandidate($candidates, $matchMode);

		return array('userid' => $picked, 'rule' => null, 'strategy' => 'global-'.$matchMode);
	}

	/**
	 * Run automatic distribution over the leads matching a filter
	 *
	 * @param User                $user    User running the distribution
	 * @param array<string,mixed> $filters Filters understood by fetchList()
	 * @param string              $matchMode roundrobin|loadbalance|dailylimit
	 * @param bool                $dryRun  Only report what would happen
	 * @return array{assigned:int,skipped:int,noCandidate:int,details:array<int,array<string,mixed>>}
	 */
	public function runAutoDistribution($user, $filters = array(), $matchMode = 'roundrobin', $dryRun = false)
	{
		$roster = $this->getRoster();

		$result = $this->fetchList($filters, 't.datec', 'ASC', 0, 0);
		$items = $result['items'];

		$assigned = 0;
		$skipped = 0;
		$noCandidate = 0;
		$details = array();

		foreach ($items as $item) {
			$leadValues = array(
				'source_code' => $item->source_code,
				'campaign_code' => $item->campaign_code,
				'project_code' => $item->project_code,
				'industry' => isset($item->industry) ? $item->industry : '',
				'city' => isset($item->city) ? $item->city : '',
			);

			$resolution = $this->resolveTargetUser($leadValues, $roster, $matchMode);

			if (empty($resolution['userid'])) {
				$noCandidate++;
				$details[] = array('lead' => $item->rowid, 'ref' => $item->ref, 'target' => 0, 'outcome' => 'no-candidate', 'rule' => '');
				continue;
			}

			$alreadyOwner = ((int) $item->fk_user_owner === (int) $resolution['userid']);

			$ruleLabel = (!empty($resolution['rule']) ? $resolution['rule']['label'] : '');

			if ($alreadyOwner) {
				$skipped++;
				$details[] = array('lead' => $item->rowid, 'ref' => $item->ref, 'target' => $resolution['userid'], 'outcome' => 'already-owner', 'rule' => $ruleLabel);
				continue;
			}

			if ($dryRun) {
				$assigned++;
				$details[] = array('lead' => $item->rowid, 'ref' => $item->ref, 'target' => $resolution['userid'], 'outcome' => 'would-assign', 'rule' => $ruleLabel);
				continue;
			}

			$victim = new SeefopsLead($this->db);
			if ($victim->fetch((int) $item->rowid) <= 0) {
				$skipped++;
				continue;
			}

			if ($victim->assignTo($user, (int) $resolution['userid'], 'auto', $ruleLabel) > 0) {
				$assigned++;
				$details[] = array('lead' => $item->rowid, 'ref' => $item->ref, 'target' => $resolution['userid'], 'outcome' => 'assigned', 'rule' => $ruleLabel);
			} else {
				$skipped++;
				$details[] = array('lead' => $item->rowid, 'ref' => $item->ref, 'target' => $resolution['userid'], 'outcome' => 'error', 'rule' => $ruleLabel);
			}
		}

		return array(
			'assigned' => $assigned,
			'skipped' => $skipped,
			'noCandidate' => $noCandidate,
			'details' => $details,
			'mode' => $matchMode,
			'dryRun' => $dryRun,
		);
	}

	/**
	 * Explain what the rules would do for a hypothetical lead
	 *
	 * @param array<string,mixed> $leadValues Lead values
	 * @param string              $matchMode  Routing strategy
	 * @return array<string,mixed>
	 */
	public function explainRouting($leadValues, $matchMode = 'roundrobin')
	{
		$roster = $this->getRoster();
		$resolution = $this->resolveTargetUser($leadValues, $roster, $matchMode);

		$userName = '';
		if (!empty($resolution['userid'])) {
			$target = new User($this->db);
			if ($target->fetch((int) $resolution['userid']) > 0) {
				$userName = trim($target->firstname.' '.$target->lastname);
				if ($userName === '') {
					$userName = $target->login;
				}
			}
		}

		return array(
			'userid' => (int) $resolution['userid'],
			'username' => $userName,
			'rule' => $resolution['rule'],
			'strategy' => $resolution['strategy'],
		);
	}
}
