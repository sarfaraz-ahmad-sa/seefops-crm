-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 5: attendance status dictionary (editable in Setup > Dictionaries)
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_attstatus(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(16) NOT NULL,
	label varchar(64) NOT NULL,
	default_hours double(24,8) DEFAULT 0,
	counts_as_present integer DEFAULT 0,
	position integer DEFAULT 0,
	active integer DEFAULT 1
) ENGINE=innodb;

INSERT IGNORE INTO llx_c_seefops_attstatus (rowid, code, label, default_hours, counts_as_present, position, active) VALUES
(1, 'present', 'Present', 8, 1, 10, 1),
(2, 'absent', 'Absent', 0, 0, 20, 1),
(3, 'leave', 'Leave', 0, 0, 30, 1),
(4, 'half', 'Half day', 4, 1, 40, 1),
(5, 'late', 'Late arrival', 7, 1, 50, 1),
(6, 'holiday', 'Public holiday', 0, 1, 60, 1),
(7, 'weekend', 'Weekend', 0, 0, 70, 1),
(8, 'remote', 'Remote / field', 8, 1, 80, 1);
