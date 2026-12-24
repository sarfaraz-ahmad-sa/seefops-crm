-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 3: marketer roster / shift windows used by the routing engine.
-- A user with no active roster row is treated as always available, so the
-- feature is opt-in and existing behaviour does not change.
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_seefops_roster(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	entity integer DEFAULT 1 NOT NULL,
	fk_user integer NOT NULL,
	dayofweek integer DEFAULT 0,
	hour_from varchar(5),
	hour_to varchar(5),
	label varchar(128),
	active integer DEFAULT 1,
	datec datetime,
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=innodb;
