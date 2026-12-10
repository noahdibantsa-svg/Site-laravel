@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<section class="hero section-wrap"><div class="hero-copy"><span class="eyebrow"><span class="status-dot"></span> Studio créatif indépendant</span><h1>Le numérique<br>à votre <span class="accent">image.</span></h1><p class="lead">Nous transformons les bonnes idées en marques singulières et en expériences digitales qui font avancer votre activité.</p><div class="hero-actions"><a class="button button-primary" href="{{ route('contact') }}">Démarrer un projet ↗</a><a class="text-link" href="{{ route('about') }}">Découvrir le studio →</a></div></div><div class="hero-art" aria-label="Illustration abstraite Studio Nova"><div class="art-core">N<span>✦</span></div></div></section>
<section class="intro-band"><div class="section-wrap intro-inner"><p>Nous aidons les entreprises ambitieuses à <strong>se démarquer</strong>, avec stratégie, design et technologie réunies au même endroit.</p></div></section>
@endsection
