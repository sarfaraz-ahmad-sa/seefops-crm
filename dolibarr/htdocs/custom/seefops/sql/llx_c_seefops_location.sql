-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 6: site / location master. Editable in Setup > Dictionaries.
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_location(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(32) NOT NULL,
	label varchar(128) NOT NULL,
	city varchar(64),
	active integer DEFAULT 1
) ENGINE=innodb;

INSERT IGNORE INTO llx_c_seefops_location (rowid, code, label, city, active) VALUES
(1, 'karachi', 'Karachi yard', 'Karachi', 1),
(2, 'lahore', 'Lahore yard', 'Lahore', 1),
(3, 'islamabad', 'Islamabad yard', 'Islamabad', 1);
