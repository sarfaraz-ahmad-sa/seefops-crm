-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- SEEF Ops Lead Engine - lead activity / follow-up log
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_leadnote(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	fk_lead integer NOT NULL,
	note_type varchar(32) DEFAULT 'note',
	outcome_code varchar(32),
	note text,
	message text,
	reason varchar(255),
	revenue double(24,8) DEFAULT 0,
	duration_call integer DEFAULT 0,
	recording_url varchar(255),
	date_action datetime,
	date_next_followup datetime,
	fk_user_author integer,
	fk_user_modifier integer,
	import_key varchar(14),
	status integer DEFAULT 1,
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
