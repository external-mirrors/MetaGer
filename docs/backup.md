# Database backup

Production only: the CronJob `master-backup` (`chart/templates/backup.yaml`) runs every
night at 02:20 and writes into the borg repository `metager_db` on the storage box
sub-account sub3. The database is almost only the search query log.

| Archive | Holds | Kept |
|---|---|---|
| `metager-*` | the schema, and all data but the finished tables | 31 days, then one a month forever |
| `history-*` | the data of the finished tables: `logs` and `logs_partitioned_2024_*` | forever |

The finished tables are listed in `backup.history` (`.gitlab/production.yaml`). A run
that finds no `history-*` archive makes one. List another table only when nothing writes
to it any more, and rename the existing archive to `old-history-*` (`borg rename`) in the
same go: the next run then archives the longer list.

## Restore

With the values from the Secret `metager-backup` (`BORG_PASSPHRASE`, `id_rsa`,
`known_hosts`), into an empty database that has a role `metager`:

```bash
borg extract "$BORG_REPO::metager-<date>" && psql -v ON_ERROR_STOP=1 -f nightly/metager.sql
borg extract "$BORG_REPO::history-<date>" && pg_restore --data-only -d "$PGDATABASE" history/history.dump
```

## Made by hand

The Secret `metager-backup` in `metager-2`, and the repository (`borg init`). The database
login is the app's own, from the release's Secret.
