
<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="{{asset('admincss/img/avatar-2.jpg')}}" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Waseem Khan</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{url('/user')}}"> <i class="icon-home"></i>Users </a></li>

                <li><a href="{{url('/foodmenu')}}"> <i class="icon-grid"></i>Food Menu</a></li>
               
                
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Reservation</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">

                    <li><a href="{{url('/view_reservation')}}">View Status</a></li>

                    
                    
                  </ul>
                </li>
                <li class="active"><a href="{{url('/view_chefs')}}"> <i class="icon-home"></i>Chefs</a></li>

              

               <li><a href="{{url('/order')}}"> <i class="icon-home"></i>Order Status</a></li>
       
      </nav>
</div>