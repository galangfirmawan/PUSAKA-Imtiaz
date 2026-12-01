@extends('template')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb', 'Dashboard')

@section('content')

    <div class="dashboard-content">

        <h2>Selamat Datang di PUSAKA IMTIAZ</h2>

        <p>
            Halo, {{ Auth::user()->name }}.
            Selamat datang di Centralized Digital Platform
            Ma'had Imtiaz Abu Bakar Ash-Shiddiq.
        </p>

    </div>

@endsection
