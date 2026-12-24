-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Lead outcomes dictionary
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_outcome(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(32) NOT NULL,
	label varchar(128) NOT NULL,
	active integer DEFAULT 1
) ENGINE=innodb;

INSERT IGNORE INTO llx_c_seefops_outcome (rowid, code, label, active) VALUES
(1, 'followup', 'Follow up', 1),
(2, 'meeting_scheduled', 'Meeting Scheduled', 1),
(3, 'meeting_completed', 'Meeting Completed', 1),
(4, 'not_responding', 'Not Responding', 1),
(5, 'not_interested', 'Not Interested', 1),
(6, 'negotiation', 'Negotiation', 1),
(7, 'won', 'Won', 1);
