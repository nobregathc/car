<?php

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\CategoriaServico;
use App\Models\Servico;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class OficinaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilizadores
        $admin = User::updateOrCreate(
            ['email' => 'admin@oficina.pt'],
            [
                'name' => 'Admin AutoFix',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        $cliente = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'João Silva',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // 2. Categorias
        $catRevisoes = CategoriaServico::updateOrCreate(
            ['nome' => 'Revisões'],
            ['descricao' => 'Planos de manutenção periódica, mudanças de óleo, filtros e pré-inspeção.']
        );

        $catMecanica = CategoriaServico::updateOrCreate(
            ['nome' => 'Mecânica Geral'],
            ['descricao' => 'Travagem, embraiagem, distribuição, amortecedores e reparações mecânicas.']
        );

        $catPneus = CategoriaServico::updateOrCreate(
            ['nome' => 'Pneus e Alinhamento'],
            ['descricao' => 'Montagem de pneus, calibragem eletrónica, reparação de furos e alinhamento 3D.']
        );

        $catDiagnostico = CategoriaServico::updateOrCreate(
            ['nome' => 'Diagnóstico e Eletrónica'],
            ['descricao' => 'Leitura de avarias OBD2, baterias, filtro de partículas e óticas.']
        );

        $catAC = CategoriaServico::updateOrCreate(
            ['nome' => 'Ar Condicionado e Climatização'],
            ['descricao' => 'Recarga de gás, deteção de fugas, higienização e filtros de habitáculo.']
        );

        // Limpar quaisquer imagens antigas (ex: Unsplash) para usar apenas Cloudinary
        Servico::where('imagem_url', 'like', '%unsplash.com%')->update(['imagem_url' => null]);

        // 3. Serviços (preserva as fotografias Cloudinary já carregadas)
        $s1 = Servico::updateOrCreate(
            ['nome' => 'Mudança de Óleo e Filtros'],
            [
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Substituição de óleo de motor 100% sintético homologado e todos os filtros (óleo, ar, combustível e habitáculo).',
                'preco' => 89.90,
                'duracao_minutos' => 60,
            ]
        );

        $s2 = Servico::updateOrCreate(
            ['nome' => 'Substituição de Pastilhas de Travão'],
            [
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Substituição de pastilhas dianteiras ou traseiras com verificação do estado dos discos e fluido de travão.',
                'preco' => 65.00,
                'duracao_minutos' => 45,
            ]
        );

        $s3 = Servico::updateOrCreate(
            ['nome' => 'Alinhamento de Direção 3D'],
            [
                'categoria_servico_id' => $catPneus->id,
                'descricao' => 'Alinhamento a laser 3D aos eixos dianteiro e traseiro com relatório gráfico de cotas.',
                'preco' => 35.00,
                'duracao_minutos' => 30,
            ]
        );

        $s4 = Servico::updateOrCreate(
            ['nome' => 'Diagnóstico Eletrónico Computorizado'],
            [
                'categoria_servico_id' => $catDiagnostico->id,
                'descricao' => 'Leitura completa de códigos de erro OBD2 em todas as centralinas (motor, ABS, airbag, etc.).',
                'preco' => 40.00,
                'duracao_minutos' => 30,
            ]
        );

        $s5 = Servico::updateOrCreate(
            ['nome' => 'Recarga e Higienização de Ar Condicionado'],
            [
                'categoria_servico_id' => $catAC->id,
                'descricao' => 'Recarga com gás R134a/R1234yf, vácuo ao circuito, teste de fugas e desinfeção com ozono.',
                'preco' => 59.00,
                'duracao_minutos' => 45,
            ]
        );

        $servicosAdicionais = [
            // Revisões
            [
                'nome' => 'Revisão Completa (60.000 / 120.000 km)',
                'categoria_servico_id' => $catRevisoes->id,
                'descricao' => 'Substituição de óleo sintético, filtros de óleo, ar, combustível e habitáculo, verificação de travões, suspensão, bateria e iluminação.',
                'preco' => 165.00,
                'duracao_minutos' => 120,
            ],
            [
                'nome' => 'Pré-Inspeção Periódica (IPO)',
                'categoria_servico_id' => $catRevisoes->id,
                'descricao' => 'Verificação de emissões de gases, eficiência de travagem, folgas de direção e suspensão, estado dos pneus e focagem de faróis.',
                'preco' => 25.00,
                'duracao_minutos' => 30,
            ],
            [
                'nome' => 'Substituição de Líquido de Refrigeração',
                'categoria_servico_id' => $catRevisoes->id,
                'descricao' => 'Drenagem completa do circuito de arrefecimento, limpeza e enchimento com anticongelante homologado G12/G13.',
                'preco' => 45.00,
                'duracao_minutos' => 45,
            ],
            // Mecânica Geral
            [
                'nome' => 'Substituição de Discos e Pastilhas de Travão',
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Troca do par de discos e jogo de pastilhas por eixo, limpeza das pinças e verificação do nível do óleo dos travões.',
                'preco' => 185.00,
                'duracao_minutos' => 90,
            ],
            [
                'nome' => 'Mudança de Correia de Distribuição e Bomba de Água',
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Substituição completa do kit de distribuição (correia, tensores e rolamentos) e bomba de água com purga do circuito.',
                'preco' => 420.00,
                'duracao_minutos' => 240,
            ],
            [
                'nome' => 'Substituição de Kit de Embraiagem',
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Troca de disco, prensa e rolamento de encosto da embraiagem com afinação e teste em estrada.',
                'preco' => 480.00,
                'duracao_minutos' => 300,
            ],
            [
                'nome' => 'Substituição de Amortecedores (Par)',
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Montagem de dois amortecedores dianteiros ou traseiros, inspeção de molas, cabeçotes e batentes.',
                'preco' => 210.00,
                'duracao_minutos' => 120,
            ],
            [
                'nome' => 'Mudança de Óleo dos Travões (DOT 4)',
                'categoria_servico_id' => $catMecanica->id,
                'descricao' => 'Purga integral do sistema hidráulico de travagem e substituição por fluido DOT 4 de alto ponto de ebulição.',
                'preco' => 40.00,
                'duracao_minutos' => 40,
            ],
            // Pneus e Alinhamento
            [
                'nome' => 'Montagem e Calibragem de 2 Pneus',
                'categoria_servico_id' => $catPneus->id,
                'descricao' => 'Desmontagem, colocação de válvulas novas, montagem de 2 pneus e calibragem eletrónica das jantes.',
                'preco' => 30.00,
                'duracao_minutos' => 30,
            ],
            [
                'nome' => 'Rotação e Equilibragem das 4 Rodas',
                'categoria_servico_id' => $catPneus->id,
                'descricao' => 'Troca de posição dos pneus entre os eixos para desgaste uniforme e equilibragem computorizada das 4 rodas.',
                'preco' => 32.00,
                'duracao_minutos' => 35,
            ],
            [
                'nome' => 'Reparação de Furo de Pneu',
                'categoria_servico_id' => $catPneus->id,
                'descricao' => 'Desmontagem do pneu, inspeção interna da carcaça, aplicação de remendo vulcanizado e nova calibragem.',
                'preco' => 15.00,
                'duracao_minutos' => 20,
            ],
            // Diagnóstico e Eletrónica
            [
                'nome' => 'Teste e Substituição de Bateria',
                'categoria_servico_id' => $catDiagnostico->id,
                'descricao' => 'Teste ao estado da bateria e alternador; substituição por bateria compatível incluindo codificação Start-Stop.',
                'preco' => 115.00,
                'duracao_minutos' => 30,
            ],
            [
                'nome' => 'Regeneração e Limpeza de Filtro de Partículas (FAP)',
                'categoria_servico_id' => $catDiagnostico->id,
                'descricao' => 'Regeneração assistida via equipamento de diagnóstico e limpeza química do filtro de partículas diesel.',
                'preco' => 95.00,
                'duracao_minutos' => 75,
            ],
            [
                'nome' => 'Polimento e Regulação de Faróis',
                'categoria_servico_id' => $catDiagnostico->id,
                'descricao' => 'Restauro da transparência de ambas as óticas com proteção UV e regulação da altura do feixe de luz.',
                'preco' => 35.00,
                'duracao_minutos' => 40,
            ],
            // Ar Condicionado
            [
                'nome' => 'Teste de Fugas de Ar Condicionado (UV)',
                'categoria_servico_id' => $catAC->id,
                'descricao' => 'Pressurização do circuito com contraste UV para deteção precisa de fugas no condensador, compressor ou tubagens.',
                'preco' => 35.00,
                'duracao_minutos' => 40,
            ],
            [
                'nome' => 'Substituição de Filtro de Habitáculo (Carvão Ativo)',
                'categoria_servico_id' => $catAC->id,
                'descricao' => 'Troca do filtro de pólen por elemento de carvão ativo para melhor filtragem de poeiras, alergénios e odores.',
                'preco' => 28.00,
                'duracao_minutos' => 20,
            ],
        ];

        foreach ($servicosAdicionais as $dadosServico) {
            Servico::updateOrCreate(
                ['nome' => $dadosServico['nome']],
                [
                    'categoria_servico_id' => $dadosServico['categoria_servico_id'],
                    'descricao' => $dadosServico['descricao'],
                    'preco' => $dadosServico['preco'],
                    'duracao_minutos' => $dadosServico['duracao_minutos'],
                ]
            );
        }

        // 4. Agendamentos de demonstração para o calendário
        $hoje = Carbon::today();

        Agendamento::updateOrCreate(
            ['data_hora' => $hoje->copy()->setTime(9, 30), 'user_id' => $cliente->id],
            [
                'servico_id' => $s1->id,
                'veiculo' => 'Renault Mégane 1.5 dCi (45-AB-67)',
                'estado' => 'confirmado',
                'observacoes' => 'Revisão dos 120.000 km.',
                'notas_admin' => 'Filtro específico já em stock.',
            ]
        );

        Agendamento::updateOrCreate(
            ['data_hora' => $hoje->copy()->setTime(14, 0), 'user_id' => $cliente->id],
            [
                'servico_id' => $s3->id,
                'veiculo' => 'Volkswagen Golf VII (89-CD-12)',
                'estado' => 'pendente',
                'observacoes' => 'Volante treme a 100km/h.',
            ]
        );

        Agendamento::updateOrCreate(
            ['data_hora' => $hoje->copy()->addDays(2)->setTime(11, 0), 'user_id' => $cliente->id],
            [
                'servico_id' => $s4->id,
                'veiculo' => 'BMW Série 1 116d (12-EF-34)',
                'estado' => 'confirmado',
                'observacoes' => 'Luz da injeção acesa no painel.',
            ]
        );

        Agendamento::updateOrCreate(
            ['data_hora' => $hoje->copy()->addDays(4)->setTime(16, 30), 'user_id' => $cliente->id],
            [
                'servico_id' => $s2->id,
                'veiculo' => 'Audi A4 Avant (99-GH-55)',
                'estado' => 'pendente',
                'observacoes' => 'Ruído metálico ao travar.',
            ]
        );

        Agendamento::updateOrCreate(
            ['data_hora' => $hoje->copy()->subDays(3)->setTime(10, 0), 'user_id' => $cliente->id],
            [
                'servico_id' => $s5->id,
                'veiculo' => 'Peugeot 208 (33-IJ-77)',
                'estado' => 'concluido',
                'observacoes' => 'Não faz ar frio.',
                'notas_admin' => 'Carga efetuada com sucesso sem fugas detetadas.',
            ]
        );
    }
}
