-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Indexes for llx_seefops_attendance
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

ALTER TABLE llx_seefops_attendance ADD UNIQUE INDEX uk_seefops_att_user_day (fk_user, date_att);
ALTER TABLE llx_seefops_attendance ADD INDEX idx_seefops_att_date (date_att);
ALTER TABLE llx_seefops_attendance ADD INDEX idx_seefops_att_status (status);
ALTER TABLE llx_seefops_attendance ADD INDEX idx_seefops_att_entity (entity);
