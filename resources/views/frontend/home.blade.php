@extends('frontend.layouts.master')

@section('content')

    <section id="home" class="hero">
        <h2>Welcome to Astha Nursing Home Care</h2>
        <p>Providing compassionate and professional care for your loved ones</p>
    </section>

    <section id="about" class="about">
        <h2>About Us</h2>
        <p>At Astha Nursing Home Care, we provide high-quality care in a warm and safe environment. Our dedicated staff is committed to enhancing the well-being and quality of life for elderly individuals who need assistance with daily living activities.</p>
    </section>

    <section id="services" class="services">
        <h2>Our Services</h2>
        <div class="service-list">
            <div class="service">
                <h3>Personal Care</h3>
                <p>Assistance with daily activities such as bathing, dressing, and grooming.</p>
            </div>
            <div class="service">
                <h3>Medical Assistance</h3>
                <p>Regular medical checkups and supervision by trained medical professionals.</p>
            </div>
            <div class="service">
                <h3>Physical Therapy</h3>
                <p>Helping patients recover and maintain mobility through personalized physical therapy.</p>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <p>If you have any questions or need assistance, feel free to get in touch with us.</p>
        @if (session()->has('success'))
            <div class="alert_success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('contact.store') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
            @error('name')
            <div class="invalid_feedback">{{ $message }}</div>
            @enderror
            <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}" required>
            @error('email')
            <div class="invalid_feedback">{{ $message }}</div>
            @enderror
            <textarea class="input_message" name="message" placeholder="Your Message" >{{ old('message') }}</textarea>
            @error('message')
            <div class="invalid_feedback">{{ $message }}</div>
            @enderror
           <div class="">
               <button type="submit">Send Message</button>
           </div>
        </form>
    </section>

@endsection
