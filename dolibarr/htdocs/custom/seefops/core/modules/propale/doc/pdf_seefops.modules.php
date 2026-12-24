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
 * SEEF Ops quotation PDF model.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 *
 * Extends the Dolibarr "azur" proposal model and replaces only the page head
 * and the page foot with the SEEF letterhead. Lines, discounts, VAT and totals
 * keep coming from the Dolibarr model, so the document stays correct even after
 * a Dolibarr upgrade.
 */

require_once DOL_DOCUMENT_ROOT.'/core/modules/propale/doc/pdf_azur.modules.php';
require_once __DIR__.'/../../seefops_pdf.inc.php';

/**
 * Class to generate the SEEF Ops quotation PDF
 */
class pdf_seefops extends pdf_azur
{
	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		parent::__construct($db);

		global $langs;

		$this->name = 'seefops';
		$this->description = $langs->trans('SEEFOpsPdfModelDescription');
		$this->update_main_doc_field = 1;

		// The SEEF letterhead already carries the branding.
		$this->option_logo = 1;
	}

	/**
	 * Draw the page head
	 *
	 * @param TCPDF     $pdf            PDF engine
	 * @param Propal    $object         Proposal
	 * @param int       $showaddress    1 to also print the recipient address
	 * @param Translate $outputlangs    Output language
	 * @param Translate $outputlangsbis Optional second language
	 * @return float                    Y position after the head
	 */
	protected function _pagehead(&$pdf, $object, $showaddress, $outputlangs, $outputlangsbis = null)
	{
		global $conf;

		$outputlangs->loadLangs(array('main', 'propal', 'companies', 'bills', 'seefops@seefops'));
		pdf_pagehead($pdf, $outputlangs, $this->page_hauteur);

		$meta = array(
			array('label' => $outputlangs->transnoentities('Ref'), 'value' => $object->ref),
			array('label' => $outputlangs->transnoentities('RefCustomer'), 'value' => $object->ref_client),
			array('label' => $outputlangs->transnoentities('Date'), 'value' => dol_print_date($object->date, 'day', false, $outputlangs, true)),
		);
		if (!empty($object->fin_validite)) {
			$meta[] = array('label' => $outputlangs->transnoentities('DateEndPropal'), 'value' => dol_print_date($object->fin_validite, 'day', false, $outputlangs, true));
		}
		if (!empty($object->project->ref)) {
			$meta[] = array('label' => $outputlangs->transnoentities('Project'), 'value' => $object->project->ref);
		}

		$posy = seefops_pdf_letterhead($this, $pdf, $outputlangs, $object, $outputlangs->transnoentities('Proposal'), $meta);

		// Recipient block, only on the first page.
		if ($showaddress) {
			$posy = seefops_pdf_recipient($this, $pdf, $object, $outputlangs, $posy);
		}

		return $posy;
	}

	/**
	 * Draw the page foot
	 *
	 * @param TCPDF     $pdf          PDF engine
	 * @param Propal    $object       Proposal
	 * @param Translate $outputlangs  Output language
	 * @param int       $hidefreetext 1 to hide the free text
	 * @return float                  Y position
	 */
	protected function _pagefoot(&$pdf, $object, $outputlangs, $hidefreetext = 0)
	{
		seefops_pdf_footer($this, $pdf, $outputlangs, 'PROPOSAL_FREE_TEXT');

		return $this->marge_basse;
	}
}
