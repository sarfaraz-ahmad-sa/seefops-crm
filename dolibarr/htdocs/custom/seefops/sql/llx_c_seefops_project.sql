-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Lead projects / business lines dictionary
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

CREATE TABLE llx_c_seefops_project(
	rowid integer AUTO_INCREMENT PRIMARY KEY,
	code varchar(32) NOT NULL,
	label varchar(128) NOT NULL,
	active integer DEFAULT 1
) ENGINE=innodb;
