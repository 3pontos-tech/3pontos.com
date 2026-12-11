<?php

declare(strict_types=1);

namespace TresPontosTech\Services;

/**
 * 3 Pontos service catalog, grouped by area (source: "Matriz de Produtos Prateleira 2027").
 * The copy follows the "Revisão de copy - LP de Serviços 3 Pontos" spreadsheet.
 */
final class Catalog
{
    /**
     * @return list<array{id: string, sum: string, n: string, name: string, tab: string, color: string, intro: string}>
     */
    public static function areas(): array
    {
        return [
            [
                'id' => 'cat-crescimento',
                'sum' => 'Marketing, atendimento, CRM e retenção.',
                'n' => '01',
                'name' => 'Marketing e relacionamento com clientes',
                'tab' => 'Marketing e clientes',
                'color' => '#c4c4c5',
                'intro' => 'Da atração à retenção: atraia, atenda, converta e mantenha clientes. Cada serviço funciona sozinho ou integrado aos outros.',
            ],
            [
                'id' => 'cat-gestao',
                'sum' => 'Unificador de demandas, intranet e indicadores.',
                'n' => '02',
                'name' => 'Gestão e operação',
                'tab' => 'Gestão e operação',
                'color' => '#b3b3b4',
                'intro' => 'Demandas, projetos, intranet e indicadores em um só lugar, com a IA apontando o que priorizar.',
            ],
            [
                'id' => 'cat-rh',
                'sum' => 'Recrutamento, copiloto e desenvolvimento de pessoas.',
                'n' => '03',
                'name' => 'Serviços de RH',
                'tab' => 'Serviços de RH',
                'color' => '#d2d2d3',
                'intro' => 'Do recrutamento ao desenvolvimento: módulos com IA que acompanham a jornada de candidatos, RH e gestores. Contrate um módulo ou a jornada completa.',
            ],
            [
                'id' => 'cat-digital',
                'sum' => 'Do código ao app no ar.',
                'n' => '04',
                'name' => 'Produtos digitais e apps',
                'tab' => 'Produtos digitais e apps',
                'color' => '#a9a9aa',
                'intro' => 'Da ideia, ou protótipo, ao app publicado nas lojas.',
            ],
            [
                'id' => 'cat-ia',
                'sum' => 'Imersão prática para aplicar IA no negócio.',
                'n' => '05',
                'name' => 'Capacitação em IA',
                'tab' => 'Capacitação em IA',
                'color' => '#bdbdbe',
                'intro' => 'Para líderes e times que querem sair da teoria e aplicar IA no dia a dia do negócio.',
            ],
            [
                'id' => 'cat-publico',
                'sum' => 'Triagem de editais com IA e decisão GO/NO-GO.',
                'n' => '06',
                'name' => 'Licitações e mercado público',
                'tab' => 'Licitações',
                'color' => '#9e9e9f',
                'intro' => 'Triagem de editais com IA e validação humana para decidir onde vale a pena competir.',
            ],
        ];
    }

    /**
     * @return list<array{slug: string, cat: string, num: string, title: string, color: string, short: string, desc: string, model: string, who: string, deliver: string, goal: string, inc: list<array{t: string, d: string}>}>
     */
    public static function services(): array
    {
        return [
            [
                'slug' => 'assistente-de-marketing-com-ia',
                'cat' => 'cat-crescimento',
                'num' => 'M01',
                'title' => 'Assistente de Marketing com IA',
                'color' => '#b0b0b1',
                'short' => 'Posicionamento, conteúdo e campanhas com apoio de IA.',
                'desc' => 'Um assistente que trabalha com o seu marketing desde o posicionamento à campanha no ar. Ele ajuda a definir como a marca se apresenta, produzir conteúdo na voz certa, planejar campanhas e organizar o trabalho com creators. O time ganha ritmo e consistência sem perder a identidade da marca.',
                'model' => 'Sob consulta',
                'who' => 'Empresas que querem ganhar ritmo no marketing',
                'deliver' => 'Posicionamento, conteúdo e campanhas',
                'goal' => 'Dar ao marketing mais consistência e velocidade, do posicionamento da marca às campanhas no ar.',
                'inc' => [
                    [
                        't' => 'Posicionamento',
                        'd' => 'Como a marca se apresenta e se diferencia no mercado.',
                    ],
                    [
                        't' => 'Conteúdo',
                        'd' => 'Produção de conteúdo alinhada à voz da marca.',
                    ],
                    [
                        't' => 'Marca e campanhas',
                        'd' => 'Planejamento e execução de campanhas com apoio da IA.',
                    ],
                    [
                        't' => 'Creators',
                        'd' => 'Apoio no trabalho com creators e parceiros de conteúdo.',
                    ],
                ],
            ],
            [
                'slug' => 'ponte',
                'cat' => 'cat-crescimento',
                'num' => 'T01',
                'title' => 'Ponte',
                'color' => '#d6d6d7',
                'short' => 'Atendimento e automação com IA no WhatsApp.',
                'desc' => 'A Ponte liga sua empresa aos clientes pelo canal que eles mais usam. Com IA e automações no WhatsApp, ela responde dúvidas, encaminha pedidos e resolve demandas recorrentes. O time fica livre para os atendimentos que precisam de uma pessoa.',
                'model' => 'Sob consulta',
                'who' => 'Empresas que atendem clientes pelo WhatsApp',
                'deliver' => 'Atendimento com IA no WhatsApp',
                'goal' => 'Responder mais rápido e com qualidade, automatizando o atendimento no WhatsApp.',
                'inc' => [
                    [
                        't' => 'Atendimento com IA',
                        'd' => 'Respostas rápidas e contextualizadas para os clientes.',
                    ],
                    [
                        't' => 'Automação',
                        'd' => 'Fluxos que resolvem pedidos recorrentes sozinhos.',
                    ],
                    [
                        't' => 'WhatsApp',
                        'd' => 'Tudo acontece no canal que o cliente já usa.',
                    ],
                ],
            ],
            [
                'slug' => 'trama',
                'cat' => 'cat-crescimento',
                'num' => 'T02',
                'title' => 'Trama',
                'color' => '#a5a5a6',
                'short' => 'CRM com histórico, funil e carteira de clientes.',
                'desc' => 'A Trama organiza o relacionamento comercial em um CRM feito para o seu processo. O histórico de cada cliente fica registrado, o funil mostra em que etapa está cada oportunidade e a carteira deixa claro quem cuida de quem. Nenhum contato se perde no caminho.',
                'model' => 'Sob consulta',
                'who' => 'Times comerciais e de relacionamento',
                'deliver' => 'CRM com funil e carteira organizados',
                'goal' => 'Ter o relacionamento com cada cliente registrado e o funil de vendas sob controle.',
                'inc' => [
                    [
                        't' => 'CRM',
                        'd' => 'Os dados de clientes e oportunidades em um só lugar.',
                    ],
                    [
                        't' => 'Histórico',
                        'd' => 'Cada interação com o cliente registrada.',
                    ],
                    [
                        't' => 'Funil',
                        'd' => 'As oportunidades organizadas por etapa de venda.',
                    ],
                    [
                        't' => 'Carteira',
                        'd' => 'A gestão dos clientes de cada responsável.',
                    ],
                ],
            ],
            [
                'slug' => 'sinergia',
                'cat' => 'cat-crescimento',
                'num' => 'T03',
                'title' => 'Sinergia',
                'color' => '#bcbcbd',
                'short' => 'Contratos, Customer Success e retenção.',
                'desc' => 'A Sinergia cuida do que vem depois da venda. Ela organiza o ciclo de vida dos contratos (CLM), da assinatura à renovação, e apoia o time de Customer Success no acompanhamento de cada cliente. Também ajuda a identificar sinais de risco antes que virem cancelamento.',
                'model' => 'Sob consulta',
                'who' => 'Empresas com clientes recorrentes',
                'deliver' => 'Contratos e retenção sob controle',
                'goal' => 'Manter os clientes por mais tempo, com contratos organizados e um acompanhamento próximo.',
                'inc' => [
                    [
                        't' => 'CLM',
                        'd' => 'O ciclo de vida dos contratos, da assinatura à renovação.',
                    ],
                    [
                        't' => 'Customer Success',
                        'd' => 'Acompanhamento próximo para o cliente ter resultado.',
                    ],
                    [
                        't' => 'Retenção',
                        'd' => 'Sinais de risco identificados antes do cancelamento.',
                    ],
                ],
            ],
            [
                'slug' => 'painel-de-gestao-com-ia',
                'cat' => 'cat-gestao',
                'num' => 'M02',
                'title' => 'Painel de Gestão com IA',
                'color' => '#c6c6c7',
                'short' => 'Reportes, prioridades, gargalos e indicadores num só painel.',
                'desc' => 'Reúne reportes, prioridades, gargalos e indicadores em um lugar só, com a IA destacando o que pede atenção primeiro. Começa por Marketing e Comercial, para os gestores enxergarem o andamento das áreas e decidirem com base em dados, não em planilhas soltas.',
                'model' => 'Sob consulta',
                'who' => 'Gestores de Marketing e Comercial',
                'deliver' => 'Painel com reportes e indicadores',
                'goal' => 'Dar uma visão clara do que está acontecendo e do que priorizar, começando por Marketing e Comercial.',
                'inc' => [
                    [
                        't' => 'Reportes',
                        'd' => 'Acompanhamento do andamento das áreas em um só lugar.',
                    ],
                    [
                        't' => 'Prioridades',
                        'd' => 'O que precisa de atenção primeiro, de forma visível.',
                    ],
                    [
                        't' => 'Gargalos',
                        'd' => 'Onde o trabalho trava e o que está atrasando a operação.',
                    ],
                    [
                        't' => 'Indicadores',
                        'd' => 'Os números de Marketing e Comercial sempre atualizados.',
                    ],
                ],
            ],
            [
                'slug' => 'nexo',
                'cat' => 'cat-gestao',
                'num' => 'T05',
                'title' => 'Nexo',
                'color' => '#dadadb',
                'short' => 'Gestão online, intranet e painéis por área.',
                'desc' => 'O Nexo junta a gestão do trabalho e a comunicação interna em uma só plataforma. Tarefas e projetos ficam online, cada área acessa o que é seu e os painéis mostram o andamento de tudo. É a alternativa às várias ferramentas soltas de gestão de tarefas.',
                'model' => 'Sob consulta',
                'who' => 'Empresas com várias áreas e projetos em paralelo',
                'deliver' => 'Plataforma de gestão e intranet',
                'goal' => 'Concentrar o trabalho da empresa em um só lugar, com acesso por área e visão clara do andamento.',
                'inc' => [
                    [
                        't' => 'Gestão online',
                        'd' => 'Tarefas, projetos e responsáveis organizados em um só lugar.',
                    ],
                    [
                        't' => 'Intranet',
                        'd' => 'Comunicação interna e documentos ao alcance de todos.',
                    ],
                    [
                        't' => 'Acesso por área',
                        'd' => 'Cada time vê e edita o que é seu.',
                    ],
                    [
                        't' => 'Painéis',
                        'd' => 'O andamento da operação em tempo real.',
                    ],
                ],
            ],
            [
                'slug' => 'plataforma-de-gestao-de-demandas',
                'cat' => 'cat-gestao',
                'num' => 'RH03',
                'title' => 'Plataforma de Gestão de Demandas',
                'color' => '#a0a0a1',
                'short' => 'Demandas, projetos e processos organizados.',
                'desc' => 'Uma plataforma própria para receber, organizar e acompanhar as demandas internas. Projetos e processos ganham fluxo definido, responsáveis e prazos, e ninguém precisa procurar em e-mails e mensagens o que foi pedido.',
                'model' => 'Sob consulta',
                'who' => 'Áreas que recebem muitas demandas internas',
                'deliver' => 'Fluxo de demandas e projetos',
                'goal' => 'Tirar as demandas de canais dispersos e dar a cada pedido um fluxo, um responsável e um prazo.',
                'inc' => [
                    [
                        't' => 'Demandas',
                        'd' => 'Entrada única para tudo o que é pedido à área.',
                    ],
                    [
                        't' => 'Projetos',
                        'd' => 'Etapas, responsáveis e prazos visíveis.',
                    ],
                    [
                        't' => 'Processos',
                        'd' => 'Fluxos padronizados para o que se repete.',
                    ],
                ],
            ],
            [
                'slug' => 'assistente-de-res-com-ia',
                'cat' => 'cat-rh',
                'num' => 'RH01',
                'title' => 'Assistente de R&S com IA',
                'color' => '#cfcfd0',
                'short' => 'Triagem e entrevistas pelo WhatsApp, com evidências.',
                'desc' => 'O assistente faz a triagem de candidatos e conduz as primeiras entrevistas pelo WhatsApp. Cada etapa gera evidências registradas, para o RH decidir rápido e com base no que o candidato respondeu, sem horas de triagem manual.',
                'model' => 'Sob consulta',
                'who' => 'Times de RH e recrutamento',
                'deliver' => 'Triagem e entrevistas com evidências',
                'goal' => 'Reduzir o tempo de triagem e chegar à entrevista com o gestor já com os melhores candidatos.',
                'inc' => [
                    [
                        't' => 'Triagem com IA',
                        'd' => 'Candidatos avaliados conforme os requisitos da vaga.',
                    ],
                    [
                        't' => 'Entrevistas no WhatsApp',
                        'd' => 'Primeiras conversas no canal que o candidato já usa.',
                    ],
                    [
                        't' => 'Evidências',
                        'd' => 'Respostas e critérios registrados para cada decisão.',
                    ],
                ],
            ],
            [
                'slug' => 'area-do-gestor-com-ia',
                'cat' => 'cat-rh',
                'num' => 'RH02',
                'title' => 'Área do Gestor com IA',
                'color' => '#b6b6b7',
                'short' => 'Análise e validação de candidatos pelo gestor.',
                'desc' => 'Um espaço para o gestor da vaga analisar os candidatos pré-selecionados, com a IA resumindo o perfil de cada um. A decisão continua humana, e as devolutivas aos candidatos saem organizadas e no prazo.',
                'model' => 'Sob consulta',
                'who' => 'Gestores que contratam',
                'deliver' => 'Validação de candidatos e devolutivas',
                'goal' => 'Dar ao gestor o que ele precisa para decidir, e a cada candidato uma resposta.',
                'inc' => [
                    [
                        't' => 'Análise',
                        'd' => 'Resumo do perfil e das evidências de cada candidato.',
                    ],
                    [
                        't' => 'Validação humana',
                        'd' => 'O gestor aprova, recusa ou pede nova etapa.',
                    ],
                    [
                        't' => 'Devolutivas',
                        'd' => 'Respostas aos candidatos organizadas e no prazo.',
                    ],
                ],
            ],
            [
                'slug' => 'copiloto-de-rh',
                'cat' => 'cat-rh',
                'num' => 'RH04',
                'title' => 'Copiloto de RH',
                'color' => '#e0e0e1',
                'short' => 'Assistente que conhece as políticas e metodologias da empresa.',
                'desc' => 'Um assistente treinado nas políticas, metodologias e rotinas da sua empresa. Colaboradores e RH tiram dúvidas na hora e encontram o que precisam sem abrir chamado ou procurar em documentos.',
                'model' => 'Sob consulta',
                'who' => 'RH e colaboradores',
                'deliver' => 'Assistente contextualizado na empresa',
                'goal' => 'Tornar o conhecimento de RH acessível a qualquer hora, liberando o time para o que é estratégico.',
                'inc' => [
                    [
                        't' => 'Políticas',
                        'd' => 'Respostas com base nas regras da sua empresa.',
                    ],
                    [
                        't' => 'Metodologias',
                        'd' => 'Os métodos de RH aplicados de forma consistente.',
                    ],
                    [
                        't' => 'Rotinas',
                        'd' => 'Apoio nas tarefas do dia a dia do RH.',
                    ],
                ],
            ],
            [
                'slug' => 'dho-digital',
                'cat' => 'cat-rh',
                'num' => 'RH05',
                'title' => 'DHO Digital',
                'color' => '#a8a8a9',
                'short' => 'Onboarding, liderança, competências e desempenho.',
                'desc' => 'O desenvolvimento humano e organizacional em formato digital. Do onboarding de quem chega ao desenvolvimento de líderes, passando pelo mapa de competências e pela avaliação de desempenho, tudo acompanhado em um só lugar.',
                'model' => 'Sob consulta',
                'who' => 'Empresas que querem desenvolver pessoas',
                'deliver' => 'Jornada de desenvolvimento digital',
                'goal' => 'Desenvolver pessoas de forma contínua e mensurável, do primeiro dia à liderança.',
                'inc' => [
                    [
                        't' => 'Onboarding',
                        'd' => 'A chegada de novos colaboradores estruturada.',
                    ],
                    [
                        't' => 'Liderança',
                        'd' => 'Trilhas de desenvolvimento para líderes.',
                    ],
                    [
                        't' => 'Competências',
                        'd' => 'O mapa do que cada função precisa.',
                    ],
                    [
                        't' => 'Desempenho',
                        'd' => 'Avaliações e acompanhamento ao longo do ano.',
                    ],
                ],
            ],
            [
                'slug' => 'central-de-carreira',
                'cat' => 'cat-rh',
                'num' => 'RH06',
                'title' => 'Central de Carreira',
                'color' => '#c1c1c2',
                'short' => 'Página de vagas e ATS modular para candidato, RH e gestor.',
                'desc' => 'Uma página de carreiras com as suas vagas e um ATS modular que conecta candidato, RH e gestor na mesma jornada. Comece pelos módulos de que precisa agora e evolua até o processo completo de recrutamento.',
                'model' => 'Modular ou completo',
                'who' => 'Empresas com recrutamento frequente',
                'deliver' => 'Página de vagas e ATS',
                'goal' => 'Unir toda a jornada de recrutamento, da vaga publicada à contratação, em um só fluxo.',
                'inc' => [
                    [
                        't' => 'Página de vagas',
                        'd' => 'Suas vagas publicadas com a identidade da empresa.',
                    ],
                    [
                        't' => 'Candidato',
                        'd' => 'Inscrição e acompanhamento simples do processo.',
                    ],
                    [
                        't' => 'RH',
                        'd' => 'Gestão das vagas e das etapas de seleção.',
                    ],
                    [
                        't' => 'Gestor',
                        'd' => 'Participação direta nas decisões da vaga.',
                    ],
                ],
            ],
            [
                'slug' => 'app-ready',
                'cat' => 'cat-digital',
                'num' => 'P01',
                'title' => 'App Ready',
                'color' => '#d3d3d4',
                'short' => 'Seu MVP modular, construído junto com você.',
                'desc' => 'Para quem tem uma ideia de app e um orçamento enxuto. O App Ready entrega um MVP modular, construído junto com você, com módulos adicionais quando fizer sentido e sustentação depois do lançamento.',
                'model' => 'Setup + mensalidade',
                'who' => 'Empreendedores e empresas com uma ideia de app',
                'deliver' => 'MVP modular publicado',
                'goal' => 'Tirar o app do papel com investimento acessível e crescer por módulos.',
                'inc' => [
                    [
                        't' => 'MVP modular',
                        'd' => 'O essencial do app, pronto para os primeiros usuários.',
                    ],
                    [
                        't' => 'Done With You',
                        'd' => 'Construção feita junto com você, etapa a etapa.',
                    ],
                    [
                        't' => 'Adicionais',
                        'd' => 'Módulos extras conforme o app evolui.',
                    ],
                    [
                        't' => 'Sustentação',
                        'd' => 'Manutenção e suporte depois do lançamento.',
                    ],
                ],
            ],
            [
                'slug' => 'app-launch',
                'cat' => 'cat-digital',
                'num' => 'P02',
                'title' => 'App Launch',
                'color' => '#acacad',
                'short' => 'Do protótipo feito com IA ao app publicado.',
                'desc' => 'Para quem já criou um protótipo com ferramentas de IA e não sabe como colocá-lo no ar. Fazemos o diagnóstico, adequamos o que for preciso e publicamos. Se o projeto pedir mais, indicamos o caminho certo.',
                'model' => 'Por etapa',
                'who' => 'Quem tem um protótipo criado com IA',
                'deliver' => 'Diagnóstico, adequação e publicação',
                'goal' => 'Transformar um protótipo em um app publicado, seguro e sustentável.',
                'inc' => [
                    [
                        't' => 'Diagnóstico',
                        'd' => 'Avaliação do protótipo e do que falta para publicar.',
                    ],
                    [
                        't' => 'Adequação',
                        'd' => 'Ajustes de código, segurança e estrutura.',
                    ],
                    [
                        't' => 'Publicação',
                        'd' => 'O app no ar e pronto para os usuários.',
                    ],
                ],
            ],
            [
                'slug' => 'imersao-de-ia-aplicada-aos-negocios',
                'cat' => 'cat-ia',
                'num' => 'M03',
                'title' => 'Imersão de IA Aplicada aos Negócios',
                'color' => '#9b9b9c',
                'short' => 'Imersão ao vivo para levar a IA para a prática do negócio.',
                'desc' => 'Uma imersão ao vivo para líderes e times que querem usar IA de verdade no dia a dia. Cada participante trabalha um caso de uso da própria empresa e sai com um plano de teste pronto para aplicar. Depois, trilhas futuras dão continuidade ao aprendizado.',
                'model' => 'Turma ou in company',
                'who' => 'Líderes e times que querem aplicar IA',
                'deliver' => 'Caso de uso e plano de teste',
                'goal' => 'Sair da teoria: terminar a imersão com um caso de uso real e um plano para testá-lo na empresa.',
                'inc' => [
                    [
                        't' => 'Imersão ao vivo',
                        'd' => 'Encontro prático, com exemplos do dia a dia dos negócios.',
                    ],
                    [
                        't' => 'Caso de uso',
                        'd' => 'Um problema real da sua empresa escolhido para aplicar IA.',
                    ],
                    [
                        't' => 'Plano de teste',
                        'd' => 'Os próximos passos para validar o caso de uso na prática.',
                    ],
                    [
                        't' => 'Trilhas futuras',
                        'd' => 'Caminhos para continuar aprendendo depois da imersão.',
                    ],
                ],
            ],
            [
                'slug' => 'radar-de-licitacoes',
                'cat' => 'cat-publico',
                'num' => 'T04',
                'title' => 'Radar de Licitações',
                'color' => '#c9c9ca',
                'short' => 'Triagem de editais com IA e decisão GO/NO-GO.',
                'desc' => 'O Radar analisa os editais captados com quatro agentes de IA, cada um olhando um aspecto da licitação. O resultado é uma recomendação GO/NO-GO com as evidências do edital, sempre validada por uma pessoa antes da decisão.',
                'model' => 'Sob consulta',
                'who' => 'Empresas que vendem para o setor público',
                'deliver' => 'Recomendação GO/NO-GO com evidências',
                'goal' => 'Gastar tempo só com os editais que valem a pena e decidir com segurança.',
                'inc' => [
                    [
                        't' => 'Quatro agentes de IA',
                        'd' => 'Cada agente analisa um aspecto do edital.',
                    ],
                    [
                        't' => 'GO/NO-GO',
                        'd' => 'Recomendação clara de participar ou não.',
                    ],
                    [
                        't' => 'Evidências',
                        'd' => 'Os trechos do edital que sustentam a recomendação.',
                    ],
                    [
                        't' => 'Validação humana',
                        'd' => 'Uma pessoa confirma antes da decisão final.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{slug: string, cat: string, num: string, title: string, color: string, short: string, desc: string, model: string, who: string, deliver: string, goal: string, inc: list<array{t: string, d: string}>}|null
     */
    public static function findService(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /**
     * @return list<array{n: string, t: string, dur: string, d: string, out: string, items: list<array{x: string}>}>
     */
    public static function steps(): array
    {
        return [
            [
                'n' => '01',
                't' => 'Conversa inicial',
                'dur' => '30 min',
                'd' => 'Entendemos o seu desafio, o momento da empresa e o que é sucesso para você.',
                'out' => 'Próximos passos definidos',
                'items' => [
                    [
                        'x' => 'Entendimento do desafio e do contexto do negócio',
                    ],
                    [
                        'x' => 'Definição do que é sucesso para você',
                    ],
                    [
                        'x' => 'Indicação dos serviços com mais impacto',
                    ],
                ],
            ],
            [
                'n' => '02',
                't' => 'Diagnóstico',
                'dur' => '',
                'd' => 'Analisamos processos, sistemas e dados para definir escopo e prioridades.',
                'out' => 'Relatório de diagnóstico',
                'items' => [
                    [
                        'x' => 'Análise de processos, sistemas e dados',
                    ],
                    [
                        'x' => 'Mapa de oportunidades e riscos',
                    ],
                    [
                        'x' => 'Prioridades por impacto e esforço',
                    ],
                ],
            ],
            [
                'n' => '03',
                't' => 'Proposta',
                'dur' => '',
                'd' => 'Um plano claro, com etapas, prazos, entregas e investimento.',
                'out' => 'Proposta detalhada',
                'items' => [
                    [
                        'x' => 'Escopo e etapas do projeto',
                    ],
                    [
                        'x' => 'Cronograma e entregas',
                    ],
                    [
                        'x' => 'Investimento e modelo de contratação',
                    ],
                ],
            ],
            [
                'n' => '04',
                't' => 'Execução e acompanhamento',
                'dur' => 'Conforme o projeto',
                'd' => 'Time dedicado, relatórios periódicos e ajustes de rota com base em indicadores.',
                'out' => 'Resultados medidos',
                'items' => [
                    [
                        'x' => 'Time dedicado e ponto de contato',
                    ],
                    [
                        'x' => 'Reuniões e relatórios periódicos',
                    ],
                    [
                        'x' => 'Ajustes de rota guiados por indicadores',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<array{q: string, a: string}>
     */
    public static function faq(): array
    {
        return [
            [
                'q' => 'Como sei qual serviço é o ideal para minha empresa?',
                'a' => 'Na conversa inicial entendemos o seu desafio e indicamos o serviço, ou a combinação de serviços, que faz mais sentido para o momento da empresa.',
            ],
            [
                'q' => 'Posso contratar serviços de áreas diferentes?',
                'a' => 'Sim. Os serviços se complementam, como a Trama e a Sinergia no relacionamento com clientes ou os módulos de RH entre si, e montamos um único plano para eles.',
            ],
            [
                'q' => 'Quanto tempo leva para começar?',
                'a' => 'Depende do serviço e do escopo. O prazo de início é confirmado na proposta, depois do diagnóstico.',
            ],
            [
                'q' => 'Como funciona a contratação e o pagamento?',
                'a' => 'Após o diagnóstico enviamos uma proposta com etapas, entregas e investimento. O modelo pode ser por projeto, por módulo ou mensalidade, conforme o serviço.',
            ],
            [
                'q' => 'Como acompanho o andamento do trabalho?',
                'a' => 'Você tem um ponto de contato dedicado, reuniões de acompanhamento e relatórios periódicos com o que foi entregue e os próximos passos.',
            ],
        ];
    }
}
