@extends('layouts.front')

@section('content')
    <!-- Hero Section with Custom Background and Text -->
    <div style="position: relative; width: 100ww; height: 100vh; min-height: 400px; background: url('/image/hotel-bg.jpg') center center/cover no-repeat; display: flex; align-items: center; justify-content: center;">
        <div style="width: 100%; text-align: center; color: #fff; background: rgba(0,0,0,0.4); padding: 40px 20px;">
            <div style="font-size: 2.1rem; letter-spacing: 2px; margin-bottom: 18px; font-weight: 400;">
                Have a look around and experience Butuan's Hospitality, modern comfort
            </div>
            <div style="font-size: 6rem; font-weight: bold; margin-bottom: 18px; letter-spacing: 2px;">
                AMARAH HOTEL
            </div>
            <div style="font-size: 1.5rem; max-width: 700px; margin: 0 auto;">
                Combining modern comfort with the simplicity of life, Amarah Hotel is the gateway to the CARAGA region. Named after a biblical term meaning "Gift of God," and with its stunning architectural design offering panoramic city views, my home caters to both business and leisure travelers.
            </div>
        </div>
    </div>
    <!--End Hero Section-->
    <!--HOTEL ROOMS SECTION-->

    @if(count($room_types) > 0)
    <div class="hom1 hom-com pad-bot-40">
        <div class="container">
            <div class="row">
                <div class="hom1-title">
                    <h2>Our Hotel Rooms</h2>
                    <div class="head-title">
                        <div class="hl-1"></div>
                        <div class="hl-2"></div>
                        <div class="hl-3"></div>
                    </div>
                    <p>Every hotel stay provides you with great experience and hospitality.</p>
                </div>
            </div>
            
        </div>
    </div>
    @endif
    <!--END HOTEL ROOMS-->
@endsection
