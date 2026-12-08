<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credicells - Tienda en Línea</title>
    <!-- Bootstrap 4.6 y FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f7f9fc; color: #333; }
        
        /* NAVBAR CON AZUL CORPORATIVO */
        .navbar-credicells { 
            background-color: #056CB9; 
            border-bottom: 4px solid #FA8607; 
        }

        /* BOTÓN INICIAR SESIÓN */
        .btn-login-nav {
            background-color: transparent;
            color: #ffffff !important;
            border: 2px solid #ffffff;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 18px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        .btn-login-nav:hover {
            background-color: #ffffff;
            color: #056CB9 !important;
            text-decoration: none;
        }

        /* HERO BANNER */
        .hero-banner {
            background: linear-gradient(135deg, #056CB9 0%, #034f88 100%);
            color: white;
            padding: 55px 20px;
            text-align: center;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }

        .badge-finance {
            background-color: #FA8607;
            color: #ffffff;
            font-weight: bold;
            font-size: 13px;
            border-radius: 50px;
            padding: 8px 20px;
            box-shadow: 0 4px 10px rgba(250, 134, 7, 0.3);
        }

        /* BOTONES DE FILTRADO DE MARCA */
        .filter-badge {
            display: inline-block;
            padding: 10px 24px;
            background-color: #ffffff;
            color: #495057;
            font-weight: 600;
            border-radius: 50px;
            margin: 6px;
            border: 2px solid #e2e8f0;
            transition: all 0.25s ease;
            text-decoration: none !important;
        }
        .filter-badge:hover {
            border-color: #056CB9;
            color: #056CB9;
            transform: translateY(-2px);
        }
        .filter-badge.active {
            background-color: #056CB9;
            color: #ffffff;
            border-color: #056CB9;
            box-shadow: 0 4px 12px rgba(5, 108, 185, 0.3);
        }

        /* TARJETAS DE PRODUCTO */
        .product-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            background: #ffffff;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 24px rgba(0, 0, 0, 0.06);
        }
        .img-container {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-color: #f8fafc;
        }
        .img-container img { max-height: 100%; object-fit: contain; }
        
        .price-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 12px;
        }

        /* BOTÓN DE WHATSAPP */
        .btn-action {
            background-color: #25D366;
            color: white;
            font-weight: bold;
            border-radius: 50px;
            border: none;
            transition: all 0.2s;
        }
        .btn-action:hover { 
            background-color: #1eb856; 
            color: white; 
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
        }

        /* FAQ SECCIÓN */
        .faq-section {
            background-color: #ffffff;
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        .faq-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            margin-bottom: 12px;
            overflow: hidden;
            background: #ffffff;
        }
        .faq-header button {
            color: #1e293b !important;
            font-weight: 600;
            text-decoration: none !important;
            font-size: 1rem;
            padding: 18px 20px;
            width: 100%;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }
        .faq-header button:hover {
            background-color: #f8fafc;
        }
        .faq-header button[aria-expanded="true"] {
            color: #056CB9 !important;
            background-color: #f0f7fc;
        }
    </style>
</head>
<body>

    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-credicells shadow-sm py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand font-weight-bold d-flex align-items-center" href="{{ route('tienda.publica') }}">
                <span class="text-white tracking-wide" style="font-size: 1.2rem; letter-spacing: 0.5px;">CREDICELLS</span>
            </a>
            
            <a href="{{ url('/sistema') }}" class="btn-login-nav shadow-sm">
                <i class="fas fa-user-lock mr-1"></i> Iniciar Sesión
            </a>
        </div>
    </nav>

    <!-- Banner Principal -->
    <div class="hero-banner shadow-sm">
        <div class="container">
            <h1 class="display-4 font-weight-bold" style="font-size: 2.6rem;">Estrena Celular Hoy Mismo</h1>
            <p class="lead small opacity-90">Llévatelo a crédito de forma fácil, rápida y sin aval. ¡Tú eliges cómo pagar!</p>
            <div class="mt-4">
                <span class="badge badge-finance"><i class="fas fa-bolt mr-1"></i> Autorización en 5 Minutos</span>
            </div>
        </div>
    </div>

    <!-- Barra de Marcas -->
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h6 class="font-weight-bold text-muted text-uppercase small" style="letter-spacing: 1px;">Selecciona tu marca favorita</h6>
            <div class="d-flex flex-wrap justify-content-center mt-3">
                <a href="{{ route('tienda.publica') }}" 
                   class="filter-badge {{ !request()->has('marca') || request('marca') == '' ? 'active' : '' }}">
                    <i class="fas fa-th-large mr-1"></i> Todas las Marcas
                </a>

                @foreach($marcasDisponibles as $marca)
                    <a href="{{ route('tienda.publica', ['marca' => $marca]) }}" 
                       class="filter-badge {{ request('marca') == $marca ? 'active' : '' }}">
                        {{ strtoupper($marca) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Catálogo de Equipos -->
    <div class="container my-4">
        <hr class="my-4" style="border-top: 1px solid #e2e8f0;">
        
        <div class="row">
            @forelse($equipos as $equipo)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card product-card h-100 shadow-sm">
                    <div class="img-container">
                        <img src="{{ $equipo->foto_principal }}" 
                            alt="{{ $equipo->marca }} {{ $equipo->modelo }}"
                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'200\' height=\'250\' viewBox=\'0 0 200 250\'><rect width=\'100%\' height=\'100%\' fill=\'%23f8fafc\'/><text x=\'50%\' y=\'50%\' font-family=\'sans-serif\' font-size=\'14\' fill=\'%2394a3b8\' text-anchor=\'middle\' dominant-baseline=\'middle\'>Sin Imagen</text></svg>';">
                    </div>

                    <div class="card-body d-flex flex-column text-dark pt-3">
                        <span class="text-muted small text-uppercase font-weight-bold mb-1" style="color: #056CB9 !important;">{{ $equipo->marca }}</span>
                        <h5 class="font-weight-bold mb-2" style="font-size: 1.1rem; color: #1e293b;">{{ $equipo->modelo }}</h5>
                        
                        <p class="small text-secondary mb-3" style="font-size: 0.85rem; line-height: 1.5;">
                            <i class="fas fa-memory fa-fw text-muted mr-1"></i> {{ $equipo->almacenamiento }} / {{ $equipo->ram }} RAM<br>
                            <i class="fas fa-palette fa-fw text-muted mr-1"></i> Color: {{ $equipo->color }}
                        </p>

                        <div class="mt-auto">
                            <div class="price-box mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted font-weight-bold" style="font-size: 0.78rem;">Precio Contado:</small>
                                    <span class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                        ${{ number_format($equipo->precio_contado ?? $equipo->precio_venta, 2) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-1">
                                    <small class="font-weight-bold" style="color: #FA8607; font-size: 0.78rem;">Precio Crédito:</small>
                                    <strong class="font-weight-bold" style="color: #FA8607; font-size: 1.05rem;">
                                        ${{ number_format($equipo->precio_credito ?? ($equipo->precio_venta * 1.25), 2) }}
                                    </strong>
                                </div>
                            </div>

                            <a href="https://wa.me/52443XXXXXXXXX?text=Hola%20Credicells,%20me%20interesa%20adquirir%20el%20equipo%20{{ urlencode($equipo->marca . ' ' . $equipo->modelo) }}%20que%20vi%20en%20su%20catálogo%20en%20línea." 
                            target="_blank" class="btn btn-block btn-action py-2 shadow-sm font-weight-bold" style="font-size: 0.88rem;">
                                <i class="fab fa-whatsapp mr-1"></i> Solicitar por WhatsApp
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-mobile-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No contamos con equipos disponibles de esta marca por el momento.</h5>
                    <a href="{{ route('tienda.publica') }}" class="btn btn-sm btn-outline-primary mt-2 font-weight-bold" style="border-radius: 50px;">Ver otros modelos</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Sección de Preguntas Frecuentes (FAQ) -->
    <div class="container my-5 pt-4">
        <div class="faq-section">
            <h3 class="font-weight-bold text-center mb-2" style="color: #056CB9;">Preguntas Frecuentes</h3>
            <p class="text-muted text-center mb-5">Todo lo que necesitas saber sobre nuestros créditos y financiamientos</p>
            
            <div class="accordion" id="accordionFaq">
                
                <div class="card faq-card shadow-sm">
                    <div class="card-header p-0 faq-header" id="headingOne">
                        <h2 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                ¿Cuáles son los requisitos para sacar un celular a crédito?
                                <i class="fas fa-chevron-down small text-muted"></i>
                            </button>
                        </h2>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionFaq">
                        <div class="card-body text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                            Es muy sencillo. Solo necesitas presentar tu **identificación oficial vigente (INE)**, un número de teléfono celular activo y cubrir el pago inicial del equipo de tu preferencia. ¡No solicitamos avales ni historial de crédito!
                        </div>
                    </div>
                </div>

                <div class="card faq-card shadow-sm">
                    <div class="card-header p-0 faq-header" id="headingTwo">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                ¿Qué opciones de financiamiento manejan?
                                <i class="fas fa-chevron-down small text-muted"></i>
                            </button>
                        </h2>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionFaq">
                        <div class="card-body text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                            En **CREDICELLS** te ofrecemos múltiples opciones que se adaptan a ti: planes tradicionales de contado, créditos mediante la plataforma **PayJoy** o bien esquemas propios directamente con nosotros mediante **Crédito Credicells**.
                        </div>
                    </div>
                </div>

                <div class="card faq-card shadow-sm">
                    <div class="card-header p-0 faq-header" id="headingThree">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                ¿Cuánto tiempo tarda en aprobarse mi crédito?
                                <i class="fas fa-chevron-down small text-muted"></i>
                            </button>
                        </h2>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionFaq">
                        <div class="card-body text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                            ¡Es casi inmediato! Una vez capturados tus datos en sucursal, el proceso de validación tarda en promedio **5 minutos**. En cuanto el sistema arroje la aprobación, das tu enganche y estrenas tu teléfono en ese mismo momento.
                        </div>
                    </div>
                </div>

                <div class="card faq-card shadow-sm">
                    <div class="card-header p-0 faq-header" id="headingFour">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                ¿Dónde puedo realizar los pagos de mis mensualidades o semanas?
                                <i class="fas fa-chevron-down small text-muted"></i>
                            </button>
                        </h2>
                    </div>
                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionFaq">
                        <div class="card-body text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                            Puedes pagar cómodamente en cualquiera de nuestras sucursales físicas, mediante transferencia bancaria o en corresponsales autorizados (como tiendas OXXO). Al realizar tu trámite te daremos un calendario claro con tus números de referencia.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5" style="border-top: 4px solid #FA8607;">
        <p class="mb-0 small" style="font-size: 0.8rem; opacity: 0.8;">&copy; {{ date('Y') }} CREDICELLS. Todos los derechos reservados. * Sujeto a aprobación de crédito.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function(){
            $('.collapse').on('shown.bs.collapse', function(){
                $(this).parent().find(".fa-chevron-down").removeClass("fa-chevron-down").addClass("fa-chevron-up");
            }).on('hidden.bs.collapse', function(){
                $(this).parent().find(".fa-chevron-up").removeClass("fa-chevron-up").addClass("fa-chevron-down");
            });
        });
    </script>
</body>
</html>