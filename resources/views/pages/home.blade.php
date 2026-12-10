@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<section class="hero section-wrap">
    <div class="hero-copy">
        <span class="eyebrow"><span class="status-dot"></span> Studio créatif indépendant</span>
        <h1>Le numérique<br>à votre <span class="accent">image.</span></h1>
        <p class="lead">Nous transformons les bonnes idées en marques singulières et en expériences digitales qui font avancer votre activité.</p>
        <div class="hero-actions"><a class="button button-primary" href="{{ route('contact') }}">Démarrer un projet <span aria-hidden="true">↗</span></a><a class="text-link" href="{{ route('about') }}">Découvrir le studio <span aria-hidden="true">→</span></a></div>
        <div class="hero-note"><span class="avatar-stack"><i>N</i><i>✦</i><i>◎</i></span><span>Un studio à taille humaine,<br><strong>des idées sans limite.</strong></span></div>
    </div>
    <div class="hero-art" aria-label="Illustration abstraite en violet" role="img"><div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div><div class="art-core">N<span>✦</span></div><div class="art-label label-top">IDENTITÉ <b>✳</b></div><div class="art-label label-bottom">DIGITAL <b>↗</b></div><div class="art-spark spark-one">✳</div><div class="art-spark spark-two">✦</div></div>
</section>
<section class="intro-band"><div class="section-wrap intro-inner"><p>Nous aidons les entreprises ambitieuses à <strong>se démarquer</strong>, avec stratégie, design et technologie réunis au même endroit.</p><span class="intro-index">01 — 03</span></div></section>
<section class="section-wrap services"><div class="section-heading"><div><span class="eyebrow">Ce que nous faisons</span><h2>Du sens, du style<br>et du résultat.</h2></div><a class="text-link" href="{{ route('about') }}">Notre approche <span aria-hidden="true">→</span></a></div><div class="service-grid"><article class="service-card"><span class="service-number">01</span><span class="service-icon">✳</span><h3>Identité de marque</h3><p>Une stratégie claire et une identité visuelle qui racontent vraiment votre histoire.</p></article><article class="service-card"><span class="service-number">02</span><span class="service-icon">◈</span><h3>Expérience digitale</h3><p>Des sites élégants, intuitifs et conçus pour transformer vos visiteurs en clients.</p></article><article class="service-card"><span class="service-number">03</span><span class="service-icon">↗</span><h3>Contenu &amp; croissance</h3><p>Des contenus cohérents et des outils pertinents pour faire grandir votre présence.</p></article></div></section>
<section class="cta-band"><div class="section-wrap cta-inner"><div><span class="eyebrow eyebrow-light">Une idée en tête ?</span><h2>Faisons-en quelque chose<br>de remarquable.</h2></div><a class="button button-light" href="{{ route('contact') }}">Parlons de votre projet <span aria-hidden="true">↗</span></a></div></section>
@endsection
