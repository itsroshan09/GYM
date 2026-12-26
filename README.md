# Gym Management System

A PHP site that combines workout pages with a staff dashboard for memberships, plans and routines.

**PHP · MySQL · MySQLi**

## Why I built this

A member can renew a subscription without the gym creating a new plan each time. I wanted to explore how to model that difference and keep the public workout pages separate from day-to-day administration.

## How it works

| Source | Responsibility |
| --- | --- |
| [register.php](register.php) | Provides member registration. |
| [secure_login.php](secure_login.php) | Looks up account details through the authentication database connection. |
| [dashboard/admin/new_plan.php](dashboard/admin/new_plan.php) | Provides the plan creation form. |
| [dashboard/admin/addroutine.php](dashboard/admin/addroutine.php) | Collects exercise routine details. |

## Design decisions and trade-offs

The `plan` table stores an identifier, name, description, validity, amount and active flag. An `enrolls_to` record associates a user ID with a plan ID and adds payment date, expiry and renewal information. This structure makes the enrollment the right place to inspect a particular member’s subscription dates.

The application also has more than one database connection file. If public registration and dashboard login behave differently, check whether they point to the same schema before debugging the forms.

## Plan management path

[New plan](dashboard/admin/new_plan.php) generates an identifier and submits the form to `submit_plan_new.php`. [Plan list](dashboard/admin/view_plan.php) is the first place to check the new entry. Use the database ID when comparing records because two plans can have similar display names.

## Local setup

### 1. Get the source

```sh
git clone https://github.com/itsroshan09/GYM.git
cd GYM
```

### 2. Prepare the database

1. Use PHP with MySQLi and an isolated MySQL database named `gymsysdb`.
2. Review [gymsysdb.sql](gymsysdb.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in both `connect.php` and `include/db_conn.php`. Keep credentials out of commits.

In a local MySQL session with database creation privileges, create a fresh schema. Save only the reviewed table and index definitions to a separate file outside the web root. Replace the example path below with that file.

```sql
CREATE DATABASE gymsysdb CHARACTER SET utf8mb4;
USE gymsysdb;
SOURCE C:/demo/schema-only.sql
SHOW TABLES;
```

Check that `plan`, `users`, `enrolls_to`, `admin` and `timetable` exist. Use disposable local member and administrator accounts. Admin screens expect a signed-in session. Importing only schema definitions intentionally leaves the user tables empty.

### 3. Serve the application

Run `php -m` to check that `mysqli` is enabled in the CLI runtime. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php). Stop the local server with Ctrl+C when you finish.

## Walkthrough

Browse the workout pages, then use a local test administrator to create a plan. Check that the new entry appears in the plan list and that editing the plan updates the expected record.

## What to verify

These are manual checks for a local build.

| Scenario | What to inspect |
| --- | --- |
| Create a short test plan | Find its `pid` in `plan` and check validity and amount. |
| Associate two test users with one plan | Inspect separate enrollment rows with the same `pid` and different `uid` values. |
| Review a renewal | Compare expiry and renewal fields on the enrollment with the original plan definition. |

## What I would improve next

Centralize connection and session handling. Preserve the agreed price and duration on each enrollment so later edits to the catalog cannot change the meaning of a historical membership.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
