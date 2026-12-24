#!/bin/bash
# Stops the SEEF Ops web server (the CRM stops answering until you start it
# again). MySQL keeps running because other tools may share it.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1
bash tools/seefops-server.sh stop
echo
echo "Press any key to close."
read -n 1 -s
