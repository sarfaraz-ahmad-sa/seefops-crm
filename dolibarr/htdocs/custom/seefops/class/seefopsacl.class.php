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
 * SEEF Ops Lead Engine — Phase 6 access control.
 * Location scope for data, and role based menu profiles built on the native
 * Dolibarr group permission system.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 */

require_once DOL_DOCUMENT_ROOT.'/user/class/usergroup.class.php';

/**
 * Location scope and role profile helper
 */
class SeefopsAcl
{
	/** @var DoliDB Database handler */
	public $db;

	/** @var string Last error */
	public $error = '';

	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}

	/**
	 * Location dictionary
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function getLocations()
	{
		$out = array();

		$sql = "SELECT code, label, city, active FROM ".MAIN_DB_PREFIX."c_seefops_location";
		$sql .= " WHERE active = 1 ORDER BY label ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[$obj->code] = array('label' => $obj->label, 'city' => $obj->city);
				$i++;
			}
			$this->db->free($resql);
		} else {
			$this->error = $this->db->lasterror();
		}

		return $out;
	}

	/**
	 * Location codes assigned to a user
	 *
	 * @param int $userId User id
	 * @return string[]
	 */
	public function getUserLocations($userId)
	{
		$out = array();

		$sql = "SELECT location_code FROM ".MAIN_DB_PREFIX."seefops_userlocation";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').")";
		$sql .= " AND fk_user = ".((int) $userId);

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[] = (string) $obj->location_code;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * All user to location assignments
	 *
	 * @return array<int,string[]> userid => location codes
	 */
	public function getAllAssignments()
	{
		$out = array();

		$sql = "SELECT fk_user, location_code FROM ".MAIN_DB_PREFIX."seefops_userlocation";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').")";
		$sql .= " ORDER BY fk_user ASC, location_code ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[(int) $obj->fk_user][] = (string) $obj->location_code;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Replace the location list of a user
	 *
	 * @param User    $author    User performing the change
	 * @param int     $userId    Target user
	 * @param string[] $codes    Location codes
	 * @return int                >0 if OK, <0 if KO
	 */
	public function setUserLocations($author, $userId, $codes)
	{
		if ($userId <= 0) {
			$this->error = 'User is required';
			return -1;
		}

		$known = array_keys($this->getLocations());

		$this->db->begin();

		$sql = "DELETE FROM ".MAIN_DB_PREFIX."seefops_userlocation";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').") AND fk_user = ".((int) $userId);

		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			$this->db->rollback();
			return -1;
		}

		foreach ((array) $codes as $code) {
			$code = preg_replace('/[^a-z0-9_]/i', '', (string) $code);

			if ($code === '' || !in_array($code, $known, true)) {
				continue;
			}

			$sql = "INSERT INTO ".MAIN_DB_PREFIX."seefops_userlocation";
			$sql .= " (entity, fk_user, location_code, fk_user_author, datec) VALUES (";
			$sql .= ((int) $GLOBALS['conf']->entity).", ".((int) $userId);
			$sql .= ", '".$this->db->escape($code)."'";
			$sql .= ", ".((int) $author->id).", '".$this->db->idate(dol_now())."')";

			if (!$this->db->query($sql)) {
				$this->error = $this->db->lasterror();
				$this->db->rollback();
				return -1;
			}
		}

		$this->db->commit();

		return 1;
	}

	/**
	 * Whether the location scope is in use at all
	 *
	 * @return bool
	 */
	public function isScopeActive()
	{
		$sql = "SELECT COUNT(rowid) as nb FROM ".MAIN_DB_PREFIX."seefops_userlocation";
		$sql .= " WHERE entity IN (".getEntity('seefops_lead').")";

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);

			return ((int) $obj->nb > 0);
		}

		return false;
	}

	/**
	 * Location codes the given user is allowed to work with.
	 *
	 * Returns an empty array when the user is not restricted, which means
	 * "everything". Restrictions only bite when the feature is in use:
	 *   - an administrator is never restricted
	 *   - a user with explicit locations is limited to those
	 *   - a user with no locations is unrestricted unless SEEFOPS_LOCATION_STRICT is on
	 *
	 * @param User $user User to test
	 * @return string[] Allowed codes, empty means unrestricted
	 */
	public function allowedLocations($user)
	{
		if (empty($user) || !empty($user->admin)) {
			return array();
		}

		if (!$this->isScopeActive()) {
			return array();
		}

		$own = $this->getUserLocations($user->id);

		if (!empty($own)) {
			return $own;
		}

		if (getDolGlobalString('SEEFOPS_LOCATION_STRICT', '0') === '1') {
			// Strict mode: a user with no location sees nothing at all
			return array('__none__');
		}

		return array();
	}

	/**
	 * Build a SQL fragment restricting an alias to the allowed locations
	 *
	 * @param User   $user   User to test
	 * @param string $alias  Table alias
	 * @param string $column Column holding the location code
	 * @return string         SQL fragment, empty when unrestricted
	 */
	public function locationWhere($user, $alias = 't', $column = 'seefops_location')
	{
		$allowed = $this->allowedLocations($user);

		if (empty($allowed)) {
			return '';
		}

		$quoted = array();
		foreach ($allowed as $code) {
			$quoted[] = "'".$this->db->escape($code)."'";
		}

		return " AND (".$alias.".".$column." IN (".implode(',', $quoted)."))";
	}

	/**
	 * Whether a user may open one particular lead
	 *
	 * @param User   $user          User
	 * @param string $locationCode  Location stored on the lead
	 * @return bool
	 */
	public function canAccessLocation($user, $locationCode)
	{
		$allowed = $this->allowedLocations($user);

		if (empty($allowed)) {
			return true;
		}

		return in_array((string) $locationCode, $allowed, true);
	}

	/*
	 * ---------------------------------------------------------------------
	 * Role based menu profiles
	 * ---------------------------------------------------------------------
	 */

	/**
	 * Every permission that exists, grouped by module
	 *
	 * @param string $filterModule Only this module ('' for all)
	 * @return array<int,array<string,mixed>>
	 */
	public function getPermissionList($filterModule = '')
	{
		$out = array();

		$sql = "SELECT r.id, r.module, r.perms, r.subperms, r.libelle";
		$sql .= " FROM ".MAIN_DB_PREFIX."rights_def as r";
		if ($filterModule !== '') {
			$sql .= " WHERE r.module = '".$this->db->escape($filterModule)."'";
		}
		$sql .= " ORDER BY r.module ASC, r.perms ASC, r.subperms ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$out[] = (array) $this->db->fetch_object($resql);
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Permission ids granted to a group
	 *
	 * @param int $groupId Group id
	 * @return int[]
	 */
	public function getGroupRights($groupId)
	{
		$out = array();

		$sql = "SELECT fk_id FROM ".MAIN_DB_PREFIX."usergroup_rights";
		$sql .= " WHERE fk_usergroup = ".((int) $groupId);

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[] = (int) $obj->fk_id;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Replace the permissions granted to a group
	 *
	 * @param int   $groupId Group id
	 * @param int[] $rightIds Permission ids
	 * @return int             >0 if OK, <0 if KO
	 */
	public function setGroupRights($groupId, $rightIds)
	{
		if ($groupId <= 0) {
			$this->error = 'Group is required';
			return -1;
		}

		$valid = array();
		foreach ((array) $rightIds as $rightId) {
			$valid[] = (int) $rightId;
		}

		$this->db->begin();

		$sql = "DELETE FROM ".MAIN_DB_PREFIX."usergroup_rights WHERE fk_usergroup = ".((int) $groupId);
		if (!$this->db->query($sql)) {
			$this->error = $this->db->lasterror();
			$this->db->rollback();
			return -1;
		}

		foreach ($valid as $rightId) {
			$sql = "INSERT INTO ".MAIN_DB_PREFIX."usergroup_rights (entity, fk_usergroup, fk_id) VALUES (";
			$sql .= ((int) $GLOBALS['conf']->entity).", ".((int) $groupId).", ".((int) $rightId).")";

			if (!$this->db->query($sql)) {
				$this->error = $this->db->lasterror();
				$this->db->rollback();
				return -1;
			}
		}

		$this->db->commit();

		return 1;
	}

	/**
	 * Groups available
	 *
	 * @return array<int,string> id => name
	 */
	public function getGroups()
	{
		$out = array();

		$sql = "SELECT rowid, nom FROM ".MAIN_DB_PREFIX."usergroup ORDER BY nom ASC";
		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$out[(int) $obj->rowid] = (string) $obj->nom;
				$i++;
			}
			$this->db->free($resql);
		}

		return $out;
	}

	/**
	 * Present the permission list as module => perms => subperms for the matrix
	 *
	 * @param string $filterModule Only this module
	 * @return array<string,array<string,array<string,mixed>>>
	 */
	public function getPermissionTree($filterModule = '')
	{
		$tree = array();

		foreach ($this->getPermissionList($filterModule) as $row) {
			$module = $row['module'];
			$perms = $row['perms'];
			$subperms = ($row['subperms'] === '' || $row['subperms'] === null ? '0' : $row['subperms']);

			if (!isset($tree[$module])) {
				$tree[$module] = array();
			}
			if (!isset($tree[$module][$perms])) {
				$tree[$module][$perms] = array();
			}

			$tree[$module][$perms][$subperms] = array(
				'id' => (int) $row['id'],
				'label' => (string) $row['libelle'],
			);
		}

		return $tree;
	}
}
