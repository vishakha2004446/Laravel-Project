@extends('layouts.app')

@section('content')

<!-- why section -->
<section class="why_section layout_padding">
    <div class="container">

        <div class="heading_container heading_center">
            <h2>Why Shop With Us</h2>
        </div>

        <div class="row">

            <!-- Box 1 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="detail-box">
                        <h5>Fast Delivery</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

            <!-- Box 2 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="detail-box">
                        <h5>Free Shipping</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

            <!-- Box 3 -->
            <div class="col-md-4">
                <div class="box">
                    <div class="detail-box">
                        <h5>Best Quality</h5>
                        <p>variations of passages of Lorem Ipsum available</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
 <section id="newsletter" class="section-p1 section-m1">
        <div class="newstext">
            <h4>Sign Up For Newsletters</h4>
            <p>Get Email updates about our letest shop and <span>special offers.</span></p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your Email Address">
            <button class="normal">Sign Up</button>
        </div>
    </section>
<!-- end why section -->

@endsection
