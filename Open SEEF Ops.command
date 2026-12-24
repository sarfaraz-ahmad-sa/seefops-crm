#!/bin/bash
# Opens the SEEF Ops CRM. Makes sure MySQL and the web server are running, waits
# for the login page to answer and then opens it in the default browser.
# Double-click this file in Finder.

cd "$(dirname "$0")" || exit 1

bash tools/seefops-up.sh || exit 1

open "http://localhost:8081"
exit 0
