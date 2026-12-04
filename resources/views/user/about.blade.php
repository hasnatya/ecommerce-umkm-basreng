@section('title', 'About')
<x-user.layout>

    <section id="page-header" class="page-header">
    </section>

    <section id="about-head" class="section-p1">
        <img src="{{asset('img/about.png')}}" alt="">

        <div>
            <h2>Who We Are?</h2>

            <p>
                <b>Spicy Crunch</b> is more than just a snack brand, it’s a bold flavor experience created for spicy
                food lovers who crave intense heat and satisfying crunch in every bite.
                We combine premium ingredients, signature seasoning, and modern packaging to transform classic
                Indonesian snacks into a trendy and addictive snack sensation.
                <br><br>
                From fiery basreng and crispy makaroni to crunchy keripik kaca and savory keripik usus, every product is
                carefully crafted to deliver consistent quality, rich flavor, and unforgettable texture.
                <br><br>
                At Spicy Crunch, we believe snacks should be exciting, flavorful, and visually iconic — making every
                moment more fun, spicy, and satisfying.
            </p>

            <abbr title="">
                Premium Quality • Bold Flavor • Addictive Crunch • Made for Spice Lovers
            </abbr>

            <br><br>

            <marquee bgcolor="#471c15" loop="-1" scrollamount="6" width="100%"
                style="color:#F6C33B; padding: 10px; border-radius: 8px;">
                SPICY CRUNCH — Fiery Flavor, Premium Crunch • Basreng • Makaroni • Keripik Kaca • Keripik Usus
            </marquee>
        </div>
    </section>
</x-user.layout>
