-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 5: payroll components (advance, loan, bonus, EOT, grant, deduction, overtime).
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_payroll(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	fk_user integer NOT NULL,
	type varchar(16) DEFAULT 'advance',
	label varchar(160),
	amount double(24,8) DEFAULT 0,
	period_month integer DEFAULT 0,
	period_year integer DEFAULT 0,
	date_applied date,
	status integer DEFAULT 0,
	note varchar(255),
	fk_user_author integer,
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
