#!/bin/bash
# Makes the CRM start automatically with your Mac and schedules the nightly
# backup + Dolibarr scheduled jobs. Run once.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1
bash tools/seefops-agent.sh install
echo
echo "Press any key to close."
read -n 1 -s
