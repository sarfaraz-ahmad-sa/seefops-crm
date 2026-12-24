#!/bin/bash
# Ensures the MySQL server that holds the SEEF Ops database is running.
# MySQL is installed through Homebrew and is already configured to start when
# you log in, so this script is only needed if it was stopped manually.
#
#   seefops-mysql.sh start|stop|status|restart

source "$(dirname "$0")/seefops-env.sh"

case "${1:-status}" in
	start)
		if pgrep -x mysqld >/dev/null; then
			echo "MySQL is already running"
		else
			brew services start mysql >/dev/null 2>&1
			for _ in $(seq 1 30); do
				pgrep -x mysqld >/dev/null && break
				sleep 1
			done
			pgrep -x mysqld >/dev/null && echo "MySQL started" || { echo "MySQL did not start - check /usr/local/var/mysql/*.err" >&2; exit 1; }
		fi
		;;
	stop)
		brew services stop mysql >/dev/null 2>&1
		echo "MySQL stopped"
		;;
	restart)
		"$0" stop; sleep 2; "$0" start
		;;
	status)
		if pgrep -x mysqld >/dev/null; then
			echo "OK: MySQL is running"
			exit 0
		fi
		echo "DOWN: MySQL is not running"
		exit 1
		;;
	*)
		echo "Usage: $0 {start|stop|restart|status}" >&2
		exit 2
		;;
esac
