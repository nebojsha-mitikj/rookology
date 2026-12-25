#!/bin/bash
# Runs once, when the MySQL volume is first created.
# Tests wipe their database, so they get one of their own.
set -euo pipefail

MYSQL_PWD="${MYSQL_ROOT_PASSWORD}" mysql --protocol=socket --user=root <<SQL
CREATE DATABASE IF NOT EXISTS rookology_testing;
GRANT ALL PRIVILEGES ON rookology_testing.* TO '${MYSQL_USER}'@'%';
SQL
