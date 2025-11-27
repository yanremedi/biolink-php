<?php
    $nome = "Yan Remedi";
    $bio = "Tenho 17 anos e amo o Corinthians 🖤.";
    $imagem = "https://lh3.googleusercontent.com/a/ACg8ocL5Ycrpq3M5JGuoyX4eYsilPCctV7nnc2jhxXtlOZV4ejgvCjE=s360-c-no";

    $links = [
        "Instagram" => "https://instagram.com/yan.remedi",
        "WhatsApp"  => "https://wa.me/17997191555",
        "Meu Jogo Favorito" => "https://store.steampowered.com/app/3405690/EA_SPORTS_FC_26/",
        "Música do Momento" => "https://www.deezer.com/search/eu%20te%20se"
    ];

    $link_vip = "Instagram";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioLink de <?php echo $nome; ?></title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <img src="<?php echo $imagem; ?>" alt="Foto de Perfil" class="avatar">

        <h1><?php echo $nome; ?></h1>
        <p><?php echo $bio; ?></p>

        <div class="lista-links">
        <?php
            foreach ($links as $texto => $url) {

                $classe_extra = "";

                if ($texto === $link_vip) {
                    $classe_extra = "destaque";
                }

                echo "<a href='$url' class='btn $classe_extra' target='_blank'>
                        $texto
                      </a>";
            }
        ?>
        </div>

        <div class="area-contato">
            <a href="contato.php" class="btn-msg">Mandar Mensagem</a>
        </div>

    </div>
</body>
</html>