<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\BiModel;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Usuário administrador ──────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@bismartlab.com.br'],
            [
                'name'     => 'Administrador',
                'password' => Hash::make('bismart@2024'),
            ]
        );

        // ── Modelos de BI de exemplo ───────────────────────────
        $models = [
            [
                'name'        => 'Faturamento Geral',
                'category'    => 'Financeiro',
                'description' => 'Visão consolidada de faturamento, projeção, custo bruto de mercadoria e lucro bruto por período, cliente e produto.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-faturamento',
                'icon'        => '📈',
            ],
            [
                'name'        => 'Financeiro Geral',
                'category'    => 'Financeiro',
                'description' => 'Contas a pagar, contas a receber, fluxo de caixa, DRE simplificada e saldo líquido em tempo real.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-financeiro',
                'icon'        => '💰',
            ],
            [
                'name'        => 'Análise RFM de Clientes',
                'category'    => 'Clientes',
                'description' => 'Segmentação de clientes por Recência, Frequência e Valor. Identifique campeões, clientes em risco e oportunidades de reativação.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-rfm',
                'icon'        => '👥',
            ],
            [
                'name'        => 'Análise Comercial – Carteira',
                'category'    => 'Comercial',
                'description' => 'Saúde da carteira de clientes, status de compras, potencial perdido e análise de ciclo de compra por cliente.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-comercial',
                'icon'        => '🤝',
            ],
            [
                'name'        => 'Histórico Financeiro do Cliente',
                'category'    => 'Clientes',
                'description' => 'Documentos emitidos, pagamentos realizados, vencimentos, pontualidade de pagamento e saldo em aberto por cliente.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-hist-fin',
                'icon'        => '📋',
            ],
            [
                'name'        => 'C.P. Plano de Contas',
                'category'    => 'Financeiro',
                'description' => 'Contas a pagar detalhadas por centro de custo e plano de contas, com visão mensal de aberto, baixado e total.',
                'embed_url'   => 'https://app.powerbi.com/view?r=exemplo-plano-contas',
                'icon'        => '🧾',
            ],
        ];

        foreach ($models as $model) {
            BiModel::firstOrCreate(['name' => $model['name']], $model);
        }

        // ── Depoimentos de exemplo ─────────────────────────────
        $testimonials = [
            [
                'author_name'    => 'Ricardo Mendes',
                'author_company' => 'Diretor Financeiro – Grupo Alfa Distribuidora',
                'text'           => 'Antes da BI Smart Lab, nossas reuniões de resultado levavam horas para preparar os dados. Hoje abrimos o dashboard às 8h e já temos todas as respostas. A integração com o TOTVS foi impecável e entregaram dentro do prazo combinado.',
            ],
            [
                'author_name'    => 'Camila Ferreira',
                'author_company' => 'CEO – Rede Beta Atacado',
                'text'           => 'O painel de RFM mudou completamente nossa visão de clientes. Identificamos mais de R$ 900 mil em potencial perdido e reativamos 30% dos clientes inativos em 60 dias. O ROI foi imediato. Recomendo sem hesitar.',
            ],
            [
                'author_name'    => 'Marcelo Oliveira',
                'author_company' => 'Gerente Comercial – Delta Indústria e Comércio',
                'text'           => 'Tentamos fazer isso internamente por 2 anos sem sucesso. A BI Smart Lab entregou o projeto em 3 semanas, treinou nossa equipe e ainda nos ajuda com ajustes todo mês. O suporte é o grande diferencial.',
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::firstOrCreate(['author_name' => $t['author_name']], $t);
        }
    }
}
