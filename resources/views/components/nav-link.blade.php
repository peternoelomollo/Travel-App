     <!-- @props(['active'=> false]) -->
<!-- 

     <a {{$attributes}} >
      {{$slot}}
      </a> -->

      <nav class="navbar navbar-expand-lg bg-body-secondary d-flex">
  <div class="container-fluid d-flex justify-content-between align-items-center justify-items-center flex-direction-column">
    <div class="flex-shrink-1">
      <img src="#" alt="img" class="rounded-full h-0 w-10">
      <a class="navbar-brand" href="/">Web page </a>
    </div>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
        <li class="nav-item ">
          <a class="nav-link " aria-current="page" href="/">Home</a>
        </li>
        <li class="nav-item hover:bg-gray-700 hover:text-white">
          <a class="nav-link" href="/signup">signup</a>
        </li>
        <li class="nav-item hover:bg-gray-700 hover:text-white">
          <a class="nav-link" href="/profile">profile</a>
        </li>
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="/payment" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            payment
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">settings</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>