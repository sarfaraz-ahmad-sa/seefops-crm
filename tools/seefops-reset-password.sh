#!/bin/bash
# Resets a SEEF Ops login password directly in the database, using the same
# bcrypt hashing Dolibarr itself uses. Useful when a password is lost.
#
#   seefops-reset-password.sh                -> resets "admin"
#   seefops-reset-password.sh sara.marketer  -> resets that login
#
# You are asked to type the new password; it is never echoed and never stored
# in the shell history. If you just press Enter, a strong password is generated.

source "$(dirname "$0")/seefops-env.sh"

LOGIN="${1:-admin}"

if ! seef_mysql -N -B -e "SELECT rowid FROM llx_user WHERE login='${LOGIN}';" 2>/dev/null | grep -q '[0-9]'; then
	echo "No user with login '$LOGIN' exists." >&2
	echo "Known logins:" >&2
	seef_mysql -N -B -e "SELECT login FROM llx_user ORDER BY rowid;" 2>/dev/null | sed 's/^/  /' >&2
	exit 1
fi

read -r -s -p "New password for '$LOGIN' (Enter = generate one): " NEWPASS
echo
if [ -z "$NEWPASS" ]; then
	NEWPASS="$("$SEEF_PHP" -r 'echo bin2hex(random_bytes(6))."Aa1!";')"
	echo "Generated password: $NEWPASS"
fi

if [ "${#NEWPASS}" -lt 8 ]; then
	echo "Password must be at least 8 characters - nothing changed." >&2
	exit 1
fi

HASH="$("$SEEF_PHP" -r 'echo password_hash($argv[1], PASSWORD_BCRYPT, ["cost" => 12]);' "$NEWPASS")"

if seef_mysql -e "UPDATE llx_user SET pass_crypted='${HASH}', pass_temp=NULL, pass=NULL, statut=1 WHERE login='${LOGIN}';" 2>/dev/null; then
	echo "Password updated for '$LOGIN'."
	echo "Sign in at $SEEF_URL with login '$LOGIN'."
else
	echo "Could not update the password - is MySQL running?" >&2
	exit 1
fi
