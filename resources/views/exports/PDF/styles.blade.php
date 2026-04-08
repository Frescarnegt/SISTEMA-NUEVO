<style>
    /* Importar Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

    /* salto de pagina */
    .page-break {
        page-break-after: always;
    }
    
    /* General - Fuente principal */
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        padding: 0;
        /* background-color: #f8f9fa; */
        color: #212529;
        font-size: 0.8rem; /* Tamaño de fuente base */
    }
    
    /* Contenedor principal */
    .container {
        width: 100%;
        padding-right: 5px;
        padding-left: 15px;
        margin-right: auto;
        margin-left: auto;
    }
    
    /* Filas */
    .row {
        display: table; /* Cambiado a table para reemplazar flexbox */
        width: 100%;
        table-layout: fixed; /* Asegura un ancho uniforme */
        border-collapse: collapse; /* Quita espacios entre celdas */
    }
    
    /* Columnas */
    .col {
        display: table-cell; /* Cambiado a table-cell */
        vertical-align: top; /* Alineación vertical básica */
        padding-right: 15px;
        padding-left: 15px;
    }
    
    .col-1 { width: 8.33%; }
    .col-2 { width: 16.67%; }
    .col-3 { width: 25%; }
    .col-4 { width: 33.33%; }
    .col-5 { width: 41.67%; }
    .col-6 { width: 50%; }
    .col-7 { width: 58.33%; }
    .col-8 { width: 66.67%; }
    .col-9 { width: 75%; }
    .col-10 { width: 83.33%; }
    .col-11 { width: 91.67%; }
    .col-12 { width: 100%; }
    
    /* Alineación de texto */
    .text-left {
        text-align: left !important;
    }
    
    .text-right {
        text-align: right !important;
    }
    
    .text-center {
        text-align: center !important;
    }
    
    .text-justify {
        text-align: justify !important;
    }
    
    /* Bordes */
    .border {
        border: 1px solid #dee2e6 !important;
    }
    
    .border-top {
        border-top: 1px solid #dee2e6 !important;
    }
    
    .border-right {
        border-right: 1px solid #dee2e6 !important;
    }
    
    .border-bottom {
        border-bottom: 1px solid #dee2e6 !important;
    }
    
    .border-left {
        border-left: 1px solid #dee2e6 !important;
    }
    
    .border-0 {
        border: 0 !important;
    }
    
    /* Bordes redondeados */
    .rounded {
        border-radius: 0.25rem !important;
    }
    
    .rounded-circle {
        border-radius: 50% !important;
    }
    
    .rounded-pill {
        border-radius: 50rem !important;
    }
    
    /* Bordes de colores */
    .border-primary {
        border-color: #0d6efd !important;
    }
    
    .border-secondary {
        border-color: #6c757d !important;
    }
    
    .border-success {
        border-color: #198754 !important;
    }
    
    .border-danger {
        border-color: #dc3545 !important;
    }
    
    .border-warning {
        border-color: #ffc107 !important;
    }
    
    .border-info {
        border-color: #0dcaf0 !important;
    }
    
    /* Botones */
    .btn {
        display: inline-block;
        font-weight: 400;
        text-align: center;
        text-decoration: none;
        vertical-align: middle;
        cursor: pointer;
        background-color: transparent;
        border: 1px solid transparent;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.25rem;
    }
    
    .btn-primary {
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .btn-secondary {
        color: #fff;
        background-color: #6c757d;
        border-color: #6c757d;
    }
    
    .btn-success {
        color: #fff;
        background-color: #198754;
        border-color: #198754;
    }
    
    .btn-danger {
        color: #fff;
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    .btn-warning {
        color: #212529;
        background-color: #ffc107;
        border-color: #ffc107;
    }
    
    .btn-info {
        color: #fff;
        background-color: #0dcaf0;
        border-color: #0dcaf0;
    }
    
    /* Tablas */
    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #212529;
        border-collapse: collapse;
    }
    
    .table th,
    .table td {
        padding: 0.10rem;
        vertical-align: top;
        border-top: 1px solid #dee2e6;
    }
    
    .table-bordered {
        border: 1px solid #dee2e6;
    }
    
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.075);
    }
    
    /* Navbar brand (logo o texto de marca) */
    .navbar-brand {
        font-size: 1.25rem;
        font-weight: bold;
        display: inline-block;
        /* padding: 0.5rem 1rem; */
        text-decoration: none;
        color: #0d6efd;
        vertical-align: middle;
    }
    
    .navbar-brand img {
        max-height: 80px; /* Ajusta la altura máxima del logo */
        height: auto;
        display: inline-block;
        vertical-align: middle;
        /* margin-right: 0.5rem; */
    }
    
    /* Imágenes */
    img {
        display: block;
        margin: auto;
        min-width: 100%;
    }
    
    /* Estilo adicional para títulos */
    h1, h2, h3, h4, h5, h6 {
        margin: 0;
        padding: 0.5rem 0;
        font-weight: bold;
    }
    
    h1 {
        font-size: 3.5rem;
        text-align: center;
    }

    h2 {
        font-size: 2.5rem;
        text-align: center;
    }

    h3 {
        font-size: 2rem;
        text-align: center;
    }

    h4 {
        font-size: 1.5rem;
        text-align: center;
    }

    h5 {
        font-size: 1.25rem;
        text-align: center;
    }

    h6 {
        font-size: 1.1rem;
        text-align: center;
    }
    
    /* Colores y fondos */
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .bg-primary {
        background-color: #0d6efd !important;
        color: #fff !important;
    }
    
    .bg-secondary {
        background-color: #6c757d !important;
        color: #fff !important;
    }
    
    /* Espaciados */
    .p-2 {
        padding: 0.5rem !important;
    }
    
    .p-3 {
        padding: 1rem !important;
    }
    
    .m-2 {
        margin: 0.5rem !important;
    }
    
    .m-3 {
        margin: 1rem !important;
    }
</style>
    