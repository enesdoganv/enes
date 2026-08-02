# Google Business Profile — données de création

Feuille de route pour créer la fiche sur https://business.google.com

**Règle qui gouverne tout ce document : chaque valeur ci-dessous doit être
identique à celle publiée sur le site.** Google recoupe la fiche et le site ;
une incohérence de nom, d'adresse ou de téléphone (le « NAP ») fait baisser le
classement local directement. Les valeurs listées ici sont celles réellement
présentes dans le balisage du site aujourd'hui.

---

## 1. Informations de base

| Champ Google | Valeur exacte à saisir |
|---|---|
| Nom de l'établissement | `Enes Dogan Photography` |
| Téléphone | `+33 6 22 73 10 71` |
| Site web | l'URL de production (pas l'adresse ngrok temporaire) |
| E-mail | `bonjour@enesdoganphotography.com` |

**Ne pas ajouter de mots-clés au nom.** « Enes Dogan Photography — Photographe
mariage Paris » est une infraction aux règles Google et expose à la suspension
de la fiche. Le nom doit être le nom de l'entreprise, rien de plus.

---

## 2. Type de fiche : établissement de zone desservie

C'est le point le plus important de la création, et il se choisit une seule
fois.

Google demande d'abord : « Souhaitez-vous ajouter un lieu que les clients
peuvent visiter ? » → **Non**.

Il n'y a pas de studio ouvert au public. Une fiche avec adresse visible non
vérifiable est suspendue, et une adresse inventée contredirait le site, qui
déclare volontairement une ville sans rue.

Google demandera ensuite l'adresse personnelle pour la vérification postale
éventuelle : elle reste **masquée** et ne s'affiche jamais publiquement.

**Zones desservies à saisir :**

- Paris
- Hauts-de-Seine
- Val-de-Marne
- Seine-Saint-Denis
- Versailles

Cela correspond au rayon de 50 km déjà déclaré dans le balisage du site
(`serviceArea`, `GeoCircle`, 50 000 m).

---

## 3. Catégories

| Rang | Catégorie |
|---|---|
| Principale | **Photographe de mariage** |
| Secondaire | Photographe |
| Secondaire | Photographe portraitiste |
| Secondaire | Service de photographie |

La catégorie principale pèse plus lourd que toutes les autres réunies dans le
classement local. « Photographe de mariage » cible la recherche la plus
rentable ; les secondaires élargissent sans diluer.

---

## 4. Description de l'établissement

750 caractères maximum. Proposition :

> Enes Dogan est photographe éditorial à Paris. Il photographie les demandes en
> mariage, les séances de couple, les fiançailles, les mariages et les portraits
> de famille, en lumière naturelle et sur les lieux qui comptent pour vous :
> Trocadéro, Montmartre, Pont Alexandre III, jardins du Luxembourg.
>
> Chaque séance est préparée en amont — l'heure, la lumière, le parcours — pour
> que les images ressemblent à un moment vécu plutôt qu'à une pose. Les couples
> venus de l'étranger sont accompagnés en français, en anglais et en turc.
>
> Séances à partir de 350 €. Mariages sur devis.

**À vérifier avant de coller :** les tarifs doivent correspondre à ceux affichés
sur le site (350 € est aujourd'hui le plus bas, celui de « Vacances à Paris »).
Les langues doivent correspondre à `knowsLanguage` du balisage : fr, en, tr.

---

## 5. Services à déclarer

Reprendre les six prestations du site, avec les mêmes noms et les mêmes tarifs.

| Service | Tarif | Page correspondante |
|---|---|---|
| Demande en mariage | À partir de 450 € | /prestations/demande-en-mariage/ |
| Séance couple | À partir de 390 € | /prestations/couple/ |
| Fiançailles | À partir de 490 € | /prestations/fiancailles/ |
| Mariage | Sur devis | /prestations/mariage/ |
| Famille | À partir de 420 € | /prestations/famille/ |
| Vacances à Paris | À partir de 350 € | /prestations/vacances/ |

Chaque service accepte une courte description : reprendre la première phrase de
l'introduction de la page correspondante, pour rester cohérent.

---

## 6. Horaires

Sans local ouvert au public, les horaires décrivent la **disponibilité de
réponse**, pas une boutique. Deux options honnêtes :

- Laisser vide, et renseigner à la place « Sur rendez-vous » si Google le
  propose ;
- Ou saisir les plages réelles pendant lesquelles tu réponds.

Ne pas inventer 9 h – 18 h par réflexe : Google affiche « Ouvert » / « Fermé »
en temps réel, et une fiche qui annonce ouvert sans réponse dégrade
l'expérience et, à terme, les avis.

---

## 7. Photos — ce qui compte le plus après la catégorie

Les fiches avec photos reçoivent nettement plus de demandes d'itinéraire et de
clics. Pour un photographe, c'est aussi un échantillon de travail.

**À ne pas faire : téléverser les images actuelles du site.** Ce sont des photos
de banque d'images, marquées PLACEHOLDER dans la médiathèque. Publier le travail
d'autrui sur sa propre fiche est un problème de droits d'auteur avant d'être un
problème de référencement.

À préparer, une fois les vraies photographies disponibles :

| Type | Quantité | Note |
|---|---|---|
| Logo | 1 | carré, 720 × 720 minimum |
| Photo de couverture | 1 | l'image la plus représentative |
| Portrait du photographe | 1 | la fiche est aussi une personne |
| Travaux | 15–20 | répartis sur les six prestations |
| Lieux reconnaissables | 5 | Trocadéro, Montmartre, etc. — appuie le signal local |

Ajouter quelques photos par mois plutôt que tout d'un coup : l'activité
régulière est un signal positif.

---

## 8. Avis clients

Le levier le plus lourd du classement local, et celui qui manque entièrement
aujourd'hui.

Les trois témoignages du site sont des textes d'exemple écrits pour remplir la
maquette ; ils sont volontairement exclus du balisage `Review` pour cette raison.
Ils n'ont pas leur place sur la fiche non plus.

Méthode :
1. Après chaque séance, envoyer le lien d'avis Google directement (il se génère
   depuis la fiche).
2. Demander pendant la livraison des photos — le moment où le client est le
   plus satisfait.
3. Répondre à chaque avis, y compris les moins bons. Google mesure le taux de
   réponse.
4. Ne jamais acheter d'avis : en France, la publication de faux avis relève de
   la pratique commerciale trompeuse et la DGCCRF sanctionne.

Objectif réaliste : 10 avis authentiques dans les trois premiers mois pèsent
plus que 50 avis d'un coup, qui déclenchent au contraire une revue.

---

## 9. Vérification

Google propose selon les cas : téléphone, e-mail, carte postale, ou vidéo.

Le numéro `+33 6 22 73 10 71` doit être joignable pendant la procédure : c'est
la raison pour laquelle il a fallu remplacer le numéro fictif avant d'ouvrir la
fiche.

La vérification par vidéo est de plus en plus fréquente pour les
établissements de zone desservie. Prévoir de pouvoir montrer : le matériel
photo, un justificatif au nom de l'entreprise, et l'environnement de travail.

---

## 10. Après la création

- Lier la fiche à Google Search Console (même compte).
- Activer la messagerie seulement si les messages peuvent être suivis :
  un délai de réponse long est pénalisé.
- Publier un « Post » par mois — offres saisonnières, séries récentes.
- Vérifier chaque trimestre que le NAP de la fiche correspond toujours au site.

---

## Ce qui reste à faire côté site avant d'ouvrir la fiche

| État | Élément |
|---|---|
| ✅ | Numéro de téléphone réel, publié et cohérent dans le balisage |
| ✅ | Ville et zone desservie déclarées sans adresse inventée |
| ✅ | Balisage `ProfessionalService` relié à la `Person` |
| ⬜ | URL de production définitive (l'adresse ngrok est temporaire) |
| ⬜ | Photographies réelles — 114 images encore en placeholder |
| ⬜ | Vrais témoignages clients |
