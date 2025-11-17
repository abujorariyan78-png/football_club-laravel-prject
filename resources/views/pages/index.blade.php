<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
     <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
    integrity="sha256-eZrrJcwDc/3uDhsdt61sL2oOBY362qM3lon1gyExkL0="
    crossorigin="anonymous"
    />
    <title>football</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item ">
          <a class="nav-link active text-white " aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Clubs</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">World cup 2023</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">upcoming Matches</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#"> contact</a>
        </li>
        
      </ul>
      <form class="d-flex" role="search">
        <button class="btn btn-danger" type="submit">Log Out</button>
      </form>
    </div>
  </div>
  .
</nav>
<!-- hero sections start -->



<div class="row row row-cols-1 row-cols-md-2 bg-primary align-items-center">
  <div class="col">
   <div class="box gap-1">
    <h1 class="p-5 text-white fs-1">{{ $main->title }}</h1>
    <h1 class="p-5 text-white fs-1">{{ $main->sub_title }}</h1>
    <a class="btn btn-danger ms-5" href="#">Watch Live</a>
   </div>
  </div>
  <div class="col">
    <img class="img-fluid m-2" src="{{url($main->main_image)}} " alt="">
  </div>
</div>
 <!-- hero sections end -->

 <!-- card start -->
  <div class="container">
  <div class="row row-cols-1 row-cols-md-3 g-4 mt-5">

    @if (count($card)>0)
    @foreach ($card as $card)
       <div class="col">
    <div class="card h-100">
      <img src="{{ url($card->card_image) }}" class="card-img-top" alt="...">
      <div class="card-body">
        <h4 class="card-title">{{ $card->title }}</h4>
        <p class="card-text">{{ $card->sub_title }}</p>
      </div>
     
    </div>
   </div>
    @endforeach
      
    @endif
 
  </div>
</div>
</div>
  <!-- card end -->

  <!-- match start -->
   <div class="container mt-5">
    <div class="row row-cols-1 row-cols-md-2">
      <div class="col">
        <div class="">
  <div class="card-header">
    
  </div>
  <div class="card-body">
    <h1 class="card-title">All Highlights Copa <br>America 2021</h1>
    <p class="card-text">Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.</p>
    <a href="#" class="btn btn-danger mb-sm-3">Watch Live</a>
  </div>
</div>
      </div>
      <div class="col"> <img class="img-fluid" src="{{ asset('img/match.png') }}" alt=""></div>
    </div>
   </div>
   <!-- match end -->

   <div class="container mt-5 text-center">
    <div class="row row-cols-1">
      <img src="{{ asset('img/Logo.png') }}" alt="">
    </div>

   </div>


   <!-- icon group start -->
    <div class="container d-flex justify-content-center">
      <div class="icon-group d-flex gap-3">
        <div class="icon-li">
          <i class="fa fa-instagram" aria-hidden="true"></i>
        </div>
        <div class="icon-li">
        <i class="fa fa-twitter" aria-hidden="true"></i>
        </div>
        <div class="icon-li">
        <i class="fa fa-youtube-play" aria-hidden="true"></i>
        </div>
        <div class="icon-li">
       <i class="fa fa-facebook-official" aria-hidden="true"></i>
      </div>
    </div>
   
    </div>
     <h5 class="text-center">Responsive Football web site with Bootstrap</h5>

     <h5 class="text-center">© 2025 <span class="text-primary">Abujor</span></h5>


    <!-- icon group end -->


</body>
</html>