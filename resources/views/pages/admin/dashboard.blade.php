@extends('layouts.admin')

@section('title', 'Dashboard Admin | Verkoop')
@section('navbar-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">RINGKASAN KONTEN</span>
            <h1>Dashboard</h1>
            <p>Ringkasan data aktif yang ditampilkan pada website Verkoop.</p>
        </div>
        <span class="admin-date-chip">
            <i class="bi bi-shield-check"></i>
            Area administrator
        </span>
    </section>

    <section class="admin-stat-grid" aria-label="Ringkasan data">
        @foreach ($statistics as $statistic)
            <article class="admin-stat-card">
                <div class="admin-stat-icon">
                    <i class="bi {{ $statistic['icon'] }}" aria-hidden="true"></i>
                </div>
                <div class="admin-stat-copy">
                    <span>{{ $statistic['label'] }}</span>
                    <strong>{{ number_format($statistic['value']) }}</strong>
                </div>
            </article>
        @endforeach
    </section>

    <section class="admin-welcome-card">
        <div class="admin-welcome-icon">
            <i class="bi bi-stars" aria-hidden="true"></i>
        </div>
        <div>
            <h2>Selamat bekerja, {{ auth()->user()->name }}</h2>
            <p>Fondasi admin sudah siap. Modul pengelolaan konten akan ditambahkan pada tahap berikutnya.</p>
        </div>
    </section>
@endsection
