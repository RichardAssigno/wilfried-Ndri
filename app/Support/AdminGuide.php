<?php

namespace App\Support;

final class AdminGuide
{
    public static function topics(): array
    {
        return [
            [
                'id'=>'premiers-pas', 'title'=>'Première visite : par où commencer ?', 'icon'=>'fa-compass',
                'intro'=>'La vitrine est le site que voient vos visiteurs. L’administration est votre espace pour modifier ce site et suivre les demandes des clients.',
                'steps'=>[
                    'Pour vous connecter, ouvrez la page de connexion de l’administration. Saisissez votre adresse e-mail et votre mot de passe, puis cliquez sur « Se connecter ». Utilisez les accès qui vous ont été remis.',
                    'Le « Tableau de bord » donne une vue d’ensemble : commandes, modèles publiés et messages non lus. Les blocs « Consulter les commandes » ouvrent les demandes correspondantes.',
                    'Choisissez une rubrique dans le menu à gauche. Sur téléphone, touchez le bouton avec trois traits en haut à gauche pour ouvrir le menu. « Rechercher un menu… » aide à retrouver une rubrique.',
                    'Pour préparer le site, commencez par « Paramètres », puis « En-tête de la vitrine » et « Photos et vidéos de l’en-tête ». Complétez ensuite les catégories, les modèles et les profils des stylistes.',
                    'Après un enregistrement, attendez le message de réussite. Cliquez sur « Voir le site public » en bas du menu pour vérifier ce que voient les visiteurs dans un autre onglet.',
                ],
                'tip'=>'Vous pouvez revenir à ce guide à tout moment depuis le menu. Lire une rubrique du guide ne modifie aucune donnée.',
                'route'=>'admin.dashboard', 'link'=>'Ouvrir le tableau de bord',
            ],
            [
                'id'=>'barre-outils', 'title'=>'Utiliser les boutons de la barre du haut', 'icon'=>'fa-sliders-h',
                'intro'=>'La barre du haut reste accessible pendant que vous travaillez dans l’administration.',
                'steps'=>[
                    'Les trois traits permettent de réduire ou d’agrandir le menu à gauche. Sur téléphone, ce bouton ouvre ou ferme le menu.',
                    'Cliquez sur la recherche pour retrouver une rubrique par son nom. Saisissez, par exemple, « photos » ou « commandes », puis cliquez sur le résultat. Le raccourci Ctrl + K ouvre aussi cette recherche.',
                    'Le bouton plein écran agrandit l’espace de travail lorsque votre navigateur le permet. Cliquez à nouveau dessus, ou appuyez sur Échap, pour revenir à l’affichage habituel.',
                    'La cloche affiche les nouvelles commandes et les messages non lus. Son nombre indique les éléments en attente. Cliquez sur une ligne pour consulter la demande concernée.',
                    '« Rôle actif » rappelle votre rôle d’administrateur. La roue dentée ouvre les accès rapides aux paramètres, à l’en-tête, aux médias et au guide.',
                    'Cliquez sur votre initiale, à droite, pour ouvrir la carte de votre compte. Vous pouvez rejoindre « Mon compte », ouvrir la vitrine ou cliquer sur « Se déconnecter ». Sur téléphone, le guide reste accessible dans le menu.',
                    'Pour fermer une carte, cliquez à l’extérieur ou appuyez sur Échap. Les fenêtres de recherche et d’accès rapides possèdent aussi une croix de fermeture.',
                ],
                'tip'=>'Les notifications sont actualisées lorsque vous ouvrez la cloche, revenez dans la fenêtre ou enregistrez une modification. Lire cette liste ne marque pas les messages comme lus ; leur ouverture le fait.',
            ],
            [
                'id'=>'gestes', 'title'=>'Comprendre les boutons et enregistrer', 'icon'=>'fa-hand-pointer',
                'intro'=>'Les mêmes gestes reviennent dans les différentes rubriques. Sur téléphone, toucher un bouton revient à cliquer dessus.',
                'steps'=>[
                    '« Ajouter » ouvre une fiche vide. Remplissez les informations demandées. Une étoile (*) indique une information obligatoire.',
                    'Le crayon signifie « Modifier ». L’œil ou « Ouvrir » permet de consulter une fiche, par exemple une commande.',
                    '« Activer » rend un contenu disponible à l’affichage. « Désactiver » le masque sans effacer sa fiche. La colonne « Statut » indique son état actuel.',
                    '« Enregistrer », « Mettre à jour » ou « Ajouter » valide le formulaire concerné. Cliquez une seule fois et patientez, surtout si vous envoyez une photo ou une vidéo.',
                    'Une fenêtre de confirmation vous demande parfois de valider une action. Lisez le nom de l’élément avant de confirmer. « Annuler » vous permet de renoncer.',
                    'Une fenêtre ouverte au-dessus de la page se ferme avec « Annuler », « Fermer » ou la croix. Fermer sans enregistrer ne conserve pas vos nouvelles saisies.',
                ],
                'tip'=>'La corbeille signifie « Supprimer » ou « Retirer ». Pour seulement cacher un contenu, préférez « Désactiver ». Ne supprimez pas un élément en comptant sur une récupération depuis l’écran.',
            ],
            [
                'id'=>'retrouver', 'title'=>'Retrouver un élément dans une liste', 'icon'=>'fa-search',
                'intro'=>'Les tableaux permettent de retrouver rapidement un modèle, un client ou un contenu.',
                'steps'=>[
                    'Dans « Rechercher : », saisissez un nom ou un mot présent dans le tableau. Les lignes correspondantes s’affichent.',
                    'Effacez votre recherche pour retrouver toute la liste. Si la page possède des filtres, remettez-les aussi sur leur choix général et appliquez le filtre.',
                    'Cliquez sur le titre d’une colonne pour changer l’ordre des lignes. Par exemple, triez par nom ou par date.',
                    'Utilisez « Suivant » et « Précédent » pour parcourir les pages. « Afficher … lignes » change le nombre de lignes visibles.',
                    'Sur téléphone, certains tableaux peuvent se déplacer horizontalement. Faites glisser la liste pour atteindre les boutons de la colonne « Actions ». La liste des médias se présente sous forme de cartes avec aperçu.',
                ],
                'tip'=>'« Aucun résultat » peut simplement signifier qu’une recherche ou un filtre est encore appliqué.',
            ],
            [
                'id'=>'categories', 'title'=>'Créer une catégorie', 'icon'=>'fa-tags',
                'intro'=>'Une catégorie sert à classer les modèles : par exemple « Mariage », « Homme » ou « Cérémonie ».',
                'steps'=>[
                    'Ouvrez « Catégories », puis cliquez sur « Ajouter une catégorie ».',
                    'Dans « Libellé », écrivez le nom du groupe, par exemple « Cérémonie ». Vous pouvez laisser « Identifiant » vide : il sera créé automatiquement.',
                    'Laissez « Catégorie active » activée si vous souhaitez utiliser cette catégorie dans le catalogue.',
                    'Cliquez sur « Enregistrer », puis attendez la confirmation. Vous pourrez ensuite choisir cette catégorie dans la fiche d’un modèle.',
                    'Pour corriger un nom, retrouvez sa ligne et cliquez sur le crayon. Pour cacher une catégorie, utilisez « Désactiver ».',
                ],
                'route'=>'admin.categories.index', 'link'=>'Ouvrir les catégories',
            ],
            [
                'id'=>'modeles', 'title'=>'Ajouter un modèle et ses photos', 'icon'=>'fa-tshirt',
                'intro'=>'Les modèles sont les créations présentées dans le catalogue public.',
                'steps'=>[
                    'Ouvrez « Modèles / Œuvres », puis « Ajouter un modèle ».',
                    'Renseignez le nom, choisissez une catégorie et écrivez une description. Ajoutez, si vous le souhaitez, le prix indicatif, le délai de confection et les matières.',
                    'Pour le prix, saisissez seulement le montant, sans écrire « FCFA ». Un prix laissé vide permet de présenter la création avec la mention « Prix sur demande ».',
                    'Dans « Image principale », cliquez sur le choix de fichier. Retrouvez votre photo sur votre téléphone ou votre ordinateur, puis sélectionnez-la. Vérifiez l’aperçu.',
                    'Activez « Modèle actif » pour publier la création. Pour préparer une fiche sans la montrer, désactivez cette option. Cliquez sur « Enregistrer ».',
                    'Pour ajouter d’autres vues, rouvrez le modèle avec le crayon. Dans « Galerie secondaire », choisissez les images supplémentaires, puis cliquez sur le bouton « Ajouter » de cette galerie. Vous pouvez envoyer jusqu’à 10 images par ajout.',
                    'Vérifiez le résultat dans la rubrique « Collections » de la vitrine.',
                ],
                'tip'=>'Une photo choisie sur votre appareil n’est envoyée qu’après validation du formulaire. Pour les photos du catalogue, utilisez JPG, PNG ou WEBP, avec un fichier de 2 Mo maximum par image.',
                'route'=>'admin.modeles.index', 'link'=>'Ouvrir les modèles',
            ],
            [
                'id'=>'entete', 'title'=>'Modifier les textes et les boutons de l’accueil', 'icon'=>'fa-heading',
                'intro'=>'L’en-tête comprend la barre de navigation et le grand bandeau affiché en haut de la page d’accueil.',
                'steps'=>[
                    'Ouvrez « En-tête de la vitrine ». La fiche reprend les textes actuels.',
                    'Modifiez le texte au-dessus du titre, le titre principal, sa seconde ligne en italique et la description. Les mentions du bas du bandeau se trouvent dans la même rubrique.',
                    'Dans « Boutons et défilement », changez le texte du bouton et sa destination. Exemple : « Voir nos créations » avec la destination « /collections ». Pour une page extérieure au site, utilisez son adresse complète commençant par https://.',
                    'Dans « Navigation du site », adaptez les noms et destinations des liens du menu public. Laissez un libellé vide pour masquer le lien ou le bouton correspondant.',
                    'Dans « Identité de la maison », vous pouvez modifier le nom du site et son logo. Ces informations sont partagées avec les paramètres généraux.',
                    'Cliquez sur « Enregistrer l’en-tête ». Attendez le message de réussite, puis ouvrez la vitrine pour vérifier les textes et essayer les liens.',
                ],
                'tip'=>'Le choix de la photo ou de la vidéo se fait dans « Photos et vidéos de l’en-tête ». Enregistrer les textes ne change pas le média que vous avez activé.',
                'route'=>'admin.storefront-header.edit', 'link'=>'Modifier l’en-tête',
            ],
            [
                'id'=>'medias', 'title'=>'Choisir la photo ou la vidéo de l’accueil', 'icon'=>'fa-photo-video',
                'intro'=>'Cette liste conserve vos médias pour vous permettre de changer l’ambiance de l’accueil sans renvoyer les mêmes fichiers.',
                'steps'=>[
                    'Ouvrez « Photos et vidéos de l’en-tête ». Chaque carte contient un aperçu. La mention « Actif dans l’en-tête » désigne le média actuellement affiché aux visiteurs.',
                    'Pour ajouter un fichier, donnez-lui un nom facile à retrouver dans « Nom du média », puis choisissez une photo ou une vidéo sur votre appareil.',
                    'Cliquez sur « Ajouter à la liste ». Laissez la page ouverte pendant l’envoi et attendez le message de réussite. L’ajout seul ne change pas l’accueil.',
                    'Sur la carte du média souhaité, cliquez sur « Activer ». Vérifiez son nom dans la fenêtre qui s’ouvre, puis confirmez avec « Activer ».',
                    'Le nouveau média remplace celui qui était affiché. Un seul média est actif à la fois. Les autres restent dans la liste pour être réutilisés.',
                    'Pour vérifier le résultat, cliquez sur « Voir la vitrine ». Pour retirer un média de la liste, utilisez sa corbeille. S’il est actif, activez d’abord un autre média.',
                ],
                'tip'=>'Photos : JPG, PNG ou WEBP, 5 Mo maximum. Vidéos : MP4 ou WEBM, 100 Mo maximum. Le nombre de Mo indique la taille du fichier. Une vidéo courte se charge plus vite ; le son ne démarre pas automatiquement sur la vitrine.',
                'route'=>'admin.header-media.index', 'link'=>'Ouvrir les photos et vidéos',
            ],
            [
                'id'=>'commandes', 'title'=>'Lire et suivre une commande', 'icon'=>'fa-clipboard-list',
                'intro'=>'Cette rubrique rassemble les demandes envoyées par les visiteurs depuis la vitrine.',
                'steps'=>[
                    'Ouvrez « Commandes ». Recherchez le client ou utilisez les filtres disponibles pour retrouver sa demande.',
                    'Cliquez sur l’œil pour ouvrir la commande. Lisez les coordonnées du client, le modèle, la taille, la quantité, la couleur et son message.',
                    'Dans « Traitement », choisissez le statut qui correspond à la situation, puis cliquez sur « Mettre à jour ».',
                    '« Nouvelle » : la demande vient d’arriver. « En traitement » : vous l’étudiez. « Confirmée » : vous avez confirmé la demande avec le client. « Terminée » : le travail est achevé. « Annulée » : la demande n’est plus poursuivie.',
                    '« Contacter sur WhatsApp » ouvre WhatsApp pour échanger avec le client. Relisez votre message avant de l’envoyer. « Imprimer la commande » ouvre les options d’impression.',
                ],
                'tip'=>'Changer le statut sert au suivi dans l’administration. Cela n’envoie pas automatiquement de message au client et ne confirme pas un paiement.',
                'route'=>'admin.commandes.index', 'link'=>'Ouvrir les commandes',
            ],
            [
                'id'=>'messages', 'title'=>'Lire un message et répondre au client', 'icon'=>'fa-envelope-open-text',
                'intro'=>'« Messages contact » contient les messages reçus par le formulaire de contact du site.',
                'steps'=>[
                    'Ouvrez « Messages contact », puis consultez le message avec l’œil ou le bouton d’ouverture.',
                    'Lisez le sujet, le message et les coordonnées de l’expéditeur.',
                    '« Répondre par e-mail » ouvre votre application de messagerie. Rédigez votre réponse et envoyez-la depuis cette application.',
                    'Utilisez « Marquer lu » ou « Marquer non lu » pour vous organiser. Vous pouvez remettre un message en non lu pour le retrouver plus tard.',
                ],
                'tip'=>'Si aucune messagerie ne s’ouvre, ouvrez votre messagerie habituelle et recopiez l’adresse du client. Le bouton de réponse n’envoie rien à lui seul.',
                'route'=>'admin.contacts.index', 'link'=>'Ouvrir les messages',
            ],
            [
                'id'=>'stylistes', 'title'=>'Présenter un ou plusieurs stylistes', 'icon'=>'fa-user',
                'intro'=>'Les profils actifs sont présentés dans la partie « À propos » de la vitrine.',
                'steps'=>[
                    'Ouvrez « Stylistes ». Cliquez sur « Ajouter un styliste » pour un nouveau profil, ou sur le crayon pour modifier une personne existante.',
                    'Renseignez son nom et son histoire. Vous pouvez compléter la fonction, la localisation, la présentation courte et la photo.',
                    'Écrivez une spécialité par ligne. La citation et les liens Instagram ou site web sont facultatifs. Les liens doivent être des adresses complètes, par exemple https://www.instagram.com/…',
                    'Choisissez l’« Ordre d’affichage » : un petit nombre apparaît avant un grand nombre. Exemple : 1 pour le premier profil, 2 pour le suivant.',
                    'Activez « Profil actif » si vous souhaitez le montrer, puis cliquez sur « Enregistrer ». Vous pourrez ajouter d’autres profils avec la même méthode.',
                    'Pour masquer temporairement un styliste, utilisez « Désactiver » dans la liste. Vérifiez ensuite la page « À propos » de la vitrine.',
                ],
                'route'=>'admin.stylistes.index', 'link'=>'Ouvrir les stylistes',
            ],
            [
                'id'=>'apropos', 'title'=>'Raconter l’histoire de la maison', 'icon'=>'fa-align-left',
                'intro'=>'« À propos » permet de préparer les différentes parties du récit de la maison : histoire, savoir-faire ou démarche de création.',
                'steps'=>[
                    'Ouvrez « À propos », puis ajoutez une section ou modifiez une section existante avec le crayon.',
                    'Saisissez le titre et le contenu. Ajoutez une image si elle aide à illustrer votre texte.',
                    'Renseignez l’ordre d’affichage. Les plus petits nombres apparaissent en premier.',
                    'Activez la section pour la montrer sur le site, puis cliquez sur « Enregistrer ».',
                    'Ouvrez la page « À propos » de la vitrine pour relire l’ensemble. Les biographies des personnes se modifient séparément dans « Stylistes ».',
                ],
                'route'=>'admin.about-sections.index', 'link'=>'Ouvrir les sections À propos',
            ],
            [
                'id'=>'recompenses', 'title'=>'Ajouter une récompense', 'icon'=>'fa-trophy',
                'intro'=>'Présentez ici les distinctions reçues par la maison.',
                'steps'=>[
                    'Ouvrez « Récompenses », puis cliquez sur le bouton d’ajout.',
                    'Renseignez le titre de la récompense, l’année, le nom de l’événement et la description. Une illustration peut être ajoutée.',
                    'Laissez « Récompense active » activée pour la publier, puis cliquez sur « Enregistrer ».',
                    'Pour corriger une information, utilisez le crayon. Pour la masquer sans perdre sa fiche, utilisez « Désactiver ».',
                ],
                'route'=>'admin.awards.index', 'link'=>'Ouvrir les récompenses',
            ],
            [
                'id'=>'temoignages', 'title'=>'Publier un témoignage client', 'icon'=>'fa-comment-dots',
                'intro'=>'Un témoignage est un avis client que vous choisissez de présenter sur la vitrine.',
                'steps'=>[
                    'Ouvrez « Témoignages », puis cliquez sur le bouton d’ajout.',
                    'Saisissez le nom du client et son témoignage. La fonction ou qualité et le portrait sont facultatifs.',
                    'Relisez le texte et vérifiez que vous pouvez publier le nom et la photo de cette personne.',
                    'Activez « Témoignage actif », puis cliquez sur « Enregistrer ». Pour préparer un avis sans l’afficher, laissez cette option désactivée.',
                    'Dans la liste, le crayon permet de corriger l’avis et « Désactiver » permet de le retirer de l’affichage sans effacer sa fiche.',
                ],
                'route'=>'admin.temoignages.index', 'link'=>'Ouvrir les témoignages',
            ],
            [
                'id'=>'parametres', 'title'=>'Mettre à jour les coordonnées et le logo', 'icon'=>'fa-cog',
                'intro'=>'Les « Paramètres » regroupent l’identité générale du site et les coordonnées de la maison.',
                'steps'=>[
                    'Ouvrez « Paramètres ». Vérifiez le nom du site, le slogan et la description courte.',
                    'Complétez l’adresse, l’e-mail et le numéro WhatsApp. Pour WhatsApp, utilisez le numéro complet avec l’indicatif du pays : par exemple 225 suivi du numéro ivoirien.',
                    'Pour Instagram et les autres liens, collez l’adresse complète de la page, commençant par https://.',
                    'Pour changer le logo, sélectionnez une image dans le bloc « Logo du site ». Le même logo est utilisé sur la vitrine, dans l’administration et dans l’onglet du navigateur.',
                    'Cliquez sur « Enregistrer les paramètres », puis attendez le message de réussite. Vérifiez les coordonnées et les liens sur la vitrine.',
                ],
                'tip'=>'Pour choisir précisément le média affiché en haut de l’accueil, utilisez « Photos et vidéos de l’en-tête ». Pour ses textes et boutons, utilisez « En-tête de la vitrine ».',
                'route'=>'admin.settings.edit', 'link'=>'Ouvrir les paramètres',
            ],
            [
                'id'=>'compte', 'title'=>'Gérer son compte et se déconnecter', 'icon'=>'fa-user-lock',
                'intro'=>'Votre compte permet d’entrer dans l’administration. Gardez votre mot de passe personnel.',
                'steps'=>[
                    'Ouvrez « Mon compte » dans le menu. Vous pouvez modifier votre nom affiché et votre adresse e-mail.',
                    'Si vous souhaitez changer de mot de passe, saisissez le mot de passe actuel, puis le nouveau dans les deux cases prévues. Le nouveau mot de passe doit contenir au moins 8 caractères.',
                    'Si vous ne souhaitez pas changer de mot de passe, laissez les trois cases de mot de passe vides.',
                    'Cliquez sur « Mettre à jour mon compte ». Retenez la nouvelle adresse e-mail et le nouveau mot de passe si vous les avez modifiés : ils serviront à la prochaine connexion.',
                    'Pour quitter l’administration, cliquez sur votre nom ou votre initiale en haut à droite, puis sur « Se déconnecter », surtout sur un appareil partagé.',
                ],
                'route'=>'admin.profile.edit', 'link'=>'Ouvrir mon compte',
            ],
            [
                'id'=>'aide', 'title'=>'Que faire si quelque chose ne fonctionne pas ?', 'icon'=>'fa-life-ring',
                'intro'=>'Lisez d’abord le message affiché : il indique souvent ce qu’il faut corriger.',
                'steps'=>[
                    'Un champ manque ou contient une erreur : fermez le message avec « Compris », corrigez l’information indiquée, puis enregistrez à nouveau.',
                    'Une photo ou une vidéo est refusée : vérifiez son format et sa taille dans les indications du formulaire. Choisissez un fichier plus léger si nécessaire. Renommer un fichier ne change pas son format.',
                    'Un envoi est en cours : patientez et gardez la page ouverte. N’appuyez pas plusieurs fois sur le bouton d’enregistrement.',
                    'La connexion est interrompue ou l’attente est trop longue : vérifiez votre connexion internet. Avant de renvoyer, actualisez la liste pour voir si votre premier envoi a été enregistré.',
                    'Un contenu ne se voit pas sur la vitrine : vérifiez qu’il est actif et que vous consultez la bonne page. Actualisez la vitrine. Pour l’accueil, vérifiez la carte marquée « Actif dans l’en-tête ».',
                    'La session a expiré : reconnectez-vous avec votre adresse e-mail et votre mot de passe. Les informations qui n’avaient pas été enregistrées peuvent devoir être ressaisies.',
                    'Si le problème continue, contactez la personne chargée du site. Indiquez la rubrique, ce que vous essayiez de faire et le texte exact du message. Ne transmettez pas votre mot de passe.',
                ],
                'tip'=>'Pour un mot de passe oublié, demandez de l’aide à la personne qui gère vos accès. Il n’est pas nécessaire de créer une nouvelle fiche ou de supprimer un contenu pour résoudre un problème de connexion.',
            ],
        ];
    }
}
