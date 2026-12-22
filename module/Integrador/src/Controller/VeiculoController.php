<?php

namespace SnBH\Integrador\Controller;

use AreaRestrita\Model\Veiculos;
use AreaRestrita\Model\VeiculosFotos;
use Laminas\View\Model\JsonModel;
use SnBH\ApiClient\Client as ApiClient;
use SnBH\Common\Form\Element\SelectCombustivel;

class VeiculoController extends AbstractActionController
{
    /**
     * Rótulo usado na validação da API (Vianet Veiculos::validar) => [campo que o integrador envia, dica].
     * Serve para dizer ao integrador qual campo corrigir quando a API devolve "Dados incorretos".
     */
    private const CAMPOS_VALIDACAO = [
        'Modelo'            => ['modeloCarro', 'Código do modelo. Consulte GET /integrador/modelos?idMarca={idMarca}.'],
        'Ano de Fabricação' => ['anoFabricacao', 'Ano com 4 dígitos, ex.: 2021.'],
        'Ano Modelo'        => ['anoModelo', 'Ano com 4 dígitos, ex.: 2022.'],
        'Cor'               => ['cor', 'Nome da cor, ex.: Prata.'],
        'Combustível'       => ['combustivel', 'Código numérico do combustível (veja valoresAceitos).'],
        'Kilometragem'      => ['kilometragem', 'Apenas números, ex.: 61353.'],
        'Portas'            => ['portas', 'Número de portas, ex.: 4.'],
        'Motor'             => ['motor', 'Código do motor. Consulte GET /integrador/motor.'],
        'Observações'       => ['observacoes', 'Texto de até 700 caracteres.'],
        'Veiculo zero km'   => ['veiculo_zero_km', 'Use 1 para zero km ou 0 para usado.'],
    ];

    public function create()
    {
        $request = $this->request;
        $idCadastro = $this->getIdCadastro();

        /** @var ApiClient $apiClient */
        $apiClient = $this->getContainer()->get(ApiClient::class);

        // Loja inativa na Seminovos não pode ter anúncios publicados pelo integrador
        if (!$this->isLojaAtiva()) {
            file_put_contents(
                'data/logs/' . date('Y-m-d-') . $idCadastro . '.log',
                json_encode(['bloqueado' => 'loja-inativa', 'post' => $request->getPost()->toArray()]) . "\n",
                FILE_APPEND
            );

            return new JsonModel([
                'status' => 403,
                'detail' => 'Loja inativa na Seminovos. O anúncio não foi publicado.',
            ]);
        }

        $plano = $this->getApiClient()->planosGet([
            'idCadastro' => $idCadastro,
            'tipoCadastro' => 1,
        ], 'anuncios')
                ->getData()[0];

        /**
         * @todo
         * Criar um único lugar para recuperar o idTipo pelo nome
         */
        $tipos = [
            'carro' => 1,
            'caminhao' => 2,
            'moto' => 3,
        ];
        $tipoVeiculo = (int) $this->params()->fromPost('tipoVeiculo', 0);
        if ($tipoVeiculo === 0) {
            $tipoVeiculo = $tipos[strtolower((string) $this->params()->fromPost('tipoVeiculo'))];
        }

        $data = [
            'tipoVeiculo' => $tipoVeiculo,
            'tipoCadastro' => 1,
            'idCadastro' => $idCadastro,
            'troca' => 4,
            'idStatus' => 2,
            'origem' => 'Integrador',
        ];

        $data += $request->getPost()->toArray();
        file_put_contents('data/logs/' . date('Y-m-d-') . $idCadastro . '.log', json_encode($data) . "\n");

        $data['idPlano'] ??= 5;

        // O integrador não possui a opção "chat ativo/inativo", então por padrão
        // o anúncio é publicado com todas as opções de contato ativas (chat, ligação e proposta).
        // Caso o integrador passe esses campos no futuro, os valores enviados são respeitados.
        $data['aceitaChat'] ??= 1;
        $data['aceitaLigacao'] ??= 1;
        $data['aceitaProposta'] ??= 1;

        if ($data['idPlano'] == 5 && $plano['totalBasico'] <= $plano['totalBasicoPublicado']) {
            return new JsonModel(['status' => 405, 'detail' => 'Excedido número de veículos do plano Básico']);
        } elseif ($data['idPlano'] == 2 && $plano['totalTurbo'] <= $plano['totalTurboPublicados']) {
            return new JsonModel(['status' => 405, 'detail' => 'Excedido número de veículos do plano Turbo']);
        } elseif ($data['idPlano'] == 3 && $plano['totalNitro'] <= $plano['totalNitroPublicados']) {
            return new JsonModel(['status' => 405, 'detail' => 'Excedido número de veículos do plano Nitro']);
        }

        if (!isset($data['flagIpva'])) {
            $data['flagIpva'] = 0;
        }

        if (!isset($data['video'])) {
            $data['video'] = '';
        }

        if (isset($data['versao']) && $data['versao'] == '-1') {
            $data['versao'] = '';
        }

        if (isset($data['kilometragem'])) {
            $data['kilometragem'] = str_replace('.', '', (string) $data['kilometragem']);
        }

        if (isset($data['observacoes']) && $data['observacoes']) {
            // Devido ao erro de codificação com alguns carecteres especiais, é truncado para 700
            $data['observacoes'] = substr((string) $data['observacoes'], 0, 700);
        }

        // Se não for passado acessórios, envia "0" para apagar os existentes
        $data['listaAcessorios'] ??= 0;

        $res = $apiClient->veiculosPost($data)->json();

        if ($res['status'] != 200) {
            return $this->respostaErroApi($res, $tipoVeiculo);
        }

        $idVeiculo = $res['data'][0]['idVeiculo'];

        return new JsonModel([
            'status' => 200,
            'detail' => 'Veículo inserido com sucesso!',
            'data' => ['idVeiculo' => $idVeiculo],
        ]);
    }

    public function update()
    {
        $idVeiculo = $this->params('id');

        // So o dono altera o veiculo (fail-open: ver isVeiculoDeOutroCadastro)
        if ($this->isVeiculoDeOutroCadastro($idVeiculo)) {
            return $this->veiculoDeOutroCadastroResponse($idVeiculo, 'veiculo-update');
        }

        parse_str(file_get_contents("php://input"), $_PUT);
        $data = $_PUT;
        $request = $this->request;

        /** @var ApiClient $apiClient */
        $apiClient = $this->getContainer()->get(ApiClient::class);

        // Com a loja inativa na Seminovos, o integrador não pode ativar/reativar anúncios
        // (idStatus 2 = ativo, 9 = reservado — ambos deixam o anúncio visível no site)
        if (
            isset($data['idStatus'])
            && in_array((int) $data['idStatus'], [2, 9], true)
            && !$this->isLojaAtiva()
        ) {
            return new JsonModel([
                'status' => 403,
                'detail' => 'Loja inativa na Seminovos. O anúncio não foi ativado.',
            ]);
        }

        if (!isset($data['flagIpva'])) {
            $data['flagIpva'] = 0;
        }

        if (isset($data['versao']) && $data['versao'] == '-1') {
            $data['versao'] = '';
        }

        if (isset($data['portas']) && $data['portas']) {
            $data['carroPortas'] = $data['portas'];
        }

        if (isset($data['combustivel']) && $data['combustivel']) {
            $data['idCombustivel'] = $data['combustivel'];
        }

        if (isset($data['kilometragem'])) {
            $data['kilometragem'] = str_replace('.', '', $data['kilometragem']);
        }

        if (isset($data['observacoes']) && $data['observacoes']) {
            // Devido ao erro de codificação com alguns carecteres especiais, é truncado para 700
            $data['observacoes'] = mb_substr($data['observacoes'], 0, 700);
        }

        // Se não for passado acessórios, envia "0" para apagar os existentes
        $data['listaAcessorios'] ??= 0;

        $res = $apiClient->veiculosPut($data, $idVeiculo)->json();

        if ($res['status'] != 200) {
            return $this->respostaErroApi($res);
        }

        return new JsonModel([
            'status' => 200,
            'detail' => 'Veículo atualizado com sucesso!',
        ]);
    }

    public function delete()
    {
        $idVeiculo = $this->params('id');

        // So o dono exclui o veiculo (fail-open: ver isVeiculoDeOutroCadastro)
        if ($this->isVeiculoDeOutroCadastro($idVeiculo)) {
            return $this->veiculoDeOutroCadastroResponse($idVeiculo, 'veiculo-delete');
        }

        /** @var Veiculos $veiculosModel */
        $veiculosModel = $this->getContainer()->get(Veiculos::class);

        /** @var VeiculosFotos $veiculosFotosModel */
        $veiculosFotosModel = $this->getContainer()->get(VeiculosFotos::class);

        // Busca os dados das fotos do veiculo
        $dadosVeiculoFotos = $veiculosFotosModel->get($idVeiculo);

        if ($dadosVeiculoFotos) {
            $listaFotos = [];
            foreach ($dadosVeiculoFotos as $key => $dado) {
                $listaFotos[] = $dado['idFoto'];
            }
            // deletar fotos do servidor
            $veiculosFotosModel->delete([
                'listaFotos' => $listaFotos,
            ]);
        }

        // quando o tipoCadastro for 1 (revenda) a API já irá deletar registro das tabelas veiculos, anuncios_veiculos e veiculos_fotos
        $dadosVeiculos = $veiculosModel->delete($idVeiculo);

        if (isset($dadosVeiculos['status']) && $dadosVeiculos['status'] !== 200) {
            return new JsonModel($dadosVeiculos);
        }

        $dataJson = [
            'status' => 200,
            'detail' => $dadosVeiculos['detail'],
        ];

        return new JsonModel($dataJson);
    }

    public function fetch()
    {
        $placa = $this->params()->fromQuery('placa');

        if (empty($placa) || strlen($placa) < 5) {
            return new JsonModel([
                'status' => 401,
                'detail' => 'Falta parâmetro necessário',
            ]);
        }

        /** @var ApiClient $apiClient */
        $apiClient = $this->getContainer()->get(ApiClient::class);

        $res = $apiClient->veiculosGet([
            "ignorarCondicoesBasicas" => 1,
            "flagPlaca" => 1,
        ], $placa, false)->json();


        if (isset($res['data']) && $res['data'] && !$this->isRepasse()) {
            if ($res['data'][0]['idCadastro'] != $this->getIdCadastro()) {
                $res['data'] = [];
            }
        }

        return new JsonModel($res);
    }

    /**
     * Erro devolvido pela API no POST/PUT de veículo.
     *
     * Mantém status, title, type, detail e messages (quem já integra continua lendo igual) e acrescenta:
     * - acentuação corrigida nas mensagens;
     * - o motivo real no detail, para o integrador que só mostra o detail para a loja;
     * - "erros": campo a corrigir, mensagem, dica e, no combustível, os códigos aceitos.
     */
    private function respostaErroApi(array $res, int $tipoVeiculo = 1): JsonModel
    {
        $messages = [];
        foreach ((array) ($res['messages'] ?? []) as $mensagem) {
            $mensagem = $this->corrigirAcentuacao(trim((string) $mensagem));
            if ($mensagem !== '') {
                $messages[] = $mensagem;
            }
        }

        if (!$messages) {
            return new JsonModel($res);
        }

        $erros = [];
        $partesDetail = [];
        foreach ($messages as $mensagem) {
            $erro = ['campo' => null, 'mensagem' => $mensagem];
            $parte = $mensagem;

            foreach (self::CAMPOS_VALIDACAO as $rotulo => [$campo, $dica]) {
                if (!str_starts_with($mensagem, $rotulo . ' ')) {
                    continue;
                }

                $erro['campo'] = $campo;
                $erro['dica'] = $dica;
                $parte .= ' Campo: ' . $campo . '.';

                if ($campo === 'combustivel') {
                    $erro['valoresAceitos'] = $this->combustiveisAceitos($tipoVeiculo);
                    $codigos = array_map(
                        fn ($opcao) => $opcao['codigo'] . ' = ' . $opcao['nome'],
                        $erro['valoresAceitos']
                    );
                    $parte .= ' Códigos aceitos: ' . implode(', ', $codigos) . '.';
                }
                break;
            }

            $erros[] = $erro;
            $partesDetail[] = $parte;
        }

        $res['detail'] = 'Verifique os campos preenchidos: ' . implode(' ', $partesDetail);
        $res['messages'] = $messages;
        $res['erros'] = $erros;

        return new JsonModel($res);
    }

    /**
     * Combustíveis aceitos para o tipo de veículo, na mesma lista do cadastro manual (SelectCombustivel).
     *
     * @return array<int, array{codigo: int, nome: string}>
     */
    private function combustiveisAceitos(int $tipoVeiculo): array
    {
        $tipoVeiculo = in_array($tipoVeiculo, [1, 2, 3], true) ? $tipoVeiculo : 1;
        $opcoes = (new SelectCombustivel())->setCombustivelFromVeiculo($tipoVeiculo)->getValueOptions();

        $lista = [];
        foreach ($opcoes as $codigo => $nome) {
            if ($codigo === '' || !is_numeric($codigo)) {
                continue;
            }
            $nome = preg_replace('/\s+/', ' ', str_replace('(', ' (', (string) $nome));
            $lista[] = ['codigo' => (int) $codigo, 'nome' => trim($nome)];
        }
        usort($lista, fn ($a, $b) => $a['codigo'] <=> $b['codigo']);

        return $lista;
    }

    /**
     * Desfaz texto UTF-8 codificado duas vezes ("CombustÃ­vel" -> "Combustível").
     * Texto já correto passa intacto. Rede de segurança até a correção da API estar no ar.
     */
    private function corrigirAcentuacao(string $texto): string
    {
        if (!preg_match('/[\x{00C2}\x{00C3}][\x{0080}-\x{00BF}]/u', $texto)) {
            return $texto;
        }

        $original = mb_convert_encoding($texto, 'ISO-8859-1', 'UTF-8');

        return mb_check_encoding($original, 'UTF-8') ? $original : $texto;
    }
}
