@section('title', 'Blog')
<x-user.layout>
    <section id="page-header" class="blog-header">
        <h2>Behind The Crunch</h2>
        <p>A closer look at the heat, flavor, and creativity inside Spicy Crunch.</p>
    </section>

    <section id="blog">
        <div class="blog-box"> 
            <div class="blog-img"> 
                <img src="{{asset('img/blog1.png')}}" alt=""> 
            </div> 
            <div class="blog-details"> 
                <h4>The Secret Behind Our Spicy Flavor</h4> 
                <p>Discover how our signature chili seasoning creates the perfect balance of spicy, savory, and addictive crunch in every bite.</p> 
                <a href="#">CONTINUE READING</a> 
                <p>05/10</p> 
            </div> 
        </div>

         <div class="blog-box"> 
            <div class="blog-img"> 
                <img src="{{asset('img/blog2.png')}}" alt=""> 
            </div> 
            <div class="blog-details"> 
                <h4>Why Crunch Makes Snacks More Addictive</h4> 
                <p>Crispy texture, bold seasoning, and intense flavor — learn why crunchy snacks are everyone’s comfort craving.</p> 
                <a href="#">CONTINUE READING</a> 
                <p>11/10</p> 
            </div> 
        </div>

         <div class="blog-box"> 
            <div class="blog-img"> 
                <img src="{{asset('img/blog3.png')}}" alt=""> 
            </div> 
            <div class="blog-details"> 
                <h4>What Makes Keripik Kaca So Unique?</h4> 
                <p>Thin, crispy, spicy, and satisfying. Explore why keripik kaca became one of Indonesia’s favorite spicy snacks.</p> 
                <a href="#">CONTINUE READING</a> 
                <p>13/10</p> 
            </div> 
        </div>

         <div class="blog-box"> 
            <div class="blog-img"> 
                <img src="{{asset('img/blog4.png')}}" alt=""> 
            </div> 
            <div class="blog-details"> 
            <h4>From Street Snack to Premium Packaging</h4> 
                <p>We transformed classic spicy snacks into modern premium products with bold packaging and unforgettable flavor.</p> 
                <a href="#">CONTINUE READING</a> 
                <p>16/11</p> 
            </div> 
        </div>

        <div class="blog-box d-flex align-items-center"> 
            <div class="blog-img flex-shrink-0 me-3" style="width: 50%;">
                <div class="ratio ratio-16x9">
                    <video width="100%" height="300px" autoplay muted loop controls>
                        <source src="{{asset('vidio/vidio1.mp4')}}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>

            <div class="blog-details flex-grow-1"> 
                <h4>How We Create the Ultimate Spicy Crunch</h4> 
                <p>ake a behind-the-scenes look at how our snacks are seasoned, packed, and made extra crunchy every day.</p> 
                <a href="#">CONTINUE READING</a> 
            </div> 
            <p class="position-absolute end-0 pe-3 text-secondary opacity-50">02/02</p> 
        </div>
    </section>

    <section id="pagination" class="section-p1">
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#">4</a>
        <a href="#">5</a>
        <a href="#"><i class="fas fa-long-arrow-alt-right"></i></a>
    </section>
 </x-user.layout>