<?php

namespace App\Services\OpenAi;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiBirthdayCreativeService
{
    public function generateFullBirthdayCard(
        string $name,
        string $message,
        \DateTimeInterface $date,
        string $photoAbsolutePath,
        string $logoAbsolutePath,
    ): string
    {
        $apiKey = (string) config('services.openai.api_key');
        $model = (string) config('services.openai.image_model', 'gpt-image-1.5');
        $baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');

        if ($apiKey === '') {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        if (! is_file($photoAbsolutePath)) {
            throw new RuntimeException('Birthday photo file not found for OpenAI request: '.$photoAbsolutePath);
        }

        if (! is_file($logoAbsolutePath)) {
            throw new RuntimeException('Group logo file not found for OpenAI request: '.$logoAbsolutePath);
        }

        $photoBinary = file_get_contents($photoAbsolutePath);
        $logoBinary = file_get_contents($logoAbsolutePath);

        if (! is_string($photoBinary) || $photoBinary === '') {
            throw new RuntimeException('Unable to read birthday photo binary for OpenAI request.');
        }

        if (! is_string($logoBinary) || $logoBinary === '') {
            throw new RuntimeException('Unable to read logo binary for OpenAI request.');
        }

        $prompt = $this->buildFullCardPrompt($name, $message, $date);

        $response = Http::timeout(120)
            ->acceptJson()
            ->withToken($apiKey)
            ->attach('image[]', $photoBinary, basename($photoAbsolutePath))
            ->attach('image[]', $logoBinary, basename($logoAbsolutePath))
            ->post($baseUrl.'/images/edits', [
                'model' => $model,
                'prompt' => $prompt,
                'size' => config('services.openai.image_size', '1024x1024'),
                'quality' => config('services.openai.image_quality', 'high'),
                'background' => 'opaque',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Failed to generate full birthday card with OpenAI: '.$response->body());
        }

        $base64 = data_get($response->json(), 'data.0.b64_json');

        if (! is_string($base64) || $base64 === '') {
            throw new RuntimeException('OpenAI full-card response did not include b64_json content.');
        }

        $binary = base64_decode($base64, true);

        if ($binary === false) {
            throw new RuntimeException('Unable to decode OpenAI full-card base64 payload.');
        }

        return $binary;
    }

    public function generateCyclingBackground(string $name, \DateTimeInterface $date): string
    {
        $apiKey = (string) config('services.openai.api_key');
        $model = (string) config('services.openai.image_model', 'gpt-image-1.5');
        $baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');

        if ($apiKey === '') {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $prompt = $this->buildBackgroundPrompt($name, $date);

        $response = Http::timeout(90)
            ->acceptJson()
            ->withToken($apiKey)
            ->post($baseUrl.'/images/generations', [
                'model' => $model,
                'prompt' => $prompt,
                'size' => config('services.openai.image_size', '1024x1024'),
                'quality' => config('services.openai.image_quality', 'medium'),
                'background' => 'opaque',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Failed to generate background image with OpenAI: '.$response->body());
        }

        $base64 = data_get($response->json(), 'data.0.b64_json');

        if (! is_string($base64) || $base64 === '') {
            throw new RuntimeException('OpenAI image response did not include b64_json content.');
        }

        $binary = base64_decode($base64, true);

        if ($binary === false) {
            throw new RuntimeException('Unable to decode OpenAI image base64 payload.');
        }

        return $binary;
    }

    public function generateBirthdayMessage(string $name, ?string $baseMessage = null): string
    {
        $apiKey = (string) config('services.openai.api_key');
        $model = (string) config('services.openai.text_model', 'gpt-4.1-mini');
        $baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');

        if ($apiKey === '') {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $system = 'Você escreve mensagens curtas de feliz aniversário para um grupo de pedal, com tom caloroso, amizade e natureza.';
        $user = "Crie UMA mensagem em português (máximo 120 caracteres) para {$name}. "
            .'Contexto: ciclismo, trilhas, amizade, natureza e alegria. '
            .'Nao repita o nome da pessoa na mensagem. '
            .'Evite emojis. '
            .'Se houver base de mensagem, use apenas como referência: '.($baseMessage ?: 'sem base').'.';

        $response = Http::timeout(60)
            ->acceptJson()
            ->withToken($apiKey)
            ->post($baseUrl.'/responses', [
                'model' => $model,
                'input' => [
                    [
                        'role' => 'system',
                        'content' => [
                            ['type' => 'input_text', 'text' => $system],
                        ],
                    ],
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'input_text', 'text' => $user],
                        ],
                    ],
                ],
                'max_output_tokens' => 120,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Failed to generate birthday message with OpenAI: '.$response->body());
        }

        $text = trim((string) data_get($response->json(), 'output_text', ''));

        if ($text === '') {
            $fallback = (string) data_get($response->json(), 'output.0.content.0.text', '');
            $text = trim($fallback);
        }

        if ($text === '') {
            throw new RuntimeException('OpenAI text response was empty for birthday message.');
        }

        return mb_substr($text, 0, 120);
    }

    private function buildBackgroundPrompt(string $name, \DateTimeInterface $date): string
    {
        $period = $this->pick([
            'amanhecer com neblina leve',
            'golden hour no por do sol',
            'manha ensolarada em serra',
            'fim de tarde com ceu dramatico',
            'noite urbana com luzes da cidade',
            'fim de tarde nublado com raios de luz',
            'madrugada azul com iluminacao suave',
        ]);

        $scene = $this->pick([
            'grupo de ciclistas em trilha de floresta com riacho',
            'pelotao de pedal em estrada de montanha com grande profundidade',
            'pedal em estrada de terra com vales verdes',
            'trilha entre arvores altas e luz atravessando folhas',
            'ciclistas em subida com horizonte amplo e ceu impactante',
            'grupo pedalando em avenida da cidade com predios ao fundo',
            'ciclistas atravessando ponte urbana ao anoitecer',
            'pedal em parque da cidade com vegetacao e lago',
        ]);

        $camera = $this->pick([
            'enquadramento grande angular, camera baixa perto do chao',
            'plano cinematografico com perspectiva de estrada longa',
            'angulo traseiro seguindo os ciclistas em movimento',
            'composicao dinamica com linhas de fuga marcantes',
        ]);

        $mood = $this->pick([
            'amizade, superacao, alegria e energia positiva',
            'espirito de equipe, celebracao e aventura ao ar livre',
            'felicidade, conexao com natureza e liberdade',
        ]);

        $dateLabel = $date->format('d/m');
        $variation = (string) random_int(1000, 9999);

        return "Foto cinematografica premium para card de aniversario de grupo de pedal em formato quadrado 1:1. "
            ."Cena principal: {$scene}. Ambiente: {$period}. Camera: {$camera}. "
            ."Emocao: {$mood}. Variacao criativa: {$variation}. "
            .'Direcao de arte fixa: contraste alto, atmosfera epica, paleta preto e laranja (#121212 e #ff7a00). '
            .'Mostrar ciclistas reais em movimento, estrada/trilha com profundidade e horizonte dramático. '
            .'Sem textos, sem letras, sem logos, sem marcas d\'agua, sem molduras. '
            .'Reservar composicao mais limpa no lado esquerdo para titulo e mensagem, e no quadrante inferior direito para foto circular. '
            ."Contexto do homenageado: {$name} (aniversario em {$dateLabel}).";
    }

    private function buildFullCardPrompt(string $name, string $message, \DateTimeInterface $date): string
    {
        $period = $this->pick([
            'amanhecer com neblina leve',
            'dia ensolarado vibrante',
            'por do sol cinematografico',
            'noite urbana com luzes quentes',
            'fim de tarde em serra com ceu dramático',
            'meio do dia com luz clara e limpa',
            'ambiente noturno de comemoracao com iluminacao decorativa',
            'tarde em area verde com clima de festa',
        ]);

        $scene = $this->pick([
            'pelotao em trilha na natureza com montanhas',
            'grupo pedalando em estrada rural com floresta',
            'ciclistas em cidade com avenida larga e luz dourada',
            'pedal em parque urbano com vegetacao e lago',
            'grupo em subida de montanha com horizonte aberto',
            'galera do pedal reunida comemorando aniversario em parque com bicicletas ao lado',
            'grupo do pedal celebrando em ambiente urbano com clima de confraternizacao',
            'time do pedal em area de descanso na trilha, comemorando com alegria',
            'grupo de amigos do pedal em festa de aniversario ao ar livre, sem necessidade de estarem pedalando',
        ]);

        $camera = $this->pick([
            'grande angular com profundidade forte',
            'angulo baixo com linhas de fuga marcantes',
            'plano cinematografico traseiro com movimento',
            'composicao dinamica de revista esportiva',
        ]);

        $variation = (string) random_int(1000, 9999);
        $dateLabel = $date->format('d/m');
        $birthdayElements = $this->pick([
            'baloes laranja e preto, bolo de aniversario, copos com refrigerante e clima de festa',
            'decoracao discreta de aniversario com baloes, mesa com bolo e brindes',
            'itens de festa de aniversario com bolo, refrigerante e celebracao em grupo',
        ]);
        $orangePalette = $this->pick([
            '#ff7a00, #ff9a2f, #ffb347',
            '#f97316, #fb923c, #fdba74',
            '#ea580c, #f97316, #fdba74',
            '#ff6a00, #ff8c1a, #ffad47',
            '#f59e0b, #fbbf24, #fcd34d',
        ]);

        $safeName = $this->sanitizePromptText(mb_strtoupper($name));
        $safeMessage = $this->sanitizePromptText($message);

        return "Crie UM card final completo de aniversario, pronto para publicar, formato 1:1 (quadrado). "
            ."Tema: grupo de pedal reumatismo, amizade, natureza, energia positiva. Ambiente: {$period}. Cena: {$scene}. Camera: {$camera}. Variacao {$variation}. "
            ."Elementos de aniversario obrigatorios: {$birthdayElements}. "
            ."Estilo visual: alto contraste, base escura e laranja em variacao harmonica. Paleta laranja desta geracao: {$orangePalette}. "
            .'Impacto de poster esportivo, acabamento premium. '
            .'Variar cenarios e horarios entre geracoes: nao usar por do sol como padrao em todas as imagens. '
            .'Use composicao equilibrada e legivel, sem poluicao visual. '
            .'Use as imagens de entrada como referencia obrigatoria: '
            .'A PRIMEIRA imagem e a foto da pessoa (usar somente UMA vez no quadro circular de perfil). '
            .'Nao duplicar a pessoa no fundo e nao criar segunda foto da pessoa. '
            .'A foto da pessoa deve permanecer fiel ao arquivo original: sem alterar rosto, cabelo, idade, expressao, cor da pele, proporcao ou identidade visual. '
            .'A pessoa deve ficar bem enquadrada dentro do circulo: rosto centralizado, sem corte de cabeca, sem corte de queixo e sem partes fora da moldura. '
            .'A SEGUNDA imagem e o logo oficial do grupo (integrar como selo no canto inferior esquerdo, exibir apenas UMA vez). '
            .'O logo deve manter forma, simbolo, proporcao e cores originais; nao redesenhar, nao estilizar e nao distorcer. '
            .'Obrigatorio inserir EXATAMENTE os seguintes textos, sem alterar ortografia: '
            .'Titulo linha 1: "HOJE E". '
            .'Titulo linha 2: "SEU DIA!". '
            ."Nome: \"{$safeName}\". "
            ."Mensagem: \"{$safeMessage}\". "
            .'Frase final: "Feliz Aniversario!". '
            .'Inserir moldura circular elegante para foto de perfil no lado direito inferior, integrada ao layout (nao cobrir textos). '
            .'Nao repetir textos, nao repetir nome, nao repetir mensagem e nao repetir elementos principais no layout final. '
            .'A mensagem deve aparecer uma unica vez e apenas no bloco principal de texto. '
            .'Textos devem ser grandes, nítidos, alinhados à esquerda e perfeitamente legíveis. '
            ."Contexto de data: aniversario em {$dateLabel}.";
    }

    private function sanitizePromptText(string $text): string
    {
        $text = preg_replace('/\\s+/', ' ', trim($text)) ?? '';

        return str_replace(['"', '\\'], ["'", '/'], $text);
    }

    private function pick(array $options): string
    {
        return $options[array_rand($options)];
    }
}
