@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<!-- About Section -->

<section id="about" class="section">
    
    <div class="container">

        <h2 class="section-title">About </h2>
        <div class="basta">
             <div class=container1>
            <img src="https://th.bing.com/th/id/OIF.F8FY1UHX8D9uIGArzqMT5A?w=294&h=180&c=7&r=0&o=7&pid=1.7&rm=3" alt="Hardware Troubleshooting & Repair" class="service-image">
        </div>
          <div class="content">
            <h1>GLOBAL RECIPROCAL COLLEGES</h1>
            <p>afsafsdfgsjdniluhsdiashdiasfiauhfna</p>
          </div>

           <div class="basta">
             <div class=container1>
            <img src="https://th.bing.com/th/id/OIF.F8FY1UHX8D9uIGArzqMT5A?w=294&h=180&c=7&r=0&o=7&pid=1.7&rm=3" alt="Hardware Troubleshooting & Repair" class="service-image">
        </div>
          <div class="content">
            <h1>GLOBAL RECIPROCAL COLLEGES</h1>
            <p>afsafsdfgsjdniluhsdiashdiasfiauhfna</p>
          </div>
           <div class="basta">
             <div class=container1>
            <img src="https://th.bing.com/th/id/OIF.F8FY1UHX8D9uIGArzqMT5A?w=294&h=180&c=7&r=0&o=7&pid=1.7&rm=3" alt="Hardware Troubleshooting & Repair" class="service-image">
        </div>
          <div class="content">
            <h1>GLOBAL RECIPROCAL COLLEGES</h1>
            <p>afsafsdfgsjdniluhsdiashdiasfiauhfna</p>
          </div>

        </div>

          
       

    </div>

</section>

Projects Section 

<section id="projects" class="section bg-light">

    <div class="contact.container">

        <h2 class="section-contact">Contact</h2>

      <div class="contant">
             <div class=1>
            <p>Name</p>
            <p>Email</p>
            <p>Message</p>
            <p>Submit</p>
        </div>

    </div>

</section>

