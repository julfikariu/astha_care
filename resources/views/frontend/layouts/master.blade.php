<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Astha Nursing Home Care provides compassionate and professional care for your loved ones.">
    <meta name="keywords" content="Nursing Home, Elderly Care, Professional Care, Medical Assistance, Personal Care">
    <meta name="author" content="Astha Nursing Home Care">

    <title>Astha Nursing Home Care</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('/frontend') }}/css/styles.css">
</head>
<body>
    @include('frontend.partial.header')

    @yield('content')

    @include('frontend.partial.footer')

<!-- Main JS File -->
<script src="{{ asset('/frontend') }}/js/script.js"></script>
<script>
    const images = @json($photos->map(fn($photo) => asset('uploads/photos/' . $photo->image)));

    let currentIndex = 0;

    function openPopup(index) {
        const popup = document.getElementById('popup');
        const popupImg = document.getElementById('popup-img');
        currentIndex = index;
        popupImg.src = images[currentIndex];
        popup.style.display = 'flex';
    }

    function closePopup() {
        const popup = document.getElementById('popup');
        popup.style.display = 'none';
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        const popupImg = document.getElementById('popup-img');
        popupImg.src = images[currentIndex];
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        const popupImg = document.getElementById('popup-img');
        popupImg.src = images[currentIndex];
    }

    function toggleFaq(questionElement) {
        const faqItem = questionElement.parentElement;
        const answerElement = faqItem.querySelector('.faq-answer');
        const icon = faqItem.querySelector('.toggle-icon');

        if (faqItem.classList.contains('active')) {
            answerElement.style.maxHeight = '0';
            faqItem.classList.remove('active');
        } else {
            document.querySelectorAll('.faq-item.active').forEach(item => {
                item.querySelector('.faq-answer').style.maxHeight = '0';
            item.classList.remove('active');
        });
            answerElement.style.maxHeight = answerElement.scrollHeight + 'px';
            faqItem.classList.add('active');
        }
    }

</script>

</body>
</html>
