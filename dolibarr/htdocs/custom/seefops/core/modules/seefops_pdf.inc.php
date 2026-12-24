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
 * SEEF Ops — shared letterhead for the generated PDF documents.
 * Original work by SEEF Systems. Not part of the Dolibarr core.
 *
 * Included by the three document models of this module
 * (proposal, order, invoice). It only draws the page head and the page foot;
 * the tables, the VAT breakdown and the totals keep coming from the Dolibarr
 * model each one extends.
 *
 * Everything here works on the TCPDF object passed by reference, so the trait
 * can be used by three classes that extend three different Dolibarr parents.
 */

/**
 * Draw the SEEF letterhead on the current page and return the Y position where
 * the caller may continue.
 *
 * @param object    $model       The PDF model instance (supplies the page geometry)
 * @param TCPDF     $pdf         PDF engine
 * @param Translate $outputlangs Output language
 * @param object    $object      Document being generated (Propal, Commande, Facture)
 * @param string    $docTitle    Already translated document title, e.g. "QUOTATION"
 * @param array     $meta        Ordered list of array('label' => .., 'value' => ..) shown under the title
 * @return float                 Y position after the letterhead
 */
function seefops_pdf_letterhead($model, &$pdf, $outputlangs, $object, $docTitle, $meta = array())
{
	global $conf, $mysoc;

	$default_font_size = pdf_getPDFFontSize($outputlangs);
	$entity = (property_exists($object, 'entity') && $object->entity ? $object->entity : $conf->entity);

	// Colours: near black on white, matching the interface.
	$ink = array(9, 9, 11);
	$soft = array(82, 82, 91);
	$muted = array(113, 113, 122);
	$line = array(228, 228, 231);

	$left = $model->marge_gauche;
	$right = $model->page_largeur - $model->marge_droite;
	$width = $right - $left;
	$posy = $model->marge_haute;

	// ---- thin brand rule across the top -------------------------------------
	$pdf->SetDrawColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetLineWidth(1.1);
	$pdf->Line($left, $posy, $right, $posy);
	$posy += 6;

	// ---- left column: logo and the sender block -----------------------------
	$colw = $width * 0.56;
	$logoBottom = $posy;

	if (!getDolGlobalInt('PDF_DISABLE_MYCOMPANY_LOGO')) {
		$logodir = $conf->mycompany->dir_output;
		if (!empty($conf->mycompany->multidir_output[$entity])) {
			$logodir = $conf->mycompany->multidir_output[$entity];
		}

		$logo = '';
		if (!empty($mysoc->logo_small) && !getDolGlobalInt('MAIN_PDF_USE_LARGE_LOGO')) {
			$candidate = $logodir.'/logos/thumbs/'.$mysoc->logo_small;
			if (is_readable($candidate)) {
				$logo = $candidate;
			}
		}
		if ($logo === '' && !empty($mysoc->logo)) {
			$candidate = $logodir.'/logos/'.$mysoc->logo;
			if (is_readable($candidate)) {
				$logo = $candidate;
			}
		}
		if ($logo !== '') {
			$height = pdf_getHeightForLogo($logo);
			// Keep the letterhead compact.
			$height = min($height, 18);
			$pdf->Image($logo, $left, $posy, 0, $height);
			$logoBottom = $posy + $height + 4;
		} else {
			// No logo uploaded yet: draw the SEEF Ops mark as vectors so the
			// letterhead is never blank and stays sharp at any zoom.
			seefops_pdf_mark($pdf, $left, $posy, 14);
			$logoBottom = $posy + 14 + 4;
		}
	}

	// Company name, then the address, then the tax numbers.
	$pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetFont('', 'B', $default_font_size + 1);
	$pdf->SetXY($left, $logoBottom);
	$pdf->MultiCell($colw, 4.4, $outputlangs->convToOutputCharset($mysoc->name), 0, 'L');

	$pdf->SetFont('', '', $default_font_size - 1);
	$pdf->SetTextColor($soft[0], $soft[1], $soft[2]);

	$addr = array();
	if (!empty($mysoc->address)) {
		$addr[] = $mysoc->address;
	}
	$city = trim((string) $mysoc->zip.' '.(string) $mysoc->town);
	if ($city !== '') {
		$addr[] = $city;
	}
	if (!empty($mysoc->country_code)) {
		$addr[] = $outputlangs->transnoentitiesnoconv('Country'.strtoupper($mysoc->country_code)) != 'Country'.strtoupper($mysoc->country_code)
			? $outputlangs->transnoentitiesnoconv('Country'.strtoupper($mysoc->country_code))
			: $mysoc->country_code;
	}
	foreach ($addr as $lineText) {
		$pdf->SetX($left);
		$pdf->MultiCell($colw, 3.8, $outputlangs->convToOutputCharset($lineText), 0, 'L');
	}

	// Tax registration numbers. The module settings win over the company card.
	$ntn = getDolGlobalString('SEEFOPS_COMPANY_NTN', '');
	$strn = getDolGlobalString('SEEFOPS_COMPANY_STRN', '');
	if ($ntn === '' && !empty($mysoc->idprof1)) {
		$ntn = $mysoc->idprof1;
	}
	if ($strn === '' && !empty($mysoc->idprof2)) {
		$strn = $mysoc->idprof2;
	}

	$tax = array();
	if ($ntn !== '') {
		$tax[] = $outputlangs->transnoentities('SEEFOpsNtn').' '.$ntn;
	}
	if ($strn !== '') {
		$tax[] = $outputlangs->transnoentities('SEEFOpsStrn').' '.$strn;
	}
	if (!empty($tax)) {
		$pdf->SetX($left);
		$pdf->SetFont('', 'B', $default_font_size - 1);
		$pdf->MultiCell($colw, 3.8, $outputlangs->convToOutputCharset(implode('   |   ', $tax)), 0, 'L');
		$pdf->SetFont('', '', $default_font_size - 1);
	}

	// Contact line
	$contact = array();
	if (!empty($mysoc->phone)) {
		$contact[] = $outputlangs->transnoentities('Phone').' '.$mysoc->phone;
	}
	if (!empty($mysoc->email)) {
		$contact[] = $mysoc->email;
	}
	if (!empty($mysoc->url)) {
		$contact[] = preg_replace('#^https?://#', '', $mysoc->url);
	}
	if (!empty($contact)) {
		$pdf->SetX($left);
		$pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
		$pdf->MultiCell($colw, 3.8, $outputlangs->convToOutputCharset(implode('  ·  ', $contact)), 0, 'L');
	}

	$leftBottom = $pdf->getY();

	// ---- right column: document title and meta ------------------------------
	$rightx = $left + $colw + 6;
	$rightw = $right - $rightx;
	$righty = $model->marge_haute + 6;

	$pdf->SetXY($rightx, $righty);
	$pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetFont('', 'B', $default_font_size + 4);
	$pdf->MultiCell($rightw, 6, $outputlangs->convToOutputCharset($docTitle), 0, 'R');
	$righty = $pdf->getY() + 1;

	// A short accent rule under the title.
	$pdf->SetDrawColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetLineWidth(0.5);
	$pdf->Line($rightx + $rightw * 0.45, $righty, $right, $righty);
	$righty += 3;

	$pdf->SetFont('', '', $default_font_size - 1);
	foreach ($meta as $row) {
		if (empty($row['value'])) {
			continue;
		}
		$pdf->SetXY($rightx, $righty);
		$pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
		$pdf->MultiCell($rightw * 0.45, 3.8, $outputlangs->convToOutputCharset($row['label']), 0, 'L');

		$pdf->SetXY($rightx + $rightw * 0.45, $righty);
		$pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
		$pdf->SetFont('', 'B', $default_font_size - 1);
		$pdf->MultiCell($rightw * 0.55, 3.8, $outputlangs->convToOutputCharset($row['value']), 0, 'R');
		$pdf->SetFont('', '', $default_font_size - 1);
		$righty += 4;
	}

	$bottom = max($leftBottom, $righty) + 4;

	// ---- hairline that closes the letterhead --------------------------------
	$pdf->SetDrawColor($line[0], $line[1], $line[2]);
	$pdf->SetLineWidth(0.3);
	$pdf->Line($left, $bottom, $right, $bottom);

	return $bottom + 5;
}

/**
 * Draw the SEEF footer: a hairline, the free text block, the brand line and
 * the page number. Called for every page.
 *
 * @param object    $model       The PDF model instance (supplies the page geometry)
 * @param TCPDF     $pdf         PDF engine
 * @param Translate $outputlangs Output language
 * @param string    $freeTextKey Name of the constant holding the free text
 * @return void
 */
function seefops_pdf_footer($model, &$pdf, $outputlangs, $freeTextKey = '')
{
	global $conf, $mysoc;

	$default_font_size = pdf_getPDFFontSize($outputlangs);
	$left = $model->marge_gauche;
	$right = $model->page_largeur - $model->marge_droite;
	$bottom = $model->page_hauteur - $model->marge_basse;

	$soft = array(82, 82, 91);
	$muted = array(113, 113, 122);
	$line = array(228, 228, 231);

	// ---- terms and conditions, above the footer rule ------------------------
	$terms = getDolGlobalString('SEEFOPS_PDF_TERMS', '');
	if ($terms === '' && $freeTextKey !== '') {
		$terms = getDolGlobalString($freeTextKey, '');
	}

	$y = $bottom;

	if ($terms !== '') {
		$text = dol_string_nohtmltag($terms, 1);
		$pdf->SetFont('', '', $default_font_size - 2);
		$pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
		$pdf->setXY($left, $y - 3);
		$height = $pdf->getStringHeight($right - $left, $text);
		$pdf->MultiCell($right - $left, 3.2, $outputlangs->convToOutputCharset($text), 0, 'J');
		$y = $y - 3 - $height - 2;
	}

	// ---- footer rule --------------------------------------------------------
	$pdf->SetDrawColor($line[0], $line[1], $line[2]);
	$pdf->SetLineWidth(0.3);
	$pdf->Line($left, $y, $right, $y);
	$y += 2.5;

	// ---- left: brand line ---------------------------------------------------
	$pdf->SetFont('', 'B', $default_font_size - 3);
	$pdf->SetTextColor($soft[0], $soft[1], $soft[2]);
	$pdf->SetXY($left, $y);
	$brand = getDolGlobalString('MAIN_APPLICATION_TITLE', 'SEEF Ops');
	$pdf->MultiCell(($right - $left) * 0.7, 3.2, $outputlangs->convToOutputCharset($brand.'  ·  '.$mysoc->name), 0, 'L');

	// ---- right: page number -------------------------------------------------
	$pdf->SetFont('', '', $default_font_size - 3);
	$pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
	$pdf->SetXY($left + ($right - $left) * 0.7, $y);
	$pageText = $outputlangs->transnoentities('Page').' '.$pdf->getAliasNumPage().' / '.$pdf->getAliasNbPages();
	$pdf->MultiCell(($right - $left) * 0.3, 3.2, $pageText, 0, 'R');
}

/**
 * Draw the recipient block (the third party the document is addressed to).
 * Only printed on the first page.
 *
 * @param object    $model       The PDF model instance (supplies the page geometry)
 * @param TCPDF     $pdf         PDF engine
 * @param object    $object      Document being generated
 * @param Translate $outputlangs Output language
 * @param float     $posy        Y position to start from
 * @return float                 Y position after the block
 */
function seefops_pdf_recipient($model, &$pdf, $object, $outputlangs, $posy)
{
	global $conf;

	$default_font_size = pdf_getPDFFontSize($outputlangs);
	$left = $model->marge_gauche;
	$right = $model->page_largeur - $model->marge_droite;
	$width = $right - $left;

	$ink = array(9, 9, 11);
	$soft = array(82, 82, 91);
	$muted = array(113, 113, 122);
	$inset = array(250, 250, 250);
	$line = array(228, 228, 231);

	$thirdparty = (is_object($object->thirdparty) ? $object->thirdparty : null);
	if (is_null($thirdparty)) {
		return $posy;
	}

	// The address of the third party may be overridden by a delivery or
	// invoice contact; Dolibarr stores the effective lines on the object.
	$lines = array();
	$name = $thirdparty->name;

	if (!empty($thirdparty->address)) {
		$lines[] = $thirdparty->address;
	}
	if (!empty($thirdparty->address2)) {
		$lines[] = $thirdparty->address2;
	}
	$city = trim((string) $thirdparty->zip.' '.(string) $thirdparty->town);
	if ($city !== '') {
		$lines[] = $city;
	}
	if (!empty($thirdparty->country_code) && $thirdparty->country_code != $model->emetteur->country_code) {
		$label = $outputlangs->transnoentitiesnoconv('Country'.strtoupper($thirdparty->country_code));
		$lines[] = ($label != 'Country'.strtoupper($thirdparty->country_code) ? $label : $thirdparty->country_code);
	}
	if (!empty($thirdparty->idprof1)) {
		$lines[] = $outputlangs->transnoentities('SEEFOpsNtn').' '.$thirdparty->idprof1;
	}
	if (!empty($thirdparty->phone)) {
		$lines[] = $outputlangs->transnoentities('Phone').' '.$thirdparty->phone;
	}

	// Box height depends on the number of lines.
	$boxHeight = 12 + count($lines) * 3.9 + 3;
	$boxHeight = max($boxHeight, 20);
	$boxWidth = $width * 0.52;
	$boxx = $right - $boxWidth;

	$pdf->SetFillColor($inset[0], $inset[1], $inset[2]);
	$pdf->SetDrawColor($line[0], $line[1], $line[2]);
	$pdf->SetLineWidth(0.3);
	$pdf->RoundedRect($boxx, $posy, $boxWidth, $boxHeight, 1.2, '1111', 'DF');

	$pad = 3.5;
	$y = $posy + 3;

	$pdf->SetXY($boxx + $pad, $y);
	$pdf->SetFont('', '', $default_font_size - 3);
	$pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
	$pdf->MultiCell($boxWidth - $pad * 2, 3.4, $outputlangs->transnoentities('To'), 0, 'L');
	$y += 3.8;

	$pdf->SetXY($boxx + $pad, $y);
	$pdf->SetFont('', 'B', $default_font_size + 1);
	$pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
	$pdf->MultiCell($boxWidth - $pad * 2, 4.2, $outputlangs->convToOutputCharset($name), 0, 'L');
	$y += 4.6;

	$pdf->SetFont('', '', $default_font_size - 1);
	$pdf->SetTextColor($soft[0], $soft[1], $soft[2]);
	foreach ($lines as $lineText) {
		$pdf->SetXY($boxx + $pad, $y);
		$pdf->MultiCell($boxWidth - $pad * 2, 3.7, $outputlangs->convToOutputCharset($lineText), 0, 'L');
		$y += 3.9;
	}

	return $posy + $boxHeight + 5;
}

/**
 * Draw the SEEF Ops mark with vector primitives.
 *
 * Used when the company has not uploaded a logo yet, so the letterhead always
 * carries the brand. Drawn instead of shipped as an image so it stays sharp at
 * any zoom and needs no extra file.
 *
 * @param TCPDF $pdf  PDF engine
 * @param float $x    Left position
 * @param float $y    Top position
 * @param float $size Square size in millimetres
 * @return void
 */
function seefops_pdf_mark(&$pdf, $x, $y, $size = 14)
{
	$ink = array(24, 24, 27);
	$paper = array(250, 250, 250);
	$cx = $x + $size / 2;

	// Dark rounded tile, the same shape as the one used in the interface.
	$pdf->SetFillColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetDrawColor($ink[0], $ink[1], $ink[2]);
	$pdf->RoundedRect($x, $y, $size, $size, $size * 0.18, '1111', 'F');

	// The hook is built from filled circles and one bar, so it renders the same
	// whatever line-cap support the bundled TCPDF has.
	$pdf->SetFillColor($paper[0], $paper[1], $paper[2]);
	$pdf->SetDrawColor($paper[0], $paper[1], $paper[2]);

	// shank, drawn first so it opens the top of the bow
	$stemW = $size * 0.10;
	$pdf->Rect($cx - $stemW / 2, $y + $size * 0.17, $stemW, $size * 0.43, 'F');

	// bow of the hook
	$pdf->Circle($cx, $y + $size * 0.58, $size * 0.205, 0, 360, 'F');
	$pdf->SetFillColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetDrawColor($ink[0], $ink[1], $ink[2]);
	$pdf->Circle($cx, $y + $size * 0.58, $size * 0.125, 0, 360, 'F');

	// the two horns of the hook
	$pdf->SetFillColor($paper[0], $paper[1], $paper[2]);
	$pdf->SetDrawColor($paper[0], $paper[1], $paper[2]);
	$pdf->Circle($cx - $size * 0.205, $y + $size * 0.58, $size * 0.045, 0, 360, 'F');
	$pdf->Circle($cx + $size * 0.205, $y + $size * 0.58, $size * 0.045, 0, 360, 'F');

	// eye at the top, where the hoist rope attaches
	$pdf->Circle($cx, $y + $size * 0.21, $size * 0.105, 0, 360, 'F');
	$pdf->SetFillColor($ink[0], $ink[1], $ink[2]);
	$pdf->SetDrawColor($ink[0], $ink[1], $ink[2]);
	$pdf->Circle($cx, $y + $size * 0.21, $size * 0.048, 0, 360, 'F');
}
