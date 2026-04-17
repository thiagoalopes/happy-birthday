<?php

namespace App\Jobs;

use App\Models\Aniversariante;
use App\Services\Cards\BirthdayCardGenerator;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GenerateBirthdayCardJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $aniversarianteId,
        public readonly string $date,
    ) {}

    public function handle(BirthdayCardGenerator $generator): void
    {
        $aniversariante = Aniversariante::query()->find($this->aniversarianteId);

        if ($aniversariante === null || ! $aniversariante->ativo) {
            return;
        }

        $referenceDate = CarbonImmutable::parse($this->date);

        try {
            $generator->generate($aniversariante, $referenceDate);
        } catch (\Throwable $e) {
            Log::error('GenerateBirthdayCardJob failed.', [
                'aniversariante_id' => $this->aniversarianteId,
                'date' => $this->date,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
