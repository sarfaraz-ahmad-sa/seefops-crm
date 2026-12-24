# Trademark & copyright checklist — SEEF Systems

**Read this first:** nothing in this file has been filed. Filing happens at a
government registry through a lawyer or agent. This is the list of what to file,
in what order, and the exact facts you need ready.

Target mark: **SEEF Ops** (see `BRAND_NAME_RECOMMENDATION.md`)
Owner: SEEF Systems — legal entity name still to be confirmed (`TODO`)

---

## A. What you can and cannot claim

| Asset | Who owns the copyright | Action |
|---|---|---|
| Dolibarr core code | Dolibarr authors / contributors | Cannot be claimed by you. Keep the GPLv3 notices. |
| Your custom modules, theme, extra fields, integrations | **SEEF Systems** | Yours. Put `COPYRIGHT_NOTICE.txt` on every file you write. |
| Product name "SEEF Ops" and logo | Nobody yet | File a **trademark** application. Trademark protects a name; copyright protects code. |
| Configuration, data, reports you build | **SEEF Systems** | Yours. |

There is no register called "the copyright register" in the sense people usually
imagine. Two separate things get filed:

1. **Trademark** — registers the *name/logo* (`SEEF Ops`).
2. **Copyright** — arises automatically the moment code is written. What you file
   is usually a **Copyright Assignment Deed** (transferring developers' copyright
   to SEEF Systems) or a **voluntary copyright registration/deposit**, depending
   on the jurisdiction.

---

## B. Before any filing

- [ ] Confirm the exact legal entity name of SEEF Systems (sole proprietorship /
      partnership / private limited). `TODO`
- [ ] Confirm the company's registered address and NTN/registration number. `TODO`
- [ ] Decide the classes of goods/services. For software-as-a-service and
      business management software the usual classes are **9** (software) and
      **42** (SaaS, software design and development).
- [ ] Gather the logo artwork in vector form (SVG/AI) — registries want clean art.

## C. Trademark search (do this before spending on filing)

- [ ] IPO Pakistan trademark database — search `SEEF`, `SEEF Ops`, `SEEFOPS`.
- [ ] WIPO Global Brand Database — same queries.
- [ ] USPTO (TESS) and EUIPO — only if you plan to sell outside Pakistan.
- [ ] Domain registries for `seefops.com` (and the variants listed in the
      brand recommendation file).
- [ ] Check that no existing company in your market already trades as `SEEF Ops`.

If any search shows a live, similar mark in classes 9/42, pick runner-up #2
(`SEEF Desk`) and re-search before filing.

## D. Filing steps

- [ ] File the trademark application for the chosen name + logo, classes 9 and 42.
- [ ] Keep the receipt, filing number and filing date — they matter if you ever
      have to enforce the mark.
- [ ] Docket the renewal dates (Pakistan: renewal runs on 10-year terms).
- [ ] If any developer who wrote custom code is not a SEEF Systems employee,
      have them sign a **Copyright Assignment Deed** to SEEF Systems.
- [ ] Optionally, deposit your custom code with a notary or timestamping service
      so you have evidence of authorship dated before any dispute.

## E. Ongoing licence compliance (every time you ship a copy)

- [ ] Ship the complete GPLv3 licence text with the product.
- [ ] Ship `NOTICE.txt` (this package) with the product.
- [ ] Ship the corresponding source for Dolibarr **and** your modifications
      (or a written offer valid for the period your lawyer advises).
- [ ] Never remove or alter Dolibarr's original copyright headers.
- [ ] Keep the `THIRD_PARTY_LICENSES.md` inventory accurate as you add libraries.
- [ ] If you sell a **hosted/SaaS** version: GPLv3 has no network clause, so no
      source obligation is triggered by hosting alone. Keep it that way by not
      letting customers download the code from your server.
- [ ] Do not reuse the Dolibarr name or logo as your product identity, and do not
      state or imply that SEEF Systems is the official Dolibarr vendor.

## F. Contract clauses to add to your customer agreement

1. What the customer is buying: a SEEF Systems product **based on** open-source
   components, plus your configuration, customisation and support.
2. Ownership: SEEF Systems brand, custom code and configuration remain SEEF
   Systems property; Dolibarr core remains GPLv3.
3. Source availability: state plainly how a customer obtains the corresponding
   source, and what they may and may not do with it under GPLv3.
4. Warranty and liability: Dolibarr ships with no warranty; state what SEEF
   Systems itself warrants (installation, configuration, support window).
5. Trademark: the customer gets no right to use the SEEF Ops or SEEF Systems
   name or logo.

## G. Standing caution

This file is operational guidance, not legal advice. Before you file or sell,
have a lawyer in your jurisdiction review the trademark application, the
copyright assignment and the customer agreement.
