-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- SEEF Ops Lead Engine - main lead table
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_lead(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	ref varchar(30) NOT NULL,
	name varchar(160) NOT NULL,
	company varchar(160),
	phone varchar(30),
	email varchar(160),
	source_code varchar(32),
	campaign_code varchar(32),
	project_code varchar(32),
	industry varchar(64),
	city varchar(64),
	address varchar(255),
	note_private text,
	note_public text,
	stage_code varchar(32) DEFAULT 'new',
	outcome_code varchar(32),
	junk_reason_code varchar(32),
	revenue double(24,8) DEFAULT 0,
	fk_soc integer,
	fk_user_owner integer,
	fk_user_creator integer,
	fk_user_modifier integer,
	date_contacted datetime,
	date_last_followup datetime,
	date_next_followup datetime,
	date_won datetime,
	duration_call integer DEFAULT 0,
	recording_url varchar(255),
	is_duplicate integer DEFAULT 0,
	fk_lead_duplicate_of integer,
	import_key varchar(14),
	status integer DEFAULT 1,
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
