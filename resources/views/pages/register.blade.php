@extends('layouts.app')

@section('title', 'التسجيل والتواصل')
@section('description', 'خطوات الالتحاق بقسم التعليم عن بُعد في مجمع دار العلوم الأثرية، والمتطلبات لكل مستوى، والأسئلة الشائعة، ونموذج الاستفسار.')

@push('styles')<link rel="stylesheet" href="{{ \App\Support\Asset::v('css/register.css') }}">@endpush

@php
    $star = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="5" y="5" width="14" height="14"/><rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)"/></svg>';
    $req = $data['requirements'];
@endphp

@section('content')
    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb"><li><a href="{{ route('home') }}">الرئيسية</a></li><li>التسجيل والتواصل</li></ol>
            <h1 data-anim="fade-up">التسجيل والتواصل</h1>
            <p data-anim="fade-up" data-delay="120">{{ $data['hero'] }}</p>
            <div class="page-hero__actions" data-anim="fade-up" data-delay="240">
                <a class="btn btn--primary btn--lg" href="#contact">أرسل استفسارك</a>
                <a class="btn btn--ghost" href="{{ route('path') }}#finder">أين أبدأ؟</a>
            </div>
        </div>
    </section>

    <section class="section" id="how">
        <div class="container">
            <div class="section__head" data-anim="fade-up">
                <span class="eyebrow">كيف أنضم؟</span>
                <h2>أربع خطوات إلى مقعدك</h2>
                <div class="ornament" aria-hidden="true">{!! $star !!}</div>
            </div>
            <ol class="steps reg-steps" data-stagger="130">
                @foreach ($data['steps'] as $step)
                    <li class="card" data-tilt>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{!! $step['text'] !!}</p>
                        @if (!empty($step['links']))
                            <p>
                                @foreach ($step['links'] as $l)
                                    @php
                                        $href = (str_contains($l[0], '#') ? route(explode('#', $l[0])[0]).'#'.explode('#', $l[0])[1] : route($l[0]));
                                        $ext = $l[0] === 'external';
                                    @endphp
                                    <a href="{{ $href }}" @if ($ext) target="_blank" rel="noopener" @endif>{{ $l[1] }}</a>@if (!$loop->last) · @endif
                                @endforeach
                            </p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section section--mint section--pattern" id="requirements">
        <div class="container">
            <div class="section__head" data-anim="fade-up">
                <span class="eyebrow">المتطلبات</span>
                <h2>ماذا يلزمني في كل مستوى؟</h2>
                <div class="ornament" aria-hidden="true">{!! $star !!}</div>
                <p>{{ $req['note'] }}</p>
            </div>

            <div class="table-wrap reg-table" data-anim="rise">
                <table class="table">
                    <caption>{{ $req['caption'] }}</caption>
                    <thead>
                        <tr><th scope="col">المستوى</th><th scope="col">البرامج</th><th scope="col">القبول</th><th scope="col">من شروط التخرج</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($req['rows'] as $row)
                            <tr>
                                <th scope="row">{{ $row['level'] }}</th>
                                <td>{{ $row['programs'] }}</td>
                                <td>{{ $row['admission'] }}</td>
                                <td>{{ $row['graduation'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid--3 reg-facts" data-stagger="140">
                @foreach ($req['stats'] as $s)
                    <div class="card stat" data-anim="zoom"><span class="stat__num" data-count="{{ $s['num'] }}">{{ $s['text'] }}</span><span class="stat__label">{{ $s['label'] }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="faq-section">
        <div class="container reg-narrow">
            <div class="section__head" data-anim="fade-up">
                <span class="eyebrow">الأسئلة الشائعة</span>
                <h2>أجوبة من الدليل</h2>
                <div class="ornament" aria-hidden="true">{!! $star !!}</div>
            </div>

            <div class="accordion" id="faq" data-stagger="70">
                @foreach ($data['faq'] as $item)
                    <details>
                        <summary>{{ $item['q'] }}</summary>
                        <div class="accordion__body">{!! $item['a'] !!}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--dark section--pattern" id="contact">
        <div class="container reg-narrow">
            <div class="section__head" data-anim="fade-up">
                <span class="eyebrow">استفسار</span>
                <h2>اكتب لنا استفسارك</h2>
                <div class="ornament" aria-hidden="true">{!! $star !!}</div>
                <p>اكتب استفسارك عن التسجيل أو المستويات أو المقررات.</p>
            </div>

            <div class="card reg-form-card" data-anim="flip">
                @include('partials.wa-form', [
                    'id' => 'inquiry',
                    'intro' => 'السلام عليكم، لدي استفسار عن مجمع دار العلوم الأثرية.',
                    'levelLabel' => 'المستوى المهتم به',
                    'messageLabel' => 'استفسارك',
                    'messageKey' => 'الاستفسار',
                    'levels' => $data['form']['levels'],
                ])
            </div>
        </div>
    </section>

    <section class="section section--mint reg-register" id="registration">
        <div class="container reg-narrow">
            <div class="section__head" data-anim="fade-up">
                <span class="eyebrow">تسجيل</span>
                <h2>نموذج التسجيل</h2>
                <div class="ornament" aria-hidden="true">{!! $star !!}</div>
                <p>سجّل رغبتك في الالتحاق: اكتب اسمك واختر المستوى، وتصلنا بياناتك عبر واتساب.</p>
            </div>

            <div class="card reg-form-card" data-anim="flip">
                @include('partials.wa-form', [
                    'id' => 'registration',
                    'intro' => 'السلام عليكم، أودّ التسجيل في مجمع دار العلوم الأثرية.',
                    'levelLabel' => 'المستوى الذي تريد التسجيل فيه',
                    'messageLabel' => 'رسالتك',
                    'messageKey' => 'الرسالة',
                    'levels' => $data['form']['levels'],
                ])
            </div>
        </div>
    </section>

    <section class="section reg-cta">
        <div class="container">
            <div class="card reg-cta__card" data-anim="zoom">
                <h2>ابدأ رحلتك اليوم</h2>
                <p>اعرف مستواك المناسب، ثم أرسل استفسارك.</p>
                <a class="btn btn--primary btn--lg reg-cta__btn" href="{{ route('path') }}#finder">أين أبدأ؟</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')<script src="{{ \App\Support\Asset::v('js/register.js') }}"></script>@endpush
