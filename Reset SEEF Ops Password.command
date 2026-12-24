#!/bin/bash
# Resets a SEEF Ops login password (default: the "admin" account) in case it is
# lost. You are asked for the new password; it is never echoed or logged.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1
LOGIN=admin
if [ -n "$1" ]; then LOGIN="$1"; fi
bash tools/seefops-reset-password.sh "$LOGIN"
echo
echo "Press any key to close."
read -n 1 -s
