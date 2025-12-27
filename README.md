## Étudiante
Wissal ESSARAH - Groupe A 

But du TP

L’objectif principal de ce travail était de créer et manipuler un formulaire avec le framework Symfony.

Objectif

Mettre en place une page affichant un produit, accompagnée d’un formulaire permettant de l’ajouter au panier. Une confirmation devait apparaître après l’envoi du formulaire.

Déroulement du TP

Initialisation du projet Symfony

J’ai commencé par générer un nouveau projet Symfony afin de disposer d’un environnement propre pour réaliser le TP.

Mise en place du contrôleur

Fichier : src/Controller/ProductController.php

Création de la méthode show() chargée d’afficher la vue product/show.html.twig.

Le contrôleur a d’abord été développé avant la configuration de la route afin de tester le rendu côté PHP.

Réalisation du template HTML

Intégration de Bootstrap 5.3 pour améliorer la mise en forme visuelle :

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


Fichier : templates/product/show.html.twig

Contenu initial :

une image représentant le produit

ses informations (nom, prix, description, caractéristiques)

un bouton “Add to Cart”

Cette étape a permis de vérifier que l’affichage était correct avant d’ajouter le formulaire.

Configuration de la route

Fichier : config/routes/product.yaml
Déclaration de la route product_show pointant vers ProductController::show.

Après configuration, la page est bien accessible via /product.

Création du formulaire Symfony

Fichier : src/Form/ProductType.php

Champs utilisés :

quantity (valeur numérique)

color (menu déroulant pour choisir la couleur)

Le formulaire est instancié puis relié à la requête avec :
\$form = \$this->createForm(ProductType::class); puis \$form->handleRequest(\$request);

Premiers tests du formulaire

Utilisation de dd() pour vérifier que les données saisies étaient bien récupérées :

array:2 [
  "quantity" => 2
  "color" => "white"
]


Validation finale et message de confirmation

Une fois le formulaire fonctionnel, dd() a été remplacé par l’ajout d’un message flash si la soumission est valide, puis redirection vers la même page.

Dans le template Twig, les messages flash sont affichés au-dessus du formulaire pour informer l’utilisateur du succès de l’action.

Résultat final

Une page produit complète et lisible.

Un formulaire Symfony opérationnel et relié à la page.

Après validation, les champs reviennent à leur état initial et un message de confirmation apparaît.
