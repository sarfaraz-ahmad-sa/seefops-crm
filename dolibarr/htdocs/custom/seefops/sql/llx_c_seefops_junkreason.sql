-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Junk reasons dictionary
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_junkreason(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(32) NOT NULL,
	label varchar(128) NOT NULL,
	active integer DEFAULT 1
) ENGINE=innodb;

INSERT IGNORE INTO llx_c_seefops_junkreason (rowid, code, label, active) VALUES
(1, 'wrong_number', 'Wrong number', 1),
(2, 'duplicate', 'Duplicate lead', 1),
(3, 'spam', 'Spam / fake enquiry', 1),
(4, 'price_too_high', 'Price too high', 1),
(5, 'no_budget', 'No budget', 1),
(6, 'competitor', 'Went to competitor', 1),
(7, 'other', 'Other', 1);
