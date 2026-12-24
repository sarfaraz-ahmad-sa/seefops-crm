#!/bin/bash
# Installs / removes the two launchd agents that make SEEF Ops always available:
#
#   seefops-agent.sh install     start the web server now and at every login,
#                                and schedule the nightly backup + maintenance
#   seefops-agent.sh uninstall   remove both agents again
#   seefops-agent.sh status      show whether they are loaded and when they last ran
#   seefops-agent.sh restart-web restart just the web server through launchd
#
# The agents live in ~/Library/LaunchAgents and are copied from CRM_Eval/launchd,
# so the originals in the project folder stay untouched.

source "$(dirname "$0")/seefops-env.sh"

AGENTS_DIR="${HOME}/Library/LaunchAgents"
DOMAIN="gui/$(id -u)"
LABELS=(com.seefsystems.seefops.web com.seefsystems.seefops.maintenance)

install_agents() {
	mkdir -p "$AGENTS_DIR"
	for LABEL in "${LABELS[@]}"; do
		SRC="${SEEF_ROOT}/launchd/${LABEL}.plist"
		DST="${AGENTS_DIR}/${LABEL}.plist"
		if [ ! -f "$SRC" ]; then
			echo "Missing $SRC" >&2
			return 1
		fi
		# Render the paths for this checkout: the plists in the repository are written
		# for the reference path (/Users/imac/CRM_Eval) and /usr/local/bin/php.
		sed -e "s|/Users/imac/CRM_Eval|${SEEF_ROOT}|g" -e "s|/usr/local/bin/php|${SEEF_PHP}|g" "$SRC" > "$DST"
		# bootout first so a changed plist really gets reloaded
		launchctl bootout "${DOMAIN}/${LABEL}" >/dev/null 2>&1
		if launchctl bootstrap "$DOMAIN" "$DST" >/dev/null 2>&1; then
			echo "installed $LABEL"
		else
			echo "could not load $LABEL (see: launchctl print ${DOMAIN}/${LABEL})" >&2
			return 1
		fi
	done
	echo
	echo "SEEF Ops now starts with your Mac and is backed up every night at 02:15."
}

uninstall_agents() {
	for LABEL in "${LABELS[@]}"; do
		launchctl bootout "${DOMAIN}/${LABEL}" >/dev/null 2>&1
		rm -f "${AGENTS_DIR}/${LABEL}.plist"
		echo "removed $LABEL"
	done
	echo
	echo "Auto-start and the nightly backup are off. The CRM can still be started"
	echo "with 'Start SEEF Ops.command'."
}

case "${1:-install}" in
	install)     install_agents ;;
	uninstall)   uninstall_agents ;;
	restart-web) launchctl kickstart -k "${DOMAIN}/com.seefsystems.seefops.web" && echo "web agent restarted" ;;
	status)
		for LABEL in "${LABELS[@]}"; do
			echo "--- $LABEL"
			if launchctl print "${DOMAIN}/${LABEL}" >/dev/null 2>&1; then
				launchctl print "${DOMAIN}/${LABEL}" | grep -E "^\s+(state|pid|last exit code|runs) =" | sed 's/^/    /'
			else
				echo "    not loaded"
			fi
		done
		;;
	*)
		echo "Usage: $0 {install|uninstall|restart-web|status}" >&2
		exit 2
		;;
esac
