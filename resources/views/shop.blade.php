@extends('layouts.app')

@section('content')

<!-- shop section -->
<section id="product1" class="section-p1">
    <div class="pro-container">

        @php
            $products = [
                ['img'=>'f1.jpg'],
                ['img'=>'f2.jpg'],
                ['img'=>'f3.jpg'],
                ['img'=>'f4.jpg'],
                ['img'=>'f5.jpg'],
                ['img'=>'f6.jpg'],
                ['img'=>'f7.jpg'],
                ['img'=>'f8.jpg'],
                ['img'=>'n1.jpg'],
                ['img'=>'n2.jpg'],
                ['img'=>'n3.jpg'],
                ['img'=>'n4.jpg'],
                ['img'=>'n5.jpg'],
                ['img'=>'n6.jpg'],
                ['img'=>'n7.jpg'],
                ['img'=>'n8.jpg'],
            ];
        @endphp

        @foreach($products as $product)
            <div class="pro">
                <img src="{{ asset('img/products/'.$product['img']) }}" alt="">

                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
                    <h4>RS.999</h4>
                </div>

                <a href="#">
                    <i class="fa fa-shopping-cart cart"></i>
                </a>
            </div>
        @endforeach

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
@endsection
