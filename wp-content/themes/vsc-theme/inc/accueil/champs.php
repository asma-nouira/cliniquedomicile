<?php
/**
 * Champs et textes par défaut des sections de l'accueil.
 *
 * Source unique : les gabarits (template-parts/home/) et les éléments Visual Composer
 * lisent tous les deux ce fichier. Textes : document « Homepage finale approuvée ».
 *
 * Types : texte, paragraphe, image, lien, bascule, liste.
 * - image vide : image de la maquette. « maquette » est son nom dans inc/accueil/images.php ;
 * - lien : le défaut est une clé de vsc_theme_lien() ;
 * - liste : « title » est le nom imposé par Visual Composer pour le titre d'une ligne.
 *
 * @package vsc-theme
 */

/**
 * @return array section => champ => définition.
 */
function vsc_accueil_champs() {
	return array(
		'hero' => array(
			'titre' => array( 'type' => 'paragraphe', 'libelle' => 'Titre principal (H1)', 'defaut' => __( 'Soins à domicile – grande région de Montréal et ailleurs au Québec', 'vsc-theme' ) ),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte du bouton', 'defaut' => __( 'Découvrez nos services', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'services' ),
			'image' => array( 'type' => 'image', 'libelle' => 'Image de fond, ordinateur et tablette', 'maquette' => 'professionnelle-sante-discute-avec-dame', 'defaut' => '' ),
			'image_mobile' => array( 'type' => 'image', 'libelle' => 'Image de fond, mobile (format vertical)', 'maquette' => 'professionnelle-sante-souriante-mobile', 'defaut' => '' ),
			'citation' => array( 'type' => 'paragraphe', 'libelle' => 'Citation sous la bannière', 'defaut' => __( 'Unir les expertises autour de vous et de vos proches, pour des soins coordonnés et évolutifs, là où vous êtes, à toute étape de votre vie', 'vsc-theme' ) ),
		),
		'clientele' => array(
			'etiquette' => array( 'type' => 'texte', 'libelle' => 'Étiquette', 'defaut' => __( 'Clientèles', 'vsc-theme' ) ),
			'titre' => array( 'type' => 'texte', 'libelle' => 'Titre', 'defaut' => __( 'Qui peut bénéficier de nos services à domicile ?', 'vsc-theme' ) ),
			'intro' => array( 'type' => 'paragraphe', 'libelle' => 'Introduction', 'defaut' => __( 'Nos services s’adressent à toute personne qui a besoin de soins ou de soutien, à tout âge et à chaque étape de la vie :', 'vsc-theme' ) ),
			'profils' => array(
				'type'    => 'liste',
				'libelle' => 'Clientèles',
				'nouveau' => 'Nouvelle clientèle',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Clientèle', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Personnes âgées en perte d\'autonomie', 'vsc-theme' ) ),
					array( 'title' => __( 'Personnes vivant avec une déficience physique', 'vsc-theme' ) ),
					array( 'title' => __( 'Personnes en convalescence après une hospitalisation ou une chirurgie', 'vsc-theme' ) ),
					array( 'title' => __( 'Personnes atteintes d\'une maladie chronique', 'vsc-theme' ) ),
					array( 'title' => __( 'Toute personne qui a besoin d\'un soin infirmier précis, comme une prise de sang, une vaccination ou un pansement, etc.', 'vsc-theme' ) ),
					array( 'title' => __( 'Jeunes familles (suivi post-partum, vaccination des enfants, etc.)', 'vsc-theme' ) ),
					array( 'title' => __( 'Proches aidants, qui ont aussi besoin de répit et de soutien', 'vsc-theme' ) ),
					array( 'title' => __( 'Résidences (RI et RPA), entreprises et milieux scolaires', 'vsc-theme' ) ),
				),
			),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte du bouton', 'defaut' => __( 'Voir toutes les clientèles desservies', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'clienteles' ),
			'image_1' => array( 'type' => 'image', 'libelle' => 'Photo du haut', 'maquette' => 'infirmiere-tient-main-homme-age', 'defaut' => '' ),
			'image_2' => array( 'type' => 'image', 'libelle' => 'Photo du bas', 'maquette' => 'pansement-bras-enfant', 'defaut' => '' ),
		),
		'services' => array(
			'titre' => array( 'type' => 'texte', 'libelle' => 'Titre', 'defaut' => __( 'Découvrez nos services', 'vsc-theme' ) ),
			'cartes' => array(
				'type'    => 'liste',
				'libelle' => 'Cartes de services',
				'nouveau' => 'Nouveau service',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Nom du service', 'defaut' => '' ),
					'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Description', 'defaut' => '' ),
					'lien'  => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'services' ),
					'fonce' => array( 'type' => 'bascule', 'libelle' => 'Carte vert foncé', 'defaut' => false ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Soins infirmiers à domicile', 'vsc-theme' ), 'texte' => __( 'Évaluations cliniques, prélèvements, pansements et soins de plaies, vaccination, gestion des maladies chroniques et bien d’autres actes infirmiers, réalisés chez vous par notre personnel infirmier et infirmier auxiliaire.', 'vsc-theme' ), 'lien' => 'soins', 'fonce' => false ),
					array( 'title' => __( 'Soutien à l\'autonomie et aide à domicile', 'vsc-theme' ), 'texte' => __( 'Accompagnement dans les activités quotidiennes, aide aux déplacements, préparation des repas et présence rassurante. Ces services sont destinés aux personnes qui souhaitent rester autonomes à la maison le plus longtemps possible.', 'vsc-theme' ), 'lien' => 'autonomie', 'fonce' => true ),
					array( 'title' => __( 'Professionnels de la santé et des services sociaux à domicile', 'vsc-theme' ), 'texte' => __( 'Un accès à d\'autres professionnels de la santé et des services sociaux pour compléter le suivi infirmier, selon les besoins de votre famille.', 'vsc-theme' ), 'lien' => 'professionnels', 'fonce' => false ),
					array( 'title' => __( 'Services en entreprise et santé en milieu scolaire', 'vsc-theme' ), 'texte' => __( 'Des services de dépistage, de prévention et d\'enseignement en santé, adaptés aux entreprises, aux résidences pour aînés (RI et RPA) et aux milieux scolaires.', 'vsc-theme' ), 'lien' => 'entreprises', 'fonce' => false ),
				),
			),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte des boutons', 'defaut' => __( 'En savoir plus', 'vsc-theme' ) ),
		),
		'bande' => array(
			'mots' => array(
				'type'    => 'liste',
				'libelle' => 'Textes défilants',
				'nouveau' => 'NOUVEAU TEXTE',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Texte', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'SOINS INFIRMIERS À DOMICILE', 'vsc-theme' ) ),
					array( 'title' => __( 'SOUTIEN À L’AUTONOMIE', 'vsc-theme' ) ),
					array( 'title' => __( 'PAS DE RÉFÉRENCE MÉDICALE REQUISE POUR LA MAJORITÉ DES SERVICES', 'vsc-theme' ) ),
					array( 'title' => __( 'GRANDE RÉGION DE MONTRÉAL ET AILLEURS AU QUÉBEC', 'vsc-theme' ) ),
				),
			),
		),
		'equipe' => array(
			'etiquette' => array( 'type' => 'texte', 'libelle' => 'Surtitre', 'defaut' => __( 'Qui sommes-nous ?', 'vsc-theme' ) ),
			'titre' => array( 'type' => 'texte', 'libelle' => 'Titre', 'defaut' => __( 'Une équipe de confiance, près de chez vous', 'vsc-theme' ) ),
			'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Texte', 'defaut' => __( 'La Clinique à domicile est une clinique infirmière de proximité, spécialisée en maintien à domicile. Notre équipe réunit des professionnels qualifiés qui se déplacent chez vous, avec une approche axée sur la prévention, la coordination des soins et l\'autonomie des personnes. Nous travaillons en lien avec les professionnels qui vous suivent déjà, comme votre médecin traitant, votre pharmacie et, le cas échéant, votre infirmière praticienne spécialisée (IPS).', 'vsc-theme' ) ),
			'badges' => array(
				'type'    => 'liste',
				'libelle' => 'Badges',
				'nouveau' => 'Nouveau badge',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Badge', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Membres de l\'OIIQ et de l\'OIIAQ', 'vsc-theme' ) ),
					array( 'title' => __( 'Assurance responsabilité professionnelle', 'vsc-theme' ) ),
					array( 'title' => __( 'Antécédents judiciaires vérifiés', 'vsc-theme' ) ),
					array( 'title' => __( 'Formations obligatoires à jour (ex. RCR)', 'vsc-theme' ) ),
				),
			),
			'image' => array( 'type' => 'image', 'libelle' => 'Photo centrale', 'maquette' => 'equipe-professionnels-sante', 'defaut' => '' ),
			'bulle_1' => array( 'type' => 'image', 'libelle' => 'Photo ronde 1', 'maquette' => 'couple-avec-bebe-visite', 'defaut' => '' ),
			'bulle_2' => array( 'type' => 'image', 'libelle' => 'Photo ronde 2', 'maquette' => 'infirmiere-sourit-dame-agee', 'defaut' => '' ),
			'bulle_3' => array( 'type' => 'image', 'libelle' => 'Photo ronde 3', 'maquette' => 'infirmier-bandage-bras-patiente', 'defaut' => '' ),
			'bulle_4' => array( 'type' => 'image', 'libelle' => 'Photo ronde 4', 'maquette' => 'prise-tension-arterielle', 'defaut' => '' ),
		),
		'recrutement' => array(
			'diapos' => array(
				'type'    => 'liste',
				'libelle' => 'Diapositives',
				'nouveau' => 'Nouveau poste',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Poste (sans les deux-points)', 'defaut' => '' ),
					'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Description', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Personnel infirmier', 'vsc-theme' ), 'texte' => __( 'Évalue la situation de santé et réalise les soins techniques', 'vsc-theme' ) ),
					array( 'title' => __( 'Personnel infirmier auxiliaire', 'vsc-theme' ), 'texte' => __( 'Intervient selon le plan de soins', 'vsc-theme' ) ),
					array( 'title' => __( 'Personnel préposé aux bénéficiaires', 'vsc-theme' ), 'texte' => __( 'Accompagne dans l’hygiène, les repas, les déplacements', 'vsc-theme' ) ),
					array( 'title' => __( 'Aides à domicile', 'vsc-theme' ), 'texte' => __( 'Compagnie, soutien social et préparation des repas', 'vsc-theme' ) ),
					array( 'title' => __( 'Professionnels de la santé et des services sociaux', 'vsc-theme' ), 'texte' => __( 'Travail social, physiothérapie, ergothérapie, nutrition, psychologie, soins des pieds', 'vsc-theme' ) ),
				),
			),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte du bouton', 'defaut' => __( 'Joignez notre équipe', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'carrieres' ),
		),
		'partenaires' => array(
			'titre' => array( 'type' => 'texte', 'libelle' => 'Titre', 'defaut' => __( 'Nos partenaires', 'vsc-theme' ) ),
			'logos' => array(
				'type'    => 'liste',
				'libelle' => 'Logos',
				'nouveau' => 'Nouveau partenaire',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Nom du partenaire', 'defaut' => '' ),
					'image' => array( 'type' => 'image', 'libelle' => 'Logo', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => 'Partenaire 1', 'image' => '' ),
					array( 'title' => 'Partenaire 2', 'image' => '' ),
					array( 'title' => 'Partenaire 3', 'image' => '' ),
					array( 'title' => 'Partenaire 4', 'image' => '' ),
					array( 'title' => 'Partenaire 5', 'image' => '' ),
				),
			),
		),
		'fonctionnement' => array(
			'titre' => array( 'type' => 'texte', 'libelle' => 'Titre', 'defaut' => __( 'Notre fonctionnement est simple', 'vsc-theme' ) ),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte du bouton', 'defaut' => __( 'Contactez-nous', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'contact' ),
			'etapes' => array(
				'type'    => 'liste',
				'libelle' => 'Étapes',
				'nouveau' => 'Nouvelle étape',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Titre de l’étape', 'defaut' => '' ),
					'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Description', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Premier contact', 'vsc-theme' ), 'texte' => __( 'Un simple appel suffit pour discuter de votre situation. Pour la majorité de nos services, aucune référence médicale n\'est requise pour entamer les démarches.', 'vsc-theme' ) ),
					array( 'title' => __( 'Évaluation des besoins', 'vsc-theme' ), 'texte' => __( 'Par téléphone ou à domicile, une première évaluation permet de comprendre votre situation et celle de votre proche.', 'vsc-theme' ) ),
					array( 'title' => __( 'Plan de soins personnalisé', 'vsc-theme' ), 'texte' => __( 'Nous élaborons un plan de soins sur mesure et assignons la personne la mieux adaptée à votre situation.', 'vsc-theme' ) ),
					array( 'title' => __( 'Accompagnement et suivi', 'vsc-theme' ), 'texte' => __( 'Vous gardez un point de contact stable, et nous ajustons les services selon l\'évolution de la situation.', 'vsc-theme' ) ),
				),
			),
		),
		'territoire' => array(
			'etiquette' => array( 'type' => 'texte', 'libelle' => 'Territoire : étiquette', 'defaut' => __( 'Territoire', 'vsc-theme' ) ),
			'titre' => array( 'type' => 'texte', 'libelle' => 'Territoire : titre', 'defaut' => __( 'Des soins là où vous êtes : où nous déplaçons-nous ?', 'vsc-theme' ) ),
			'image' => array( 'type' => 'image', 'libelle' => 'Territoire : image', 'maquette' => 'carte-grande-region-montreal', 'defaut' => '' ),
			'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Territoire : texte', 'defaut' => __( 'Nos services sont offerts dans la Grande Région de Montréal et se déploient progressivement ailleurs au Québec :', 'vsc-theme' ) ),
			'regions' => array(
				'type'    => 'liste',
				'libelle' => 'Territoire : régions',
				'nouveau' => 'Nouvelle région',
				'champs'  => array(
					'title' => array( 'type' => 'texte', 'libelle' => 'Région', 'defaut' => '' ),
				),
				'defaut'  => array(
					array( 'title' => __( 'Île de Montréal et Ouest de l\'Île', 'vsc-theme' ) ),
					array( 'title' => __( 'Laval', 'vsc-theme' ) ),
					array( 'title' => __( 'Longueuil, Brossard et ailleurs en Montérégie', 'vsc-theme' ) ),
					array( 'title' => __( 'Laurentides', 'vsc-theme' ) ),
					array( 'title' => __( 'Lanaudière', 'vsc-theme' ) ),
				),
			),
			'cloture' => array( 'type' => 'paragraphe', 'libelle' => 'Territoire : phrase de fin', 'defaut' => __( 'Vous habitez dans une autre région ? Contactez-nous : nous évaluons chaque demande.', 'vsc-theme' ) ),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Territoire : texte du bouton', 'defaut' => __( 'En savoir plus sur nos territoires desservis', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Territoire : lien du bouton', 'defaut' => 'territoire' ),
			'tarifs_etiquette' => array( 'type' => 'texte', 'libelle' => 'Tarifs : étiquette', 'defaut' => __( 'Tarifs', 'vsc-theme' ) ),
			'tarifs_titre' => array( 'type' => 'texte', 'libelle' => 'Tarifs : titre', 'defaut' => __( 'Tarifs et crédit d\'impôt', 'vsc-theme' ) ),
			'tarifs_image' => array( 'type' => 'image', 'libelle' => 'Tarifs : image', 'maquette' => 'infirmiere-echange-dame-agee', 'defaut' => '' ),
			'tarifs_texte' => array( 'type' => 'paragraphe', 'libelle' => 'Tarifs : texte', 'defaut' => __( 'Nos tarifs varient selon le type de service, la fréquence des visites et la durée du suivi requis. Nous prenons le temps de vous présenter des options claires avant de débuter, sans surprise. Si votre proche a 70 ans ou plus, certains services de soutien à domicile peuvent aussi être admissibles au crédit d\'impôt pour maintien à domicile des aînés, offert par le gouvernement du Québec. Nous vous invitons à valider votre admissibilité avec un comptable ou avec Revenu Québec.', 'vsc-theme' ) ),
			'tarifs_bouton' => array( 'type' => 'texte', 'libelle' => 'Tarifs : texte du bouton', 'defaut' => __( 'En savoir plus sur nos tarifs', 'vsc-theme' ) ),
			'tarifs_lien' => array( 'type' => 'lien', 'libelle' => 'Tarifs : lien du bouton', 'defaut' => 'tarifs' ),
		),
		'contact' => array(
			'titre_1' => array( 'type' => 'texte', 'libelle' => 'Titre, première phrase', 'defaut' => __( 'Une question ?', 'vsc-theme' ) ),
			'titre_2' => array( 'type' => 'texte', 'libelle' => 'Titre, deuxième phrase', 'defaut' => __( 'Un proche à accompagner ?', 'vsc-theme' ) ),
			'texte' => array( 'type' => 'paragraphe', 'libelle' => 'Texte', 'defaut' => __( 'Contactez-nous dès aujourd’hui pour discuter de vos besoins en soins à domicile dans la grande région de Montréal, sans engagement.', 'vsc-theme' ) ),
			'bouton' => array( 'type' => 'texte', 'libelle' => 'Texte du bouton', 'defaut' => __( 'Contactez-nous', 'vsc-theme' ) ),
			'lien' => array( 'type' => 'lien', 'libelle' => 'Lien du bouton', 'defaut' => 'contact' ),
			'telephone' => array( 'type' => 'texte', 'libelle' => 'Téléphone (bouton « Appeler »)', 'defaut' => VSC_THEME_TEL ),
		),
	);
}
