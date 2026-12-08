<?php

/*
 * Conteúdo da landing page. Valores de endereço, telefone, preços, depoimentos
 * e horários são EXEMPLOS e devem ser substituídos pelos dados reais da barbearia
 * (preferencialmente via variáveis de ambiente BARBEARIA_*).
 */
return [

    'nome' => env('BARBEARIA_NOME', 'Barbearia Vintage'),

    'slogan' => 'Corte, barba e barboterapia com hora marcada.',

    'whatsapp' => env('BARBEARIA_WHATSAPP', '5500000000000'),

    'whatsapp_mensagem' => 'Olá! Gostaria de agendar um horário na barbearia.',

    'endereco' => [
        'logradouro' => env('BARBEARIA_ENDERECO', 'Rua Exemplo'),
        'bairro' => env('BARBEARIA_BAIRRO', 'Centro'),
        'cidade' => env('BARBEARIA_CIDADE', 'Sua Cidade'),
        'uf' => env('BARBEARIA_UF', 'UF'),
    ],

    'horarios' => [
        ['dias' => 'Terça a sábado', 'hora' => '09h às 19h'],
        ['dias' => 'Domingo e segunda', 'hora' => 'Fechado'],
    ],

    'horario_schema' => 'Tu-Sa 09:00-19:00',

    'servicos' => [
        [
            'nome' => 'Corte',
            'descricao' => 'Corte masculino clássico ou moderno, com lavagem e finalização.',
            'preco' => 'R$ 45',
        ],
        [
            'nome' => 'Barba',
            'descricao' => 'Modelagem, alinhamento com navalha e hidratação para barba alinhada.',
            'preco' => 'R$ 35',
        ],
        [
            'nome' => 'Acabamento',
            'descricao' => 'Pezinho, sobrancelha e contorno para um visual sempre impecável.',
            'preco' => 'R$ 20',
        ],
    ],

    'barboterapia' => [
        'titulo' => 'Barboterapia: o cuidado que você merece',
        'descricao' => 'Um ritual de relaxamento pensado para quem vive corrido. Combinamos calor, óleos selecionados e massagem para cuidar da barba, da pele e da mente.',
        'etapas' => [
            [
                'nome' => 'Toalha quente',
                'descricao' => 'Toalhas aquecidas preparam a pele e amolecem os fios antes de qualquer procedimento.',
            ],
            [
                'nome' => 'Óleos e hidratação',
                'descricao' => 'Óleos selecionados nutrem a barba e reduzem o ressecamento da pele.',
            ],
            [
                'nome' => 'Massagem relaxante',
                'descricao' => 'Massagem no rosto, pescoço e ombros para aliviar a tensão do dia a dia.',
            ],
        ],
    ],

    'pacotes' => [
        [
            'nome' => 'Corte',
            'itens' => ['Corte clássico ou moderno', 'Lavagem e finalização'],
            'preco' => 'R$ 45',
            'destaque' => false,
        ],
        [
            'nome' => 'Corte + Barba',
            'itens' => ['Corte completo', 'Barba com navalha', 'Hidratação'],
            'preco' => 'R$ 75',
            'destaque' => true,
        ],
        [
            'nome' => 'Experiência Barboterapia',
            'itens' => ['Corte + Barba', 'Toalha quente, óleos e massagem', 'Acabamento completo'],
            'preco' => 'R$ 120',
            'destaque' => false,
        ],
    ],

    'galeria' => [
        ['imagem' => 'images/galeria-1.svg', 'alt' => 'Corte degradê com acabamento na navalha'],
        ['imagem' => 'images/galeria-2.svg', 'alt' => 'Modelagem de barba com toalha quente'],
        ['imagem' => 'images/galeria-3.svg', 'alt' => 'Ambiente da barbearia com cadeiras clássicas'],
        ['imagem' => 'images/galeria-4.svg', 'alt' => 'Finalização com óleo para barba'],
    ],

    /* Depoimentos ilustrativos: substituir por avaliações reais antes de publicar. */
    'depoimentos' => [
        [
            'nome' => 'Cliente exemplo 1',
            'texto' => 'Atendimento atencioso e ambiente muito agradável. A barboterapia é um momento de descanso de verdade.',
        ],
        [
            'nome' => 'Cliente exemplo 2',
            'texto' => 'Saio sempre com a barba alinhada e o corte no ponto. Agendar pelo WhatsApp é rápido e prático.',
        ],
        [
            'nome' => 'Cliente exemplo 3',
            'texto' => 'Profissionais capacitados e pontualidade impecável. Recomendo para quem busca cuidado de qualidade.',
        ],
    ],

];
