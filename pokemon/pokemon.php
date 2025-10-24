<?php

$url = "https://pokeapi.co/api/v2/pokemon-species/".$_POST['pokemon']; // Example: Pokémon API

$response = file_get_contents($url);
$data = json_decode($response, true);

$evoChain = $data['evolution_chain']['url'];

$url = $evoChain;

echo $url;

$response = file_get_contents($url);
$data = json_decode($response, true);


echo $data['chain']['species']['name'];
$x = 0;
foreach ($data['chain']['evolves_to'] as $name) {
    $name['species']['name'];
    $url = 'https://pokeapi.co/api/v2/pokemon/'.$name['species']['name'];
    $response = file_get_contents($url);
    $pokemon = json_decode($response, true);
    echo "<img src='" . $pokemon['sprites']['front_default'] . "' alt='" . $pokemon['name'] . "'>";

    $x = $x+1;

//echo $data['chain']['evolves_to']['0']['evolves_to']['0']['species']['name'];
};



// Example: Get the URL of the Pokémon’s front sprite image
//$sprite = $data['sprites']['front_default'];

//$id = $data['id'];

// Step 5: Output the results
//echo $id . "<br>";
//echo "Name: " . ucfirst($name) . "<br>";
//echo "<img src='" . $sprite . "' alt='" . $name . "'>";
?>