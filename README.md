# Gym Management System

A PHP site that combines workout pages with a staff dashboard for memberships, plans and routines.

## How it works

| Source | Responsibility |
| --- | --- |
| [register.php](register.php) | Provides member registration. |
| [secure_login.php](secure_login.php) | Looks up account details through the authentication database connection. |
| [dashboard/admin/new_plan.php](dashboard/admin/new_plan.php) | Provides the plan creation form. |
| [dashboard/admin/addroutine.php](dashboard/admin/addroutine.php) | Collects exercise routine details. |

## Local setup

1. Use PHP with MySQLi and an isolated MySQL database named `gymsysdb`.
2. Review [gymsysdb.sql](gymsysdb.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in both `connect.php` and `include/db_conn.php`. Keep credentials out of commits.
4. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php).

## Walkthrough

Browse the workout pages, then use a local test administrator to create a plan. Check that the new entry appears in the plan list and that editing the plan updates the expected record.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
