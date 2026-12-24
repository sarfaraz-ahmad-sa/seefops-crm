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
 * SEEF Ops Lead Engine — Phase 4: machinery sales.
 * Quotations, orders and invoices are Dolibarr's own objects; this screen only
 * makes them fast to raise for machinery rental and sale.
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
require_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/date.lib.php';
require_once DOL_DOCUMENT_ROOT.'/comm/propal/class/propal.class.php';
require_once DOL_DOCUMENT_ROOT.'/product/class/product.class.php';

dol_include_once('/seefops/class/seefopslead.class.php');
dol_include_once('/seefops/core/lib/seefops.lib.php');

$langs->loadLangs(array('seefops@seefops', 'companies', 'commercial', 'bills', 'products'));

if (!isModEnabled('seefops')) {
	accessforbidden('Module not enabled');
}
if (!isModEnabled('propal') || !isModEnabled('invoice')) {
	accessforbidden('The Dolibarr quotation and invoice modules must be enabled');
}
if (!$user->hasRight('seefops', 'sales', 'write') && !$user->hasRight('seefops', 'sales', 'read')) {
	accessforbidden();
}

$canWrite = (bool) $user->hasRight('seefops', 'sales', 'write');
$canEditProduct = (bool) ($user->hasRight('produit', 'creer') || $user->admin);

$action = GETPOST('action', 'aZ09');
$tab = GETPOST('tab', 'aZ09');
if (empty($tab)) {
	$tab = 'equipment';
}

$propalId = GETPOSTINT('propalid');
$productId = GETPOSTINT('productid');
$socid = GETPOSTINT('socid');

/**
 * Duration in days between two date inputs, inclusive, minimum one day
 *
 * @param string $startDateStart YYYY-MM-DD
 * @param string $endDateEnd     YYYY-MM-DD
 * @return int
 */
function seefops_rental_days($startDateStart, $endDateEnd)
{
	if (empty($startDateStart) || empty($endDateEnd)) {
		return 0;
	}

	$start = dol_stringtotime($startDateStart);
	$end = dol_stringtotime($endDateEnd);

	if ($start <= 0 || $end <= 0 || $end < $start) {
		return 0;
	}

	return (int) floor(($end - $start) / 86400) + 1;
}

/**
 * Read a price coming from a form
 *
 * @param string $key Field name
 * @return float
 */
function seefops_amount($key)
{
	return (float) price2num(GETPOST($key, 'alphanohtml'));
}

/*
 * Actions
 */
if ($action === 'addequipment' && $canWrite && $canEditProduct) {
	$product = new Product($db);

	$product->ref = GETPOST('equip_ref', 'alphanohtml');
	$product->label = GETPOST('equip_label', 'alphanohtml');
	$product->type = GETPOSTINT('equip_type');           // 0 = product, 1 = service
	$product->status = 1;
	$product->status_buy = 0;
	$product->price = seefops_amount('equip_price');
	$product->price_base_type = 'HT';
	$product->tva_tx = seefops_amount('equip_vat');
	$product->description = GETPOST('equip_desc', 'restricthtml');

	$product->array_options = array(
		'options_seefops_equipment' => 1,
		'options_seefops_model' => GETPOST('equip_model', 'alphanohtml'),
		'options_seefops_capacity' => GETPOST('equip_capacity', 'alphanohtml'),
		'options_seefops_rate_day' => seefops_amount('equip_rate_day'),
		'options_seefops_rate_hour' => seefops_amount('equip_rate_hour'),
		'options_seefops_serial' => GETPOST('equip_serial', 'alphanohtml'),
	);

	if ($product->ref === '' || $product->label === '') {
		setEventMessages($langs->trans('ErrorFieldRequired', $langs->trans('Ref')), null, 'errors');
	} else {
		$newid = $product->create($user);

		if ($newid > 0) {
			setEventMessages($langs->trans('EquipmentSaved'), null, 'mesgs');
			header('Location: '.$_SERVER['PHP_SELF'].'?tab=equipment');
			exit;
		}

		setEventMessages($product->error, null, 'errors');
	}
	$tab = 'equipment';
}

if ($action === 'createquote' && $canWrite) {
	$startDate = GETPOST('rental_start', 'alphanohtml');
	$endDate = GETPOST('rental_end', 'alphanohtml');
	$days = seefops_rental_days($startDate, $endDate);
	$useDays = (GETPOST('rate_basis', 'aZ09') === 'day');

	$socidForQuote = GETPOSTINT('quotesocid');

	if (empty($socidForQuote) || $productId <= 0) {
		setEventMessages($langs->trans('SelectCustomerAndEquipment'), null, 'errors');
		$tab = 'quote';
	} else {
		$customer = new Societe($db);
		$customer->fetch($socidForQuote);

		$equipment = new Product($db);
		$equipment->fetch($productId);
		$equipment->fetch_optionals();

		$basisPrice = ($useDays ? $equipment->array_options['options_seefops_rate_day'] : $equipment->array_options['options_seefops_rate_hour']);
		if (empty($basisPrice)) {
			$basisPrice = $equipment->price;
		}

		$quantity = (float) price2num(GETPOST('quote_qty', 'alphanohtml'));
		if ($quantity <= 0) {
			$quantity = ($useDays && $days > 0 ? $days : 1);
		}

		$propal = new Propal($db);
		$propal->socid = $customer->id;
		$propal->date = dol_now();
		$propal->datep = dol_stringtotime(GETPOST('quote_date', 'alphanohtml'));
		if (empty($propal->datep)) {
			$propal->datep = dol_now();
		}
		$propal->valid = 0;                  // draft
		$propal->statut = Propal::STATUS_DRAFT;
		$propal->note_private = GETPOST('quote_note', 'restricthtml');
		$propal->array_options = array(
			'options_seefops_site' => GETPOST('site', 'alphanohtml'),
			'options_seefops_rental_start' => dol_stringtotime($startDate),
			'options_seefops_rental_end' => dol_stringtotime($endDate),
			'options_seefops_operator' => (GETPOST('operator', 'aZ09') ? 1 : 0),
			'options_seefops_delivery' => (GETPOST('delivery', 'aZ09') ? 1 : 0),
		);

		$newId = $propal->create($user);

		if ($newId > 0) {
			$label = $equipment->label;
			if ($days > 0) {
				$label .= ' ('.dol_print_date(dol_stringtotime($startDate), 'day').' - '.dol_print_date(dol_stringtotime($endDate), 'day').' = '.$days.' '.$langs->trans('Days').')';
			}

			$lineResult = $propal->addline(
				GETPOST('line_desc', 'restricthtml') !== '' ? GETPOST('line_desc', 'restricthtml') : $label,
				$basisPrice,
				$quantity,
				$equipment->tva_tx,
				0,
				0,
				$equipment->id,
				0,
				'HT'
			);

			if ($lineResult > 0) {
				setEventMessages($langs->trans('QuotationCreated'), null, 'mesgs');
				header('Location: '.DOL_URL_ROOT.'/comm/propal/card.php?id='.$newId);
				exit;
			}

			setEventMessages($propal->error, null, 'errors');
		} else {
			setEventMessages($propal->error, null, 'errors');
		}

		$tab = 'quote';
	}
}

/*
 * View
 */
$title = $langs->trans('SEEFOpsSales');
llxHeader('', $title, '', '', 0, 0, '', '', '', 'mod-seefops page-sales');
seefops_page_open();

$form = new Form($db);
$formcompany = new FormCompany($db);
$extrafields = new ExtraFields($db);

/*
 * Equipment list: every product or service flagged as a SEEF Ops equipment
 */
$equipmentList = array();
$sql = "SELECT p.rowid, p.ref, p.label, p.fk_product_type as type, p.price, p.tva_tx, p.tosell,";
$sql .= " e.seefops_model, e.seefops_capacity, e.seefops_rate_day, e.seefops_rate_hour, e.seefops_serial";
$sql .= " FROM ".MAIN_DB_PREFIX."product as p";
$sql .= " INNER JOIN ".MAIN_DB_PREFIX."product_extrafields as e ON e.fk_object = p.rowid";
$sql .= " WHERE p.entity IN (".getEntity('product').")";
$sql .= " AND e.seefops_equipment = 1";
$sql .= " ORDER BY p.label ASC";

$resql = $db->query($sql);
if ($resql) {
	$num = $db->num_rows($resql);
	$i = 0;
	while ($i < $num) {
		$equipmentList[] = $db->fetch_object($resql);
		$i++;
	}
	$db->free($resql);
} else {
	// Never hide a broken query behind an empty list
	setEventMessages($db->lasterror(), null, 'errors');
}

/*
 * Commercial document pipeline
 */
$pipeline = array();
$sql = "SELECT p.rowid, p.ref, p.fk_soc, p.datep, p.total_ht, p.total_ttc, p.fk_statut, p.datec,";
$sql .= " s.nom as customername";
$sql .= " FROM ".MAIN_DB_PREFIX."propal as p";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."societe as s ON s.rowid = p.fk_soc";
$sql .= " WHERE p.entity IN (".getEntity('propal').")";
$sql .= " ORDER BY p.datec DESC";
$sql .= " LIMIT 50";

$resql = $db->query($sql);
if ($resql) {
	$num = $db->num_rows($resql);
	$i = 0;
	while ($i < $num) {
		$pipeline[] = $db->fetch_object($resql);
		$i++;
	}
	$db->free($resql);
}

$headActions = '<a href="'.DOL_URL_ROOT.'/comm/propal/list.php">'.$langs->trans('AllQuotations').'</a>';
$headActions .= '<a href="'.DOL_URL_ROOT.'/commande/list.php">'.$langs->trans('AllOrders').'</a>';
$headActions .= '<a href="'.DOL_URL_ROOT.'/compta/facture/list.php">'.$langs->trans('AllInvoices').'</a>';

seefops_page_header(
	$langs->trans('SEEFOpsSales'),
	$langs->trans('SalesHelp'),
	array(array('label' => 'SEEF Ops', 'url' => dol_buildpath('/seefops/dashboard.php', 1)), array('label' => $langs->trans('SEEFOpsSales'))),
	$headActions, 'tag');

seefops_tabs(array(
	array('code' => 'equipment', 'icon' => 'box', 'label' => $langs->trans('EquipmentCatalog'), 'url' => $_SERVER['PHP_SELF'].'?tab=equipment'),
	array('code' => 'quote', 'icon' => 'pencil', 'label' => $langs->trans('NewQuotation'), 'url' => $_SERVER['PHP_SELF'].'?tab=quote'),
	array('code' => 'pipeline', 'icon' => 'funnel', 'label' => $langs->trans('SalesPipeline'), 'url' => $_SERVER['PHP_SELF'].'?tab=pipeline'),
), $tab);

/*
 * ------------------------------------------------------------ equipment tab
 */
if ($tab === 'equipment') {
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('EquipmentCatalog').' ('.count($equipmentList).')</span>';
	print '<span class="seefops-quiet">'.$langs->trans('EquipmentHelp').'</span>';
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Ref').'</th>';
	print '<th>'.$langs->trans('Label').'</th>';
	print '<th>'.$langs->trans('SEEFOpsEquipmentModel').'</th>';
	print '<th>'.$langs->trans('SEEFOpsCapacity').'</th>';
	print '<th>'.$langs->trans('SEEFOpsSerialNumber').'</th>';
	print '<th class="right">'.$langs->trans('SalePrice').'</th>';
	print '<th class="right">'.$langs->trans('SEEFOpsRatePerDay').'</th>';
	print '<th class="right">'.$langs->trans('SEEFOpsRatePerHour').'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	if (empty($equipmentList)) {
		print '<tr><td colspan="9" class="opacitymedium center">'.$langs->trans('NoEquipmentYet').'</td></tr>';
	}

	foreach ($equipmentList as $equipment) {
		print '<tr class="oddeven">';
		print '<td class="nowraponall">'.dol_escape_htmltag($equipment->ref).'</td>';
		print '<td class="nowraponall"><a href="'.DOL_URL_ROOT.'/product/card.php?id='.((int) $equipment->rowid).'">'.dol_escape_htmltag($equipment->label).'</a>'
			.' <span class="seefops-quiet">'.($equipment->type == 1 ? $langs->trans('Service') : $langs->trans('Product')).'</span></td>';
		print '<td class="nowraponall">'.dol_escape_htmltag((string) $equipment->seefops_model).'</td>';
		print '<td class="nowraponall">'.dol_escape_htmltag((string) $equipment->seefops_capacity).'</td>';
		print '<td class="nowraponall">'.dol_escape_htmltag((string) $equipment->seefops_serial).'</td>';
		print '<td class="right nowraponall">'.price($equipment->price).'</td>';
		print '<td class="right nowraponall">'.($equipment->seefops_rate_day > 0 ? price($equipment->seefops_rate_day) : '-').'</td>';
		print '<td class="right nowraponall">'.($equipment->seefops_rate_hour > 0 ? price($equipment->seefops_rate_hour) : '-').'</td>';
		print '<td class="right nowraponall">';
		print '<a class="butAction" href="'.$_SERVER['PHP_SELF'].'?tab=quote&productid='.((int) $equipment->rowid).'">'.$langs->trans('QuoteThis').'</a>';
		print '</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';

	if ($canWrite && $canEditProduct) {
		print '<div class="seefops-panel">';
		print '<div class="seefops-panel-head"><span>'.$langs->trans('AddEquipment').'</span></div>';

		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="addequipment">';
		print '<input type="hidden" name="tab" value="equipment">';

		print '<table class="border centpercent tableforfield">';
		print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('Ref').'</td>';
		print '<td><input type="text" class="flat minwidth150" name="equip_ref" required placeholder="CRANE-50T"></td>';
		print '<td class="fieldrequired">'.$langs->trans('Label').'</td>';
		print '<td><input type="text" class="flat minwidth300" name="equip_label" required placeholder="50 Ton Mobile Crane - Rental"></td></tr>';

		print '<tr><td>'.$langs->trans('Type').'</td>';
		print '<td><select name="equip_type" class="flat">';
		print '<option value="1">'.$langs->trans('Service').' ('.$langs->trans('Rental').')</option>';
		print '<option value="0">'.$langs->trans('Product').' ('.$langs->trans('Sale').')</option>';
		print '</select></td>';
		print '<td>'.$langs->trans('SEEFOpsEquipmentModel').'</td>';
		print '<td><input type="text" class="flat minwidth200" name="equip_model" placeholder="SANY STC500"></td></tr>';

		print '<tr><td>'.$langs->trans('SEEFOpsCapacity').'</td>';
		print '<td><input type="text" class="flat minwidth150" name="equip_capacity" placeholder="50 ton / 60 m boom"></td>';
		print '<td>'.$langs->trans('SEEFOpsSerialNumber').'</td>';
		print '<td><input type="text" class="flat minwidth200" name="equip_serial"></td></tr>';

		print '<tr><td>'.$langs->trans('SalePrice').'</td>';
		print '<td><input type="text" class="flat width100 right" name="equip_price" placeholder="0.00"></td>';
		print '<td>'.$langs->trans('VATRate').'</td>';
		print '<td><input type="text" class="flat width75 right" name="equip_vat" value="0"></td></tr>';

		print '<tr><td>'.$langs->trans('SEEFOpsRatePerDay').'</td>';
		print '<td><input type="text" class="flat width100 right" name="equip_rate_day" placeholder="0.00"></td>';
		print '<td>'.$langs->trans('SEEFOpsRatePerHour').'</td>';
		print '<td><input type="text" class="flat width100 right" name="equip_rate_hour" placeholder="0.00"></td></tr>';

		print '<tr><td>'.$langs->trans('Description').'</td>';
		print '<td colspan="3"><textarea class="flat centpercent" name="equip_desc" rows="2"></textarea></td></tr>';
		print '</table>';

		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('AddEquipment').'"></div>';
		print '</form>';
		print '</div>';
	}
}

/*
 * ---------------------------------------------------------------- quote tab
 */
if ($tab === 'quote') {
	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('NewQuotation').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('QuoteHelp').'</span>';
	print '</div>';

	if (!$canWrite) {
		print '<p class="opacitymedium">'.$langs->trans('NotEnoughPermissions').'</p>';
	} elseif (empty($equipmentList)) {
		print '<p class="opacitymedium">'.$langs->trans('NoEquipmentYet').' '
			.'<a href="'.$_SERVER['PHP_SELF'].'?tab=equipment">'.$langs->trans('AddEquipment').'</a></p>';
	} else {
		print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="createquote">';
		print '<input type="hidden" name="tab" value="quote">';

		print '<table class="border centpercent tableforfield">';

		print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('Customer').'</td>';
		print '<td>'.$form->select_company($socid, 'quotesocid', '((s.client:IN:1,3) OR (s.status:=:1))', 1, 0, 0, array(), 0, 'minwidth300').'</td>';
		print '<td>'.$langs->trans('QuotationDate').'</td>';
		print '<td>'.$form->selectDate(dol_now(), 'quote_date', 0, 0, 1, '', 1, 0, 0, '', '', '', '', 1, 1).'</td></tr>';

		print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans('Equipment').'</td>';
		print '<td><select name="productid" class="flat minwidth300" required>';
		print '<option value="0">&nbsp;</option>';
		foreach ($equipmentList as $equipment) {
			$selected = ($productId === (int) $equipment->rowid ? ' selected' : '');
			$rateTxt = ($equipment->seefops_rate_day > 0 ? ' - '.price($equipment->seefops_rate_day).'/'.$langs->trans('Day') : '');
			print '<option value="'.((int) $equipment->rowid).'"'.$selected.'>'.dol_escape_htmltag($equipment->label.$rateTxt).'</option>';
		}
		print '</select></td>';
		print '<td>'.$langs->trans('RateBasis').'</td>';
		print '<td><select name="rate_basis" class="flat">';
		print '<option value="day">'.$langs->trans('PerDay').'</option>';
		print '<option value="hour">'.$langs->trans('PerHour').'</option>';
		print '</select></td></tr>';

		print '<tr><td>'.$langs->trans('RentalStart').'</td>';
		print '<td><input type="date" class="flat" name="rental_start"></td>';
		print '<td>'.$langs->trans('RentalEnd').'</td>';
		print '<td><input type="date" class="flat" name="rental_end"></td></tr>';

		print '<tr><td>'.$langs->trans('Quantity').'</td>';
		print '<td><input type="text" class="flat width100 right" name="quote_qty" placeholder="'.dol_escape_htmltag($langs->trans('QuantityAutoHint')).'"></td>';
		print '<td>'.$langs->trans('VATRate').'</td>';
		print '<td><span class="seefops-quiet">'.$langs->trans('VatFromEquipment').'</span></td></tr>';

		print '<tr><td>'.$langs->trans('SEEFOpsSiteLocation').'</td>';
		print '<td><input type="text" class="flat minwidth300" name="site" placeholder="'.dol_escape_htmltag($langs->trans('SitePlaceholder')).'"></td>';
		print '<td>&nbsp;</td><td>&nbsp;</td></tr>';

		print '<tr><td>'.$langs->trans('Options').'</td>';
		print '<td colspan="3">';
		print '<label class="paddingright"><input type="checkbox" name="operator" value="1"> '.$langs->trans('SEEFOpsOperatorRequired').'</label> ';
		print '<label><input type="checkbox" name="delivery" value="1"> '.$langs->trans('SEEFOpsDeliveryIncluded').'</label>';
		print '</td></tr>';

		print '<tr><td>'.$langs->trans('LineDescription').'</td>';
		print '<td colspan="3"><textarea class="flat centpercent" name="line_desc" rows="2" placeholder="'.dol_escape_htmltag($langs->trans('LineDescAutoHint')).'"></textarea></td></tr>';

		print '<tr><td>'.$langs->trans('Note').'</td>';
		print '<td colspan="3"><textarea class="flat centpercent" name="quote_note" rows="2"></textarea></td></tr>';

		print '</table>';
		print '<div class="center"><input type="submit" class="button" value="'.$langs->trans('CreateQuotation').'"></div>';
		print '</form>';

		print '<p class="seefops-quiet">'.$langs->trans('QuoteCreatedAsDraft').'</p>';
	}
	print '</div>';
}

/*
 * ------------------------------------------------------------- pipeline tab
 */
if ($tab === 'pipeline') {
	$statusLabels = array(
		Propal::STATUS_DRAFT => array('label' => 'Draft', 'class' => ''),
		Propal::STATUS_VALIDATED => array('label' => 'Validated', 'class' => 'seefops-badge-new'),
		Propal::STATUS_SIGNED => array('label' => 'Signed', 'class' => 'seefops-badge-won'),
		Propal::STATUS_NOTSIGNED => array('label' => 'NotSigned', 'class' => 'seefops-badge-dup'),
		Propal::STATUS_BILLED => array('label' => 'Billed', 'class' => 'seefops-badge-won'),
	);

	print '<div class="seefops-panel">';
	print '<div class="seefops-panel-head"><span>'.$langs->trans('SalesPipeline').'</span>';
	print '<span class="seefops-quiet">'.$langs->trans('PipelineConvertHelp').'</span>';
	print '</div>';

	print '<div class="div-table-responsive">';
	print '<table class="noborder centpercent seefops-table">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans('Ref').'</th>';
	print '<th>'.$langs->trans('Customer').'</th>';
	print '<th>'.$langs->trans('QuotationDate').'</th>';
	print '<th>'.$langs->trans('Status').'</th>';
	print '<th class="right">'.$langs->trans('AmountHT').'</th>';
	print '<th class="right">'.$langs->trans('AmountTTC').'</th>';
	print '<th class="right">'.$langs->trans('Actions').'</th>';
	print '</tr>';

	if (empty($pipeline)) {
		print '<tr><td colspan="7" class="opacitymedium center">'.$langs->trans('NoQuotationsYet').'</td></tr>';
	}

	foreach ($pipeline as $row) {
		$status = isset($statusLabels[$row->fk_statut]) ? $statusLabels[$row->fk_statut] : array('label' => $row->fk_statut, 'class' => '');

		$propalUrl = DOL_URL_ROOT.'/comm/propal/card.php?id='.((int) $row->rowid);

		print '<tr class="oddeven">';
		print '<td class="nowraponall"><a href="'.dol_escape_htmltag($propalUrl).'">'.dol_escape_htmltag($row->ref).'</a></td>';

		$customerUrl = DOL_URL_ROOT.'/societe/card.php?socid='.((int) $row->fk_soc);
		print '<td class="nowraponall"><a href="'.dol_escape_htmltag($customerUrl).'">'.dol_escape_htmltag((string) $row->customername).'</a></td>';

		print '<td class="nowraponall">'.dol_print_date($db->jdate($row->datep), 'day').'</td>';
		print '<td><span class="seefops-badge '.$status['class'].'">'.$langs->trans($status['label']).'</span></td>';
		print '<td class="right nowraponall">'.price($row->total_ht).'</td>';
		print '<td class="right nowraponall">'.price($row->total_ttc).'</td>';

		print '<td class="right nowraponall">';
		if ($row->fk_statut == Propal::STATUS_SIGNED && isModEnabled('order') && $user->hasRight('commande', 'creer')) {
			// Dolibarr's own propal to order conversion
			print '<a class="butAction" href="'.DOL_URL_ROOT.'/commande/card.php?action=create&origin=propal&originid='.((int) $row->rowid).'&socid='.((int) $row->fk_soc).'&token='.newToken().'">'.$langs->trans('ToOrder').'</a>';
		}
		print '<a class="butAction" href="'.dol_escape_htmltag($propalUrl).'">'.$langs->trans('Open').'</a>';
		print '</td>';
		print '</tr>';
	}

	print '</table>';
	print '</div>';
	print '</div>';
}

seefops_page_close();

llxFooter();
$db->close();
