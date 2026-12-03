#!/bin/bash
# Runs the PHP version checker and saves the report to a file.
cd "$(dirname "$0")" || exit 1
php check.php | tee report.txt
echo ""
echo "Report saved to $(pwd)/report.txt"
