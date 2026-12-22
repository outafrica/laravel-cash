<?php

namespace Outafrica\Cash\Console;

use Illuminate\Console\Command;
use Outafrica\Cash\Cash;

/**
 * Lists the data entries not checked against their source for over a year. For developers: it
 * never fails, so CI can print it on every run.
 */
class ReportCommand extends Command
{
    protected $signature = 'cash:report {--today= : The day to measure from, YYYY-MM-DD; today if left out}';

    protected $description = "List Laravel Cash's data entries not checked against their source for over a year";

    public function handle(Cash $cash): int
    {
        $today = $this->option('today');
        $stale = $cash->stale(is_string($today) ? $today : null);
        if ($stale === []) {
            $this->info('Every entry was checked against its source within the last year.');

            return self::SUCCESS;
        }

        $this->warn(count($stale).' entries were last checked over a year ago. Check them against their source in docs/data-sources.md:');
        $this->table(['Service', 'From', 'Last checked'], array_map(
            fn (array $entry) => [$entry['service'], $entry['from'] === null ? '' : implode(', ', $entry['from']), $entry['date']],
            $stale,
        ));

        return self::SUCCESS;
    }
}
