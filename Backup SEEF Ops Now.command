#!/bin/bash
# Runs the SEEF Ops backup right now: database dump + documents archive, then
# the same retention cleanup the nightly job performs.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1
bash tools/seefops-maintenance.sh
echo
echo "Backups live in: $(dirname "$0")/backups"
echo "Press any key to close."
read -n 1 -s
