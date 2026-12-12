# LAB 9 — Relations Eloquent dans une API e-commerce

L’API gère les catégories, produits, clients et commandes. Chaque ligne de commande conserve le prix du produit au moment de l’achat.

## Installation

Créer la base MySQL `ecommerce_db`. Copier `.env.example` vers `.env`, puis renseigner les paramètres MySQL. Le projet utilise Laravel 10 conformément au sujet. Composer signale des avis de sécurité sur cette version.

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Importer la collection **Ecommerce API** depuis `postman/`. Les routes se trouvent sous `/api`. Les produits acceptent `search`, `category_id`, `sort` et `direction`. Pour créer une commande, envoyer un `client_id` et un tableau `items` contenant les identifiants des produits et les quantités. Le serveur calcule le total dans la transaction à partir du catalogue.

Lancer `php artisan test`. Les tests de relations utilisent une base SQLite en mémoire et vérifient notamment le total et les contraintes de suppression.

## Diagramme de classes

```mermaid
classDiagram
    Category "1" --> "*" Product
    Client "1" --> "*" Order
    Order "1" --> "*" OrderItem
    Product "1" --> "*" OrderItem
```

## Comparaison avec JPA

Eloquent déclare les relations sur les modèles et charge les lignes et produits associés par lots avec `with('items.product')`. JPA représente les mêmes clés étrangères avec `@ManyToOne` et `@OneToMany`, et peut charger ce graphe avec une jointure de chargement ou un graphe d’entités. Eloquent enregistre les changements lors d’appels explicites, tandis que JPA peut synchroniser les entités gérées à la validation de la transaction. Dans les deux cas, `OrderItem` est une entité à part entière qui contient la quantité et le prix d’achat.
