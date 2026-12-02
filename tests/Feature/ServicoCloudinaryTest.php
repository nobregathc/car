<?php

namespace Tests\Feature;

use App\Models\CategoriaServico;
use App\Models\Servico;
use App\Models\User;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Mockery;
use Tests\TestCase;

class ServicoCloudinaryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private CategoriaServico $categoria;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->categoria = CategoriaServico::create([
            'nome' => 'Mecânica Geral',
            'descricao' => 'Serviços de revisão e manutenção automóvel.',
        ]);
    }

    public function test_admin_pode_criar_servico_com_upload_para_cloudinary(): void
    {
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')
            ->once()
            ->andReturn(new ApiResponse([
                'secure_url' => 'https://res.cloudinary.com/ug6mgeo8/image/upload/v123456/autofix/servicos/revisao.jpg',
            ], []));

        Cloudinary::shouldReceive('uploadApi')
            ->once()
            ->andReturn($uploadApi);

        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $ficheiro = UploadedFile::fake()->createWithContent('revisao.png', $png1x1);

        $response = $this->actingAs($this->admin)->post(route('servicos.store'), [
            'categoria_servico_id' => $this->categoria->id,
            'nome' => 'Revisão Completa',
            'descricao' => 'Substituição de óleo e verificação completa de segurança.',
            'preco' => 120.50,
            'duracao_minutos' => 90,
            'imagem' => $ficheiro,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('servicos', [
            'nome' => 'Revisão Completa',
            'imagem_url' => 'https://res.cloudinary.com/ug6mgeo8/image/upload/v123456/autofix/servicos/revisao.jpg',
        ]);
    }

    public function test_admin_pode_criar_servico_com_url_direto_do_cloudinary(): void
    {
        $urlCloudinary = 'https://res.cloudinary.com/ug6mgeo8/image/upload/v123/autofix/servicos/oleo.png';

        $response = $this->actingAs($this->admin)->post(route('servicos.store'), [
            'categoria_servico_id' => $this->categoria->id,
            'nome' => 'Mudança de Óleo',
            'descricao' => 'Mudança de óleo sintético 5W30 e filtro de óleo.',
            'preco' => 75.00,
            'duracao_minutos' => 45,
            'imagem_url' => $urlCloudinary,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('servicos', [
            'nome' => 'Mudança de Óleo',
            'imagem_url' => $urlCloudinary,
        ]);
    }

    public function test_rejeita_url_externo_que_nao_seja_cloudinary(): void
    {
        $response = $this->actingAs($this->admin)->post(route('servicos.store'), [
            'categoria_servico_id' => $this->categoria->id,
            'nome' => 'Serviço Teste',
            'descricao' => 'Descrição suficientemente longa para validar.',
            'preco' => 50.00,
            'duracao_minutos' => 30,
            'imagem_url' => 'https://images.unsplash.com/photo-123456?w=800',
        ]);

        $response->assertSessionHasErrors('imagem_url');
        $this->assertDatabaseMissing('servicos', ['nome' => 'Serviço Teste']);
    }

    public function test_admin_pode_remover_imagem_do_servico_ao_editar(): void
    {
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('destroy')
            ->once()
            ->with('autofix/servicos/antiga', ['resource_type' => 'image'])
            ->andReturn(new ApiResponse(['result' => 'ok'], []));

        Cloudinary::shouldReceive('uploadApi')
            ->once()
            ->andReturn($uploadApi);

        $servico = Servico::create([
            'categoria_servico_id' => $this->categoria->id,
            'nome' => 'Travões',
            'descricao' => 'Substituição de pastilhas e verificação de discos.',
            'preco' => 80.00,
            'duracao_minutos' => 60,
            'imagem_url' => 'https://res.cloudinary.com/ug6mgeo8/image/upload/v999/autofix/servicos/antiga.jpg',
        ]);

        $response = $this->actingAs($this->admin)->put(route('servicos.update', $servico), [
            'categoria_servico_id' => $this->categoria->id,
            'nome' => 'Travões',
            'descricao' => 'Substituição de pastilhas e verificação de discos.',
            'preco' => 80.00,
            'duracao_minutos' => 60,
            'remover_imagem' => '1',
        ]);

        $response->assertRedirect(route('servicos.show', $servico));
        $this->assertNull($servico->fresh()->imagem_url);
    }
}
