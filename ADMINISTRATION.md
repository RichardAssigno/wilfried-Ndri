# Administration SOPHIS Officiel

Le panneau d'administration est accessible à l'adresse :

- `http://sophis-officiel.test/admin`
- E-mail initial : `admin@sophisofficiel.com`
- Mot de passe initial : `password`

Après la première connexion, ouvrez **Mon compte** dans le menu pour modifier immédiatement le mot de passe.

## Base de données

Le projet utilise MySQL avec la base `sophis_officiel`. Les paramètres de connexion se trouvent dans `.env`.

## Commandes utiles

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan test
```

Les contenus modifiables depuis l'administration (modèles, catégories, témoignages, présentation, récompenses et paramètres) alimentent le site public par API.
