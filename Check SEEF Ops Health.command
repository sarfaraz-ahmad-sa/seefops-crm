#!/bin/bash
# Prints a full health report for the SEEF Ops CRM (database, web server,
# branding, custom module code, backups, disk, recent PHP errors).
# Double-click this file in Finder, or run: tools/seefops-health.sh [login]

cd "$(dirname "$0")" || exit 1
bash tools/seefops-health.sh
echo
echo "Press any key to close."
read -n 1 -s
