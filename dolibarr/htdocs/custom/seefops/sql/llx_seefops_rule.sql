-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 3: lead routing rules. First match by position wins.
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_rule(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	label varchar(128) NOT NULL,
	position integer DEFAULT 10,
	active integer DEFAULT 1,
	match_source varchar(32),
	match_campaign varchar(48),
	match_project varchar(32),
	match_industry varchar(64),
	match_city varchar(64),
	assign_mode varchar(16) DEFAULT 'user',
	fk_user_target integer,
	fk_team_target integer,
	fk_user_fallback integer,
	max_per_day integer DEFAULT 0,
	max_open integer DEFAULT 0,
	note varchar(255),
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
