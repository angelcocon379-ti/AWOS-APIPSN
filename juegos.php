<?php
$url = "https://www.freetogame.com/api/games?category=shooter";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$info = $data[12]; // primer juego del resultado
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mashup de Juegos - SOA</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; padding: 20px; background-color: #e9ecef; }
        .card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); overflow: hidden; width: 350px; }
        .card-header { background: #ffd900ff; color: white; padding: 15px; text-align: center; }
        .card-body { padding: 20px; }
        .flag { width: 100%; height: auto; border-bottom: 1px solid #ddd; }
        /* Esta clase se mantiene aunque esta API solo trae una imagen principal */
        .escudo { width: 10%; height: 10%; border-bottom: 1px solid #ddd; display: none; } 
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <img src="<?php echo $info['thumbnail']; ?>" alt="Portada del juego" class="flag">
        <div class="card-header">
            <h2><?php echo $info['title']; ?></h2>
        </div>
        <div class="card-body">
            <ul>
                <li><strong>Descripción:</strong> <?php echo $info['short_description']; ?></li>
                <li><strong>Género:</strong> <?php echo $info['genre']; ?></li>
                <li><strong>Plataforma:</strong> <?php echo $info['platform']; ?></li>
                <li><strong>Editor:</strong> <?php echo $info['publisher']; ?></li>
                <li><strong>Desarrollador:</strong> <?php echo $info['developer']; ?></li>
            </ul>
        </div>
    </div>
</body>
</html>