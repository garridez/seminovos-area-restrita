<?php

namespace AreaRestrita\Controller;

use Laminas\View\Model\JsonModel;
use Laminas\View\Model\ViewModel;
use RuntimeException;

/**
 * Menu "Feed XML": links do estoque da loja para ela publicar em outros portais.
 *
 * O XML é servido pelo site (Site\Service\FeedRevenda, /feed/revenda/...).
 *
 * O token fica na tabela integracao_token com nome "feed-xml" e NUNCA aparece na
 * tela: ele também abriria o /integrador, que publica e exclui anúncios. O link
 * leva só um HMAC do token, que serve apenas para ler o feed.
 *
 * O idCadastro vem SEMPRE da sessão, nunca de formulário ou querystring.
 */
class FeedXmlController extends AbstractActionController
{
    /** Mesmo valor em Site\Service\FeedRevenda (site) */
    public const NOME_TOKEN = 'feed-xml';

    public function indexAction()
    {
        if (!$this->isRevenda()) {
            return $this->redirect()->toRoute('restrito');
        }

        $idCadastro = (int) $this->getCadastro('idCadastro');
        $tokens = $this->tokensDoFeed($idCadastro);
        $token = end($tokens);
        $base = null;

        if ($token) {
            $site = $this->getContainer()->get('Config')['SnBH']['urls']['site'] ?? '';
            $base = rtrim($site ?: 'https://seminovos.com.br', '/')
                . '/feed/revenda/' . $idCadastro . '/' . self::chave($idCadastro, $token['token']);
        }

        return new ViewModel(['base' => $base]);
    }

    /** Cria o link. Se já existia um, o antigo deixa de funcionar. */
    public function gerarAction(): JsonModel
    {
        if (!$this->isRevenda() || !$this->getRequest()->isPost()) {
            return $this->naoAutorizado();
        }

        $idCadastro = (int) $this->getCadastro('idCadastro');
        $antigos = $this->tokensDoFeed($idCadastro);

        $res = $this->getApiClient()->integracaoTokenPost([
            'idCadastro' => $idCadastro,
            'nome' => self::NOME_TOKEN,
        ]);

        if ((int) $res->status !== 200) {
            return new JsonModel(['status' => 500, 'detail' => 'Erro ao gerar o link. Tente novamente.']);
        }

        $this->excluir($antigos);

        return new JsonModel(['status' => 200]);
    }

    public function desativarAction(): JsonModel
    {
        if (!$this->isRevenda() || !$this->getRequest()->isPost()) {
            return $this->naoAutorizado();
        }

        $idCadastro = (int) $this->getCadastro('idCadastro');
        $this->excluir($this->tokensDoFeed($idCadastro));

        if ($this->tokensDoFeed($idCadastro)) {
            return new JsonModel(['status' => 500, 'detail' => 'Erro ao desativar o link. Tente novamente.']);
        }

        return new JsonModel(['status' => 200]);
    }

    /** Mesmo cálculo em Site\Service\FeedRevenda::chave (site) */
    private static function chave(int $idCadastro, string $token): string
    {
        return substr(hash_hmac('sha256', self::NOME_TOKEN . '|' . $idCadastro, $token), 0, 40);
    }

    private function tokensDoFeed(int $idCadastro): array
    {
        $res = $this->getApiClient()->integracaoTokenGet([], (string) $idCadastro, false);

        // Lista vazia por erro da API faria a tela dizer que o link foi desativado
        if ((int) $res->status !== 200) {
            throw new RuntimeException('Erro ao consultar os tokens do feed.');
        }

        $tokens = array_values(array_filter(
            $res->getData() ?: [],
            fn($t) => $t['nome'] === self::NOME_TOKEN && (int) $t['idCadastro'] === $idCadastro
        ));
        usort($tokens, fn($a, $b) => (int) $a['id_token'] <=> (int) $b['id_token']);

        return $tokens;
    }

    private function excluir(array $tokens): void
    {
        foreach ($tokens as $token) {
            $this->getApiClient()->integracaoTokenDelete([], (string) $token['id_token']);
        }
    }

    private function naoAutorizado(): JsonModel
    {
        return new JsonModel(['status' => 403, 'detail' => 'Disponível apenas para revendas.']);
    }
}
