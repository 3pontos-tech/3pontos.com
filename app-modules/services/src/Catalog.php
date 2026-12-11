<?php

declare(strict_types=1);

namespace TresPontosTech\Services;

use TresPontosTech\Services\Data\AreaData;
use TresPontosTech\Services\Data\FaqEntryData;
use TresPontosTech\Services\Data\IncludedItemData;
use TresPontosTech\Services\Data\ServiceData;
use TresPontosTech\Services\Data\StepData;

/**
 * 3 Pontos service catalog, grouped by area (source: "Matriz de Produtos Prateleira 2027").
 * The copy follows the "Revisão de copy - LP de Serviços 3 Pontos" spreadsheet.
 */
final class Catalog
{
    /**
     * @return list<AreaData>
     */
    public static function areas(): array
    {
        return [
            new AreaData(
                id: 'marketing',
                number: '01',
                name: 'Marketing e relacionamento com clientes',
                shortName: 'Marketing e clientes',
                summary: 'Marketing, atendimento, CRM e retenção.',
                intro: 'Da atração à retenção: atraia, atenda, converta e mantenha clientes. Cada serviço funciona sozinho ou integrado aos outros.',
                color: '#c4c4c5',
            ),
            new AreaData(
                id: 'operations',
                number: '02',
                name: 'Gestão e operação',
                shortName: 'Gestão e operação',
                summary: 'Unificador de demandas, intranet e indicadores.',
                intro: 'Demandas, projetos, intranet e indicadores em um só lugar, com a IA apontando o que priorizar.',
                color: '#b3b3b4',
            ),
            new AreaData(
                id: 'hr',
                number: '03',
                name: 'Serviços de RH',
                shortName: 'Serviços de RH',
                summary: 'Recrutamento, copiloto e desenvolvimento de pessoas.',
                intro: 'Do recrutamento ao desenvolvimento: módulos com IA que acompanham a jornada de candidatos, RH e gestores. Contrate um módulo ou a jornada completa.',
                color: '#d2d2d3',
            ),
            new AreaData(
                id: 'digital-products',
                number: '04',
                name: 'Produtos digitais e apps',
                shortName: 'Produtos digitais e apps',
                summary: 'Do código ao app no ar.',
                intro: 'Da ideia, ou protótipo, ao app publicado nas lojas.',
                color: '#a9a9aa',
            ),
            new AreaData(
                id: 'ai-training',
                number: '05',
                name: 'Capacitação em IA',
                shortName: 'Capacitação em IA',
                summary: 'Imersão prática para aplicar IA no negócio.',
                intro: 'Para líderes e times que querem sair da teoria e aplicar IA no dia a dia do negócio.',
                color: '#bdbdbe',
            ),
            new AreaData(
                id: 'public-sector',
                number: '06',
                name: 'Licitações e mercado público',
                shortName: 'Licitações',
                summary: 'Triagem de editais com IA e decisão GO/NO-GO.',
                intro: 'Triagem de editais com IA e validação humana para decidir onde vale a pena competir.',
                color: '#9e9e9f',
            ),
        ];
    }

    /**
     * @return list<ServiceData>
     */
    public static function services(): array
    {
        return [
            new ServiceData(
                slug: 'assistente-de-marketing-com-ia',
                areaId: 'marketing',
                code: 'M01',
                title: 'Assistente de Marketing com IA',
                summary: 'Posicionamento, conteúdo e campanhas com apoio de IA.',
                description: 'Um assistente que trabalha com o seu marketing desde o posicionamento à campanha no ar. Ele ajuda a definir como a marca se apresenta, produzir conteúdo na voz certa, planejar campanhas e organizar o trabalho com creators. O time ganha ritmo e consistência sem perder a identidade da marca.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas que querem ganhar ritmo no marketing',
                deliverable: 'Posicionamento, conteúdo e campanhas',
                goal: 'Dar ao marketing mais consistência e velocidade, do posicionamento da marca às campanhas no ar.',
                color: '#b0b0b1',
                included: [
                    new IncludedItemData(
                        title: 'Posicionamento',
                        description: 'Como a marca se apresenta e se diferencia no mercado.',
                    ),
                    new IncludedItemData(
                        title: 'Conteúdo',
                        description: 'Produção de conteúdo alinhada à voz da marca.',
                    ),
                    new IncludedItemData(
                        title: 'Marca e campanhas',
                        description: 'Planejamento e execução de campanhas com apoio da IA.',
                    ),
                    new IncludedItemData(
                        title: 'Creators',
                        description: 'Apoio no trabalho com creators e parceiros de conteúdo.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'ponte',
                areaId: 'marketing',
                code: 'T01',
                title: 'Ponte',
                summary: 'Atendimento e automação com IA no WhatsApp.',
                description: 'A Ponte liga sua empresa aos clientes pelo canal que eles mais usam. Com IA e automações no WhatsApp, ela responde dúvidas, encaminha pedidos e resolve demandas recorrentes. O time fica livre para os atendimentos que precisam de uma pessoa.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas que atendem clientes pelo WhatsApp',
                deliverable: 'Atendimento com IA no WhatsApp',
                goal: 'Responder mais rápido e com qualidade, automatizando o atendimento no WhatsApp.',
                color: '#d6d6d7',
                included: [
                    new IncludedItemData(
                        title: 'Atendimento com IA',
                        description: 'Respostas rápidas e contextualizadas para os clientes.',
                    ),
                    new IncludedItemData(
                        title: 'Automação',
                        description: 'Fluxos que resolvem pedidos recorrentes sozinhos.',
                    ),
                    new IncludedItemData(
                        title: 'WhatsApp',
                        description: 'Tudo acontece no canal que o cliente já usa.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'trama',
                areaId: 'marketing',
                code: 'T02',
                title: 'Trama',
                summary: 'CRM com histórico, funil e carteira de clientes.',
                description: 'A Trama organiza o relacionamento comercial em um CRM feito para o seu processo. O histórico de cada cliente fica registrado, o funil mostra em que etapa está cada oportunidade e a carteira deixa claro quem cuida de quem. Nenhum contato se perde no caminho.',
                engagementModel: 'Sob consulta',
                audience: 'Times comerciais e de relacionamento',
                deliverable: 'CRM com funil e carteira organizados',
                goal: 'Ter o relacionamento com cada cliente registrado e o funil de vendas sob controle.',
                color: '#a5a5a6',
                included: [
                    new IncludedItemData(
                        title: 'CRM',
                        description: 'Os dados de clientes e oportunidades em um só lugar.',
                    ),
                    new IncludedItemData(
                        title: 'Histórico',
                        description: 'Cada interação com o cliente registrada.',
                    ),
                    new IncludedItemData(
                        title: 'Funil',
                        description: 'As oportunidades organizadas por etapa de venda.',
                    ),
                    new IncludedItemData(
                        title: 'Carteira',
                        description: 'A gestão dos clientes de cada responsável.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'sinergia',
                areaId: 'marketing',
                code: 'T03',
                title: 'Sinergia',
                summary: 'Contratos, Customer Success e retenção.',
                description: 'A Sinergia cuida do que vem depois da venda. Ela organiza o ciclo de vida dos contratos (CLM), da assinatura à renovação, e apoia o time de Customer Success no acompanhamento de cada cliente. Também ajuda a identificar sinais de risco antes que virem cancelamento.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas com clientes recorrentes',
                deliverable: 'Contratos e retenção sob controle',
                goal: 'Manter os clientes por mais tempo, com contratos organizados e um acompanhamento próximo.',
                color: '#bcbcbd',
                included: [
                    new IncludedItemData(
                        title: 'CLM',
                        description: 'O ciclo de vida dos contratos, da assinatura à renovação.',
                    ),
                    new IncludedItemData(
                        title: 'Customer Success',
                        description: 'Acompanhamento próximo para o cliente ter resultado.',
                    ),
                    new IncludedItemData(
                        title: 'Retenção',
                        description: 'Sinais de risco identificados antes do cancelamento.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'painel-de-gestao-com-ia',
                areaId: 'operations',
                code: 'M02',
                title: 'Painel de Gestão com IA',
                summary: 'Reportes, prioridades, gargalos e indicadores num só painel.',
                description: 'Reúne reportes, prioridades, gargalos e indicadores em um lugar só, com a IA destacando o que pede atenção primeiro. Começa por Marketing e Comercial, para os gestores enxergarem o andamento das áreas e decidirem com base em dados, não em planilhas soltas.',
                engagementModel: 'Sob consulta',
                audience: 'Gestores de Marketing e Comercial',
                deliverable: 'Painel com reportes e indicadores',
                goal: 'Dar uma visão clara do que está acontecendo e do que priorizar, começando por Marketing e Comercial.',
                color: '#c6c6c7',
                included: [
                    new IncludedItemData(
                        title: 'Reportes',
                        description: 'Acompanhamento do andamento das áreas em um só lugar.',
                    ),
                    new IncludedItemData(
                        title: 'Prioridades',
                        description: 'O que precisa de atenção primeiro, de forma visível.',
                    ),
                    new IncludedItemData(
                        title: 'Gargalos',
                        description: 'Onde o trabalho trava e o que está atrasando a operação.',
                    ),
                    new IncludedItemData(
                        title: 'Indicadores',
                        description: 'Os números de Marketing e Comercial sempre atualizados.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'nexo',
                areaId: 'operations',
                code: 'T05',
                title: 'Nexo',
                summary: 'Gestão online, intranet e painéis por área.',
                description: 'O Nexo junta a gestão do trabalho e a comunicação interna em uma só plataforma. Tarefas e projetos ficam online, cada área acessa o que é seu e os painéis mostram o andamento de tudo. É a alternativa às várias ferramentas soltas de gestão de tarefas.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas com várias áreas e projetos em paralelo',
                deliverable: 'Plataforma de gestão e intranet',
                goal: 'Concentrar o trabalho da empresa em um só lugar, com acesso por área e visão clara do andamento.',
                color: '#dadadb',
                included: [
                    new IncludedItemData(
                        title: 'Gestão online',
                        description: 'Tarefas, projetos e responsáveis organizados em um só lugar.',
                    ),
                    new IncludedItemData(
                        title: 'Intranet',
                        description: 'Comunicação interna e documentos ao alcance de todos.',
                    ),
                    new IncludedItemData(
                        title: 'Acesso por área',
                        description: 'Cada time vê e edita o que é seu.',
                    ),
                    new IncludedItemData(
                        title: 'Painéis',
                        description: 'O andamento da operação em tempo real.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'plataforma-de-gestao-de-demandas',
                areaId: 'operations',
                code: 'RH03',
                title: 'Plataforma de Gestão de Demandas',
                summary: 'Demandas, projetos e processos organizados.',
                description: 'Uma plataforma própria para receber, organizar e acompanhar as demandas internas. Projetos e processos ganham fluxo definido, responsáveis e prazos, e ninguém precisa procurar em e-mails e mensagens o que foi pedido.',
                engagementModel: 'Sob consulta',
                audience: 'Áreas que recebem muitas demandas internas',
                deliverable: 'Fluxo de demandas e projetos',
                goal: 'Tirar as demandas de canais dispersos e dar a cada pedido um fluxo, um responsável e um prazo.',
                color: '#a0a0a1',
                included: [
                    new IncludedItemData(
                        title: 'Demandas',
                        description: 'Entrada única para tudo o que é pedido à área.',
                    ),
                    new IncludedItemData(
                        title: 'Projetos',
                        description: 'Etapas, responsáveis e prazos visíveis.',
                    ),
                    new IncludedItemData(
                        title: 'Processos',
                        description: 'Fluxos padronizados para o que se repete.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'assistente-de-res-com-ia',
                areaId: 'hr',
                code: 'RH01',
                title: 'Assistente de R&S com IA',
                summary: 'Triagem e entrevistas pelo WhatsApp, com evidências.',
                description: 'O assistente faz a triagem de candidatos e conduz as primeiras entrevistas pelo WhatsApp. Cada etapa gera evidências registradas, para o RH decidir rápido e com base no que o candidato respondeu, sem horas de triagem manual.',
                engagementModel: 'Sob consulta',
                audience: 'Times de RH e recrutamento',
                deliverable: 'Triagem e entrevistas com evidências',
                goal: 'Reduzir o tempo de triagem e chegar à entrevista com o gestor já com os melhores candidatos.',
                color: '#cfcfd0',
                included: [
                    new IncludedItemData(
                        title: 'Triagem com IA',
                        description: 'Candidatos avaliados conforme os requisitos da vaga.',
                    ),
                    new IncludedItemData(
                        title: 'Entrevistas no WhatsApp',
                        description: 'Primeiras conversas no canal que o candidato já usa.',
                    ),
                    new IncludedItemData(
                        title: 'Evidências',
                        description: 'Respostas e critérios registrados para cada decisão.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'area-do-gestor-com-ia',
                areaId: 'hr',
                code: 'RH02',
                title: 'Área do Gestor com IA',
                summary: 'Análise e validação de candidatos pelo gestor.',
                description: 'Um espaço para o gestor da vaga analisar os candidatos pré-selecionados, com a IA resumindo o perfil de cada um. A decisão continua humana, e as devolutivas aos candidatos saem organizadas e no prazo.',
                engagementModel: 'Sob consulta',
                audience: 'Gestores que contratam',
                deliverable: 'Validação de candidatos e devolutivas',
                goal: 'Dar ao gestor o que ele precisa para decidir, e a cada candidato uma resposta.',
                color: '#b6b6b7',
                included: [
                    new IncludedItemData(
                        title: 'Análise',
                        description: 'Resumo do perfil e das evidências de cada candidato.',
                    ),
                    new IncludedItemData(
                        title: 'Validação humana',
                        description: 'O gestor aprova, recusa ou pede nova etapa.',
                    ),
                    new IncludedItemData(
                        title: 'Devolutivas',
                        description: 'Respostas aos candidatos organizadas e no prazo.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'copiloto-de-rh',
                areaId: 'hr',
                code: 'RH04',
                title: 'Copiloto de RH',
                summary: 'Assistente que conhece as políticas e metodologias da empresa.',
                description: 'Um assistente treinado nas políticas, metodologias e rotinas da sua empresa. Colaboradores e RH tiram dúvidas na hora e encontram o que precisam sem abrir chamado ou procurar em documentos.',
                engagementModel: 'Sob consulta',
                audience: 'RH e colaboradores',
                deliverable: 'Assistente contextualizado na empresa',
                goal: 'Tornar o conhecimento de RH acessível a qualquer hora, liberando o time para o que é estratégico.',
                color: '#e0e0e1',
                included: [
                    new IncludedItemData(
                        title: 'Políticas',
                        description: 'Respostas com base nas regras da sua empresa.',
                    ),
                    new IncludedItemData(
                        title: 'Metodologias',
                        description: 'Os métodos de RH aplicados de forma consistente.',
                    ),
                    new IncludedItemData(
                        title: 'Rotinas',
                        description: 'Apoio nas tarefas do dia a dia do RH.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'dho-digital',
                areaId: 'hr',
                code: 'RH05',
                title: 'DHO Digital',
                summary: 'Onboarding, liderança, competências e desempenho.',
                description: 'O desenvolvimento humano e organizacional em formato digital. Do onboarding de quem chega ao desenvolvimento de líderes, passando pelo mapa de competências e pela avaliação de desempenho, tudo acompanhado em um só lugar.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas que querem desenvolver pessoas',
                deliverable: 'Jornada de desenvolvimento digital',
                goal: 'Desenvolver pessoas de forma contínua e mensurável, do primeiro dia à liderança.',
                color: '#a8a8a9',
                included: [
                    new IncludedItemData(
                        title: 'Onboarding',
                        description: 'A chegada de novos colaboradores estruturada.',
                    ),
                    new IncludedItemData(
                        title: 'Liderança',
                        description: 'Trilhas de desenvolvimento para líderes.',
                    ),
                    new IncludedItemData(
                        title: 'Competências',
                        description: 'O mapa do que cada função precisa.',
                    ),
                    new IncludedItemData(
                        title: 'Desempenho',
                        description: 'Avaliações e acompanhamento ao longo do ano.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'central-de-carreira',
                areaId: 'hr',
                code: 'RH06',
                title: 'Central de Carreira',
                summary: 'Página de vagas e ATS modular para candidato, RH e gestor.',
                description: 'Uma página de carreiras com as suas vagas e um ATS modular que conecta candidato, RH e gestor na mesma jornada. Comece pelos módulos de que precisa agora e evolua até o processo completo de recrutamento.',
                engagementModel: 'Modular ou completo',
                audience: 'Empresas com recrutamento frequente',
                deliverable: 'Página de vagas e ATS',
                goal: 'Unir toda a jornada de recrutamento, da vaga publicada à contratação, em um só fluxo.',
                color: '#c1c1c2',
                included: [
                    new IncludedItemData(
                        title: 'Página de vagas',
                        description: 'Suas vagas publicadas com a identidade da empresa.',
                    ),
                    new IncludedItemData(
                        title: 'Candidato',
                        description: 'Inscrição e acompanhamento simples do processo.',
                    ),
                    new IncludedItemData(
                        title: 'RH',
                        description: 'Gestão das vagas e das etapas de seleção.',
                    ),
                    new IncludedItemData(
                        title: 'Gestor',
                        description: 'Participação direta nas decisões da vaga.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'app-ready',
                areaId: 'digital-products',
                code: 'P01',
                title: 'App Ready',
                summary: 'Seu MVP modular, construído junto com você.',
                description: 'Para quem tem uma ideia de app e um orçamento enxuto. O App Ready entrega um MVP modular, construído junto com você, com módulos adicionais quando fizer sentido e sustentação depois do lançamento.',
                engagementModel: 'Setup + mensalidade',
                audience: 'Empreendedores e empresas com uma ideia de app',
                deliverable: 'MVP modular publicado',
                goal: 'Tirar o app do papel com investimento acessível e crescer por módulos.',
                color: '#d3d3d4',
                included: [
                    new IncludedItemData(
                        title: 'MVP modular',
                        description: 'O essencial do app, pronto para os primeiros usuários.',
                    ),
                    new IncludedItemData(
                        title: 'Done With You',
                        description: 'Construção feita junto com você, etapa a etapa.',
                    ),
                    new IncludedItemData(
                        title: 'Adicionais',
                        description: 'Módulos extras conforme o app evolui.',
                    ),
                    new IncludedItemData(
                        title: 'Sustentação',
                        description: 'Manutenção e suporte depois do lançamento.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'app-launch',
                areaId: 'digital-products',
                code: 'P02',
                title: 'App Launch',
                summary: 'Do protótipo feito com IA ao app publicado.',
                description: 'Para quem já criou um protótipo com ferramentas de IA e não sabe como colocá-lo no ar. Fazemos o diagnóstico, adequamos o que for preciso e publicamos. Se o projeto pedir mais, indicamos o caminho certo.',
                engagementModel: 'Por etapa',
                audience: 'Quem tem um protótipo criado com IA',
                deliverable: 'Diagnóstico, adequação e publicação',
                goal: 'Transformar um protótipo em um app publicado, seguro e sustentável.',
                color: '#acacad',
                included: [
                    new IncludedItemData(
                        title: 'Diagnóstico',
                        description: 'Avaliação do protótipo e do que falta para publicar.',
                    ),
                    new IncludedItemData(
                        title: 'Adequação',
                        description: 'Ajustes de código, segurança e estrutura.',
                    ),
                    new IncludedItemData(
                        title: 'Publicação',
                        description: 'O app no ar e pronto para os usuários.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'imersao-de-ia-aplicada-aos-negocios',
                areaId: 'ai-training',
                code: 'M03',
                title: 'Imersão de IA Aplicada aos Negócios',
                summary: 'Imersão ao vivo para levar a IA para a prática do negócio.',
                description: 'Uma imersão ao vivo para líderes e times que querem usar IA de verdade no dia a dia. Cada participante trabalha um caso de uso da própria empresa e sai com um plano de teste pronto para aplicar. Depois, trilhas futuras dão continuidade ao aprendizado.',
                engagementModel: 'Turma ou in company',
                audience: 'Líderes e times que querem aplicar IA',
                deliverable: 'Caso de uso e plano de teste',
                goal: 'Sair da teoria: terminar a imersão com um caso de uso real e um plano para testá-lo na empresa.',
                color: '#9b9b9c',
                included: [
                    new IncludedItemData(
                        title: 'Imersão ao vivo',
                        description: 'Encontro prático, com exemplos do dia a dia dos negócios.',
                    ),
                    new IncludedItemData(
                        title: 'Caso de uso',
                        description: 'Um problema real da sua empresa escolhido para aplicar IA.',
                    ),
                    new IncludedItemData(
                        title: 'Plano de teste',
                        description: 'Os próximos passos para validar o caso de uso na prática.',
                    ),
                    new IncludedItemData(
                        title: 'Trilhas futuras',
                        description: 'Caminhos para continuar aprendendo depois da imersão.',
                    ),
                ],
            ),
            new ServiceData(
                slug: 'radar-de-licitacoes',
                areaId: 'public-sector',
                code: 'T04',
                title: 'Radar de Licitações',
                summary: 'Triagem de editais com IA e decisão GO/NO-GO.',
                description: 'O Radar analisa os editais captados com quatro agentes de IA, cada um olhando um aspecto da licitação. O resultado é uma recomendação GO/NO-GO com as evidências do edital, sempre validada por uma pessoa antes da decisão.',
                engagementModel: 'Sob consulta',
                audience: 'Empresas que vendem para o setor público',
                deliverable: 'Recomendação GO/NO-GO com evidências',
                goal: 'Gastar tempo só com os editais que valem a pena e decidir com segurança.',
                color: '#c9c9ca',
                included: [
                    new IncludedItemData(
                        title: 'Quatro agentes de IA',
                        description: 'Cada agente analisa um aspecto do edital.',
                    ),
                    new IncludedItemData(
                        title: 'GO/NO-GO',
                        description: 'Recomendação clara de participar ou não.',
                    ),
                    new IncludedItemData(
                        title: 'Evidências',
                        description: 'Os trechos do edital que sustentam a recomendação.',
                    ),
                    new IncludedItemData(
                        title: 'Validação humana',
                        description: 'Uma pessoa confirma antes da decisão final.',
                    ),
                ],
            ),
        ];
    }

    public static function findService(string $slug): ?ServiceData
    {
        return array_find(self::services(), fn (ServiceData $service): bool => $service->slug === $slug);
    }

    /**
     * How an engagement works, from the first conversation to the delivery.
     *
     * @return list<StepData>
     */
    public static function steps(): array
    {
        return [
            new StepData(
                number: '01',
                title: 'Conversa inicial',
                duration: '30 min',
                description: 'Entendemos o seu desafio, o momento da empresa e o que é sucesso para você.',
                outcome: 'Próximos passos definidos',
                items: [
                    'Entendimento do desafio e do contexto do negócio',
                    'Definição do que é sucesso para você',
                    'Indicação dos serviços com mais impacto',
                ],
            ),
            new StepData(
                number: '02',
                title: 'Diagnóstico',
                duration: null,
                description: 'Analisamos processos, sistemas e dados para definir escopo e prioridades.',
                outcome: 'Relatório de diagnóstico',
                items: [
                    'Análise de processos, sistemas e dados',
                    'Mapa de oportunidades e riscos',
                    'Prioridades por impacto e esforço',
                ],
            ),
            new StepData(
                number: '03',
                title: 'Proposta',
                duration: null,
                description: 'Um plano claro, com etapas, prazos, entregas e investimento.',
                outcome: 'Proposta detalhada',
                items: [
                    'Escopo e etapas do projeto',
                    'Cronograma e entregas',
                    'Investimento e modelo de contratação',
                ],
            ),
            new StepData(
                number: '04',
                title: 'Execução e acompanhamento',
                duration: 'Conforme o projeto',
                description: 'Time dedicado, relatórios periódicos e ajustes de rota com base em indicadores.',
                outcome: 'Resultados medidos',
                items: [
                    'Time dedicado e ponto de contato',
                    'Reuniões e relatórios periódicos',
                    'Ajustes de rota guiados por indicadores',
                ],
            ),
        ];
    }

    /**
     * @return list<FaqEntryData>
     */
    public static function faq(): array
    {
        return [
            new FaqEntryData(
                question: 'Como sei qual serviço é o ideal para minha empresa?',
                answer: 'Na conversa inicial entendemos o seu desafio e indicamos o serviço, ou a combinação de serviços, que faz mais sentido para o momento da empresa.',
            ),
            new FaqEntryData(
                question: 'Posso contratar serviços de áreas diferentes?',
                answer: 'Sim. Os serviços se complementam, como a Trama e a Sinergia no relacionamento com clientes ou os módulos de RH entre si, e montamos um único plano para eles.',
            ),
            new FaqEntryData(
                question: 'Quanto tempo leva para começar?',
                answer: 'Depende do serviço e do escopo. O prazo de início é confirmado na proposta, depois do diagnóstico.',
            ),
            new FaqEntryData(
                question: 'Como funciona a contratação e o pagamento?',
                answer: 'Após o diagnóstico enviamos uma proposta com etapas, entregas e investimento. O modelo pode ser por projeto, por módulo ou mensalidade, conforme o serviço.',
            ),
            new FaqEntryData(
                question: 'Como acompanho o andamento do trabalho?',
                answer: 'Você tem um ponto de contato dedicado, reuniões de acompanhamento e relatórios periódicos com o que foi entregue e os próximos passos.',
            ),
        ];
    }
}
