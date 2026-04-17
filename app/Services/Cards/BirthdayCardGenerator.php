<?php

namespace App\Services\Cards;

use App\Models\Aniversariante;
use App\Models\CardsGerado;
use App\Services\OpenAi\OpenAiBirthdayCreativeService;
use App\Services\Photos\PlaceholderProfileImageService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BirthdayCardGenerator
{
    public function __construct(
        private readonly OpenAiBirthdayCreativeService $openAi,
        private readonly PlaceholderProfileImageService $placeholderProfileImageService,
    ) {}

    public function generate(Aniversariante $aniversariante, CarbonImmutable $referenceDate): CardsGerado
    {
        $date = $referenceDate->startOfDay();
        $existing = CardsGerado::query()
            ->where('aniversariante_id', $aniversariante->id)
            ->whereDate('data_ref', $date)
            ->first();

        if ($existing !== null && $existing->status === 'gerado' && $existing->arquivo_path !== '') {
            return $existing;
        }

        $hash = sha1($aniversariante->id.'|'.$date->toDateString());
        $card = $existing ?? new CardsGerado();
        $card->fill([
            'aniversariante_id' => $aniversariante->id,
            'data_ref' => $date,
            'arquivo_path' => $card->arquivo_path ?: 'pending/'.$hash.'.jpg',
            'status' => 'processando',
            'hash_unico' => $hash,
        ]);
        $card->save();

        try {
            $message = trim((string) $aniversariante->mensagem_base);

            if ($message === '') {
                $message = $this->openAi->generateBirthdayMessage($aniversariante->nome, $aniversariante->mensagem_base);
            }

            if (! Storage::disk('public')->exists($aniversariante->foto_path)) {
                $this->placeholderProfileImageService->generate($aniversariante->nome, $aniversariante->foto_path);
            }

            $photoPath = Storage::disk('public')->path($aniversariante->foto_path);
            $logoPath = Storage::disk('public')->path((string) config('services.openai.group_logo_path'));

            $cardImage = $this->openAi->generateFullBirthdayCard(
                $aniversariante->nome,
                $message,
                $date,
                $photoPath,
                $logoPath
            );

            $relativePath = $this->buildOutputPath($aniversariante->nome, $date);
            Storage::disk('public')->put($relativePath, $cardImage);

            $card->fill([
                'arquivo_path' => $relativePath,
                'mensagem_final' => $message,
                'status' => 'gerado',
                'erro_detalhe' => null,
                'gerado_em' => now(),
            ]);
            $card->save();

            return $card->load('aniversariante');
        } catch (\Throwable $e) {
            Log::error('Failed to generate birthday card.', [
                'aniversariante_id' => $aniversariante->id,
                'date' => $date->toDateString(),
                'error' => $e->getMessage(),
            ]);

            $card->fill([
                'status' => 'erro',
                'erro_detalhe' => Str::limit($e->getMessage(), 1000),
            ]);
            $card->save();

            throw new RuntimeException('Card generation failed for '.$aniversariante->nome.': '.$e->getMessage(), 0, $e);
        }
    }

    private function buildOutputPath(string $name, CarbonImmutable $date): string
    {
        $slug = Str::slug($name);

        return 'cards/'.$date->toDateString().'/'.$slug.'-'.Str::random(6).'.jpg';
    }
}
