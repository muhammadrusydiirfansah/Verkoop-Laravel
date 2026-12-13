@extends('layouts.public')

@section('title', 'Jadwal Penjaga | Verkoop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/jadwal.css') }}">
@endpush

@section('content')
    <section class="schedule-section">
        <div class="schedule-hero">
            <div class="schedule-container">
                <div class="schedule-heading">
                    <h1>Jadwal Penjaga</h1>
                    <p>
                        {{ $introduction?->content ?? 'Kantin Verkoop Jurusan Kesehatan dikelola dan dijaga oleh Departemen Kewirausahaan (KWU) sebagai penanggung jawab utama dalam menjalankan operasional kantin setiap hari. Dalam pelaksanaannya, Departemen KWU juga dibantu oleh departemen lainnya melalui pembagian jadwal jaga yang disesuaikan dengan kebutuhan serta kesepakatan internal masing-masing departemen.' }}
                    </p>
                </div>

                <form class="schedule-controls" method="GET" action="{{ route('schedules.index') }}">
                    <div class="search-box">
                        <button type="submit" aria-label="Cari nama penjaga">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama penjaga"
                            autocomplete="off"
                            aria-label="Cari nama penjaga">
                    </div>

                    <label class="filter-box">
                        <select name="day" aria-label="Filter berdasarkan hari" onchange="this.form.submit()">
                            <option value="">Semua Hari</option>
                            @foreach ($days as $availableDay)
                                <option value="{{ $availableDay }}" @selected($day === $availableDay)>
                                    {{ $availableDay }}
                                </option>
                            @endforeach
                        </select>
                        <i class="bi bi-sliders" aria-hidden="true"></i>
                    </label>
                </form>
            </div>
        </div>

        <div class="schedule-content">
            <div class="schedule-container">
                @if ($schedules->isEmpty())
                    <p class="schedule-empty" role="status">Jadwal penjaga tidak ditemukan.</p>
                @else
                    <div class="schedule-table-wrapper">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Sesi / Jam Jaga</th>
                                    <th scope="col">Nama Petugas / Penjaga</th>
                                    <th scope="col">Departemen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($schedules as $schedule)
                                    <tr>
                                        <td class="day-cell">{{ $schedule->day }}</td>
                                        <td class="session-cell">
                                            <i class="bi bi-clock" aria-hidden="true"></i>
                                            {{ \Illuminate\Support\Carbon::parse($schedule->start_time)->format('H.i') }}
                                            – {{ \Illuminate\Support\Carbon::parse($schedule->end_time)->format('H.i') }} WIB
                                        </td>
                                        <td class="officers-cell">
                                            @foreach ($schedule->officers as $index => $officer)
                                                <div class="officer-item">
                                                    <span class="officer-number">{{ $index + 1 }}</span>
                                                    <span>{{ $officer->name }}</span>
                                                </div>
                                            @endforeach
                                        </td>
                                        <td class="departments-cell">
                                            @foreach ($schedule->departments as $department)
                                                <div class="department-item">
                                                    <span class="department-dot {{ $department->slug }}" aria-hidden="true"></span>
                                                    <span>{{ $department->name }}</span>
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
