<?php declare(strict_types=1);

// child of SQLite.concurrency.phpt: opens the database at the given moment; starts no processes

use Nette\Caching\Storages\{SQLiteJournal, SQLiteStorage};

require __DIR__ . '/../../../vendor/autoload.php';

[, $class, $path, $startAt] = $argv;

while (microtime(true) < (float) $startAt) {
	usleep(100);
}

match ($class) {
	SQLiteJournal::class => (new SQLiteJournal($path))->clean([]), // the journal opens lazily
	SQLiteStorage::class => new SQLiteStorage($path),
};
