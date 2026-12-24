#!/bin/bash
# Starts / stops / checks the local SEEF Ops web server (PHP built-in server).
#
#   seefops-server.sh start      start it if it is not already listening
#   seefops-server.sh stop       stop the running server process
#   seefops-server.sh restart    stop then start
#   seefops-server.sh status     print one line, exit code 0 = serving
#
# The server listens on 127.0.0.1 only, so nothing on the network can reach it.
# It is normally kept alive by the LaunchAgent com.seefsystems.seefops.web,
# which is why this script must not fight with launchd: use
# "launchctl kickstart -k gui/$(id -u)/com.seefsystems.seefops.web" instead of
# restart when the agent is installed.

source "$(dirname "$0")/seefops-env.sh"

WEB_AGENT="com.seefsystems.seefops.web"
AGENT_PLIST="${HOME}/Library/LaunchAgents/${WEB_AGENT}.plist"
DOMAIN="gui/$(id -u)"

agent_loaded() { launchctl print "${DOMAIN}/${WEB_AGENT}" >/dev/null 2>&1; }

start_server() {
	if pid=$(seef_web_pid) && [ -n "$pid" ]; then
		echo "SEEF Ops web server already running (pid $pid) on $SEEF_URL"
		return 0
	fi

	# If the auto-start agent is installed, let launchd own the server again -
	# otherwise launchd and this script would fight over the port later on.
	if [ -f "$AGENT_PLIST" ] && ! agent_loaded; then
		if launchctl bootstrap "$DOMAIN" "$AGENT_PLIST" >/dev/null 2>&1; then
			for _ in $(seq 1 15); do
				seef_web_up >/dev/null && { echo "SEEF Ops web server started by the auto-start agent on $SEEF_URL"; return 0; }
				sleep 1
			done
		fi
	fi

	cd "$SEEF_ROOT" || exit 1
	nohup "$SEEF_PHP" -S "127.0.0.1:${SEEF_PORT}" -t "$SEEF_Htdocs" "$SEEF_ROUTER" \
		>> "$SEEF_LOGS/web.log" 2>&1 &
	local newpid=$!
	sleep 3

	if seef_web_up >/dev/null; then
		echo "SEEF Ops web server started (pid $newpid) on $SEEF_URL"
		return 0
	fi

	echo "SEEF Ops web server did NOT answer on $SEEF_URL - see $SEEF_LOGS/web.log" >&2
	return 1
}

stop_server() {
	local pid
	# Without this the auto-start agent would simply restart the server.
	if agent_loaded; then
		launchctl bootout "${DOMAIN}/${WEB_AGENT}" >/dev/null 2>&1
		echo "Auto-start stopped for this session (it comes back at your next login)."
		echo "To remove it for good: 'Uninstall SEEF Ops Auto-Start.command'."
	fi

	if pid=$(seef_web_pid) && [ -n "$pid" ]; then
		kill "$pid"
		for _ in $(seq 1 10); do
			kill -0 "$pid" 2>/dev/null || break
			sleep 1
		done
		echo "Stopped SEEF Ops web server (pid $pid)"
	else
		echo "SEEF Ops web server was not running"
	fi
}

case "${1:-start}" in
	start)   start_server ;;
	stop)    stop_server ;;
	restart) stop_server; sleep 1; start_server ;;
	status)
		if pid=$(seef_web_pid) && [ -n "$pid" ] && seef_web_up >/dev/null; then
			echo "OK: SEEF Ops is serving on $SEEF_URL (pid $pid)"
			exit 0
		fi
		echo "DOWN: nothing is serving on $SEEF_URL"
		exit 1
		;;
	*)
		echo "Usage: $0 {start|stop|restart|status}" >&2
		exit 2
		;;
esac
