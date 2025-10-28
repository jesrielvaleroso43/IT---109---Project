@extends('layouts.front')

@section('content')

    <div class="inn-banner">
        <div class="container">
            <div class="row">
                <h4>{{ $page->title }}</h4>
                <p> </p>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a>
                    </li>
                    <li><a href="{{ url($page->url_title) }}">{{  $page->title }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="inn-body-section">
        <div class="container">
            <div class="row">
                <div class="page-head">
                    <h2>{{ $page->title }}</h2>
                    <div class="head-title">
                        <div class="hl-1"></div>
                        <div class="hl-2"></div>
                        <div class="hl-3"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <p>{{ $page->description }}</p>
            </div>
        </div>
    </div>

    <div class="about-hero" style="padding: 60px 0; text-align: center; background: #f8f9fa;">
        <h1 style="font-size: 2.8rem; font-weight: bold; margin-bottom: 20px;">Welcome to Amarah Hotel</h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto;">
            Combining modern comfort with the simplicity of life, Amarah Hotel is the gateway to the CARAGA region. 
            Named after a biblical term meaning "Gift of God," our hotel offers panoramic city views and caters to both business and leisure travelers.
        </p>
    </div>

    <div class="about-section" style="display: flex; flex-wrap: wrap; align-items: center; padding: 60px 0;">
        <div style="flex: 1; min-width: 300px; padding: 20px;">
            <h2 style="font-size: 2rem; font-weight: 600;">More than just a room, it's an experience</h2>
            <p>
                Our rooms are crafted with care to fit every traveler—whether you're flying solo or rolling in with a group. 
                With spacious, modern vibes and one-of-a-kind hand-painted art-deco pieces, you'll experience the family's creative touch in every corner. 
                Whether you're here for work or play, our rooms are the perfect blend of comfort and style for a relaxing stay.
            </p>
            <a href="{{ url('/room_type') }}" style="color: #e74c3c; font-weight: bold;">Take a Look &gt;&gt;</a>
        </div>
        <div style="flex: 1; min-width: 300px; padding: 20px;">
            <img src="{{ asset('front/images/about.jpg') }}" alt="Hotel Room" style="width: 100%; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
        </div>
    </div>

    <div class="about-section" style="display: flex; flex-wrap: wrap; align-items: center; padding: 60px 0; background: #f8f9fa;">
        <div style="flex: 1; min-width: 300px; padding: 20px;">
            <img src="{{ asset('front/images/pool.jpg') }}" alt="Hotel Pool" style="width: 100%; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
        </div>
        <div style="flex: 1; min-width: 300px; padding: 20px;">
            <h2 style="font-size: 2rem; font-weight: 600;">A Splashing Good Time</h2>
            <p>
                Enjoy our relaxing pool area, perfect for unwinding after a day of exploring the city. 
                Whether you want to swim, sunbathe, or sip a cool drink, our pool is your oasis in the heart of Butuan.
            </p>
        </div>
    </div>
@endsection
