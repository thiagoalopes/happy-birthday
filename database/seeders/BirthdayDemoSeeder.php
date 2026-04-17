<?php

namespace Database\Seeders;

use App\Models\Aniversariante;
use App\Models\Fundo;
use Illuminate\Database\Seeder;

class BirthdayDemoSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $birthdayPeople = [
            ['nome' => 'Ana Clara', 'foto_path' => 'aniversariantes/ana-clara.jpg', 'mensagem_base' => 'Que seu novo ciclo venha cheio de trilhas e alegria.'],
            ['nome' => 'Bruno Pedrosa', 'foto_path' => 'aniversariantes/bruno-pedrosa.jpg', 'mensagem_base' => 'Parabens! Que nao faltem pedais e boas amizades.'],
            ['nome' => 'Carla Souza', 'foto_path' => 'aniversariantes/carla-souza.jpg', 'mensagem_base' => 'Feliz aniversario! Muitos km de felicidade pra voce.'],
            ['nome' => 'Diego Lima', 'foto_path' => 'aniversariantes/diego-lima.jpg', 'mensagem_base' => 'Vida longa aos pedais, saude e conquistas.'],
            ['nome' => 'Elisa Rocha', 'foto_path' => 'aniversariantes/elisa-rocha.jpg', 'mensagem_base' => 'Mais um ano de vida com energia e natureza.'],
            ['nome' => 'Felipe Nunes', 'foto_path' => 'aniversariantes/felipe-nunes.jpg', 'mensagem_base' => 'Parabens! Que seu caminho seja leve e feliz.'],
            ['nome' => 'Giovana Alves', 'foto_path' => 'aniversariantes/giovana-alves.jpg', 'mensagem_base' => 'Muita paz, saude e aventuras sobre duas rodas.'],
            ['nome' => 'Henrique Mota', 'foto_path' => 'aniversariantes/henrique-mota.jpg', 'mensagem_base' => 'Feliz aniversario! Bora celebrar com pedal e amizade.'],
        ];

        foreach ($birthdayPeople as $person) {
            Aniversariante::query()->updateOrCreate(
                [
                    'nome' => $person['nome'],
                    'dia' => 17,
                    'mes' => 4,
                ],
                [
                    'foto_path' => $person['foto_path'],
                    'mensagem_base' => $person['mensagem_base'],
                    'ativo' => true,
                ]
            );
        }

        $backgrounds = [
            ['titulo' => 'Trilha ao amanhecer', 'imagem_path' => 'fundos/trilha-amanhecer-01.jpg', 'prioridade' => 10],
            ['titulo' => 'Montanha e neblina', 'imagem_path' => 'fundos/montanha-neblina-01.jpg', 'prioridade' => 20],
            ['titulo' => 'Estrada de terra no por do sol', 'imagem_path' => 'fundos/estrada-por-do-sol-01.jpg', 'prioridade' => 30],
            ['titulo' => 'Floresta com riacho', 'imagem_path' => 'fundos/floresta-riacho-01.jpg', 'prioridade' => 40],
            ['titulo' => 'Ciclistas no campo aberto', 'imagem_path' => 'fundos/campo-aberto-ciclistas-01.jpg', 'prioridade' => 50],
            ['titulo' => 'Pedal noturno seguro', 'imagem_path' => 'fundos/pedal-noturno-01.jpg', 'prioridade' => 60],
            ['titulo' => 'Flores e trilha leve', 'imagem_path' => 'fundos/flores-trilha-01.jpg', 'prioridade' => 70],
            ['titulo' => 'Vale verde com ciclovia', 'imagem_path' => 'fundos/vale-verde-ciclovia-01.jpg', 'prioridade' => 80],
        ];

        foreach ($backgrounds as $background) {
            Fundo::query()->updateOrCreate(
                [
                    'titulo' => $background['titulo'],
                    'imagem_path' => $background['imagem_path'],
                ],
                [
                    'prioridade' => $background['prioridade'],
                    'ativo' => true,
                ]
            );
        }
    }
}
