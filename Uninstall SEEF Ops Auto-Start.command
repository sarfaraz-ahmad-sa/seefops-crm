#!/bin/bash
# Turns auto-start and the nightly backup off again.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1
bash tools/seefops-agent.sh uninstall
echo
echo "Press any key to close."
read -n 1 -s
