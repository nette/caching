<?php declare(strict_types=1);

/**
 * Test: SQLiteJournal and SQLiteStorage opening a fresh database from many processes at once.
 * @phpExtension pdo_sqlite
 */

use Nette\Caching\Storages\{SQLiteJournal, SQLiteStorage};
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


if (getenv('NETTE_SQLITE_WORKER')) {
	throw new LogicException('Refusing to start processes inside a worker.');
}


foreach ([SQLiteJournal::class, SQLiteStorage::class] as $class) {
	test("$class survives concurrent creation of the database", function () use ($class) {
		for ($round = 0; $round < 5; $round++) {
			$path = getTempDir() . '/concurrency.sqlite';
			array_map(unlink(...), glob("$path*"));
			$startAt = (string) (microtime(true) + 0.4);
			$processes = [];
			for ($i = 0; $i < 12; $i++) {
				$process = proc_open(
					[PHP_BINARY, __DIR__ . '/fixtures/sqlite-worker.php', $class, $path, $startAt],
					[1 => ['pipe', 'w'], 2 => ['redirect', 1]],
					$pipes,
					env_vars: [...getenv(), 'NETTE_SQLITE_WORKER' => '1'],
				);
				$processes[] = [$process, $pipes[1]];
			}

			foreach ($processes as [$process, $pipe]) {
				$output = stream_get_contents($pipe);
				Assert::same(0, proc_close($process), $output);
			}
		}
	});
}
