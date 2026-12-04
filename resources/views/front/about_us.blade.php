@extends('layouts.real')
@section('title')
About Us
@endsection
@section('content')
<style>
    .about-sec {
        padding: 80px 0 60px;
    }

    /* ---------- Intro ---------- */
    .about-intro-img img {
        width: 100%;
        border-radius: 12px;
        object-fit: cover;
    }

    .about-intro-content .sub-title {
        color: #fda40b;
        font-size: 15px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: inline-block;
    }

    .about-intro-content h2 {
        color: #071c34;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 20px;
    }

    .about-intro-content h2 span {
        color: #fda40b;
    }

    .about-intro-content p {
        color: #5a6473;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .about-points {
        list-style: none;
        padding: 0;
        margin: 25px 0 0;
    }

    .about-points li {
        color: #071c34;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .about-points li i {
        color: #fda40b;
        font-size: 22px;
        margin-right: 12px;
    }

    /* ---------- Stats ---------- */
    .about-stats {
        background: #071c34;
        border-radius: 12px;
        padding: 45px 20px;
        margin-top: 60px;
    }

    .stat-box {
        text-align: center;
        color: #fff;
        padding: 15px 0;
    }

    .stat-box h3 {
        color: #fda40b;
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .stat-box span {
        color: #cfd6e0;
        font-size: 16px;
        text-transform: capitalize;
    }

    /* ---------- Mission / Vision ---------- */
    .mv-box {
        background: #f7f8fa;
        border-radius: 12px;
        padding: 35px 30px;
        height: 100%;
        border-bottom: 4px solid #fda40b;
        transition: all 0.3s ease-in-out;
    }

    .mv-box:hover {
        background: #071c34;
        transform: translateY(-6px);
    }

    .mv-box:hover h3,
    .mv-box:hover p {
        color: #fff;
    }

    .mv-box .mv-icon i {
        font-size: 46px;
        color: #fda40b;
        margin-bottom: 18px;
        display: inline-block;
    }

    .mv-box h3 {
        color: #071c34;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .mv-box p {
        color: #5a6473;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* ---------- Why Choose Us ---------- */
    .section-head {
        text-align: center;
        margin-bottom: 45px;
    }

    .section-head span {
        color: #fda40b;
        font-size: 15px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-head h2 {
        color: #071c34;
        font-size: 30px;
        font-weight: 700;
        margin-top: 8px;
    }

    .feature-box {
        text-align: center;
        padding: 35px 25px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 6px 24px rgba(7, 28, 52, 0.08);
        height: 100%;
        transition: all 0.3s ease-in-out;
        margin-bottom: 24px;
    }

    .feature-box:hover {
        transform: translateY(-6px);
    }

    .feature-box .feature-icon {
        width: 80px;
        height: 80px;
        line-height: 80px;
        border-radius: 50%;
        background: #071c34;
        margin: 0 auto 22px;
    }

    .feature-box .feature-icon i {
        font-size: 36px;
        color: #fda40b;
    }

    .feature-box h4 {
        color: #071c34;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .feature-box p {
        color: #5a6473;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* ---------- CTA ---------- */
    .about-cta {
        background: #071c34;
        border-radius: 12px;
        padding: 50px 40px;
        margin-top: 60px;
        text-align: center;
    }

    .about-cta h2 {
        color: #fff;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .about-cta p {
        color: #cfd6e0;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .about-cta .btn {
        background: #fda40b;
        border-color: #fda40b;
        color: #071c34;
        font-weight: 700;
        padding: 12px 34px;
        border-radius: 6px;
        text-transform: capitalize;
    }

    .about-cta .btn:hover {
        background: #fff;
        border-color: #fff;
    }

    @media screen and (max-width: 991px) {
        .about-intro-content {
            margin-top: 30px;
        }

        .about-intro-content h2 {
            font-size: 26px;
        }

        .stat-box {
            margin-bottom: 15px;
        }
    }
</style>

<!-- about page -->
<section class="about-sec">
    <div class="container">

        <!-- Intro -->
        <div class="row align-items-center">
            <div class="col-md-6 col-12">
                <div class="about-intro-img">
                    <img src="{{ asset('new_theme/images/about-99hoger.jpg') }}" alt="99Hoger Real Estate Ahmedabad">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="about-intro-content">
                    <span class="sub-title">About Us</span>
                    <h2>Welcome to <span>99Hoger</span> &mdash; Your Trusted Real Estate Partner in Ahmedabad</h2>
                    <p>
                        99Hoger is a leading real estate company based in Ahmedabad, dedicated to helping families
                        and investors find the perfect property. From premium apartments and modern villas to
                        commercial spaces and plots, we connect people with homes and opportunities that match
                        their dreams and budget.
                    </p>
                    <p>
                        With deep roots in the Ahmedabad market and a customer-first approach, our team brings
                        transparency, local expertise and genuine care to every deal &mdash; whether you are buying,
                        selling or renting.
                    </p>
                    <ul class="about-points">
                        <li><i class="las la-check-circle"></i> Verified properties across Ahmedabad</li>
                        <li><i class="las la-check-circle"></i> Transparent pricing, no hidden charges</li>
                        <li><i class="las la-check-circle"></i> End-to-end support from search to handover</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="about-stats">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>1500+</h3>
                        <span>Properties Listed</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>1200+</h3>
                        <span>Happy Clients</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>10+</h3>
                        <span>Years of Experience</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>50+</h3>
                        <span>Expert Agents</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission / Vision -->
        <div class="row" style="margin-top:60px;">
            <div class="col-md-6 col-12" style="margin-bottom:24px;">
                <div class="mv-box">
                    <div class="mv-icon"><i class="las la-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>
                        To make property buying, selling and renting simple, transparent and stress-free for
                        every customer in Ahmedabad &mdash; backed by honest advice and reliable service.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-12" style="margin-bottom:24px;">
                <div class="mv-box">
                    <div class="mv-icon"><i class="las la-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>
                        To become Ahmedabad's most trusted real estate brand by helping people find not just
                        properties, but places they are proud to call home.
                    </p>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="section-head" style="margin-top:60px;">
            <span>Why Choose Us</span>
            <h2>What Makes 99Hoger Different</h2>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 col-12">
                <div class="feature-box">
                    <div class="feature-icon"><i class="las la-home"></i></div>
                    <h4>Wide Property Range</h4>
                    <p>Apartments, villas, plots and commercial spaces across every major area of Ahmedabad.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12">
                <div class="feature-box">
                    <div class="feature-icon"><i class="las la-handshake"></i></div>
                    <h4>Trusted &amp; Transparent</h4>
                    <p>Verified listings and clear pricing so you always know exactly what you are paying for.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12">
                <div class="feature-box">
                    <div class="feature-icon"><i class="las la-map-marked-alt"></i></div>
                    <h4>Local Expertise</h4>
                    <p>Years of on-ground knowledge of Ahmedabad's neighbourhoods, prices and growth areas.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12">
                <div class="feature-box">
                    <div class="feature-icon"><i class="las la-headset"></i></div>
                    <h4>Dedicated Support</h4>
                    <p>A friendly team that guides you from your first search right through to the final handover.</p>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="about-cta">
            <h2>Looking for your dream property in Ahmedabad?</h2>
            <p>Let 99Hoger help you find the right home or investment today.</p>
            <a href="{{ route('contact') }}" class="btn">Get in Touch</a>
        </div>

    </div>
</section>
@endsection