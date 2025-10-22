______________NOTES SUR CE PROJET DE LAVAREL___________________:
la commande qui persi de installer la dependance  passsport: composer require laravel/passport
Installer Laravel Debugbar : composer require barryvdh/laravel-debugbar --dev
Laravel Debugbar est un outil qui affiche une barre de débogage dans le navigateur pour inspecter l'application Laravel. 
Pour configurer CORS dans config/cors.php avec Laravel, vous devez d'abord installer le package fruitcake/laravel-cors qui  est deja integrate avec le laravel 10
Une factory est un outil qui permet de générer automatiquement des données factices (fake data) pour ton modèle.
Un seeder est un fichier qui insère des données dans la base de données.
Un index dans une base de données est comme un sommaire dans un livre : il permet à la base de données de trouver rapidement les données sans avoir à parcourir toutes les lignes d’une table.
 pour ajouterune validation une request personnalise
Ouvre ClientRequest.php. Tu verras deux méthodes principales :

authorize() → retourne true si l’utilisateur peut faire cette requête

rules() → retourne un tableau avec les règles de validation

Le terme mutateur (ou mutator en anglais) en Laravel désigne une méthode spéciale dans un modèle Eloquent qui te permet de modifier la valeur d’un attribut avant qu’elle soit enregistrée dans la base de données.