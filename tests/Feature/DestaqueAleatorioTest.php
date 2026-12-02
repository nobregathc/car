<?php

namespace Tests\Feature;

use App\Models\CategoriaServico;
use App\Models\Servico;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestaqueAleatorioTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_inicial_mostra_destaque_e_footer_personalizado(): void
    {
        $categoria = CategoriaServico::create([
            'nome' => 'Revisões',
            'descricao' => 'Manutenção periódica.',
        ]);

        Servico::create([
            'categoria_servico_id' => $categoria->id,
            'nome' => 'Revisão Completa',
            'descricao' => 'Substituição de óleo sintético e todos os filtros.',
            'preco' => 165.00,
            'duracao_minutos' => 120,
        ]);

        $response = $this->get(route('inicio'));

        $response->assertStatus(200);
        $response->assertSee('Serviço em Destaque');
        $response->assertSee('Revisão Completa');
        $response->assertSee('Feito por');
        $response->assertSee('Dinis Nóbrega');
        $response->assertDontSee('Modo Escuro Ativo');
        $response->assertDontSee('Oficina Mecânica Especializada');
    }

    public function test_destaque_muda_para_outro_servico_a_cada_refresh(): void
    {
        $categoria = CategoriaServico::create([
            'nome' => 'Mecânica Geral',
            'descricao' => 'Serviços mecânicos.',
        ]);

        $servicoA = Servico::create([
            'categoria_servico_id' => $categoria->id,
            'nome' => 'Serviço Alfa Único',
            'descricao' => 'Descrição detalhada do serviço Alfa para teste.',
            'preco' => 50.00,
            'duracao_minutos' => 30,
        ]);

        $servicoB = Servico::create([
            'categoria_servico_id' => $categoria->id,
            'nome' => 'Serviço Beta Único',
            'descricao' => 'Descrição detalhada do serviço Beta para teste.',
            'preco' => 80.00,
            'duracao_minutos' => 45,
        ]);

        $this->get(route('inicio'))->assertStatus(200);
        $primeiroId = session('ultimo_destaque_id');
        $this->assertContains($primeiroId, [$servicoA->id, $servicoB->id]);

        $this->get(route('inicio'))->assertStatus(200);
        $segundoId = session('ultimo_destaque_id');
        $this->assertNotEquals($primeiroId, $segundoId);

        $this->get(route('inicio'))->assertStatus(200);
        $terceiroId = session('ultimo_destaque_id');
        $this->assertEquals($primeiroId, $terceiroId);
    }
}
