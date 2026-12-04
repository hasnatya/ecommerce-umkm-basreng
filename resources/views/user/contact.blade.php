@section('title', 'Contact')
<x-user.layout>

    <section id="contact-details" class="section-p1">
    <div class="details">
        <span>GET IN TOUCH</span>
        <h2>Visit one of our agency locations or contact us today</h2>
        <h3>Head Office</h3>
        <div>
            <li>
                <i class="fal fa-map"></i>
                <p>A10 Teknik Informatika UNESA</p>
            </li>
            <li>
                <i class="far fa-envelope"></i>
                <p>spicycrunch@example.com</p>
            </li>
            <li>
                <i class="fas fa-phone-alt"></i>
                <p>08123456789</p>
            </li>
            <li>
                <i class="far fa-clock"></i>
                <p>Online</p>
            </li>
        </div>
    </div>
    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.334260589251!2d112.722702475248!3d-7.316296892691753!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb77985f5b71%3A0x8226ca493dd1aea9!2sGedung%20A10%20Teknik%20Informatika%20UNESA!5e0!3m2!1sid!2sid!4v1779106016848!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    </section>

    <section id="form-details">
        <form action="">
            <span>LEAVE A MESSAGE ABOUT OUR PRODUCT</span>
            <h2>We love to hear from you</h2>
            <input type="text" placeholder="Your Name">
            <input type="text" placeholder="E-mail">
            <input type="text" placeholder="Subject">
            <textarea name="" id="" cols="30" rows="10" placeholder="Your Message"></textarea>
            <button class="normal">Submit</button>
        </form>

        <div class="snack">
            <div>
                <img src="{{asset('img/gambar1 (1).jpg')}}" alt="">
                <p><span>Basreng </span> Gurih & Pedas </p>
            </div>
            <div>
                <img src="{{asset('img/gambar1 (2).jpg')}}" alt="">
                <p><span>Makroni Pedas </span> Kriuk Nagih!! </p>    </div>
            <div>
                <img src="{{asset('img/gambar1 (6).jpg')}}" alt="">
                <p><span>Keripik Kaca </span> Tipis, Renyah, Pedas Unik! </p>
            </div>
            <div>
                <img src="{{asset('img/gambar 1.5.jpg')}}" alt="">
                <p><span>Keripik Usus </span> Renyah, Gurih, Pedas Nendang! </p>
            </div>
        </div>
    </section>
</x-user.layout>