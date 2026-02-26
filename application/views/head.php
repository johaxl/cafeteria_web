<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Pagina web</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url()?>plantilla/css/bootstrap.min.css" rel="stylesheet">
    <!-- Importando SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS -->
    <link href="<?= base_url()?>plantilla/css/clean-blog.min.css" rel="stylesheet">

    <link href="<?= base_url()?>plantilla/css/mis-css.css" rel="stylesheet">
    
    <!-- Para hacer el modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    
    <!-- Incluyendo Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <!-- Custom Fonts -->
    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href='http://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>

    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        .descripcion-input {
            width: 100%;  /* Ajusta el ancho al 100% del contenedor */
            height: 100px; /* Ajusta la altura según sea necesario */
            padding: 20px; /* Añade un poco de padding para el espacio interior */
            box-sizing: border-box; /* Incluye el padding en el cálculo del ancho total */
            position: relative;
        }
        .char-count {
            position: absolute;
            bottom: 5px;
            right: 10px;
            font-size: 0.5em;
            color: gray;
            background: white;
            padding: 2px 5px;
            pointer-events: none;
        }
        .textarea-container {
            position: relative;
            width: 100%;
        }
        textarea {
            padding-bottom: 30px; /* Espacio para el contador */
            box-sizing: border-box;
            width: 100%;
            resize: none;
        }
    </style>
</head>