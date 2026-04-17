<?php

namespace App\Console\Commands;

use App\Jobs\GenerateBirthdayCardJob;
use App\Models\Aniversariante;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class GenerateBirthdayCardsCommand extends Command
{
    protected $signature = 'birthday:generate-cards {--date= : Reference date in Y-m-d format} {--sync : Generate synchronously without queue}';

    protected $description = 'Generate full AI birthday cards for today (or custom date) with dynamic cycling scenes';

    public function handle(): int
    {
        $referenceDate = $this->resolveDate();

        $people = Aniversariante::query()
            ->where('ativo', true)
            ->where('dia', $referenceDate->day)
            ->where('mes', $referenceDate->month)
            ->get();

        if ($people->isEmpty()) {
            $this->info('No birthdays found for '.$referenceDate->toDateString().'.');

            return self::SUCCESS;
        }

        foreach ($people as $person) {
            if ($this->option('sync')) {
                GenerateBirthdayCardJob::dispatchSync($person->id, $referenceDate->toDateString());
            } else {
                GenerateBirthdayCardJob::dispatch($person->id, $referenceDate->toDateString());
            }
        }

        $this->info(sprintf(
            'Dispatched %d birthday card generation job(s) for %s.',
            $people->count(),
            $referenceDate->toDateString()
        ));

        return self::SUCCESS;
    }

    private function resolveDate(): CarbonImmutable
    {
        $provided = $this->option('date');

        if (! is_string($provided) || trim($provided) === '') {
            return CarbonImmutable::today();
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $provided)->startOfDay();
        } catch (\Throwable) {
            $this->warn('Invalid date format. Use --date=Y-m-d. Falling back to today.');

            return CarbonImmutable::today();
        }
    }
}
