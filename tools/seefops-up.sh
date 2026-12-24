#!/bin/bash
# Brings the whole SEEF Ops stack up and waits until the login page answers:
#   1. MySQL server (Homebrew service)
#   2. PHP web server on http://localhost:8081
#
# Used by "Open SEEF Ops.command" and safe to run repeatedly.

source "$(dirname "$0")/seefops-env.sh"

bash "$SEEF_TOOLS/seefops-mysql.sh" start || exit 1
bash "$SEEF_TOOLS/seefops-server.sh" start || exit 1

for _ in $(seq 1 20); do
	if curl -s -o /dev/null --max-time 5 "${SEEF_URL}/index.php"; then
		echo "SEEF Ops is ready: $SEEF_URL"
		exit 0
	fi
	sleep 2
done

echo "SEEF Ops did not become ready - run 'Check SEEF Ops Health.command'" >&2
exit 1
