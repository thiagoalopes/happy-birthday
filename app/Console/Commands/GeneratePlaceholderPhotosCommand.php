<?php

namespace App\Console\Commands;

use App\Models\Aniversariante;
use App\Services\Photos\PlaceholderProfileImageService;
use Illuminate\Console\Command;

class GeneratePlaceholderPhotosCommand extends Command
{
    protected $signature = 'birthday:generate-placeholder-photos {--force : overwrite existing photos}';

    protected $description = 'Generate placeholder profile photos for birthday records and save them in public storage';

    public function handle(PlaceholderProfileImageService $service): int
    {
        $overwrite = (bool) $this->option('force');

        $items = Aniversariante::query()->orderBy('id')->get(['id', 'nome', 'foto_path']);

        if ($items->isEmpty()) {
            $this->warn('No birthday records found.');

            return self::SUCCESS;
        }

        foreach ($items as $item) {
            $service->generate($item->nome, $item->foto_path, $overwrite);
            $this->line(sprintf('ok #%d %s -> %s', $item->id, $item->nome, $item->foto_path));
        }

        $this->info('Placeholder photo generation complete.');

        return self::SUCCESS;
    }
}
