-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 5: daily attendance register.
-- One row per employee per day. The unique key keeps re-imports idempotent.
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_attendance(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	fk_user integer NOT NULL,
	date_att date NOT NULL,
	status varchar(16) DEFAULT 'present',
	time_in varchar(5),
	time_out varchar(5),
	hours_worked double(24,8) DEFAULT 0,
	overtime_hours double(24,8) DEFAULT 0,
	late_minutes integer DEFAULT 0,
	note varchar(255),
	import_key varchar(14),
	fk_user_author integer,
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
