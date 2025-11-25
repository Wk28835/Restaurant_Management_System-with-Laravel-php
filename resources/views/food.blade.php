<section class="section" id="menu">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-heading">
                        <h6>Our Menu</h6>
                        <h2>Our selection of cakes with quality taste</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="menu-item-carousel">
            <div class="col-lg-12">
                <div class="owl-menu-item owl-carousel">

                    @foreach($data as $data)
    <!--above foreach method is enough to show food item however we have added form below because we are using
    submit button bellow as we have added add to cart button therefore it is necessary to use form tag -->
                    <form action="{{url('/add_cart',$data->id)}}" method="post">
                    @csrf
                    <div class="item">

<!--the images in below is just coming from class= card card1 because in this template they did some css changes now
if we want to show image of our own from our data base we simply add 
css style="background-image:url('/foodimage/{{($data->image)}}')" in order to maintain crousal design
whereas foodimage= folder which contains the images of database-->

                        <div style="background-image:url('/foodimage/{{$data->image}}');" class='card card1'>
                            <div class="price"><h6>${{$data->price}}</h6></div>
                            <div class='info'>
                              <h1 class='title'>{{$data->title}}</h1>
                              <p class='description'>{{$data->description}}</p>
                              <div class="main-text-button">
                                  <div class="scroll-to-section"><a href="#reservation">Make Reservation <i class="fa fa-angle-down"></i></a></div>

                                 
                              </div>
                            </div>
                        </div>
                        <input type="number" name="quantity" min="1" value="1" style="width: 80px;"/>
                        <input type="submit" value="Add to Cart"/>
                    </div>

                    </form>
                    @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Menu Area Ends ***** -->