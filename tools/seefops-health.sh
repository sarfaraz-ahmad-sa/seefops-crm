#!/bin/bash
# Health report for the SEEF Ops CRM. Prints one line per check plus a summary.
# Exit code 0 = everything critical is healthy.
#
# Usage: seefops-health.sh

source "$(dirname "$0")/seefops-env.sh"

PASS=0
FAIL=0
WARN=0

ok()   { printf '  \033[32mOK\033[0m    %s\n' "$1"; PASS=$((PASS + 1)); }
bad()  { printf '  \033[31mFAIL\033[0m  %s\n' "$1"; FAIL=$((FAIL + 1)); }
warn() { printf '  \033[33mWARN\033[0m  %s\n' "$1"; WARN=$((WARN + 1)); }

echo "SEEF Ops health check - $(date '+%Y-%m-%d %H:%M:%S')"
echo "URL: $SEEF_URL   folder: $SEEF_ROOT"
echo

echo "1. Database (MySQL)"
if pgrep -x mysqld >/dev/null; then
	ok "mysqld is running"
else
	bad "mysqld is not running - run: brew services start mysql"
fi
CNF="${SEEF_TMP}/mysql.cnf"
if seef_write_mysql_cnf "$CNF"; then
	TABLES=$("$SEEF_MYSQL" --defaults-extra-file="$CNF" "$(seef_db_name)" -N -B -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE();" 2>/dev/null)
	if [ -n "$TABLES" ]; then
		ok "database '$(seef_db_name)' reachable, $TABLES tables"
	else
		bad "database '$(seef_db_name)' is not reachable"
	fi
	rm -f "$CNF"
else
	bad "cannot read credentials from $SEEF_CONF"
fi

echo
echo "2. Web server"
if pid=$(seef_web_pid) && [ -n "$pid" ]; then
	ok "php -S is listening on 127.0.0.1:$SEEF_PORT (pid $pid)"
else
	bad "no php server process found on port $SEEF_PORT"
fi
if launchctl print "gui/$(id -u)/com.seefsystems.seefops.web" >/dev/null 2>&1; then
	ok "auto-start agent is installed (server restarts itself)"
else
	warn "auto-start agent is not installed - run 'Install SEEF Ops Auto-Start.command'"
fi
if launchctl print "gui/$(id -u)/com.seefsystems.seefops.maintenance" >/dev/null 2>&1; then
	ok "nightly backup agent is installed"
else
	warn "nightly backup agent is not installed - run 'Install SEEF Ops Auto-Start.command'"
fi
CODE=$(curl -s -o /tmp/seefops_health_page.html -w '%{http_code}' --max-time 10 "${SEEF_URL}/index.php")
if [ "$CODE" = "200" ]; then
	ok "login page answers HTTP 200"
else
	bad "login page answers HTTP $CODE"
fi
if grep -q "SEEF Ops" /tmp/seefops_health_page.html; then
	ok "login page shows the SEEF Ops branding"
else
	warn "login page does not show 'SEEF Ops' (branding constants changed?)"
fi

echo
echo "3. Application pages (admin session)"
# Sign in with a real account to test the pages behind the login:
#   seefops-health.sh admin        (asks for the password)
#   SEEF_HEALTH_LOGIN=admin SEEF_HEALTH_PASS=... seefops-health.sh
[ -n "${1:-}" ] && SEEF_HEALTH_LOGIN="$1"
if [ -n "${SEEF_HEALTH_LOGIN:-}" ] && [ -z "${SEEF_HEALTH_PASS:-}" ] && [ -t 0 ]; then
	read -r -s -p "Password for ${SEEF_HEALTH_LOGIN} (Enter to skip): " SEEF_HEALTH_PASS
	echo
fi
if [ -n "${SEEF_HEALTH_LOGIN:-}" ] && [ -n "${SEEF_HEALTH_PASS:-}" ]; then
	JAR="${SEEF_TMP}/health_cookies.txt"
	rm -f "$JAR"
	TOKEN=$(curl -s -c "$JAR" "${SEEF_URL}/index.php" | grep -o 'name="token" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//')
	curl -s -b "$JAR" -c "$JAR" -o /dev/null -d "username=${SEEF_HEALTH_LOGIN}&password=${SEEF_HEALTH_PASS}&actionlogin=login&token=${TOKEN}" "${SEEF_URL}/index.php"
	for PAGE in /index.php /custom/seefops/dashboard.php /custom/seefops/leads/list.php /custom/seefops/leads/todayswork.php /custom/seefops/sales.php /societe/list.php /commande/list.php /admin/modules.php; do
		PC=$(curl -s -b "$JAR" -o /tmp/seefops_health_p.html -w '%{http_code}' --max-time 15 "${SEEF_URL}${PAGE}")
		if [ "$PC" = "200" ] && ! grep -qE "Fatal error|Uncaught" /tmp/seefops_health_p.html; then
			ok "$PAGE -> 200"
		else
			bad "$PAGE -> $PC (or contains a PHP error)"
		fi
	done
	rm -f "$JAR"
else
	warn "skipped - set SEEF_HEALTH_LOGIN and SEEF_HEALTH_PASS to test pages behind the login"
fi

echo
echo "4. Code integrity"
ERRORS=0
while IFS= read -r FILE; do
	"$SEEF_PHP" -l "$FILE" >/dev/null 2>&1 || { ERRORS=$((ERRORS + 1)); echo "        syntax error: $FILE"; }
done < <(find "$SEEF_Htdocs/custom/seefops" -name '*.php' -type f)
if [ "$ERRORS" -eq 0 ]; then
	ok "all custom module PHP files pass 'php -l'"
else
	bad "$ERRORS custom module file(s) have a syntax error"
fi

echo
echo "5. Backups"
LATEST=$(find "$SEEF_BACKUPS" -maxdepth 1 -name 'db_*.sql.gz' -type f -print0 2>/dev/null | xargs -0 ls -t 2>/dev/null | head -1)
if [ -n "$LATEST" ]; then
	AGE_H=$(( ( $(date +%s) - $(stat -f %m "$LATEST") ) / 3600 ))
	if [ "$AGE_H" -le 48 ]; then
		ok "latest database dump is ${AGE_H}h old ($(basename "$LATEST"))"
	else
		warn "latest database dump is ${AGE_H}h old ($(basename "$LATEST"))"
	fi
else
	warn "no database dump found in $SEEF_BACKUPS yet"
fi

echo
echo "6. Disk space"
AVAIL=$(df -g / | awk 'NR==2 {print $4}')
if [ "$AVAIL" -ge 5 ]; then
	ok "${AVAIL} GB free on the system disk"
else
	warn "only ${AVAIL} GB free on the system disk"
fi

echo
echo "7. Recent PHP errors in the web log"
if [ -f "$SEEF_LOGS/web.log" ]; then
	COUNT=$(grep -cE "Fatal error|Uncaught" "$SEEF_LOGS/web.log" 2>/dev/null) || COUNT=0
	COUNT=${COUNT:-0}
	if [ "$COUNT" -eq 0 ]; then
		ok "no fatal error in $SEEF_LOGS/web.log"
	else
		warn "$COUNT fatal error line(s) in $SEEF_LOGS/web.log - last one:"
		grep -E "Fatal error|Uncaught" "$SEEF_LOGS/web.log" | tail -1 | sed 's/^/        /'
	fi
else
	warn "no web log yet"
fi

echo
echo "Summary: $PASS ok, $WARN warning(s), $FAIL failure(s)"
[ "$FAIL" -eq 0 ]
