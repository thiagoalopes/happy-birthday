<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CardsGerado;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BirthdayCardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $dateInput = (string) $request->query('date', now()->toDateString());
        try {
            $date = CarbonImmutable::parse($dateInput)->toDateString();
        } catch (\Throwable) {
            $date = CarbonImmutable::today()->toDateString();
        }

        $cards = CardsGerado::query()
            ->with('aniversariante:id,nome')
            ->whereDate('data_ref', $date)
            ->where('status', 'gerado')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'date' => $date,
            'count' => $cards->count(),
            'items' => $cards->map(fn (CardsGerado $card) => [
                'id' => $card->id,
                'nome' => $card->aniversariante?->nome,
                'mensagem' => $card->mensagem_final,
                'imagem_url' => Storage::disk('public')->url($card->arquivo_path),
                'arquivo_path' => $card->arquivo_path,
                'gerado_em' => optional($card->gerado_em)->toDateTimeString(),
            ]),
        ]);
    }
}
