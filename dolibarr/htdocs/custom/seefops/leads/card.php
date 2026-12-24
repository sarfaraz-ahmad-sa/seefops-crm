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
 * SEEF Ops Lead Engine — lead card (create / view / update / respond).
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
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formcompany.class.php';
dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');
dol_include_once('/seefops/class/seefopsacl.class.php');

$langs->loadLangs(array('seefops@seefops', 'companies', 'commercial'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!$user->hasRight('seefops', 'lead', 'read')) {
	accessforbidden();
}

$canWrite = (bool) $user->hasRight('seefops', 'lead', 'write');
$canAssign = (bool) $user->hasRight('seefops', 'lead', 'assign');
$canDelete = (bool) $user->hasRight('seefops', 'lead', 'delete');

$id = GETPOSTINT('id');
$ref = GETPOST('ref', 'alphanohtml');
$action = GETPOST('action', 'aZ09');

// A plain "?id=N" link (for example after a redirect) means: show the lead.
if (empty($action) && $id > 0) {
	$action = 'view';
}

/**
 * Dolibarr renders empty dictionary selects with the value "-1" and a stale
 * reference with the value "-1" too. Both must be stored as NULL, and "-1"
 * must never be written into a varchar dictionary column.
 *
 * @param string $key POST/GET key
 * @return string     Clean code, or '' when nothing was chosen
 */
function seefops_post_code($key)
{
	$value = GETPOST($key, 'alphanohtml');

	if ($value === '' || $value === '-1' || $value === null) {
		return '';
	}

	return preg_replace('/[^a-zA-Z0-9_]/', '', (string) $value);
}
$confirm = GETPOST('confirm', 'alpha');
$socid = GETPOSTINT('socid');

$lead = new SeefopsLead($db);

/*
 * Actions
 */
if ($action === 'create' && $canWrite) {
	$lead->ref = GETPOST('ref', 'alphanohtml');
	$lead->name = GETPOST('name', 'alphanohtml');
	$lead->company = GETPOST('company', 'alphanohtml');
	$lead->phone = GETPOST('phone', 'alphanohtml');
	$lead->email = GETPOST('email', 'alphanohtml');
	$lead->source_code = seefops_post_code('source_code');
	$lead->campaign_code = seefops_post_code('campaign_code');
	$lead->project_code = seefops_post_code('project_code');
	$lead->industry = GETPOST('industry', 'alphanohtml');
	$lead->city = GETPOST('city', 'alphanohtml');
	$lead->address = GETPOST('address', 'alphanohtml');
	$lead->location_code = seefops_post_code('location_code');
	$lead->stage_code = seefops_post_code('stage_code');
	$lead->outcome_code = seefops_post_code('outcome_code');
	$lead->revenue = (float) price2num(GETPOST('revenue', 'alphanohtml'));
	$lead->fk_soc = GETPOSTINT('socid');
	$lead->fk_user_owner = GETPOSTINT('fk_user_owner');
	$lead->note_private = GETPOST('note_private', 'restricthtml');
	$lead->note_public = GETPOST('note_public', 'restricthtml');

	$nextFollowUp = dol_mktime(0, 0, 0, GETPOSTINT('nextmonth'), GETPOSTINT('nextday'), GETPOSTINT('nextyear'));
	$lead->date_next_followup = $nextFollowUp ? $nextFollowUp : 0;

	if (empty($lead->stage_code)) {
		$lead->stage_code = 'new';
	}

	// Automatic duplicate detection
	if (getDolGlobalString('SEEFOPS_DUPLICATE_CHECK_ON', '1')) {
		$dups = $lead->findDuplicates($lead->phone, $lead->email, 0);
		if (!empty($dups)) {
			$lead->is_duplicate = 1;
			$lead->fk_lead_duplicate_of = $dups[0];
		}
	}

	$newid = $lead->create($user);
	if ($newid > 0) {
		setEventMessages($langs->trans('Saved'), null, 'mesgs');
		header('Location: '.dol_buildpath('/seefops/leads/card.php', 1).'?id='.$newid);
		exit;
	}

	setEventMessages($lead->error, null, 'errors');
	$action = 'create';
}

if ($action === 'update' && $canWrite && $id > 0) {
	if ($lead->fetch($id) > 0) {
		$lead->name = GETPOST('name', 'alphanohtml');
		$lead->company = GETPOST('company', 'alphanohtml');
		$lead->phone = GETPOST('phone', 'alphanohtml');
		$lead->email = GETPOST('email', 'alphanohtml');
		$lead->source_code = seefops_post_code('source_code');
		$lead->campaign_code = seefops_post_code('campaign_code');
		$lead->project_code = seefops_post_code('project_code');
		$lead->industry = GETPOST('industry', 'alphanohtml');
		$lead->city = GETPOST('city', 'alphanohtml');
		$lead->address = GETPOST('address', 'alphanohtml');
		$lead->location_code = seefops_post_code('location_code');
		$lead->stage_code = seefops_post_code('stage_code');
		$lead->outcome_code = seefops_post_code('outcome_code');
		$lead->junk_reason_code = seefops_post_code('junk_reason_code');
		$lead->revenue = (float) price2num(GETPOST('revenue', 'alphanohtml'));
		$lead->fk_user_owner = GETPOSTINT('fk_user_owner');
		$lead->date_next_followup = (int) dol_stringtotime(GETPOST('date_next_followup', 'alphanohtml'));
		$lead->note_private = GETPOST('note_private', 'restricthtml');
		$lead->note_public = GETPOST('note_public', 'restricthtml');

		if ($lead->update($user) > 0) {
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($lead->error, null, 'errors');
		}
	}
}

if ($action === 'save_response' && $canWrite && $id > 0) {
	if ($lead->fetch($id) > 0) {
		$outcomeCode = GETPOST('responseoutcome', 'alphanohtml');
		$noteText = GETPOST('outcomenote', 'restricthtml');
		$messageText = GETPOST('message', 'restricthtml');
		$revenueAmount = (float) price2num(GETPOST('revenueamt', 'alphanohtml'));
		$recording = GETPOST('recordingurl', 'alphanohtml');
		$duration = GETPOSTINT('durationcall');
		$noteType = GETPOST('notetype', 'alphanohtml');
		if (empty($noteType)) {
			$noteType = 'call';
		}

		$nextFollowUp = dol_mktime(0, 0, 0, GETPOSTINT('responsemonth'), GETPOSTINT('responseday'), GETPOSTINT('responseyear'));

		if ($lead->addNote($user, $noteType, $noteText, $outcomeCode, $nextFollowUp, $messageText, $revenueAmount, $recording, $duration) > 0) {
			// Stage follows the outcome where the mapping is unambiguous
			$stageByOutcome = array(
				'followup' => 'contacted',
				'meeting_scheduled' => 'visit_scheduled',
				'meeting_completed' => 'visit_completed',
				'not_responding' => 'unreachable',
				'not_interested' => 'junk',
				'negotiation' => 'negotiation',
				'won' => 'won',
			);
			if (isset($stageByOutcome[$outcomeCode])) {
				$lead->setStage($user, $stageByOutcome[$outcomeCode]);
			}
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($lead->error, null, 'errors');
		}
	}
	$action = 'view';
}

if ($action === 'save_assign' && $canAssign && $id > 0) {
	if ($lead->fetch($id) > 0) {
		$target = GETPOSTINT('targetuser');
		if ($target > 0 && $lead->assignTo($user, $target, 'manual', GETPOST('assignreason', 'alphanohtml')) > 0) {
			setEventMessages($langs->trans('Saved'), null, 'mesgs');
		} else {
			setEventMessages($lead->error, null, 'errors');
		}
	}
	$action = 'view';
}

if ($action === 'confirm_delete' && $canDelete && $id > 0) {
	if ($lead->fetch($id) > 0 && $lead->delete($user) > 0) {
		setEventMessages($langs->trans('Deleted'), null, 'mesgs');
		header('Location: '.dol_buildpath('/seefops/leads/list.php', 1));
		exit;
	}
	setEventMessages($lead->error, null, 'errors');
	$action = 'view';
}

/*
 * View
 */
$acl = new SeefopsAcl($db);

if ($action === 'view' || $action === 'edit' || $action === 'confirm_delete' || $action === 'assign' || $action === 'addresponse' || $action === 'save_response' || $action === 'save_assign') {
	if ($lead->fetch($id, $ref) <= 0) {
		setEventMessages($langs->trans('ErrorRecordNotFound'), null, 'errors');
		header('Location: '.dol_buildpath('/seefops/leads/list.php', 1));
		exit;
	}

	if (!$acl->canAccessLocation($user, (string) $lead->location_code)) {
		accessforbidden($langs->trans('OutsideYourLocation'));
	}
}

if ($action === 'create' && $socid > 0 && empty($lead->rowid)) {
	$soc = new Societe($db);
	if ($soc->fetch($socid) > 0) {
		$lead->company = $soc->name;
		$lead->phone = $soc->phone;
		$lead->email = $soc->email;
		$lead->city = $soc->town;
		$lead->address = $soc->address;
		$lead->fk_soc = $soc->id;
	}
}

$isNew = ($action === 'create' || empty($lead->rowid));

$title = $isNew ? $langs->trans('AddNewLead') : $lead->ref.' - '.$lead->name;

llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-lead-card');
seefops_page_open();

$form = new Form($db);
$formcompany = new FormCompany($db);

$stageLabels = SeefopsLead::getStages();
$sourceLabels = SeefopsLead::getDictionary('source');
$campaignLabels = SeefopsLead::getDictionary('campaign');
$outcomeLabels = SeefopsLead::getDictionary('outcome');
$junkLabels = SeefopsLead::getDictionary('junkreason');
$projectLabels = SeefopsLead::getDictionary('project');

if (!$isNew) {
	if ($action !== 'edit') {
		print '<div class="seefops-toolbar">';
		print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=edit&token='.newToken().'">'.$langs->trans('EditLead').'</a>';
		if ($canWrite) {
			print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=addresponse&token='.newToken().'">'.$langs->trans('LeadResponse').'</a>';
		}
		if ($canAssign) {
			print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=assign&token='.newToken().'">'.$langs->trans('Reassign').'</a>';
		}
		print '<a class="butAction" href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';
		if ($canDelete) {
			print '<a class="butActionDelete" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=confirm_delete&token='.newToken().'">'.$langs->trans('Delete').'</a>';
		}
		print '</div>';
	}
}

// Header block
$headActions = '';
if (!$isNew && $action !== 'edit') {
	if ($canWrite) {
		$headActions .= '<a class="butActionNew" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=edit&token='.newToken().'">'.$langs->trans('Modify').'</a>';
		$headActions .= '<a href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'&action=addresponse&token='.newToken().'">'.$langs->trans('LeadResponse').'</a>';
	}
	$headActions .= '<a href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('SEEFOpsPipeline').'</a>';
}

seefops_page_header(
	$title,
	(!$isNew ? $lead->ref.'  |  '.($lead->company !== '' ? $lead->company : $lead->name) : $langs->trans('AddNewLead')),
	array(
		array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)),
		array('label' => $langs->trans('SEEFOpsPipeline'), 'url' => dol_buildpath('/seefops/leads/list.php', 1)),
		array('label' => ($isNew ? $langs->trans('AddNewLead') : $lead->ref)),
	),
	$headActions, ($isNew ? 'user-plus' : 'user'));

if (!$isNew && $action !== 'edit') {
	// Summary card
	print '<div class="seefops-card-row">';
	seefops_kpi_card(
		$langs->trans('Stage'),
		(isset($stageLabels[$lead->stage_code]) ? $stageLabels[$lead->stage_code] : $lead->stage_code),
		'',
		seefops_status_tone($lead->stage_code)
	);
	seefops_kpi_card(
		$langs->trans('Outcome'),
		(isset($outcomeLabels[$lead->outcome_code]) ? $outcomeLabels[$lead->outcome_code] : '-'),
		'',
		'neutral'
	);
	seefops_kpi_card($langs->trans('Revenue'), price($lead->revenue), '', $lead->revenue > 0 ? 'good' : 'neutral');
	seefops_kpi_card(
		$langs->trans('NextFollowUp'),
		($lead->date_next_followup ? dol_print_date($lead->date_next_followup, 'day') : '-'),
		($lead->date_next_followup && $lead->date_next_followup < dol_now() ? $langs->trans('Overdue') : ''),
		($lead->date_next_followup && $lead->date_next_followup < dol_now() ? 'bad' : 'info')
	);
	print '</div>';

	if ($lead->is_duplicate) {
		$master = new SeefopsLead($db);
		$masterTxt = $langs->trans('MasterLead').' #'.((int) $lead->fk_lead_duplicate_of);
		if ($lead->fk_lead_duplicate_of && $master->fetch($lead->fk_lead_duplicate_of) > 0) {
			$masterTxt = $master->getNomUrl(1);
		}
		print '<div class="warning">'.$langs->trans('IsDuplicate').': '.$masterTxt.'</div>';
	}
}

/*
 * Create / edit form
 */
if ($isNew || $action === 'edit') {
	$formAction = $isNew ? 'create' : 'update';
	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="'.$formAction.'">';
	if (!$isNew) {
		print '<input type="hidden" name="id" value="'.((int) $lead->rowid).'">';
	}

	print '<table class="border centpercent tableforfield">';

	print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('LeadName').'</td><td><input type="text" class="flat minwidth300" name="name" required value="'.dol_escape_htmltag((string) $lead->name).'" placeholder="'.dol_escape_htmltag($langs->trans('EnterFullName')).'"></td></tr>';
	print '<tr><td>'.$langs->trans('Company').'</td><td><input type="text" class="flat minwidth300" name="company" value="'.dol_escape_htmltag((string) $lead->company).'"></td></tr>';
	print '<tr><td>'.$langs->trans('Phone').'</td><td><input type="text" class="flat minwidth300" name="phone" value="'.dol_escape_htmltag((string) $lead->phone).'" placeholder="+92 300 0000000"></td></tr>';
	print '<tr><td>'.$langs->trans('Email').'</td><td><input type="email" class="flat minwidth300" name="email" value="'.dol_escape_htmltag((string) $lead->email).'" placeholder="email@example.com"></td></tr>';

	print '<tr><td>'.$langs->trans('LeadBySource').'</td><td>'.$form->selectarray('source_code', $sourceLabels, $lead->source_code, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByCampaign').'</td><td>'.$form->selectarray('campaign_code', $campaignLabels, $lead->campaign_code, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByProject').'</td><td>'.$form->selectarray('project_code', $projectLabels, $lead->project_code, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('Industry').'</td><td><input type="text" class="flat minwidth300" name="industry" value="'.dol_escape_htmltag((string) $lead->industry).'"></td></tr>';
	print '<tr><td>'.$langs->trans('City').'</td><td><input type="text" class="flat minwidth300" name="city" value="'.dol_escape_htmltag((string) $lead->city).'"></td></tr>';

	$aclForForm = new SeefopsAcl($db);
	$locationLabels = $aclForForm->getLocations();
	print '<tr><td>'.$langs->trans('SEEFOpsLocation').'</td><td>'.$form->selectarray('location_code', $locationLabels, $lead->location_code, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('Address').'</td><td><input type="text" class="flat minwidth500" name="address" value="'.dol_escape_htmltag((string) $lead->address).'"></td></tr>';

	print '<tr><td>'.$langs->trans('Stage').'</td><td>'.$form->selectarray('stage_code', $stageLabels, $lead->stage_code, 0).'</td></tr>';
	print '<tr><td>'.$langs->trans('Outcome').'</td><td>'.$form->selectarray('outcome_code', $outcomeLabels, $lead->outcome_code, 1).'</td></tr>';
	if (!$isNew) {
		print '<tr><td>'.$langs->trans('JunkReason').'</td><td>'.$form->selectarray('junk_reason_code', $junkLabels, $lead->junk_reason_code, 1).'</td></tr>';
	}

	print '<tr><td>'.$langs->trans('Revenue').'</td><td><input type="text" class="flat width100 right" name="revenue" value="'.($lead->revenue > 0 ? price($lead->revenue) : '').'" placeholder="0.00"></td></tr>';

	if (!$isNew) {
		print '<tr><td>'.$langs->trans('NextFollowUp').'</td><td><input type="date" class="flat" name="date_next_followup" value="'.($lead->date_next_followup ? dol_print_date($lead->date_next_followup, '%Y-%m-%d') : '').'"></td></tr>';
	} else {
		print '<tr><td>'.$langs->trans('NextFollowUp').'</td><td>';
		print $form->selectDate($lead->date_next_followup ? $lead->date_next_followup : -1, 'next', 0, 0, 1, '', 1, 1, 0, '', '', '', '', 1, 1);
		print '</td></tr>';
	}

	print '<tr><td>'.$langs->trans('AssignedTo').'</td><td>';
	if ($canAssign) {
		print $form->select_dolusers($lead->fk_user_owner, 'fk_user_owner', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200');
	} else {
		$owner = new User($db);
		if ($lead->fk_user_owner && $owner->fetch($lead->fk_user_owner) > 0) {
			print $owner->getNomUrl(-1);
		} else {
			print '<span class="opacitymedium">'.$langs->trans('Unassigned').'</span>';
		}
		print '<input type="hidden" name="fk_user_owner" value="'.((int) $lead->fk_user_owner).'">';
	}
	print '</td></tr>';

	print '<tr><td>'.$langs->trans('NotePrivate').'</td><td><textarea class="flat centpercent" name="note_private" rows="3">'.dol_escape_htmltag((string) $lead->note_private).'</textarea></td></tr>';
	print '<tr><td>'.$langs->trans('NotePublic').'</td><td><textarea class="flat centpercent" name="note_public" rows="3">'.dol_escape_htmltag((string) $lead->note_public).'</textarea></td></tr>';

	print '</table>';
	print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('Save').'">';
	print ' <a class="button" href="'.dol_buildpath('/seefops/leads/list.php', 1).'">'.$langs->trans('Cancel').'</a></div>';
	print '</form>';
}

/*
 * Lead response panel
 */
if ($action === 'addresponse' && !$isNew) {
	print load_fiche_titre($langs->trans('LeadResponse'), '', 'object_generic');
	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="save_response">';
	print '<input type="hidden" name="id" value="'.((int) $lead->rowid).'">';

	print '<table class="border centpercent tableforfield">';
	print '<tr><td class="titlefield">'.$langs->trans('LeadResponse').'</td><td>';
	print '<select name="notetype" class="flat">';
	foreach (array('call' => 'Call', 'meeting' => 'Meeting', 'visit' => 'Visit', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'note' => 'Note') as $k => $v) {
		print '<option value="'.dol_escape_htmltag($k).'">'.dol_escape_htmltag($v).'</option>';
	}
	print '</select></td></tr>';

	print '<tr><td>'.$langs->trans('Outcome').'</td><td>'.$form->selectarray('responseoutcome', $outcomeLabels, $lead->outcome_code, 1).'</td></tr>';
	print '<tr><td>'.$langs->trans('CallNotes').'</td><td><textarea class="flat centpercent" name="outcomenote" rows="3" placeholder="'.dol_escape_htmltag($langs->trans('CallNotes')).'"></textarea></td></tr>';
	print '<tr><td>'.$langs->trans('SendMessage').'</td><td><textarea class="flat centpercent" name="message" rows="2" placeholder="'.dol_escape_htmltag($langs->trans('TypeMessage')).'"></textarea></td></tr>';
	print '<tr><td>'.$langs->trans('SalesAmount').'</td><td><input type="text" class="flat width100 right" name="revenueamt" placeholder="e.g 80000"></td></tr>';
	print '<tr><td>'.$langs->trans('CallRecordings').'</td><td><input type="text" class="flat minwidth400" name="recordingurl" placeholder="https://..."></td></tr>';
	print '<tr><td>'.$langs->trans('Duration').'</td><td><input type="number" class="flat width100" name="durationcall" value="0"> s</td></tr>';
	print '<tr><td>'.$langs->trans('NextFollowUp').'</td><td>';
	print $form->selectDate(-1, 'response', 0, 0, 1, '', 1, 1, 0, '', '', '', '', 1, 1);
	print '</td></tr>';
	print '</table>';
	print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('SaveResponse').'">';
	print ' <a class="button" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'">'.$langs->trans('Cancel').'</a></div>';
	print '</form>';
}

/*
 * Assignment panel
 */
if ($action === 'assign' && !$isNew && $canAssign) {
	print load_fiche_titre($langs->trans('Reassign'), '', 'object_user');
	print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="save_assign">';
	print '<input type="hidden" name="id" value="'.((int) $lead->rowid).'">';
	print '<table class="border centpercent tableforfield">';
	print '<tr><td class="titlefield">'.$langs->trans('AssignTo').'</td><td>'.$form->select_dolusers('', 'targetuser', 1, null, 0, '', '', '', 0, 0, '', 0, '', 'minwidth200').'</td></tr>';
	print '<tr><td>'.$langs->trans('DistributionReason').'</td><td><input type="text" class="flat minwidth400" name="assignreason"></td></tr>';
	print '</table>';
	print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('AssignTo').'">';
	print ' <a class="button" href="'.$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid).'">'.$langs->trans('Cancel').'</a></div>';
	print '</form>';
}

/*
 * Delete confirmation
 */
if ($action === 'confirm_delete' && $canDelete && !$isNew) {
	print $form->formconfirm(
		$_SERVER['PHP_SELF'].'?id='.((int) $lead->rowid),
		$langs->trans('Delete'),
		$langs->trans('ConfirmDeleteObject'),
		'confirm_delete',
		'',
		0,
		1
	);
}

/*
 * View: detail + activity history
 */
if (!$isNew && $action !== 'edit' && $action !== 'addresponse' && $action !== 'assign') {
	print '<table class="border centpercent tableforfield">';
	print '<tr><td class="titlefield">'.$langs->trans('Ref').'</td><td>'.dol_escape_htmltag($lead->ref).'</td></tr>';
	print '<tr><td>'.$langs->trans('Company').'</td><td>'.dol_escape_htmltag((string) $lead->company).'</td></tr>';
	print '<tr><td>'.$langs->trans('Phone').'</td><td>'.dol_escape_htmltag((string) $lead->phone).'</td></tr>';
	print '<tr><td>'.$langs->trans('Email').'</td><td>'.dol_escape_htmltag((string) $lead->email).'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadBySource').'</td><td>'.dol_escape_htmltag(isset($sourceLabels[$lead->source_code]) ? $sourceLabels[$lead->source_code] : '').'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByCampaign').'</td><td>'.dol_escape_htmltag(isset($campaignLabels[$lead->campaign_code]) ? $campaignLabels[$lead->campaign_code] : '').'</td></tr>';
	print '<tr><td>'.$langs->trans('LeadByProject').'</td><td>'.dol_escape_htmltag(isset($projectLabels[$lead->project_code]) ? $projectLabels[$lead->project_code] : '').'</td></tr>';
	print '<tr><td>'.$langs->trans('Industry').'</td><td>'.dol_escape_htmltag((string) $lead->industry).'</td></tr>';
	print '<tr><td>'.$langs->trans('City').'</td><td>'.dol_escape_htmltag((string) $lead->city).'</td></tr>';
	print '<tr><td>'.$langs->trans('SEEFOpsLocation').'</td><td>';
	if ($lead->location_code !== '' && $lead->location_code !== null) {
		$aclForView = new SeefopsAcl($db);
		$locDict = $aclForView->getLocations();
		print dol_escape_htmltag(isset($locDict[$lead->location_code]) ? $locDict[$lead->location_code]['label'] : $lead->location_code);
	} else {
		print '<span class="opacitymedium">-</span>';
	}
	print '</td></tr>';
	print '<tr><td>'.$langs->trans('Address').'</td><td>'.dol_escape_htmltag((string) $lead->address).'</td></tr>';

	print '<tr><td>'.$langs->trans('AssignedTo').'</td><td>';
	$ownerUser = new User($db);
	if ($lead->fk_user_owner && $ownerUser->fetch($lead->fk_user_owner) > 0) {
		print $ownerUser->getNomUrl(-1);
	} else {
		print '<span class="opacitymedium">'.$langs->trans('Unassigned').'</span>';
	}
	print '</td></tr>';

	print '<tr><td>'.$langs->trans('DateAdded').'</td><td>'.dol_print_date($lead->datec, 'dayhour').'</td></tr>';
	print '<tr><td>'.$langs->trans('LastFollowUp').'</td><td>'.($lead->date_last_followup ? dol_print_date($lead->date_last_followup, 'dayhour') : '-').'</td></tr>';
	print '<tr><td>'.$langs->trans('NextFollowUp').'</td><td>'.($lead->date_next_followup ? dol_print_date($lead->date_next_followup, 'day') : '-').'</td></tr>';
	if ($lead->date_won) {
		print '<tr><td>'.$langs->trans('DateWon').'</td><td>'.dol_print_date($lead->date_won, 'day').'</td></tr>';
	}
	print '<tr><td>'.$langs->trans('NotePrivate').'</td><td>'.dolPrintHTML($lead->note_private).'</td></tr>';
	print '<tr><td>'.$langs->trans('NotePublic').'</td><td>'.dolPrintHTML($lead->note_public).'</td></tr>';
	print '</table>';

	// Activity history
	$lead->fetchNotes();

	print load_fiche_titre($langs->trans('LeadResponse').' / '.$langs->trans('CallRecordings'), '', 'object_generic');
	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th>'.($langs->trans('Date')).'</th>';
	print '<th>'.($langs->trans('Type')).'</th>';
	print '<th>'.($langs->trans('Outcome')).'</th>';
	print '<th>'.($langs->trans('CallNotes')).'</th>';
	print '<th>'.($langs->trans('SendMessage')).'</th>';
	print '<th class="right">'.($langs->trans('SalesAmount')).'</th>';
	print '<th>'.($langs->trans('CallRecordings')).'</th>';
	print '<th>'.($langs->trans('NextFollowUp')).'</th>';
	print '<th>'.($langs->trans('Author')).'</th>';
	print '</tr>';

	if (empty($lead->lines)) {
		print '<tr><td colspan="9" class="opacitymedium center">'.$langs->trans('NoData').'</td></tr>';
	}

	foreach ($lead->lines as $line) {
		$author = new User($db);
		$authorName = '';
		if ($line->fk_user_author && $author->fetch($line->fk_user_author) > 0) {
			$authorName = $author->getNomUrl(-1);
		}

		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_print_date($line->date_action ? $line->date_action : $line->datec, 'dayhour').'</td>';
		print '<td>'.dol_escape_htmltag($line->note_type).'</td>';
		print '<td>'.dol_escape_htmltag(isset($outcomeLabels[$line->outcome_code]) ? $outcomeLabels[$line->outcome_code] : '').'</td>';
		print '<td>'.dol_escape_htmltag((string) $line->note).'</td>';
		print '<td>'.dol_escape_htmltag((string) $line->message).'</td>';
		print '<td class="right">'.($line->revenue > 0 ? price($line->revenue) : '').'</td>';
		print '<td>'.($line->recording_url ? '<a href="'.dol_escape_htmltag($line->recording_url).'" target="_blank" rel="noopener">'.$langs->trans('CallRecordings').'</a>' : '').'</td>';
		print '<td class="nowraponall">'.($line->date_next_followup ? dol_print_date($line->date_next_followup, 'day') : '').'</td>';
		print '<td class="nowraponall">'.$authorName.'</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
}

seefops_page_close();

llxFooter();
$db->close();
