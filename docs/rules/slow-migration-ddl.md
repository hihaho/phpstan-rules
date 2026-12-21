# Slow migration DDL on outlier tables

Flag migration DDL that MySQL cannot apply instantly to a very large table. An `ADD INDEX` or `ADD FOREIGN KEY` there rebuilds the table under an exclusive metadata lock, and every write queues behind it for the duration of the deploy.

| Rule                     | Targets                                                   | Identifier                                            |
|--------------------------|-----------------------------------------------------------|-------------------------------------------------------|
| `SlowMigrationDdlRule`   | `->index()`/`->foreign()`/`->after()`/… on an outlier      | `hihaho.database.slowMigrationDdl`                    |
|                          | column add or `dropColumn()` without `->instant()`         | `hihaho.database.migrationColumnWithoutInstant`       |
|                          | `timestamps()`/`softDeletes()`/`morphs()` on an outlier     | `hihaho.database.slowMigrationDdl`                    |
|                          | raw `ALTER TABLE` without `ALGORITHM=INSTANT`              | `hihaho.database.rawAlterWithoutInstant`              |
|                          | raw `ALTER TABLE` whose target cannot be read statically   | `hihaho.database.unresolvableAlterTarget`             |
|                          | `Schema::table()` whose definition cannot be read          | `hihaho.database.uncheckableSchemaChange`             |
|                          | `Schema::rename()`/`drop()`/`dropIfExists()` on an outlier | `hihaho.database.outlierTableDestructiveSchemaCall`   |

It checks nothing by default. Each project measures its own row counts and lists the tables:

```neon
parameters:
    outlierTables:
        - video_sessions
        - video_session_questions
        - video_session_answers
```

Migrations are usually outside a project's analysed `paths`; the rule reports nothing until `database/migrations` is added.

```php
return new class extends Migration
{
    private string $table = 'video_sessions';

    public function up(): void
    {
        Schema::table($this->table, function (Blueprint $table): void {
            $table->index('external_learner_id');          // reported — rebuilds the table
            $table->string('external_learner_id', 255);    // reported — no ->instant()
            $table->string('locale', 8)->instant();        // fine — MySQL rejects what it cannot apply instantly
        });

        DB::statement("ALTER TABLE `{$this->table}` ADD COLUMN `foo` BIGINT NULL");                    // reported
        DB::statement("ALTER TABLE `{$this->table}` ADD COLUMN `bar` BIGINT NULL, ALGORITHM=INSTANT"); // fine
    }
};
```

- `->instant()` compiles to `algorithm=instant`, so MySQL rejects an operation it cannot apply instantly instead of rebuilding the table. Move index and foreign-key work to a queued job outside the deploy.
- `timestamps()`, `softDeletes()` and the `morphs()` family return `void`, so they cannot carry `->instant()`. Add those columns one by one instead.
- The whole class is read, `down()` included. Only creation calls are flagged: `dropIndex()`/`dropForeign()` in `down()` are fine, and so is a foreign key from a new, empty table to an outlier.
- A raw statement is keyed on the table it ALTERs, so `ALTER TABLE lti_grades ... REFERENCES video_sessions` is fine. One whose target cannot be read statically reports `unresolvableAlterTarget`: name the table with a literal or assert `ALGORITHM=INSTANT`.

## Helpers and loops

The table and the definition are traced through a private helper, so a resumable migration that guards each statement is still checked:

```php
$this->addColumn('video_sessions', 'locale', fn (Blueprint $table) => $table->string('locale', 8));

private function addColumn(string $table, string $column, Closure $definition): void
{
    if (Schema::hasColumn($table, $column)) {
        return;
    }

    Schema::table($table, $definition);   // reported at the call site above
}
```

- Each call site pairs the table it passes with the definition it passes, so a helper used for an outlier and for an ordinary table reports only the first.
- Definitions in an array property the migration loops over are read too, when one literal fills the property and nothing changes it afterwards. Reading it (`count($this->columns)`, `array_keys()` in `down()`) is fine.
- Everything else reports `uncheckableSchemaChange`: a definition built elsewhere, an array written twice or aliased by reference, an argument passed by reference, a helper nothing calls. Write the closure at the call site to clear it.
