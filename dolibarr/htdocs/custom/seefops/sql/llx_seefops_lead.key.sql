-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Indexes for llx_seefops_lead
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.

ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_ref (ref);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_name (name);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_phone (phone);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_email (email);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_stage (stage_code);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_outcome (outcome_code);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_source (source_code);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_campaign (campaign_code);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_project (project_code);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_owner (fk_user_owner);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_soc (fk_soc);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_nextfollowup (date_next_followup);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_duplicate (is_duplicate);
ALTER TABLE llx_seefops_lead ADD INDEX idx_seefops_lead_entity (entity);
