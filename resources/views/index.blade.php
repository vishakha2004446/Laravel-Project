@extends('layouts.app')

@section('content')
<section id="hero">
    <h4>Trade-in-offer</h4>
    <h2>Super value deals</h2>
    <h1>On All Products</h1>
    <p>save more with coupons & up 30% off</p>
    <button>Shop Now</button>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Modern Design</p>

    <div class="pro-container">
        @for($i=1; $i<=8; $i++)
            <div class="pro">
                <img src="{{ asset('img/products/f'.$i.'.jpg') }}">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
                    <div class="star">
                        @for($s=1;$s<=5;$s++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <h4>RS.999</h4>
                </div>
                <a href="#"><i class="fa fa-shopping-cart cart"></i></a>
            </div>
        @endfor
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
