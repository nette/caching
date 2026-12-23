<?php%A%
		if ($this->global->cache->createCache('%a%')) /* %a% */
		try {
			echo '	';
			echo %a%($this->filters->lower)($title)%a% /* %a% */;
			echo "\n";

			$this->global->cache->end() /* %a% */;
		} catch (\Throwable $ʟ_e) {
			$this->global->cache->rollback();
			throw $ʟ_e;
		}
%A%
