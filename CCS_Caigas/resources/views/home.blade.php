@extends('layout')

@section('title', 'Home Page')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

@section('content')

    <nav class="navbar">
        <div class="container">
            <a class="brand" href="{{ url('/home') }}">CCS</a>
            <ul class="nav-links">
                <li><a href="{{ url('/home') }}" class="active"><i class="bi bi-house"></i> Home</a></li>
                <li><a href="{{ url('/about') }}"><i class="bi bi-person"></i> About</a></li>
                <li><a href="{{ url('/contact') }}"><i class="bi bi-envelope"></i> Contact</a></li>
            </ul>
        </div>
    </nav>


    <section class="hero hero-bg">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Welcome to <span class="highlight">CCS</span></h1>
            <p>
                Your gateway to the world of Information Technology, Computer Science, 
                Information Systems, and Library & Information Science
            </p>
            <div class="hero-buttons">
                <a href="{{ url('/about') }}" class="btn btn-primary">Explore Programs</a>
                <a href="{{ url('/contact') }}" class="btn btn-outline">Get in Touch</a>
            </div>
        </div>
    </section>


    <section class="features">
        <div class="container">
            <div class="header">
                <h2>Why Choose CCS?</h2>
                <p>Discover the perfect program for your future</p>
            </div>

            <div class="feature-grid">
                <div class="feature-card">
                    <div class="icon blue"><i class="bi bi-code-slash"></i></div>
                    <h3>Modern Curriculum</h3>
                    <p>Stay ahead with cutting-edge technology and industry-relevant skills.</p>
                </div>

                <div class="feature-card">
                    <div class="icon green"><i class="bi bi-lightning-charge"></i></div>
                    <h3>Fast-Track Learning</h3>
                    <p>Accelerated programs designed for quick skill acquisition.</p>
                </div>

                <div class="feature-card">
                    <div class="icon purple"><i class="bi bi-shield-check"></i></div>
                    <h3>Secure Future</h3>
                    <p>Build a stable career in high-demand technology fields.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')

@endsection
