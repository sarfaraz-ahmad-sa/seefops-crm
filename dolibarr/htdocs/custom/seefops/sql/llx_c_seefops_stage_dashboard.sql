-- Copyright (C) 2026 SEEF Systems. All rights reserved.
-- Phase 2: analytics columns for the SEEF Ops dashboard.
-- Safe to re-run: Dolibarr accepts "column already exists" during module init.

ALTER TABLE llx_c_seefops_stage ADD COLUMN probability integer DEFAULT 0;

-- Default stage probabilities. Admin edits survive because the UPDATE only touches
-- rows still left at 0 or NULL.
-- This file is part of SEEF Ops, a module for Dolibarr ERP & CRM.
-- SEEF Ops is free software: you can redistribute it and/or modify it under the terms of the
-- GNU General Public License as published by the Free Software Foundation, either version 3 of
-- the License, or (at your option) any later version. SEEF Ops is distributed in the hope that
-- it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for
-- more details: <https://www.gnu.org/licenses/>.
UPDATE llx_c_seefops_stage SET probability = 5 WHERE code = 'new' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 5 WHERE code = 'unreachable' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 15 WHERE code = 'contacted' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 30 WHERE code = 'visit_scheduled' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 45 WHERE code = 'visit_completed' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 65 WHERE code = 'negotiation' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 100 WHERE code = 'won' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 0 WHERE code = 'junk' AND (probability IS NULL OR probability = 0);
UPDATE llx_c_seefops_stage SET probability = 0 WHERE code = 'dead' AND (probability IS NULL OR probability = 0);
