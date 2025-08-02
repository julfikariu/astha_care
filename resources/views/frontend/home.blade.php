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
                <i class="fa-solid fa-user-nurse service-icon"></i>
                <h3>Personal Care</h3>
                <p>Assistance with daily activities such as bathing, dressing, and grooming.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-stethoscope service-icon"></i>
                <h3>Medical Assistance</h3>
                <p>Regular medical checkups and supervision by trained medical professionals.</p>
            </div>
            <div class="service">
                <i class="fa-solid fa-walking service-icon"></i>
                <h3>Physical Therapy</h3>
                <p>Helping patients recover and maintain mobility through personalized physical therapy.</p>
            </div>
        </div>
    </section>
    

    <section id="gallery" class="gallery">
        <h2>Gallery</h2>
        <div class="gallery-container">
            @foreach ($photos as $key => $photo)
                <div class="gallery-item">
                    <img src="{{ asset('uploads/photos/'.$photo->image) }}" alt="Caregiver assisting an elderly" onclick="openPopup({{ $key}})">
                </div>
            @endforeach
        </div>
         <!-- Popup -->
        <div id="popup" class="popup">
            <span class="popup-close" onclick="closePopup()">&times;</span>
            <button class="popup-prev" onclick="prevImage()">&#10094;</button>
            <img class="popup-image" id="popup-img" src="" alt="Popup Image">
            <button class="popup-next" onclick="nextImage()">&#10095;</button>
        </div>
    </section>

    <section id="faq" class="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>What services do you provide?</h3>
                <span class="toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>We offer personal care, medical assistance, and physical therapy tailored to individual needs.</p>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>How do I book your services?</h3>
                <span class="toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>You can contact us via the form on our website or call us directly for more information.</p>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>What are your operating hours?</h3>
                <span class="toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>We are available 24/7 to ensure your loved ones receive continuous care.</p>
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
