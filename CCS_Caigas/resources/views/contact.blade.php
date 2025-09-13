@extends('layout')

@section('title','How to Contact')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">

@section('content')


    <nav class="navbar">
        <div class="container">
            <a class="brand" href="{{ url('/home') }}">CCS</a>
            <ul class="nav-links">
                <li><a href="{{ url('/home') }}"><i class="bi bi-house"></i> Home</a></li>
                <li><a href="{{ url('/about') }}"><i class="bi bi-person"></i> About</a></li>
                <li><a href="{{ url('/contact') }}" class="active"><i class="bi bi-envelope"></i> Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="contact-section">
        <div class="container">

        
            <div class="header">
                <h1>Get in Touch</h1>
                <p>
                    Have questions about our programs or want to discuss a project? 
                    I'd love to hear from you. Reach out and let's start a conversation.
                </p>
            </div>

            <div class="contact-grid">
                
                <div>
                    <div class="card">
                        <h2>Contact Information</h2>
                        <div class="info-list">
                            <a href="/contact" class="info-item">
                                <i class="bi bi-envelope"></i>
                                <div>
                                    <h3>Email</h3>
                                    <p>johncaigas@my.cspc.edu.ph</p>
                                </div>
                            </a>
                            <a href="/contact" class="info-item">
                                <i class="bi bi-telephone"></i>
                                <div>
                                    <h3>Phone</h3>
                                    <p>+63 09922281462</p>
                                </div>
                            </a>
                            <div class="info-item">
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <h3>Location</h3>
                                    <p>Camarines Sur, Nabua</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            
                <div class="card">
                    <h2>Send a Message</h2>
                    <form id="contactForm">
                        <div class="form-grid">
                            <div>
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div>
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>

                        <div>
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div>
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            Send Message <i class="bi bi-send"></i>
                        </button>
                    </form>
                </div>
            </div>

            
            <div class="back-home">
                <a href="{{ url('/home') }}">← Back to Home</a>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            alert('Thank you for your message! I will get back to you soon.');
            this.reset();
        });
    </script>
@endsection
