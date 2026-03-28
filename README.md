# PHP CSV User Upload CLI

Candidate: Ahmad Sadeghi  
Company: Moodle

## Overview

This CLI script processes a CSV file containing user data and inserts valid rows into a PostgreSQL database.

## Features

- Reads CSV files with a header row
- Normalizes names and emails
- Validates email addresses
- Detects duplicates during dry run and insert runs
- Supports table creation
- Uses prepared statements for inserts

## Requirements

- PHP 8+
- PostgreSQL
- PDO PostgreSQL extension enabled

## Usage

### Create the users table

```bash
php user_upload.php --create_table --h=127.0.0.1 --u=postgres --p=secret --dbname=postgres
```

### Dry run

```bash
php user_upload.php --file=users.csv --dry_run
```

### Insert rows

```bash
php user_upload.php --file=users.csv --h=127.0.0.1 --u=postgres --p=secret --dbname=postgres
```

## Expected dry run output

```text
DRY RUN: Would insert John Smith (jsmith@gmail.com)
DRY RUN: Would insert Hamish Jones (ham@seek.com)
DRY RUN: Would insert Phil Carry (phil@open.edu.au)
DRY RUN: Would insert Johnny O'Hare (john@yahoo.com.au)
Invalid email skipped: mo'connor@cat.net.nz
DRY RUN: Would insert William Smythe (happy@ent.com.au)
Duplicate email skipped: ham@seek.com
Invalid email skipped: sam!@walters.org
DRY RUN: Would insert Daley Thompson (daley@yahoo.co.nz)
DRY RUN: Would insert Kevin Ruley (kevin.ruley@gmail.com)
Invalid email skipped: edward@jikes@com.au
```
