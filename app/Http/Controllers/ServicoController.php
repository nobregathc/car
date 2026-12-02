<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServico;
use App\Models\Servico;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ServicoController extends Controller
{
public function index(Request $request)
    {
        $categorias = CategoriaServico::orderBy('nome')->get();

        $query = Servico::with('categoria');

        if ($request->filled('categoria')) {
            $query->where('categoria_servico_id', $request->input('categoria'));
        }

        $direcao = $request->input('direcao') === 'asc' ? 'asc' : 'desc';

        $servicos = $query->orderBy('created_at', $direcao)
            ->paginate(9)
            ->withQueryString();

        return view('servicos.index', compact('servicos', 'categorias'));
    }
    public function show(Servico $servico)
    {
        $servico->load('categoria');

        return view('servicos.show', compact('servico'));
    }

    public function create()
    {
        $categorias = CategoriaServico::orderBy('nome')->get();

        return view('servicos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $this->validarServico($request);
        $dados['imagem_url'] = $this->resolverImagem($request);

        unset($dados['imagem'], $dados['remover_imagem']);

        $servico = Servico::create($dados);

        return redirect()
            ->route('servicos.show', $servico)
            ->with('sucesso', 'Serviço criado com sucesso!');
    }

    public function edit(Servico $servico)
    {
        $categorias = CategoriaServico::orderBy('nome')->get();

        return view('servicos.edit', compact('servico', 'categorias'));
    }

    public function update(Request $request, Servico $servico)
    {
        $dados = $this->validarServico($request);
        $dados['imagem_url'] = $this->resolverImagem($request, $servico);

        unset($dados['imagem'], $dados['remover_imagem']);

        $servico->update($dados);

        return redirect()
            ->route('servicos.show', $servico)
            ->with('sucesso', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Servico $servico)
    {
        $this->eliminarImagemCloudinary($servico->imagem_url, $servico->id);
        $servico->delete();

        return redirect()
            ->route('servicos.index')
            ->with('sucesso', 'Serviço eliminado com sucesso!');
    }

    /**
     * Envia a fotografia para o Cloudinary ou utiliza um URL do Cloudinary válido.
     */
    private function resolverImagem(Request $request, ?Servico $servico = null): ?string
    {
        if ($request->hasFile('imagem')) {
            try {
                $upload = Cloudinary::uploadApi()->upload($request->file('imagem')->getRealPath(), [
                    'folder' => 'autofix/servicos',
                    'resource_type' => 'image',
                ]);
            } catch (\Throwable $e) {
                throw ValidationException::withMessages([
                    'imagem' => 'Não foi possível enviar a imagem para o Cloudinary. Verifique a ligação e a variável CLOUDINARY_URL.',
                ]);
            }

            $novaUrl = $upload['secure_url'] ?? null;
            if ($servico?->imagem_url && $servico->imagem_url !== $novaUrl) {
                $this->eliminarImagemCloudinary($servico->imagem_url, $servico->id);
            }

            return $novaUrl;
        }

        if ($request->boolean('remover_imagem')) {
            if ($servico?->imagem_url) {
                $this->eliminarImagemCloudinary($servico->imagem_url, $servico->id);
            }

            return null;
        }

        if ($request->filled('imagem_url')) {
            $novaUrl = trim((string) $request->input('imagem_url'));
            if ($servico?->imagem_url && $servico->imagem_url !== $novaUrl) {
                $this->eliminarImagemCloudinary($servico->imagem_url, $servico->id);
            }

            return $novaUrl;
        }

        return $servico?->imagem_url;
    }

    private function eliminarImagemCloudinary(?string $url, ?int $ignorarServicoId = null): void
    {
        if (! $url || ! str_contains($url, 'res.cloudinary.com/')) {
            return;
        }

        $emUsoNoutroServico = Servico::where('imagem_url', $url)
            ->when($ignorarServicoId, fn ($q) => $q->where('id', '!=', $ignorarServicoId))
            ->exists();

        if ($emUsoNoutroServico) {
            return;
        }

        $publicId = $this->extrairPublicIdCloudinary($url);
        if (! $publicId) {
            return;
        }

        try {
            Cloudinary::uploadApi()->destroy($publicId, ['resource_type' => 'image']);
        } catch (\Throwable) {
            // Ignora falhas na limpeza remota para não bloquear a operação principal
        }
    }

    private function extrairPublicIdCloudinary(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (! $path || ! str_contains($path, '/upload/')) {
            return null;
        }

        $afterUpload = explode('/upload/', $path, 2)[1] ?? '';
        $afterUpload = preg_replace('/^v\d+\//', '', $afterUpload);
        $publicId = preg_replace('/\.[a-zA-Z0-9]+$/', '', (string) $afterUpload);

        return $publicId !== '' ? $publicId : null;
    }

    private function validarServico(Request $request): array
    {
        return $request->validate([
            'categoria_servico_id' => ['required', 'exists:categoria_servicos,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'descricao' => ['required', 'string', 'min:10', 'max:2000'],
            'preco' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'duracao_minutos' => ['required', 'integer', 'min:1', 'max:10000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'imagem_url' => ['nullable', 'url', 'max:500', 'regex:/^https:\/\/res\.cloudinary\.com\//i'],
            'remover_imagem' => ['nullable', 'boolean'],
        ], [
            'categoria_servico_id.required' => 'Deve selecionar uma categoria para o serviço.',
            'categoria_servico_id.exists' => 'A categoria selecionada não é válida.',
            'nome.required' => 'O nome do serviço é obrigatório.',
            'nome.min' => 'O nome do serviço deve ter pelo menos 3 caracteres.',
            'descricao.required' => 'A descrição do serviço é obrigatória.',
            'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um valor numérico válido.',
            'preco.min' => 'O preço não pode ser inferior a 0 €.',
            'duracao_minutos.required' => 'A duração estimada (em minutos) é obrigatória.',
            'duracao_minutos.integer' => 'A duração deve ser um número inteiro de minutos.',
            'duracao_minutos.min' => 'A duração mínima deve ser de 1 minuto.',
            'imagem.image' => 'O ficheiro carregado tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar os 5 MB.',
            'imagem_url.url' => 'Introduza um URL válido para a imagem.',
            'imagem_url.regex' => 'O URL da imagem tem de pertencer ao Cloudinary (https://res.cloudinary.com/...).',
        ]);
    }
}   