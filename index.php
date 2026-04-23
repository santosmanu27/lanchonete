<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gold Burguer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
   <img src="img/goldburguer.jpg" alt="">
    </div>

    
</header>

<section class="banner">
    <nav>
        <a href="#lanches">Lanches</a>
        <a href="#acompanhamentos">Acompanhamentos</a>
        <a href="#bebidas">Refrigerantes</a>
    </nav>
    <h2>Mais do que um lanche, oferecemos uma experiência completa<br> Ingredientes selecionados e um sabor que faz cada mordida valer ouro!</h2>
</section>

<?php

$lanches = [
    ["nome" => "X-Burguer", "img" => "img/xburguer1.jpg", "preco" => 18.90, "desc" => "Clássico com carne suculenta e queijo derretido"],
    ["nome" => "X-Salada", "img" => "img/xsalada1.jpg", "preco" => 20.90, "desc" => "Equilíbrio perfeito entre sabor e frescor"],
    ["nome" => "X-Bacon", "img" => "img/xbacon2.jpg", "preco" => 25.90, "desc" => "Bacon crocante com sabor marcante"],
    ["nome" => "X-Tudo", "img" => "img/xtudo1.jpg", "preco" => 29.90, "desc" => "Uma explosão de sabores em cada mordida"]
];

$acompanhamentos = [
    ["nome" => "Batata Frita", "img" => "img/batata1.jpg", "preco" => 12.00, "desc" => "Sequinha e crocante na medida certa"],
    ["nome" => "Nuggets", "img" => "img/nuggest1.jpg", "preco" => 12.50, "desc" => "Frango empanado crocante por fora"],
    ["nome" => "Onion Rings", "img" => "img/cebola1.jpg", "preco" => 13.50, "desc" => "Empanados dourados com toque especial"]
];

$refrigerantes = [
    ["nome" => "Coca-Cola", "img" => "img/cocacola1.jpg", "preco" => 8.50, "desc" => "O clássico irresistível, sempre bem gelado"],
    ["nome" => "Fanta", "img" => "img/fanta1.jpg", "preco" => 8.50, "desc" => "Perfeita para quem gosta de sabor frutado"],
    ["nome" => "Sprite", "img" => "img/sorite1.jpg", "preco" => 8.50, "desc" => "Refrescância pura a cada gole"]
];

function mostrarCategoria($id, $titulo, $lista) {
    echo "<section id='$id'>";
    echo "<h2>$titulo</h2>";
    echo "<div class='produtos'>";

    foreach ($lista as $item) {
        echo "<div class='item'>";
        echo "<img src='{$item['img']}'>";
        echo "<h3>{$item['nome']}</h3>";
        echo "<p>{$item['desc']}</p>";
        echo "<span class='preco'>R$ " . number_format($item['preco'], 2, ',', '.') . "</span>";
        echo "<button>Comprar</button>";
        echo "</div>";
    }

    echo "</div>";
    echo "</section>";
}

mostrarCategoria("lanches", " Lanches", $lanches);
mostrarCategoria("acompanhamentos", " Acompanhamentos", $acompanhamentos);
mostrarCategoria("bebidas", " Refrigerantes", $refrigerantes);

?>

<footer>
    <p>© 2026 - Gold Burguer</p>
</footer>

</body>
</html>