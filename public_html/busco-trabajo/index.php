<!doctype html>
<html lang="es" data-bs-theme="auto">
  <head>
    <meta name="facebook-domain-verification" content="r9clb9kw7zqvtfg0uhwugz2bp6u3w2" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Conectamos trabajadores con empresas en segundos, no horas. Encuentra tu empleo ideal en gastronomía, hotelería y eventos. Únete a EmpleaGO hoy.">
    <meta name="author" content="">
    <meta name="generator" content="">
    <meta property="og:image" content="/assets/dist/images/logo-empleago-fondorojo.png">


    <title>EmpleaGO | Encuentra trabajo en gastronomía, hotelería y eventos en Perú</title>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <link rel="manifest" href="/favicon/site.webmanifest">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100;0,9..40,200;0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;0,9..40,900;0,9..40,1000;1,9..40,100;1,9..40,200;1,9..40,300;1,9..40,400;1,9..40,500;1,9..40,600;1,9..40,700;1,9..40,800;1,9..40,900;1,9..40,1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="/assets/dist/css/custom2.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Add the slick-theme.css if you want default styling -->
    <link rel="stylesheet" type="text/css" href="/assets/dist/js/slick/slick.css"/>
    <!-- Add the slick-theme.css if you want default styling -->
    <link rel="stylesheet" type="text/css" href="/assets/dist/js/slick/slick-theme.css"/>
    <!-- Navigation bar Script -->
    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
    <!-- End of Navigation bar Script -->
    <!-- Load Google Sheets API -->
    <script src="https://apis.google.com/js/api.js" onload="init"></script>
    <!-- End of Load Google Sheets API -->


    <?php include('date.php') ?>
    
    <style>
        body {
          margin: 0;
          font-family: Arial, Helvetica, sans-serif;
        }
        
        h2.subtitulo-secciones {
            color: #fff; 
            text-align: left; 
            margin-bottom: 3rem;
            margin-top: 0;
            padding-top: 3rem;
            line-height: 1.2; 
            box-sizing: border-box; 
            font-family: 'DM Sans', sans-serif;
            margin: 0 30px 3rem 30px;

        }
        
        
        .subtitulo-secciones:after {
          content: '';
          width: 55px;
          height: 10px;
          border-top: 5px solid white;
          position: absolute;
          bottom: -15px;
          left: 0;
        }
        
        .subtitulo-secciones {
            position: relative;

        }
        
        .carouselEmpleados {
                display: flex;
                flex-direction: row;
                align-items: stretch;
                background-color: transparent;
                line-height: 1;
                margin-top: 15px;
                margin-left: 30px;
                margin-right: 30px;
                overflow-x: auto; /* Enable horizontal scrolling */
                flex-wrap: nowrap; /* Prevent cards from wrapping to the next line */
                border: 1px solid transparent;
                border-radius: 12px;
        }

        
        .container-seccion-ofertas-publicadas-recientemente {
            background-color: #2b4dff;

        }
        
        .cardCarousel {
            padding: 20px;
            padding-bottom: 10px;
            margin-bottom: 20px;
            cursor: pointer;
            position: relative;
            border: 1px solid #e1e5ea;
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
            width: 280px; /* Set a specific width for each card */
            height: auto; /* Set height to auto */
            margin-right: 25px; /* Adjust margin between cards */
            flex-shrink: 0; /* Prevent cards from shrinking */

        }
        .cardCarousel:hover {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .container-buscador {
            width: 100%;
            height: 50vh;
            overflow: hidden; /* Hide any overflow */
        }
        
        /* Style for the last card in the row (remove margin-right) */
        .card:last-child {
             margin-right: 0;
        }
        
        
        /* Always display the scrollbar on the bottom */
        .carouselEmpleados::-webkit-scrollbar {
            height: 12px;
        }
        
        .carouselEmpleados::-webkit-scrollbar-thumb {
            background-color: #ff5757;
            border-radius: 6px;
        }
        
        .carouselEmpleados::-webkit-scrollbar-track {
            background-color: #e9ecef;
            border-radius: 6px
        }
        
        .card-body{
            min-height: unset !important; /* or use initial */
        }
        
        .firstLine {
            font-size: 0.8rem;
            color: #4B5968;
        }
        
        .secondLine {
            font-weight: bold;
            font-size: 22px;
            color: #FF5757;
            text-align: center;
        }
        
        .linePrefix {
        font-weight: bold;
        }
        
        .col-3.col-sm-4 {
            padding-right: 0px;
            }
            


        @media (max-width: 600px) {
        .cardCarousel {
            padding: 10px;
            width: 80%; /* Set width to 100% for full width on smaller screens */
            margin-right: 0; /* Remove right margin to avoid overflow */
            padding: 20px;
            border: 1px solid #e1e5ea;
            border-radius: 10px;
            margin-right: 16px; /* Adjust margin between cards */
        }
        }
        .flex-container {
            display: flex;
            flex-direction: column;
        }
        
        .image-wrapper {
            width: 200px;
            height: 200px;
            overflow: hidden;
            margin: 0 auto;
            padding-right: 16px;
        }
        .vermas-button {
        align-self: center;
        margin-top: 10px;
        color: white;
        background: #ff5757;
        border: transparent;
        border-radius: 10px;
        padding: 6px;
        padding-right: 10px;
        padding-left: 10px;
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        }

    </style>

  </head>
  <body> 
    <!-- Navigation bar      -->
    <div id="nav-placeholder"></div>

    <script>
       jQuery(function ($) {
           $("#nav-placeholder").load("../navigation-bar/nav.html");
       });
    </script>
    <!-- End of Navigation bar -->
  <body class="bg-red">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NJP062TP0V"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-NJP062TP0V');
    </script>


    <div class="content-fluid bg-glass pt-3">
        <div class="container backgorund-empleos position-relative pt-0">
            <div class="row py-0 py-xl-5">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-5 col-xxl-6 text-center py-0 py-sm-0 py-md-0 py-xl-5 py-xxl-5 my-0 my-sm-0 my-md-0 my-xl-4 my-xxl-4">
                    <h2 class="fs-1 px-0 px-xl-0 px-xxl-5 mx-0 mx-xl-0 mx-xxl-5">
                        Reinventamos la forma de encontrar trabajo
                    </h2>
                    <p class="lead px-0 px-xl-0 px-xxl-5 py-3 mx-0 mx-xl-0 mx-xxl-3">
                        Nuevos trabajos todos los días en las mejores empresas del sector Restaurantes, Hoteles y Eventos en Perú.
                    </p>
                    <a href="https://www.empleago.com/registro/" target="_blank" class="btn btn-primary btn-lg d-inline-block px-5 fs-3 mb-5 mb-sm-5 mb-md-5 mb-xl-5 mb-xxl-5 rounded-4">Regístrate</a>
                </div>
                <div class="content-iphone col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4 offset-sm-1 offset-md-2 offset-lg-3 offset-xl-1 offset-xxl-1">
                    <div class="px-5 mx-4 mx-sm-4 mx-md-5 mx-lg-5 mx-xl-3 mx-xxl-2">
                        <h3 class="mb-1 mt-5 mt-sm-5 mt-md-5 mt-xl-0 mt-xxl-0 pt-5 pt-sm-5 pt-md-0 pt-lg-5 pt-xl-0 pt-xxl-0">¡Hola José!</h3>
                        <p class="fs-5 fw-bold lh-sm mb-2 mb-xl-4 mb-xxl-2">
                            Tienes nuevos trabajos disponibles en EmpleaGO
                        </p>
                    </div>
                    <div class="ps-4 ps-sm-4 ps-md-4 ps-lg-5 ps-xl-2 ps-xxl-0 pe-0 pe-sm-0 pe-md-4 pe-xl-4 pe-xxl-0 mb-3 mb-sm-0 mb-md-4 mb-lg-5 mb-xl-3 mb-xxl-0 mt-sm-2 mt-md-2 mt-lg-0 mt-xl-3 mt-xxl-0 pb-5 pb-sm-5 pb-md-5 pb-lg-3 pb-xl-2 pb-xxl-0 scale-iphone">
                        <div class="card rounded-4 border-0 ms-0 ms-sm-0 ms-md-4 ms-lg-0 ms-xl-1 ms-xxl-1 me-4 me-sm-4 me-md-4 me-lg-4 me-xl-5 me-xxl-5 mb-3 bg-white shadow-lg card-scale-0">
                            <div class="card-body p-2 mt-1">
                                <div class="row g-3">
                                    <div class="col-3 col-sm-4 d-flex justify-content-center align-items-center">
                                        <div class="">
                                            <img src="/assets/dist/images/phone/rinconcriollo3.png" class="img-fluid rounded-4" alt="...">
                                        </div>
                                    </div>
                                    <div class="col-9 col-sm-8">
                                        <h6 class="mb-1"><a href="https://www.empleago.com/registro/" target="_blank">Jefe de Cocina</a></h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <i class="fa-regular fa-calendar-days me-2 text-red"></i>Permanente
                                                </p>
                                                <p class="mb-0 small">
                                                    <i class="fa-solid fa-location-dot me-2 text-red"></i><span class="fw-bold">Part-Time</span>
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <span class="text-red me-2">S/</span>1,450
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>
                        <div class="card rounded-4 border-0 ms-0 ms-sm-0 ms-md-4 ms-lg-0 ms-xl-1 ms-xxl-1 me-4 me-sm-4 me-md-4 me-lg-4 me-xl-5 me-xxl-5 mb-0 card-scale bg-white shadow-lg">
                            <div class="card-body p-2 mt-1">
                                <div class="row g-3">
                                    <div class="col-3 col-sm-4 d-flex justify-content-center align-items-center">
                                        <div class="">
                                            <img src="/assets/dist/images/phone/braza3.png" class="img-fluid rounded-4" alt="...">
                                        </div>
                                    </div>
                                    <div class="col-9 col-sm-8">
                                        <h6 class="mb-1"><a href="https://www.empleago.com/registro/" target="_blank">Bartender</a></h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <i class="fa-regular fa-calendar-days me-2 text-red"></i>Temporal
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <span class="text-red me-2">S/</span>150
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <p class="mb-0 small">
                                                    <i class="fa-solid fa-location-dot me-2 text-red"></i><span class="fw-bold"><?php echo fechaFutura("+1 dia"); ?> 17:00 - 22:00</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>
                        <div class="card rounded-4 border-0 ms-0 ms-sm-0 ms-md-4 ms-lg-0 ms-xl-1 ms-xxl-1 me-4 me-sm-4 me-md-4 me-lg-4 me-xl-5 me-xxl-5 mb-0 card-scale bg-white shadow-lg">
                            <div class="card-body p-2 mt-1">
                                <div class="row g-3">
                                    <div class="col-3 col-sm-4 d-flex justify-content-center align-items-center">
                                        <div class="">
                                            <img src="/assets/dist/images/phone/pohke3.png" class="img-fluid rounded-4" alt="...">
                                        </div>
                                    </div>
                                    <div class="col-9 col-sm-8">
                                        <h6 class="mb-1"><a href="https://www.empleago.com/registro/" target="_blank">Cocinero - Itamae</a></h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <i class="fa-regular fa-calendar-days me-2 text-red"></i>Permanente
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <span class="text-red me-2">S/</span>1,800
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <p class="mb-0 small">
                                                    <i class="fa-solid fa-location-dot me-2 text-red"></i><span class="fw-bold">Tiempo Completo</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>
                        <div class="card rounded-4 border-0 ms-0 ms-sm-0 ms-md-4 ms-lg-0 ms-xl-1 ms-xxl-1 me-4 me-sm-4 me-md-4 me-lg-4 me-xl-5 me-xxl-5 mb-0 card-scale bg-white shadow-lg">
                            <div class="card-body p-2 mt-1">
                                <div class="row g-3">
                                    <div class="col-3 col-sm-4 d-flex justify-content-center align-items-center">
                                        <div class="">
                                            <img src="/assets/dist/images/phone/vivamex3.png" class="img-fluid rounded-4" alt="...">
                                        </div>
                                    </div>
                                    <div class="col-9 col-sm-8">
                                        <h6 class="mb-1"><a href="https://www.empleago.com/registro/" target="_blank">Lavavajillas / Dishwasher</a></h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <i class="fa-regular fa-calendar-days me-2 text-red"></i>Temporal
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <span class="text-red me-2">S/</span>110
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <p class="mb-0 small">
                                                    <i class="fa-solid fa-location-dot me-2 text-red"></i><span class="fw-bold"><?php echo fechaFutura("+3 dia"); ?> 11:00 - 16:00</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>
                        <div class="card rounded-4 border-0 ms-0 ms-sm-0 ms-md-4 ms-lg-0 ms-xl-1 ms-xxl-1 me-4 me-sm-4 me-md-4 me-lg-4 me-xl-5 me-xxl-5 mb-0 card-scale bg-white shadow-lg">
                            <div class="card-body p-2 mt-1">
                                <div class="row g-3">
                                    <div class="col-3 col-sm-4 d-flex justify-content-center align-items-center">
                                        <div class="">
                                            <img src="/assets/dist/images/phone/siuki3.png" class="img-fluid rounded-4" alt="...">
                                        </div>
                                    </div>
                                    <div class="col-9 col-sm-8">
                                        <h6 class="mb-1"><a href="https://www.empleago.com/registro/" target="_blank">Anfitrión/a de Restaurant</a></h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <i class="fa-regular fa-calendar-days me-2 text-red"></i>Temporal
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 small">
                                                    <span class="text-red me-2">S/</span>160
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <p class="mb-0 small">
                                                    <i class="fa-solid fa-location-dot me-2 text-red"></i><span class="fw-bold"><?php echo fechaFutura("+1 dia"); ?> 06:00 - 12:00</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container-seccion-ofertas-publicadas-recientemente">
        <div class="container pt-2">
                <div class="row">
                    <div class="col">
                        <h2 class="subtitulo-secciones">
                            Postula a las ofertas más recientes 
                        </h2>
                    </div>
                </div>
            <div class="carouselEmpleados" id="carouselEmpleados">
                        <!-- Data will be populated here dynamically -->
                    </div>
                    <script>
                        // Load the Google Sheets API
                        gapi.load('client', init);
                
                        // Initialize the API client
                        function init() {
                            gapi.client.init({
                                apiKey: 'AIzaSyCF8ijU5aohdevzn8IjONdt9S6Wgu-4a_U',
                                clientId: '397936179187-enshna5f2208pojo0u0iii576v2ofgdd.apps.googleusercontent.com',
                                discoveryDocs: ["https://sheets.googleapis.com/$discovery/rest?version=v4"],
                            }).then(() => {
                                // Fetch and display data
                                fetchData();
                            });
                        }
                
                        // Fetch data from Google Sheets
                        function fetchData() {
                            gapi.client.sheets.spreadsheets.values.get({
                                spreadsheetId: '1ip6UNAU9dG53GwdVuDR-B0ZvQ-r3_qHkRO0cNxcZRgc',
                                range: 'Resultados Anuncios',
                            }).then(response => {
                                const values = response.result.values;
                                if (values && values.length > 0) {
                                    displayData(values);
                                }
                            });
                        }
                
// Display data as cards on the page
function displayData(data) {
    const carouselEmpleados = document.getElementById('carouselEmpleados');

    // Define an array of prefixes for each line
    const linePrefixes = ['Fecha de Publicación: ', '', 'Posición: ', "", '', 'Lugar: ', ''];

    // Iterate through the last 10 rows of data in sheets, starting from the last
    for (let i = data.length - 1; i >= data.length - 10; i--) {
        const cardCarousel = document.createElement('div');
        cardCarousel.classList.add('cardCarousel', 'flex-container');

        // Iterate through columns 0, 1, 2, 5, 6
        for (let columnIndex of [0, 1, 2, 5, 6]) {
            const cellData = data[i][columnIndex];
            const p = document.createElement('p');

            // Check if the index is within the array bounds
            if (columnIndex < linePrefixes.length) {
                // Add a class for the first line
                if (columnIndex === 0) {
                    p.classList.add('firstLine');
                }
                // Add a class for the second line
                else if (columnIndex === 1) {
                    p.classList.add('secondLine');
                }

                if (columnIndex === 6) {
                    // If the column index is 6 (image URL), create an img element
                    const imgWrapper = document.createElement('div');
                    imgWrapper.classList.add('image-wrapper');
                    const img = document.createElement('img');
                    img.src = cellData;
                    img.alt = 'Image';
                    img.style.maxWidth = '100%';
                    img.style.height = 'auto';
                    imgWrapper.appendChild(img);
                    cardCarousel.appendChild(imgWrapper);
                } else {
                    p.innerHTML = `<span class="linePrefix">${linePrefixes[columnIndex]}</span>${cellData.replace(/\n/g, '<br>')}`;
                    cardCarousel.appendChild(p);
                }
            }
        }
                                            // Add "Contactar" button to each card
                                    const vermasButton = document.createElement('button');
                                    vermasButton.innerText = 'Ver más';
                                    vermasButton.classList.add('vermas-button');
                                
                                    // Add an event listener to the "Ver maás" button
                                    vermasButton.addEventListener('click', () => {
                                      const postulaURL = `https://www.empleago.com/postula/`;
                                
                                      // Open the WhatsApp URL in a new window
                                      window.open(postulaURL, '_blank');
                                    });
                                
                                    cardCarousel.appendChild(vermasButton);
                                carouselEmpleados.appendChild(cardCarousel);

    }
}
    
                    </script>
            </div>
            </div>
            </div>
        <div class="content-fluid bg-primary">
            <div class="wave-content-2">
                <svg id="wave" style="transform:rotate(0deg); transition: 0.3s" viewBox="0 0 1440 100" version="1.1" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="sw-gradient-0" x1="0" x2="0" y1="1" y2="0"><stop stop-color="rgba(255, 87, 87, 1)" offset="0%"></stop><stop stop-color="rgba(255, 87, 87, 1)" offset="100%"></stop></linearGradient></defs><path style="transform:translate(0, 0px); opacity:1" fill="url(#sw-gradient-0)" d="M0,50L40,41.7C80,33,160,17,240,20C320,23,400,47,480,48.3C560,50,640,30,720,30C800,30,880,50,960,53.3C1040,57,1120,43,1200,31.7C1280,20,1360,10,1440,16.7C1520,23,1600,47,1680,61.7C1760,77,1840,83,1920,80C2000,77,2080,63,2160,48.3C2240,33,2320,17,2400,20C2480,23,2560,47,2640,53.3C2720,60,2800,50,2880,45C2960,40,3040,40,3120,45C3200,50,3280,60,3360,60C3440,60,3520,50,3600,41.7C3680,33,3760,27,3840,20C3920,13,4000,7,4080,10C4160,13,4240,27,4320,41.7C4400,57,4480,73,4560,66.7C4640,60,4720,30,4800,18.3C4880,7,4960,13,5040,26.7C5120,40,5200,60,5280,60C5360,60,5440,40,5520,28.3C5600,17,5680,13,5720,11.7L5760,10L5760,100L5720,100C5680,100,5600,100,5520,100C5440,100,5360,100,5280,100C5200,100,5120,100,5040,100C4960,100,4880,100,4800,100C4720,100,4640,100,4560,100C4480,100,4400,100,4320,100C4240,100,4160,100,4080,100C4000,100,3920,100,3840,100C3760,100,3680,100,3600,100C3520,100,3440,100,3360,100C3280,100,3200,100,3120,100C3040,100,2960,100,2880,100C2800,100,2720,100,2640,100C2560,100,2480,100,2400,100C2320,100,2240,100,2160,100C2080,100,2000,100,1920,100C1840,100,1760,100,1680,100C1600,100,1520,100,1440,100C1360,100,1280,100,1200,100C1120,100,1040,100,960,100C880,100,800,100,720,100C640,100,560,100,480,100C400,100,320,100,240,100C160,100,80,100,40,100L0,100Z"></path></svg>
            </div>
        </div>
        <div class="content-fluid back-section-01">
            <div class="container pt-2">
                <div class="row">
                    <div class="col">
                        <h2 class="subtitulo-secciones">
                            ¿Por qué EmpleaGO?
                        </h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col p-0 pb-5 pb-sm-0 barra_azul">
                        <section class="box-slider slider">
                            <div>
                                
                                <div class="text-center mx-0 mx-sm-2 mx-md-5 mx-lg-3 mx-xl-0 mx-xxl-3 px-3 px-sm-3 px-md-0 px-lg-0 px-xl-4 px-xxl-5 pt-5">
                                    <div class="card rounded-4 border-0 mx-0 mx-sm-0 mx-md-3 mx-xl-5 mx-xxl-5 adornos">
                                      <div class="text-iphone card-body rounded-top-4 bg-dark text-white px-3 px-sm-5 px-md-5 px-lg-5 py-5 back-img-02 position-relative">
                                        <p class="fw-bold fs-5 m-0 mt-2 mt-sm-2 mt-md-3 mt-lg-5 mt-xl-3 mt-xxl-5 px-lg-2 px-xl-0 px-xxl-3">
                                            A veces simplemente quieres ahorrar un dinero extra, tener flexibilidad en tu horario o sacarle el jugo a tus dias libres.
                                        </p>
                                        <p class="fw-bold fs-5 m-0 mb-2 mb-sm-2 mb-md-3 mb-lg-5 mb-xl-3 mb-xxl-5 px-lg-2 px-xl-0 px-xxl-3">
                                            Toma trabajos ocasionales en tus horas libres para generar ese ingreso extra que buscas.
                                        </p>
                                      </div>
                                      <div class="card-body">
                                          <a href="https://forms.gle/E4SBAeKfchyMvS6o6" target="_blank" class="position-relative d-block pt-4 lh-sm fw-bold pb-2 ps-3 fs-3 text-start text-red link-offset-2 link-offset-2-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover">
                                              <span class="d-block">Empleos</span> Temporales
                                              <i class="fa-solid fa-arrow-right-long text-primary me-5 fs-2 position-absolute top-50 end-0 translate-middle-y"></i>
                                          </a>
                                      </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div>
                            
                                <div class="text-center mx-0 mx-sm-2 mx-md-5 mx-lg-3 mx-xl-0 mx-xxl-3 px-3 px-sm-3 px-md-0 px-lg-0 px-xl-4 px-xxl-5 pt-5">
                                    <div class="card rounded-4 border-0 mx-0 mx-sm-0 mx-md-3 mx-xl-5 mx-xxl-5 adornos">
                                      <div class="text-iphone card-body rounded-top-4 bg-dark text-white px-3 px-sm-5 px-md-5 px-lg-5 py-5 back-img-01 position-relative">
                                        <p class="fw-bold fs-5 m-0 mt-2 mt-sm-2 mt-md-3 mt-lg-5 mt-xl-3 mt-xxl-5 px-lg-2 px-xl-0 px-xxl-3">
                                            Sabemos lo dificil que es llenar cientos de formularios, enviar miles de CVs y no recibir respuestas. 
                                        </p>
                                        <p class="fw-bold fs-5 m-0 mb-2 mb-sm-2 mb-md-3 mb-lg-5 mb-xl-3 mb-xxl-5 px-lg-2 px-xl-0 px-xxl-3">
                                            Nuestra bolsa de trabajo te conecta con las mejores empresas del mercado con un solo clic.
                                        </p>
                                      </div>
                                      <div class="card-body">
                                          <a href="https://forms.gle/E4SBAeKfchyMvS6o6" target="_blank" class="position-relative d-block pt-4 lh-sm fw-bold pb-2 ps-3 fs-3 text-start text-red link-offset-2 link-offset-2-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover">
                                              <span class="d-block">Empleos</span> Permantes
                                              <i class="fa-solid fa-arrow-right-long text-primary me-5 fs-2 position-absolute top-50 end-0 translate-middle-y"></i>
                                          </a>
                                      </div>
                                    </div>
                                </div>    
                                
                            </div>
                            
                        </section>
                    </div>
                </div>    
                
            </div>
        </div>

        <div class="content-fluid bg-primary">
            <div class="wave-content">
                <svg id="wave" style="transform:rotate(180deg); transition: 0.3s" viewBox="0 0 1440 100" version="1.1" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="sw-gradient-0" x1="0" x2="0" y1="1" y2="0"><stop stop-color="rgba(255, 87, 87, 1)" offset="0%"></stop><stop stop-color="rgba(255, 87, 87, 1)" offset="100%"></stop></linearGradient></defs><path style="transform:translate(0, 0px); opacity:1" fill="url(#sw-gradient-0)" d="M0,50L40,41.7C80,33,160,17,240,20C320,23,400,47,480,48.3C560,50,640,30,720,30C800,30,880,50,960,53.3C1040,57,1120,43,1200,31.7C1280,20,1360,10,1440,16.7C1520,23,1600,47,1680,61.7C1760,77,1840,83,1920,80C2000,77,2080,63,2160,48.3C2240,33,2320,17,2400,20C2480,23,2560,47,2640,53.3C2720,60,2800,50,2880,45C2960,40,3040,40,3120,45C3200,50,3280,60,3360,60C3440,60,3520,50,3600,41.7C3680,33,3760,27,3840,20C3920,13,4000,7,4080,10C4160,13,4240,27,4320,41.7C4400,57,4480,73,4560,66.7C4640,60,4720,30,4800,18.3C4880,7,4960,13,5040,26.7C5120,40,5200,60,5280,60C5360,60,5440,40,5520,28.3C5600,17,5680,13,5720,11.7L5760,10L5760,100L5720,100C5680,100,5600,100,5520,100C5440,100,5360,100,5280,100C5200,100,5120,100,5040,100C4960,100,4880,100,4800,100C4720,100,4640,100,4560,100C4480,100,4400,100,4320,100C4240,100,4160,100,4080,100C4000,100,3920,100,3840,100C3760,100,3680,100,3600,100C3520,100,3440,100,3360,100C3280,100,3200,100,3120,100C3040,100,2960,100,2880,100C2800,100,2720,100,2640,100C2560,100,2480,100,2400,100C2320,100,2240,100,2160,100C2080,100,2000,100,1920,100C1840,100,1760,100,1680,100C1600,100,1520,100,1440,100C1360,100,1280,100,1200,100C1120,100,1040,100,960,100C880,100,800,100,720,100C640,100,560,100,480,100C400,100,320,100,240,100C160,100,80,100,40,100L0,100Z"></path></svg>
            </div>

        <div class="content-fluid back-section-02">
            <div class="container pb-0 pb-sm-5 pt-2 pt-0">
                <div class="row">
                    <div class="col">
                        <h2 class="subtitulo-secciones">
                            Proceso de Contratación
                        </h2>
                    </div>
                </div>
                <div class="row gx-0 gx-sm-5 pt-5 pb-5 pb-sm-0 justify-content-center d-none d-md-flex">
                    <div class="col-10 col-sm-6 col-md-6 col-lg-3">
                        <div class="text-center">
                            <span class="text-center d-inline-block mb-3 fw-bold bg-white text-primary fs-2 rounded-circle numero">1</span>    
                        </div>
                        <p class="text-white lead text-center">
                            Regístrate y cuéntanos tus habilidades y experiencias
                        </p>
                    </div>
                    <div class="col-10 col-sm-6 col-md-6 col-lg-3">
                        <div class="text-center">
                            <span class="text-center d-inline-block mb-3 fw-bold bg-white text-primary fs-2 rounded-circle numero">2</span>    
                        </div>
                        <p class="text-white lead text-center">
                            Luego de tu registro, validaremos tu información antes de ser aprobada
                        </p>
                    </div>
                    <div class="col-10 col-sm-6 col-md-6 col-lg-3">
                        <div class="text-center">
                            <span class="text-center d-inline-block mb-3 fw-bold bg-white text-primary fs-2 rounded-circle numero">3</span>    
                        </div>
                        <p class="text-white lead text-center">
                            Una vez aprobado tu perfil, lo publicaremos en nuestra plataforma                        </p>
                    </div>
                    <div class="col-10 col-sm-6 col-md-6 col-lg-3">
                        <div class="text-center">
                            <span class="text-center d-inline-block mb-3 fw-bold bg-white text-primary fs-2 rounded-circle numero">4</span>    
                        </div>
                        <p class="text-white lead text-center">
                            ¡Estás listo para empezar! Nuestros aliados te contactarán para contratarte
                        </p>
                    </div>
                </div>
                <div class="row gx-0 gx-sm-5 pt-4 text-white justify-content-center">
                    <div class="col-10 col-sm-10 col-md-3">
                        <div class="text-center arrow-line  mb-2 mb-md-0">
                            <img src="/assets/dist/images/icon-01.png" alt="REGISTRO Empleos GO">
                        </div>
                        <h3 class="my-1 my-sm-1 my-md-0 text-center">REGISTRO</h3>
                        <p class="text-white lead text-center d-block d-md-none mb-5 pb-5 p-arrow-line">
                            Regístrate y cuéntanos tus habilidades y experiencias
                        </p>
                    </div>
                    <div class="col-10 col-sm-10 col-md-3">
                        <div class="text-center arrow-icon arrow-line mb-2 mb-md-0">
                            <img src="/assets/dist/images/icon-lupa1.png" alt="ENTREVISTA Empleos GO">
                        </div>
                        <h3 class="my-1 my-sm-1 my-md-0 text-center">VALIDACIÓN</h3>
                        <p class="text-white lead text-center d-block d-md-none mb-5 pb-5 p-arrow-line">
                            Luego de tu registro, validaremos tu información antes de ser aprobada
                        </p>
                    </div>
                    <div class="col-10 col-sm-10 col-md-3">
                        <div class="text-center arrow-line arrow-icon mb-2 mb-md-0">
                            <img src="/assets/dist/images/icon-03.png" alt="PERFIL Empleos GO">
                        </div>
                        <h3 class="my-1 my-sm-1 my-md-0 text-center">PUBLICACIÓN</h3>
                        <p class="text-white lead text-center d-block d-md-none mb-5 pb-5 p-arrow-line">
                            Una vez aprobado tu perfil, lo publicaremos en nuestra plataforma
                        </p>
                    </div>
                    <div class="col-10 col-sm-10 col-md-3">
                        <div class="text-center arrow-icon mb-2 mb-md-0">
                            <img src="/assets/dist/images/icon-04.png" alt="ELIGE TU Empleos GO">
                        </div>
                        <h3 class="my-1 my-sm-1 my-md-0 text-center">CONTRATACIÓN</h3>
                        <p class="text-white lead text-center d-block d-md-none mb-5 pb-5">
                            ¡Estás listo para empezar! Nuestros aliados te contactarán para contratarte
                        </p>
                    </div>
                </div>
            </div>
            
        </div>
    </main>
        <div class="content-fluid bg-primary">
            <div class="wave-content-2">
                <svg id="wave" style="transform:rotate(0deg); transition: 0.3s" viewBox="0 0 1440 100" version="1.1" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="sw-gradient-0" x1="0" x2="0" y1="1" y2="0"><stop stop-color="rgba(255, 87, 87, 1)" offset="0%"></stop><stop stop-color="rgba(255, 87, 87, 1)" offset="100%"></stop></linearGradient></defs><path style="transform:translate(0, 0px); opacity:1" fill="url(#sw-gradient-0)" d="M0,50L40,41.7C80,33,160,17,240,20C320,23,400,47,480,48.3C560,50,640,30,720,30C800,30,880,50,960,53.3C1040,57,1120,43,1200,31.7C1280,20,1360,10,1440,16.7C1520,23,1600,47,1680,61.7C1760,77,1840,83,1920,80C2000,77,2080,63,2160,48.3C2240,33,2320,17,2400,20C2480,23,2560,47,2640,53.3C2720,60,2800,50,2880,45C2960,40,3040,40,3120,45C3200,50,3280,60,3360,60C3440,60,3520,50,3600,41.7C3680,33,3760,27,3840,20C3920,13,4000,7,4080,10C4160,13,4240,27,4320,41.7C4400,57,4480,73,4560,66.7C4640,60,4720,30,4800,18.3C4880,7,4960,13,5040,26.7C5120,40,5200,60,5280,60C5360,60,5440,40,5520,28.3C5600,17,5680,13,5720,11.7L5760,10L5760,100L5720,100C5680,100,5600,100,5520,100C5440,100,5360,100,5280,100C5200,100,5120,100,5040,100C4960,100,4880,100,4800,100C4720,100,4640,100,4560,100C4480,100,4400,100,4320,100C4240,100,4160,100,4080,100C4000,100,3920,100,3840,100C3760,100,3680,100,3600,100C3520,100,3440,100,3360,100C3280,100,3200,100,3120,100C3040,100,2960,100,2880,100C2800,100,2720,100,2640,100C2560,100,2480,100,2400,100C2320,100,2240,100,2160,100C2080,100,2000,100,1920,100C1840,100,1760,100,1680,100C1600,100,1520,100,1440,100C1360,100,1280,100,1200,100C1120,100,1040,100,960,100C880,100,800,100,720,100C640,100,560,100,480,100C400,100,320,100,240,100C160,100,80,100,40,100L0,100Z"></path></svg>
            </div>
        </div>
            <!-- Footer section -->
            <div id="footer-placeholder"></div>
            
            <script>
                jQuery(function ($) {
                    $("#footer-placeholder").load("../footer/footer.html");
                });
            </script>
            <!-- End of Footer section -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="/assets/dist/js/slick/slick.min.js"></script>
    <script type="text/javascript">
    $(document).on('ready', function() {
        $(".box-slider").slick({
            dots: false,
            infinite: false,
            arrows: false,
            slidesToShow: 2,
            slidesToScroll: 1,
            responsive: [
                {
                  breakpoint: 1400,
                  settings: {
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 1200,
                  settings: {
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 992,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '100px'
                  }
                },
                {
                  breakpoint: 768,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '50px'
                  }
                },
                {
                  breakpoint: 576,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '50px'
                  }
                }
            ]
        });
        $(".regular, .regular-2").slick({
            dots: false,
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive: [
                {
                  breakpoint: 1400,
                  settings: {
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 1200,
                  settings: {
                    slidesToShow: 3
                  }
                },
                {
                  breakpoint: 992,
                  settings: {
                    slidesToShow: 2
                  }
                },
                {
                  breakpoint: 768,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '90px'
                  }
                },
                {
                  breakpoint: 576,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '70px'
                  }
                },
                {
                  breakpoint: 400,
                  settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '50px'
                  }
                }
            ]
        });
    });
    </script>
    </body>
</html>