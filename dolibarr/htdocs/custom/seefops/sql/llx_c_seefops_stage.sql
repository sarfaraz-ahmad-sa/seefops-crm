-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Pipeline stages dictionary
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_stage(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(32) NOT NULL,
	label varchar(128) NOT NULL,
	position integer DEFAULT 0,
	active integer DEFAULT 1
) ENGINE=innodb;

INSERT IGNORE INTO llx_c_seefops_stage (rowid, code, label, position, active) VALUES
(1, 'new', 'New Lead', 10, 1),
(2, 'unreachable', 'Unreachable', 20, 1),
(3, 'contacted', 'Contacted', 30, 1),
(4, 'visit_scheduled', 'Visit Scheduled', 40, 1),
(5, 'visit_completed', 'Visit Completed', 50, 1),
(6, 'negotiation', 'Negotiation', 60, 1),
(7, 'won', 'Won', 70, 1),
(8, 'junk', 'Junk', 80, 1),
(9, 'dead', 'Dead', 90, 1);
