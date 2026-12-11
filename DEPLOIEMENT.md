# Déployer Sophis avec les fichiers compilés

Le dossier `public/build` est versionné dans Git. Il contient le manifeste Vite,
le JavaScript, les feuilles de style et les polices à envoyer avec le code PHP.
`public/hot`, `node_modules`, `.env` et les fichiers envoyés dans `public/storage`
restent exclus du dépôt.

## Après une modification de la vitrine ou des styles

Dans le dossier du projet sur votre ordinateur :

```bash
npm run build
git add .
git commit -m "Mettre à jour le site et les fichiers compilés"
git push
```

La compilation crée de nouveaux noms de fichiers et met à jour
`public/build/manifest.json`. Il faut inclure **tout le dossier `public/build`**
dans le même commit que les changements de code, pas seulement le manifeste.
La compilation met également à jour `public/admin-sgi/admin.css`, qui est déjà
suivi par Git.

Git n’envoie rien automatiquement : `git push` publie vos commits sur le dépôt
distant. Une compilation effectuée après un commit doit donc être ajoutée dans
un nouveau commit avant le push.

## Récupérer sur l’hébergement

À la racine Laravel, dans le dossier contenant `artisan` :

```bash
git pull --ff-only
php artisan migrate --force
php artisan view:clear
php artisan route:clear
```

Le serveur récupère les fichiers compilés avec le code : une compilation Node.js
sur l’hébergement n’est pas nécessaire. `migrate` applique uniquement les
migrations en attente. Ne relancez pas le seeder général pour une mise à jour.

Rechargez la vitrine avec Ctrl + F5 si votre navigateur conserve un ancien
affichage. Les fichiers de `storage/app/public` et les données saisies dans
l’administration ne sont pas transférés par Git ; ils restent propres à chaque
environnement.
