#!/bin/bash
# SEEF Ops shared settings for the helper scripts in this folder.
# Source this file from the other scripts, do not execute it directly.

# Project root = parent folder of this tools/ directory (works wherever the repo was cloned).
SEEF_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SEEF_PORT=8081
SEEF_URL="http://localhost:${SEEF_PORT}"
SEEF_Htdocs="${SEEF_ROOT}/dolibarr/htdocs"
SEEF_ROUTER="${SEEF_ROOT}/dolibarr-router.php"
SEEF_CONF="${SEEF_Htdocs}/conf/conf.php"
SEEF_TOOLS="${SEEF_ROOT}/tools"
SEEF_LOGS="${SEEF_ROOT}/logs"
SEEF_BACKUPS="${SEEF_ROOT}/backups"
SEEF_TMP="${SEEF_ROOT}/tmp"

SEEF_PHP="$(command -v php || echo /usr/local/bin/php)"
SEEF_MYSQL="$(command -v mysql || echo /usr/local/opt/mysql/bin/mysql)"
SEEF_MYSQLDUMP="$(command -v mysqldump || echo /usr/local/opt/mysql/bin/mysqldump)"

mkdir -p "$SEEF_LOGS" "$SEEF_BACKUPS" "$SEEF_TMP"

# Reads the database credentials out of the Dolibarr conf.php and writes a
# temporary MySQL option file (mode 600) so no password ever appears on a
# command line or in the process list.  Usage: seef_write_mysql_cnf <file>
seef_write_mysql_cnf() {
	local target="$1"
	"$SEEF_PHP" -r '
		$conf = $argv[1];
		$dolibarr_main_db_user = $dolibarr_main_db_pass = $dolibarr_main_db_host = "";
		$dolibarr_main_db_port = 0;
		$dolibarr_main_db_name = "";
		include $conf;
		$out  = "[client]\n";
		$out .= "user=".$dolibarr_main_db_user."\n";
		$out .= "password=".$dolibarr_main_db_pass."\n";
		$out .= "host=".($dolibarr_main_db_host === "" ? "localhost" : $dolibarr_main_db_host)."\n";
		if (!empty($dolibarr_main_db_port)) {
			$out .= "port=".(int) $dolibarr_main_db_port."\n";
		}
		echo $out;
	' "$SEEF_CONF" > "$target" || return 1
	chmod 600 "$target"
}

# Name of the Dolibarr database (printed without any credentials).
seef_db_name() {
	"$SEEF_PHP" -r '
		$dolibarr_main_db_name = "";
		include $argv[1];
		echo $dolibarr_main_db_name;
	' "$SEEF_CONF"
}

# Runs a mysql client command against the Dolibarr database without ever
# putting the password on the command line.
seef_mysql() {
	local cnf="${SEEF_TMP}/mysql.cnf"
	seef_write_mysql_cnf "$cnf" || { echo "Cannot read database credentials from $SEEF_CONF" >&2; return 1; }
	"$SEEF_MYSQL" --defaults-extra-file="$cnf" "$(seef_db_name)" "$@"
	rm -f "$cnf"
}

seef_web_pid() {
	# Who is actually listening on the port (never a shell wrapper that merely
	# mentions the port in its command line).
	local pid
	pid=$(lsof -nP -iTCP:"${SEEF_PORT}" -sTCP:LISTEN -t 2>/dev/null | head -1)
	if [ -n "$pid" ]; then
		echo "$pid"
		return 0
	fi
	pgrep -x php 2>/dev/null | head -1
}

seef_web_up() {
	curl -s -o /dev/null --max-time 5 "${SEEF_URL}/index.php"
}
