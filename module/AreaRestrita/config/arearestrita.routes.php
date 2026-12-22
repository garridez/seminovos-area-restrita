<?php

use AreaRestrita\Controller as Ctrl;
use Laminas\Mvc\Middleware\PipeSpec;
use Laminas\Router\Http;

return [
    'repasse' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'repasse',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\RepasseController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'anuncio' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/anuncio',
                    'defaults' => [
                        'action' => 'anuncio',
                    ],
                ],
            ],
            'meus-anuncios' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/meus-anuncios',
                    'defaults' => [
                        'action' => 'meus-anuncios',
                    ],
                ],
            ],
            'editar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/:idRepasse/editar',
                    'defaults' => [
                        'action' => 'editar',
                    ],
                ],
            ],
            'deletar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/deletar/:idRepasse',
                    'defaults' => [
                        'action' => 'deletar',
                    ],
                ],
            ],
            'detalhes' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/detalhes/:idRepasse',
                    'defaults' => [
                        'action' => 'detalhes',
                    ],
                ],
            ],
            'license-plate' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/license-plate',
                    'defaults' => [
                        'action' => 'license-plate',
                    ],
                ],
            ],
        ],
    ],
    'rota-exemplo' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'rota-exemplo',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\RotaExemploController::class,
                'action' => 'index',
                'parametro' => 'Valor Padrão do parametro',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'parametro-opcional' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/[:parametro]',
                ],
            ],
            'todas-rotas' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/todas-rotas',
                    'defaults' => [
                        'action' => 'todas-rotas',
                    ],
                ],
            ],
            'sub-rota' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/sub-rota',
                    'defaults' => [
                        'action' => 'sub-rota',
                    ],
                ],
            ],
            'outra-sub-rota' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/outra-sub-rota/:parametro-obrigatorio',
                    'defaults' => [
                        'action' => 'outra-sub-rota',
                    ],
                ],
            ],
            'guia' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/guia',
                    'defaults' => [
                        'action' => 'guia',
                    ],
                ],
            ],
        ],
    ],
    'meus-dados' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'meus-dados',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\MeusDadosController::class,
                'action' => 'index',
            ],
        ],
    ],
    'chat' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'chat',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\ChatController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'chat' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/chat',
                    'defaults' => [
                        'action' => 'chat',
                    ],
                ],
            ],
            'mensagens' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/mensagens',
                    'defaults' => [
                        'action' => 'messages',
                    ],
                ],
                'may_terminate' => true,
                'child_routes' => [
                    'mensagens' => [
                        'type' => Http\Segment::class,
                        'options' => [
                            'route' => '/:idVeiculo',
                            'defaults' => [
                                'action' => 'mensagensVeiculo',
                            ],
                        ],
                    ],
                ],
            ],
            'nao-lidas' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/nao-lidas',
                    'defaults' => [
                        'action' => 'nao-lidas',
                    ],
                ],
            ],
        ],
    ],
    'contrato-revenda' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'contrato-revenda',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\ContratoRevendaController::class,
                'action' => 'index',
            ],
        ],
    ],
    'historico-pagamentos' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'historico-pagamentos',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\HistoricoPagamentosController::class,
                'action' => 'index',
            ],
        ],
    ],
    'fatura-particular' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'fatura/particular/id/:idPagamento',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\FaturaController::class,
                'action' => 'particular',
            ],
        ],
    ],
    'fatura-revenda' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'fatura/revenda/id/:idPagamento',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\FaturaController::class,
                'action' => 'revenda',
            ],
        ],
    ],
    'financeiro' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'financeiro',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\FinanceiroController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'cancelar-recorrencia' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/cancelar-recorrencia',
                    'defaults' => [
                        'action' => 'cancelar-recorrencia',
                    ],
                ],
            ],
            // GET /financeiro/pagamento-status?idPagamento=N -> { pago: bool } (polling do PIX)
            'pagamento-status' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/pagamento-status',
                    'defaults' => [
                        'action' => 'pagamento-status',
                    ],
                ],
            ],
        ],
    ],
    'banners' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'banners',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\BannerController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'cadastrar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/cadastrar',
                    'defaults' => [
                        'action' => 'cadastrar',
                    ],
                ],
            ],
            'salvar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/salvar',
                    'defaults' => [
                        'action' => 'salvar',
                    ],
                ],
            ],
            'excluir' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/excluir',
                    'defaults' => [
                        'action' => 'excluir',
                    ],
                ],
            ],
        ],
    ],
    /*'xml' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'xml',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\XmlController::class,
                'action' => 'index'
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'cadastrar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/dados-veiculos',
                    'defaults' => [
                        'action' => 'dadosVeiculos',
                    ],
                ],
            ],
            'salvar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/salvar',
                    'defaults' => [
                        'action' => 'salvar',
                    ],
                ],
            ],
        ]
    ],*/
    'feed-xml' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'feed-xml',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\FeedXmlController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'gerar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/gerar',
                    'defaults' => [
                        'action' => 'gerar',
                    ],
                ],
            ],
            'desativar' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/desativar',
                    'defaults' => [
                        'action' => 'desativar',
                    ],
                ],
            ],
        ],
    ],
    'integracoes' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'integracoes',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\IntegracoesController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'gerar-token' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/gerar-token',
                    'defaults' => [
                        'action' => 'gerar-token',
                    ],
                ],
            ],
            'excluir-token' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/excluir-token/:idToken',
                    'constraints' => [
                        'idToken' => '[0-9]+',
                    ],
                    'defaults' => [
                        'action' => 'excluir-token',
                    ],
                ],
            ],
            'salvar-webmotors' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/salvar-webmotors',
                    'defaults' => [
                        'action' => 'salvar-webmotors',
                    ],
                ],
            ],
            'excluir-webmotors' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/excluir-webmotors',
                    'defaults' => [
                        'action' => 'excluir-webmotors',
                    ],
                ],
            ],
        ],
    ],
    'meus-veiculos' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'meus-veiculos',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\MeusVeiculosController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'pesquisa' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/pesquisa/:idVeiculo',
                    'defaults' => [
                        'action' => 'pesquisa',
                    ],
                ],
            ],
            'vendido' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/vendido/:idVeiculo',
                    'defaults' => [
                        'action' => 'vendido',
                    ],
                ],
            ],
            'reativar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/reativar/:idVeiculo',
                    'defaults' => [
                        'action' => 'reativar',
                    ],
                ],
            ],
            'renovar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/renovar/:idVeiculo',
                    'defaults' => [
                        'action' => 'reativar',
                    ],
                ],
            ],
            'ativar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/ativar/:idVeiculo',
                    'defaults' => [
                        'action' => 'reativar',
                    ],
                ],
            ],
            'veiculo' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/:idVeiculo',
                    'defaults' => [
                        'action' => 'veiculo',
                    ],
                ],
            ],
            'inativar' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/inativar/:idVeiculo',
                    'defaults' => [
                        'action' => 'inativar',
                    ],
                ],
            ],
            // Toggle "mostrar certificado no anúncio" (?exibir=0|1)
            'exibir-certificado' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/exibir-certificado/:idVeiculo',
                    'defaults' => [
                        'action' => 'exibirCertificado',
                    ],
                ],
            ],
            'excluir' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/excluir/:idVeiculo',
                    'defaults' => [
                        'action' => 'excluir',
                    ],
                ],
            ],
            'propostas' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/propostas/:idVeiculo',
                    'defaults' => [
                        'action' => 'propostas',
                    ],
                ],
            ],
            'qtd-anuncios-menu' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/qtd-anuncios-menu',
                    'defaults' => [
                        'action' => 'qtdAnunciosMenu',
                    ],
                ],
            ],
        ],
    ],
    'meu-site' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'meu-site',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\MeuSiteController::class,
                'action' => 'index',
            ],
        ],
    ],
    'alterar-senha' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'alterar-senha',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\MeusDadosController::class,
                'action' => 'alterar-senha',
            ],
        ],
    ],
    'central-informacoes' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'central-informacoes',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\PagesController::class,
                'action' => 'central-informacoes',
            ],
        ],
    ],
    'painel' => [
        'type' => Http\Literal::class,
        'options' => [
            'route' => 'painel',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\PainelController::class,
                'action' => 'index',
            ],
        ],
        'may_terminate' => true,
        'child_routes' => [
            'detalhes' => [
                'type' => Http\Segment::class,
                'options' => [
                    'route' => '/:idVeiculo',
                    'constraints' => [
                        'idVeiculo' => '[0-9]+',
                    ],
                    'defaults' => [
                        'action' => 'detalhe-anuncio',
                    ],
                ],
                'may_terminate' => true,
                'child_routes' => [
                    'cliques' => [
                        'type' => Http\Segment::class,
                        'options' => [
                            'route' => '/grafico-contagem-diaria/:tipo',
                            'constraints' => [
                                'tipo' => 'acesso|contato|impressao',
                            ],
                            'defaults' => [
                                'action' => 'grafico-contagem-diaria',
                            ],
                        ],
                    ],
                ],
            ],
            'contadorPorMarca' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/contador-por-marca',
                    'defaults' => [
                        'action' => 'contador-por-marca',
                    ],
                ],
            ],
            'contadorPorModelo' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/contador-por-modelo',
                    'defaults' => [
                        'action' => 'contador-por-modelo',
                    ],
                ],
            ],
            'contadorPorCategoria' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/contador-por-categoria',
                    'defaults' => [
                        'action' => 'contador-por-categoria',
                    ],
                ],
            ],
            'tabela-fipe' => [
                'type' => Http\Literal::class,
                'options' => [
                    'route' => '/tabela-fipe',
                    'defaults' => [
                        'action' => 'tabela-fipe',
                    ],
                ],
            ],
        ],
    ],
    'certificados' => [
        'type' => Http\Segment::class,
        'options' => [
            'route' => 'certificados/placa/:placa',
            'defaults' => [
                'controller' => PipeSpec::class,
                'controller_name' => Ctrl\CertificadosController::class,
                'action' => 'index',
            ],
        ],
    ],
];
