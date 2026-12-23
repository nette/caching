<?php declare(strict_types=1);

/**
 * This file is part of the Nette Framework (https://nette.org)
 * Copyright (c) 2004 David Grudl (https://davidgrudl.com)
 */

namespace Nette\Caching;

use Nette;


/**
 * Caching helpers.
 * @internal
 */
final class Helpers
{
	use Nette\StaticClass;

	private const SQLiteBusyCode = 5; // SQLITE_BUSY


	/**
	 * Opens an SQLite database and runs the idempotent initialization SQL.
	 */
	public static function connectSQLite(string $path, string $init): \PDO
	{
		if ($path !== ':memory:' && !is_file($path)) {
			touch($path); // ensures ordinary file permissions
		}

		$pdo = new \PDO('sqlite:' . $path);
		$deadline = microtime(true) + 10; // seconds
		while (true) {
			try {
				$pdo->exec($init);
				return $pdo;
			} catch (\PDOException $e) {
				if (($e->errorInfo[1] ?? null) !== self::SQLiteBusyCode || microtime(true) > $deadline) {
					throw $e;
				}

				// switching to WAL does not honour the busy timeout, so we have to repeat
				usleep(random_int(1_000, 20_000));
			}
		}
	}
}
