<!DOCTYPE html>
<html lang="en">

<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/estilosproductos.css')}}">
</head>
<body>
    
          <!-- Start Landing Page -->
      <div class="landing-page">
        <header>
         <div class="container">
         <div class="grupo-logo">
         <img src="{{ asset('assets/Jhon Agro 1.png') }}" class="logo">
         <span class="nombre-sitio">AgroCatatumbo</span>
         </div>
            <ul class="links">
              <li><a href="{{ route('casa') }}">Inicio</a></li>
              <li><a href="{{ route('productos') }}">Productos</a></li>
              <li><a href="{{ route('sobrenosotros') }}">Sobre Nosotros</a></li>
              <li><a href="{{ route('contacto') }}">Contacto</a></li>
              <li><a href="{{ route('login') }}">Acceso</a></li>
              <li><a href="{{ route('register') }}">Registro</a></li>
            </ul>
          </div>
        </header>
        
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    </div>
    
    <!-- Carrusel fuera del container -->
<div class="container-fluid p-0">
  <div id="carouselAgro" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('assets/imagen1.jpg') }}" class="d-block w-100 banner-carousel" alt="Banner 1">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('assets/imagen2.jpg') }}" class="d-block w-100 banner-carousel" alt="Banner 2">
      </div>
    </div>

    <!-- Controles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselAgro" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselAgro" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Siguiente</span>
    </button>
  </div>
</div>

<!-- Sección categorías -->
<div class="container-fluid py-5 px-4 bg-light">
  <h4 class="mb-4 fw-bold">Explorar categorías</h4>
  <div class="row g-3">
    <!-- Categoría -->
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Frutas</span>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Verduras</span>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Lácteos</span>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Lácteos</span>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Lácteos</span>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="categoria-card" style="background-image: url('{{ asset('assets/imagen2.jpg') }}');">
        <span>Lácteos</span>
      </div>
    </div>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<div class="row mt-5">
  <!-- tarjetas de productos -->
</div>
    <div class="row text-center">
      <!-- Producto 1 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen1.jpg') }}" alt="Tomate Orgánico">
          </div>
          <div class="contenido-producto">
            <h5>Tomate Orgánico</h5>
            <p class="sku">SKU: TOM-001</p>
            <div class="precio">
              <span class="internet">$3.500</span>
              <span class="normal">$4.200</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 2 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen2.jpg') }}" alt="Papa Criolla">
          </div>
          <div class="contenido-producto">
            <h5>Papa Criolla</h5>
            <p class="sku">SKU: PAP-002</p>
            <div class="precio">
              <span class="internet">$2.800</span>
              <span class="normal">$3.400</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 3 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen3.jpg') }}" alt="Huevos Campesinos">
          </div>
          <div class="contenido-producto">
            <h5>Huevos Campesinos</h5>
            <p class="sku">SKU: HUE-003</p>
            <div class="precio">
              <span class="internet">$9.000</span>
              <span class="normal">$10.500</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 4 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen4 (1).jpg') }}" alt="Limón Tahití">
          </div>
          <div class="contenido-producto">
            <h5>Limón Tahití</h5>
            <p class="sku">SKU: LIM-004</p>
            <div class="precio">
              <span class="internet">$1.800</span>
              <span class="normal">$2.200</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 5 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen4 (2).jpg') }}" alt="Queso Campesino">
          </div>
          <div class="contenido-producto">
            <h5>Queso Campesino</h5>
            <p class="sku">SKU: QSC-005</p>
            <div class="precio">
              <span class="internet">$7.500</span>
              <span class="normal">$8.800</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 6 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen4 (3).jpg') }}" alt="Café Molido">
          </div>
          <div class="contenido-producto">
            <h5>Café Molido</h5>
            <p class="sku">SKU: CAF-006</p>
            <div class="precio">
              <span class="internet">$12.000</span>
              <span class="normal">$14.000</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>
       <!-- Producto 7 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen4 (4).jpg') }}" alt="Café Molido">
          </div>
          <div class="contenido-producto">
            <h5>Café Molido</h5>
            <p class="sku">SKU: CAF-006</p>
            <div class="precio">
              <span class="internet">$12.000</span>
              <span class="normal">$14.000</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div>

      <!-- Producto 8 -->
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="tarjeta-producto">
          <div class="imagen-producto">
            <img src="{{ asset('assets/imagen4 (5).jpg') }}" alt="Café Molido">
          </div>
          <div class="contenido-producto">
            <h5>Café Molido</h5>
            <p class="sku">SKU: CAF-006</p>
            <div class="precio">
              <span class="internet">$12.000</span>
              <span class="normal">$14.000</span>
            </div>
            <a href="#" class="btn btn-success btn-sm mt-2">Comprar</a>
          </div>
        </div>
      </div> 

    </div>
  </div>
</section>


</body>
</html>