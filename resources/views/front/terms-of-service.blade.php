@extends('front.layouts.app')

@section('content')

<div class="main">

<section id="home" style="padding-top:70px;">
    <div class="homehero position-relative">
    <!-- Image -->
    <img src="{{asset('front-assets/img/hero.jpg')}}" alt="Workforce Solutions"
         class="w-100" style=" height:700px; object-fit: cover;">

    <!-- Full overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
          style="background: rgba(6, 42, 78, 0.9);"></div>

    <!-- Text -->
    <div class="container position-absolute top-50 start-50 translate-middle text-white text-center">
        <h1 class="display-3 fw-bold mb-3">
            Reliable, Compliant & Skilled Workforce Solutions
        </h1>
        <p class="fs-4 mb-5">
            Connecting businesses with trained, job-ready workers while ensuring full
            compliance with Malaysian labor laws.
        </p>
       <button type="button" class=" btn btn-custom bg-white rounded-0">Request Manpower Proposal</button>
    </div>
    </div>
</section>

</div>
@endsection
