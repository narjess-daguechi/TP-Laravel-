<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/bonjour', function () { 
    return 'Bonjour Laravel !'; 
}); 
 
 
// Route avec paramètre 
Route::get('/utilisateur/{nom}', function ($nom) { 
    return "Bonjour, $nom !"; 
}); 
 
 


 
// Route 2 : Page À propos 
Route::get('/about', function () { 
    return '<h1>À propos de nous</h1> 
            <p>Nous sommes une équipe Laravel !</p>'; 
}); 
 
 
// Route 3 : Contact 
Route::get('/contact', function () { 
    return '<h1>Contactez-nous</h1> 
            <p>Email : contact@laravel.com</p>'; 
}); 
 
 
// Route 4 : Services 
Route::get('/services', function () { 
    return '<h1>Nos Services</h1> 
            <ul> 
                <li>Développement Web</li> 
                <li>Applications Mobile</li> 
            </ul>'; 
});


// Route avec paramètre obligatoire 
Route::get('/utilisateur/{nom}', function ($nom) { 
    return "<h1>Profil de $nom</h1> 
            <p>Bienvenue sur votre page !</p>"; 
}); 
 
 
// Route avec deux paramètres 
Route::get('/article/{id}/{titre}', function ($id, $titre) { 
    return "<h1>Article #$id : $titre</h1>"; 
}); 
// Route avec paramètre optionnel 
Route::get('/bonjour/{nom?}', function ($nom = 'Visiteur') { 
return "<h1>Bonjour, $nom !</h1>"; 
}); 

Route::get('/produit/{id}', function ($id) { 
return "<h1>Produit #$id</h1>"; 
})->where('id', '[0-9]+'); 


Route::get('/calculer/{a}/{b}', function ($a,$b) { 

$c=$a+$b ; 
return "<h1>somme de $a  et $b =  $c</h1>"; 
}); 



Route::get('/age/{age}', function ($age) { 

if ($age<18) {
    return "vous etes mineur";

}
else {
    return "Vous êtes majeur";
}

}); 



Route::get('/equipe/{membre?}', function ($membre) { 

$equipe=["aa","bb","cc","dd","ee"];
$exists=in_array($membre,$equipe);
if ($exists==1) {
return "$membre existe dans votre équipe";
}
else {
    return "membre non existant ";
    
}
}); 

Route::get('/home', function () { 
    return view('home'); 
}); 

Route::get('/profile', function () { 
    return view('profile', [ 
        'nom'   => 'aa', 
        'age'   => 25, 
        'ville' => 'tunis' 
    ]); 
}); 



Route::get('/produits', function () { 
 
    $produits = [ 
        ['nom' => 'Ordinateur', 'prix' => 899], 
        ['nom' => 'Souris', 'prix' => 25], 
        ['nom' => 'Clavier', 'prix' => 65], 
        ['nom' => 'Écran', 'prix' => 299], 
    ]; 
 
    return view('produits', ['produits' => $produits]); 
}); 