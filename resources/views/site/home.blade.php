@extends('site.layout')

@php($arrow = '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>')

@section('page_type', 'home')

@push('head')
@if ($c->pairs('faqs'))<script type="application/ld+json">{!! \App\Support\Schema::faq($c->pairs('faqs')) !!}</script>@endif
<link rel="preload" as="image" href="{{ $c->image('hero_image') }}" fetchpriority="high">
@endpush

@section('hero')
<section class="hero wrap">
    <div class="hero-text">
        <span class="mono" style="font-size:14px;color:var(--accent-2)">{{ $c->hero_eyebrow }}</span>
        <h1>{{ $c->hero_title }} <span>{{ $c->hero_highlight }}</span></h1>
        <p>{{ $c->hero_text }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:12px">
            <a href="#contact" class="btn btn-primary">{{ $c->hero_button }} {!! $arrow !!}</a>
            <a href="#services" class="btn btn-ghost">{{ $c->hero_button_2 }}</a>
        </div>
        <div class="tags">
            @foreach ($c->lines('hero_tags') as $tag)<span class="tag">{{ $tag }}</span>@endforeach
        </div>
    </div>
    <div class="hero-art">
        <div class="hero-glow"></div>
        <div class="window">
            <div class="window-bar"><i></i><i></i><i></i><span>{{ $c->hero_url_bar }}</span></div>
            <img src="{{ $c->image('hero_image') }}" alt="" width="1200" height="750" fetchpriority="high">
        </div>
        @if ($c->get('hero_phone_image'))
            <div class="phone"><img src="{{ $c->image('hero_phone_image') }}" alt="" loading="lazy"></div>
        @endif
        <div class="nfc-float">
            <span style="display:flex;justify-content:space-between;align-items:center"><b>{{ $c->hero_card_title }}</b>{!! \App\Support\Icons::svg('nfc', 22, '#06112a') !!}</span>
            <small>{{ $c->hero_card_text }}</small>
        </div>
    </div>
</section>
@endsection

@section('content')
@if ($groups->isNotEmpty())
<section id="services" class="section ruled">
    <div class="wrap">
        <div class="services-intro">
            <div>
                <span class="eyebrow">// services</span>
                <h2>{{ $c->services_title }}</h2>
                <p class="lead">{{ $c->services_text }}</p>
            </div>
            @if ($c->get('services_image'))<img src="{{ $c->image('services_image') }}" alt="" loading="lazy">@endif
        </div>
        <div class="cards cards-3">
            @foreach ($groups as $group)
                <div class="card">
                    <div class="group-title"><span class="icon-box">{!! \App\Support\Icons::svg($group->icon) !!}</span><span>{{ $group->title }}</span></div>
                    @foreach ($group->services as $s)
                        <div class="service">
                            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4 4 10-10"/></svg>
                            <span><b>{{ $s->title }}</b><small>{{ $s->summary }}</small></span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($products->isNotEmpty())
<section id="products" class="section tight-top">
    <div class="wrap">
        <div class="section-head"><div><span class="eyebrow">// products</span><h2>{{ $c->products_title }}</h2></div></div>
        <div class="cards cards-2">
            @foreach ($products as $p)
                @include('site.partials.product-card', ['p' => $p])
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($projects->isNotEmpty())
<section id="work" class="section ruled">
    <div class="wrap">
        <div class="section-head">
            <div><span class="eyebrow">// work</span><h2>{{ $c->work_title }}</h2></div>
            <a href="{{ route('work.index') }}" class="more">All projects →</a>
        </div>
        <div class="cards cards-4">
            @foreach ($projects as $project)
                @include('site.partials.work-card', ['project' => $project])
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="about" class="section {{ $projects->isNotEmpty() ? 'tight-top' : 'ruled' }}">
    <div class="wrap" style="display:flex;flex-direction:column;gap:32px">
        <div style="display:flex;flex-direction:column;gap:12px;max-width:720px"><span class="eyebrow">// how we work</span><h2>{{ $c->about_title }}</h2></div>
        @if ($c->get('about_image'))
            <div class="team-photo"><img src="{{ $c->image('about_image') }}" alt="" loading="lazy">@if ($c->about_caption)<span>{{ $c->about_caption }}</span>@endif</div>
        @endif
        <div class="cards cards-4" style="gap:16px">
            @foreach ($c->pairs('steps') as $i => [$step, $text])
                <div class="step"><span class="mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><b>{{ $step }}</b><span>{{ $text }}</span></div>
            @endforeach
        </div>
    </div>
</section>

@if ($testimonials->isNotEmpty())
<section id="testimonials" class="section ruled">
    <div class="wrap">
        <div class="section-head"><div><span class="eyebrow">// clients</span><h2>{{ $c->testimonials_title }}</h2></div></div>
        <div class="cards cards-3">
            @foreach ($testimonials as $t)
                @include('site.partials.quote', ['t' => $t])
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($posts->isNotEmpty())
<section id="blog" class="section ruled">
    <div class="wrap">
        <div class="section-head">
            <div><span class="eyebrow">// blog</span><h2>{{ $c->blog_title }}</h2></div>
            <a href="{{ route('blog.index') }}" class="more">All articles →</a>
        </div>
        <div class="cards cards-3">
            @foreach ($posts as $post)
                @include('site.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($faqs = $c->pairs('faqs'))
<section id="faq" class="section ruled">
    <div class="wrap faq-wrap">
        <div class="section-head" style="margin-bottom:0"><div><span class="eyebrow">// faq</span><h2>{{ $c->faq_title }}</h2></div></div>
        <div class="faq">
            @foreach ($faqs as $i => [$q, $a])
                <details @if ($i === 0) open @endif>
                    <summary>{{ $q }}</summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="contact" class="section tight-top">
    <div class="wrap">
        @include('site.partials.contact')
    </div>
</section>
@endsection
