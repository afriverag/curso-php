<?php

const API_URL = "https://www.whenisthenextmcufilm.com/api";

// Inicializar una nueva sesión de curl; ch = curl handle
$ch = curl_init(API_URL);

// Indicar que queremos recibir el resultado de la petición y no mostrarlo en pantalla
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

//Configurar un User-Agent (Esto evita el NULL)
curl_setopt($ch, CURLOPT_USERAGENT, "PHP Script");

// Ejecutar la petición y guardamos el resultado
$result = curl_exec($ch);

$data = json_decode($result, true);

?>

<head>
  <meta charset="UTF-8">
  <title>La próxima película de Marvel</title>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>

<main>
  <pre style="font-size: 8px; overflow-y: scroll; height: 250px;">
    <?php var_dump($data); ?>
  </pre>
  <h2>La próxima pelicula de Marvel</h2>
  <section>
    <img src="<?= $data["poster_url"]; ?>" alt="Poster de <?php $data["title"] ?>" width="200"
      style="border-radius: 16px;">
  </section>

  <hgroup>
    <h2><?= $data["title"]; ?> se estrena en <?= $data["days_until"]; ?> días</h2>
    <p> Fecha de estreno: <?= $data["release_date"]; ?> </p>
    <p> Siguiente pelicula: <?= $data["following_production"]["title"] . $data["following_production"]["release_date"]; ?> </p>

  </hgroup>
</main>

<style>
  :root {
    color-scheme: light dark;
  }

  body {
    display: grid;
    place-content: center;
  }

  section {
    display: flex;
    justify-content: center;
  }

  img {
    margin: 0 auto;
  }

  hgroup {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
  }
</style>