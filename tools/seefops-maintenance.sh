#!/bin/bash
# Daily maintenance for SEEF Ops:
#   1. full database dump (gzip) and a tarball of the uploaded documents folder
#   2. deletes backups older than the retention window (default 30 days)
#   3. runs the Dolibarr scheduled jobs (the Cron module)
#   4. rotates the web server log so it cannot grow without limit
#
# Usage: seefops-maintenance.sh [retention-days]
# Exit code is non-zero when the database dump failed.

source "$(dirname "$0")/seefops-env.sh"
set -o pipefail

RETENTION_DAYS="${1:-30}"
STAMP="$(date +%Y-%m-%d_%H%M%S)"
DB_NAME="$(seef_db_name)"
LOG="${SEEF_LOGS}/maintenance.log"

say() { echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*" | tee -a "$LOG"; }

say "maintenance start (database: $DB_NAME, retention ${RETENTION_DAYS}d)"
rc=0

# 1. database -----------------------------------------------------------------
CNF="${SEEF_TMP}/mysql.cnf"
if seef_write_mysql_cnf "$CNF"; then
	DUMP="${SEEF_BACKUPS}/db_${DB_NAME}_${STAMP}.sql.gz"
	if "$SEEF_MYSQLDUMP" --defaults-extra-file="$CNF" \
		--single-transaction --quick --routines --events \
		--set-gtid-purged=OFF --default-character-set=utf8 \
		"$DB_NAME" 2>>"$LOG" | gzip -9 > "$DUMP"; then
		say "database dump OK: $(basename "$DUMP") ($(du -h "$DUMP" | cut -f1))"
	else
		say "database dump FAILED"
		rm -f "$DUMP"   # never leave a truncated dump behind that looks like a backup
		rc=1
	fi
	rm -f "$CNF"
else
	say "cannot read database credentials from $SEEF_CONF"
	rc=1
fi

# 2. uploaded documents -------------------------------------------------------
if [ -d "${SEEF_ROOT}/dolibarr/documents" ]; then
	DOCS="${SEEF_BACKUPS}/documents_${STAMP}.tar.gz"
	if tar -czf "$DOCS" -C "${SEEF_ROOT}/dolibarr" documents 2>>"$LOG"; then
		say "documents archive OK: $(basename "$DOCS") ($(du -h "$DOCS" | cut -f1))"
	else
		say "documents archive FAILED"
		rc=1
	fi
fi

# 3. retention ----------------------------------------------------------------
REMOVED=$(find "$SEEF_BACKUPS" -maxdepth 1 -name '*.gz' -type f -mtime "+${RETENTION_DAYS}" -print -delete | wc -l | tr -d ' ')
say "retention: removed ${REMOVED} file(s) older than ${RETENTION_DAYS} days"
say "backups kept: $(ls -1 "$SEEF_BACKUPS" | wc -l | tr -d ' ') file(s), $(du -sh "$SEEF_BACKUPS" | cut -f1) total"

# 4. Dolibarr scheduled jobs --------------------------------------------------
# The Cron module stores its shared secret in the CRON_KEY constant; the CLI
# runner refuses to start without it.
CRON_SCRIPT="${SEEF_ROOT}/dolibarr/scripts/cron/cron_run_jobs.php"
if [ -f "$CRON_SCRIPT" ]; then
	CRON_KEY="$(seef_mysql -N -B -e "SELECT value FROM llx_const WHERE name='CRON_KEY' ORDER BY entity LIMIT 1;" 2>/dev/null)"
	if [ -n "$CRON_KEY" ]; then
		if "$SEEF_PHP" "$CRON_SCRIPT" "$CRON_KEY" firstadmin >>"$LOG" 2>&1; then
			say "Dolibarr scheduled jobs OK"
		else
			say "Dolibarr scheduled jobs reported an error (see $LOG)"
		fi
	else
		say "Dolibarr scheduled jobs skipped (no CRON_KEY constant)"
	fi
fi

# 5. log rotation -------------------------------------------------------------
for NAME in web.log web-error.log; do
	F="${SEEF_LOGS}/${NAME}"
	[ -f "$F" ] || continue
	SIZE=$(wc -c < "$F" | tr -d ' ')
	if [ "$SIZE" -gt 5242880 ]; then
		mv "$F" "${F}.${STAMP}"
		: > "$F"
		say "rotated ${NAME} (${SIZE} bytes)"
	fi
done
find "$SEEF_LOGS" -name '*.log.*' -type f -mtime +7 -delete 2>/dev/null

say "maintenance finished (exit $rc)"
exit $rc
