@extends('layouts.app')

@php
    $nomeBarbearia = config('barbearia.nome');
    $whatsappUrl = 'https://wa.me/'.config('barbearia.whatsapp').'?text='.rawurlencode(config('barbearia.whatsapp_mensagem'));
    $enderecoCompleto = config('barbearia.endereco.logradouro').', '.config('barbearia.endereco.bairro').' - '.config('barbearia.endereco.cidade').'/'.config('barbearia.endereco.uf');
    $mapaUrl = 'https://www.google.com/maps?q='.rawurlencode($enderecoCompleto).'&output=embed';
    $dadosEstruturados = [
        '@context' => 'https://schema.org',
        '@type' => 'BarberShop',
        'name' => $nomeBarbearia,
        'description' => config('barbearia.slogan'),
        'url' => url('/'),
        'image' => asset('images/og-cover.svg'),
        'priceRange' => '$$',
        'openingHours' => config('barbearia.horario_schema'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('barbearia.endereco.logradouro'),
            'addressLocality' => config('barbearia.endereco.cidade'),
            'addressRegion' => config('barbearia.endereco.uf'),
            'addressCountry' => 'BR',
        ],
        'makesOffer' => collect(config('barbearia.servicos'))->map(fn (array $servico): array => [
            '@type' => 'Offer',
            'name' => $servico['nome'],
            'description' => $servico['descricao'],
            'price' => str_replace(['R$', ' '], '', $servico['preco']),
            'priceCurrency' => 'BRL',
        ])->values()->all(),
    ];
@endphp

@section('title', $nomeBarbearia.' | Corte, barba e barboterapia')
@section('description', 'Barbearia especializada em corte, barba e barboterapia: toalha quente, óleos selecionados e massagem relaxante. Agende seu horário pelo WhatsApp.')

@push('structured-data')
    <script type="application/ld+json">@json($dadosEstruturados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
    <header class="navbar navbar-expand-lg fixed-top barbearia-header">
        <div class="container">
            <a class="navbar-brand barbearia-logo" href="#inicio">{{ $nomeBarbearia }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <nav aria-label="Navegação principal" class="ms-auto">
                    <ul class="navbar-nav align-items-lg-center gap-lg-3">
                        <li class="nav-item"><a class="nav-link" href="#servicos">Serviços</a></li>
                        <li class="nav-item"><a class="nav-link" href="#barboterapia">Barboterapia</a></li>
                        <li class="nav-item"><a class="nav-link" href="#galeria">Galeria</a></li>
                        <li class="nav-item"><a class="nav-link" href="#depoimentos">Depoimentos</a></li>
                        <li class="nav-item"><a class="nav-link" href="#precos">Pacotes</a></li>
                        <li class="nav-item"><a class="nav-link" href="#agendamento">Contato</a></li>
                        <li class="nav-item mt-2 mt-lg-0">
                            <a class="btn btn-gold btn-sm" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Agendar</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main id="conteudo">
        <section id="inicio" class="hero d-flex align-items-center">
            <div class="container py-5">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <p class="eyebrow text-uppercase mb-3">Barbearia tradicional com cuidado moderno</p>
                        <h1 class="display-3 fw-bold text-uppercase hero-title">Corte, barba e <span class="text-gold">barboterapia</span> com hora marcada</h1>
                        <p class="lead text-secondary mt-4">{{ config('barbearia.slogan') }} Um atendimento atento do início ao fim, para você sair com o visual definido e a sensação de cuidado de verdade.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                            <a class="btn btn-gold btn-lg" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Agendar pelo WhatsApp</a>
                            <a class="btn btn-outline-light btn-lg" href="#servicos">Ver serviços</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <figure class="hero-figure m-0">
                            <img class="img-fluid rounded-4 w-100" src="{{ asset('images/placeholder-hero.svg') }}" alt="Cadeira de barbeiro em ambiente escuro com iluminação dourada" width="1200" height="900" fetchpriority="high">
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <section id="servicos" class="section-padding section-dark">
            <div class="container">
                <header class="section-header text-center mb-5">
                    <p class="eyebrow text-uppercase mb-2">Serviços</p>
                    <h2 class="display-5 fw-bold text-uppercase">O essencial, feito com precisão</h2>
                </header>
                <div class="row g-4">
                    @foreach (config('barbearia.servicos') as $servico)
                        <div class="col-md-4">
                            <article class="card h-100 bg-black border-secondary-subtle card-servico">
                                <div class="card-body p-4">
                                    <h3 class="h4 text-uppercase text-gold">{{ $servico['nome'] }}</h3>
                                    <p class="text-secondary mb-4">{{ $servico['descricao'] }}</p>
                                    <p class="fs-5 fw-semibold mb-0">{{ $servico['preco'] }}</p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="barboterapia" class="section-padding">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 order-lg-2">
                        <img class="img-fluid rounded-4 w-100" src="{{ asset('images/placeholder-barboterapia.svg') }}" alt="Toalha quente e óleos sobre a bancada de barboterapia" width="900" height="1000" loading="lazy">
                    </div>
                    <div class="col-lg-7 order-lg-1">
                        <p class="eyebrow text-uppercase mb-2">Diferencial</p>
                        <h2 class="display-5 fw-bold text-uppercase">{{ config('barbearia.barboterapia.titulo') }}</h2>
                        <p class="lead text-secondary mt-3">{{ config('barbearia.barboterapia.descricao') }}</p>
                        <ol class="list-unstyled mt-4 mb-0 d-grid gap-3">
                            @foreach (config('barbearia.barboterapia.etapas') as $indice => $etapa)
                                <li class="d-flex gap-3 etapa-barboterapia">
                                    <span class="etapa-numero">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <h3 class="h5 mb-1">{{ $etapa['nome'] }}</h3>
                                        <p class="text-secondary mb-0">{{ $etapa['descricao'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        <a class="btn btn-gold btn-lg mt-4" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Quero a barboterapia</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="galeria" class="section-padding section-dark">
            <div class="container">
                <header class="section-header text-center mb-5">
                    <p class="eyebrow text-uppercase mb-2">Galeria</p>
                    <h2 class="display-5 fw-bold text-uppercase">Trabalhos e ambiente</h2>
                </header>
                <div class="row g-3 g-md-4">
                    @foreach (config('barbearia.galeria') as $foto)
                        <div class="col-6 col-lg-3">
                            <figure class="galeria-item m-0">
                                <img class="img-fluid rounded-3 w-100" src="{{ asset($foto['imagem']) }}" alt="{{ $foto['alt'] }}" width="600" height="600" loading="lazy">
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="depoimentos" class="section-padding">
            <div class="container">
                <header class="section-header text-center mb-5">
                    <p class="eyebrow text-uppercase mb-2">Depoimentos</p>
                    <h2 class="display-5 fw-bold text-uppercase">Quem já passou por aqui</h2>
                </header>
                <div class="row g-4">
                    @foreach (config('barbearia.depoimentos') as $depoimento)
                        <div class="col-md-4">
                            <blockquote class="card h-100 bg-black border-secondary-subtle card-depoimento">
                                <div class="card-body p-4">
                                    <p class="text-gold mb-3" aria-label="Avaliação cinco estrelas">★★★★★</p>
                                    <p class="mb-4">“{{ $depoimento['texto'] }}”</p>
                                    <footer class="text-secondary small fw-semibold">{{ $depoimento['nome'] }}</footer>
                                </div>
                            </blockquote>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="precos" class="section-padding section-dark">
            <div class="container">
                <header class="section-header text-center mb-5">
                    <p class="eyebrow text-uppercase mb-2">Pacotes</p>
                    <h2 class="display-5 fw-bold text-uppercase">Escolha o seu cuidado</h2>
                    <p class="text-secondary mt-3 mb-0">Valores demonstrativos, sujeitos a alteração.</p>
                </header>
                <div class="row g-4 justify-content-center">
                    @foreach (config('barbearia.pacotes') as $pacote)
                        <div class="col-md-4">
                            <article class="card h-100 bg-black card-pacote {{ $pacote['destaque'] ? 'card-pacote-destaque border-gold' : 'border-secondary-subtle' }}">
                                <div class="card-body p-4 d-flex flex-column">
                                    @if ($pacote['destaque'])
                                        <span class="badge text-bg-warning align-self-start mb-3">Mais escolhido</span>
                                    @endif
                                    <h3 class="h4 text-uppercase">{{ $pacote['nome'] }}</h3>
                                    <p class="display-6 fw-bold text-gold my-3">{{ $pacote['preco'] }}</p>
                                    <ul class="list-unstyled text-secondary mb-4">
                                        @foreach ($pacote['itens'] as $item)
                                            <li class="mb-2">✓ {{ $item }}</li>
                                        @endforeach
                                    </ul>
                                    <a class="btn btn-gold mt-auto" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Agendar {{ $pacote['nome'] }}</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="agendamento" class="section-padding">
            <div class="container">
                <header class="section-header text-center mb-5">
                    <p class="eyebrow text-uppercase mb-2">Agendamento e contato</p>
                    <h2 class="display-5 fw-bold text-uppercase">Marque seu horário</h2>
                </header>
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="card bg-black border-secondary-subtle h-100">
                            <div class="card-body p-4 p-lg-5">
                                <h3 class="h5 text-uppercase text-gold">Endereço</h3>
                                <address class="mb-4">
                                    {{ config('barbearia.endereco.logradouro') }}<br>
                                    {{ config('barbearia.endereco.bairro') }} · {{ config('barbearia.endereco.cidade') }}/{{ config('barbearia.endereco.uf') }}
                                </address>
                                <h3 class="h5 text-uppercase text-gold">Horário</h3>
                                <dl class="row mb-4">
                                    @foreach (config('barbearia.horarios') as $horario)
                                        <dt class="col-6 fw-normal text-secondary">{{ $horario['dias'] }}</dt>
                                        <dd class="col-6 mb-2">{{ $horario['hora'] }}</dd>
                                    @endforeach
                                </dl>
                                <a class="btn btn-gold btn-lg w-100" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Agendar pelo WhatsApp</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <iframe class="mapa-barbearia w-100 rounded-4 border-0" src="{{ $mapaUrl }}" title="Mapa de localização da {{ $nomeBarbearia }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 border-top border-secondary-subtle">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 small text-secondary">
            <p class="mb-0">&copy; {{ date('Y') }} {{ $nomeBarbearia }}. Todos os direitos reservados.</p>
            <p class="mb-0">{{ config('barbearia.endereco.cidade') }}/{{ config('barbearia.endereco.uf') }}</p>
            <a class="link-light" href="#inicio">Voltar ao topo</a>
        </div>
    </footer>
@endsection
