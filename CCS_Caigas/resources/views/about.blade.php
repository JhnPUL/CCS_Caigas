@extends('layout')

@section('title', 'About Us')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">

@section('content')

<nav class="navbar">
    <div class="container">
        <a class="brand" href="{{ url('/home') }}">CCS</a>
        <ul class="nav-links">
            <li><a href="{{ url('/home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li><a href="{{ url('/about') }}" class="active"><i class="bi bi-person"></i> About</a></li>
            <li><a href="{{ url('/contact') }}"><i class="bi bi-envelope"></i> Contact</a></li>
        </ul>
    </div>
</nav>


<section class="about-section">
    <div class="container">
      
        <div class="header">
            <h1>About Our Programs</h1>
            <p>
                Explore our comprehensive range of technology programs designed to prepare you for 
                the digital future. Each program offers unique perspectives and career opportunities.
            </p>
        </div>

       
        <div class="program-grid">
            
             
            <div class="program-card border-orange bg-orange-light">
                <div class=""><i class="bi bi-pc-display"></i></div>
                <h3>Information Technology (IT)</h3>
                <p>Focus on practical applications like system administration, networking, and support.</p>
                <ul>
                    <li>System Administration</li>
                    <li>Network Security</li>
                    <li>Cloud Computing</li>
                    <li>Software Development</li>
                </ul>
                <a href="{{ url('/contact') }}" class="btn btn-orange">Learn More</a>
            </div>

          
             
            <div class="program-card border-blue bg-blue-light">
                <div class=""><i class="bi bi-database"></i></div>
                <h3>Computer Science (CS)</h3>
                <p>Dive deep into programming, algorithms, and software development foundations.</p>
                <ul>
                    <li>Technical Support</li>
                    <li>Algorithm Design</li>
                    <li>Data Structures</li>
                    <li>Machine Learning</li>
                </ul>
                <a href="{{ url('/contact') }}" class="btn btn-blue">Learn More</a>
            </div>

            
            <div class="program-card border-pink bg-lightpink">
                <div class=""><i class="bi bi-diagram-3"></i></div>
                <h3>Information Systems (IS)</h3>
                <p>Bridge technology and business to design systems that improve efficiency.</p>
                <ul>
                    <li>Business Analysis</li>
                    <li>Database Design</li>
                    <li>Project Management</li>
                    <li>System Integration</li>
                </ul>
                <a href="{{ url('/contact') }}" class="btn btn-pink">Learn More</a>
            </div>

         
            <div class="program-card border-purple bg-purple-light">
                <div class=""><i class="bi bi-book"></i></div>
                <h3>Library & Information Science (LIS)</h3>
                <p>Preserve and provide access to information resources with digital tools.</p>
                <ul>
                    <li>Digital Libraries</li>
                    <li>Information Architecture</li>
                    <li>Data Curation</li>
                    <li>Research Methods</li>
                </ul>
                <a href="{{ url('/contact') }}" class="btn btn-purple">Learn More</a>
            </div>
        </div>

       
        <div class="cta-card">
            <h2>Ready to Start Your Journey?</h2>
            <p>Contact us to learn more about admission requirements and program details.</p>
            <a href="{{ url('/contact') }}" class="btn btn-gradient">Get Started Today</a>
        </div>
    </div>
</section>
@endsection

@section('script')
@endsection