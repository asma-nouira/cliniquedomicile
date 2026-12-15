<?php
/**
 * Images de l'accueil : liste, et copie dans la médiathèque de WordPress.
 *
 * Les fichiers sont dans images/accueil/, sous la forme nom-largeur.webp.
 *
 * @package vsc-theme
 */

/**
 * @return array nom => titre, alt, largeurs (la plus grande est l'image complète).
 */
function vsc_accueil_images() {
	return array(
		'professionnelle-sante-discute-avec-dame' => array(
			'titre'    => __( 'Professionnelle de la santé qui discute avec une dame', 'vsc-theme' ),
			'alt'      => __( 'Une professionnelle de la santé souriante, stéthoscope au cou, discute avec une dame.', 'vsc-theme' ),
			'largeurs' => array( 1280, 1920, 2880 ),
		),
		'professionnelle-sante-souriante-mobile' => array(
			'titre'    => __( 'Professionnelle de la santé souriante (bannière mobile)', 'vsc-theme' ),
			'alt'      => __( 'Une professionnelle de la santé souriante, stéthoscope au cou.', 'vsc-theme' ),
			'largeurs' => array( 390, 780, 1170 ),
		),
		'infirmiere-tient-main-homme-age' => array(
			'titre'    => __( 'Infirmière qui tient la main d’un homme âgé', 'vsc-theme' ),
			'alt'      => __( 'Une infirmière tient la main d’un homme âgé assis dans son salon.', 'vsc-theme' ),
			'largeurs' => array( 480, 960 ),
		),
		'pansement-bras-enfant' => array(
			'titre'    => __( 'Pansement sur le bras d’un enfant', 'vsc-theme' ),
			'alt'      => __( 'Pose d’un pansement sur le bras d’un enfant.', 'vsc-theme' ),
			'largeurs' => array( 480, 960 ),
		),
		'equipe-professionnels-sante' => array(
			'titre'    => __( 'Équipe de professionnels de la santé', 'vsc-theme' ),
			'alt'      => __( 'Trois professionnels de la santé, dont une infirmière qui consulte un dossier.', 'vsc-theme' ),
			'largeurs' => array( 600, 1200 ),
		),
		'couple-avec-bebe-visite' => array(
			'titre'    => __( 'Couple avec un bébé lors d’une visite', 'vsc-theme' ),
			'alt'      => __( 'Un couple avec un bébé lors d’une visite.', 'vsc-theme' ),
			'largeurs' => array( 265, 530 ),
		),
		'infirmiere-sourit-dame-agee' => array(
			'titre'    => __( 'Infirmière qui sourit à une dame âgée', 'vsc-theme' ),
			'alt'      => __( 'Une infirmière sourit à une dame âgée.', 'vsc-theme' ),
			'largeurs' => array( 220, 440 ),
		),
		'infirmier-bandage-bras-patiente' => array(
			'titre'    => __( 'Infirmier qui fait un bandage à une patiente', 'vsc-theme' ),
			'alt'      => __( 'Un infirmier fait un bandage au bras d’une patiente.', 'vsc-theme' ),
			'largeurs' => array( 200, 400 ),
		),
		'prise-tension-arterielle' => array(
			'titre'    => __( 'Prise de la tension artérielle', 'vsc-theme' ),
			'alt'      => __( 'Prise de la tension artérielle.', 'vsc-theme' ),
			'largeurs' => array( 265, 530 ),
		),
		'carte-grande-region-montreal' => array(
			'titre'    => __( 'Carte de la grande région de Montréal', 'vsc-theme' ),
			'alt'      => __( 'Carte de la grande région de Montréal.', 'vsc-theme' ),
			'largeurs' => array( 588, 1176 ),
		),
		'infirmiere-echange-dame-agee' => array(
			'titre'    => __( 'Infirmière qui échange avec une dame âgée', 'vsc-theme' ),
			'alt'      => __( 'Une infirmière échange avec une dame âgée, une main sur son épaule.', 'vsc-theme' ),
			'largeurs' => array( 588, 1176 ),
		),
	);
}

/**
 * Copie les images dans la médiathèque, une seule fois, à la première visite de l'administration.
 * Une image supprimée ensuite de la médiathèque n'est pas recréée.
 */
add_action( 'admin_init', function () {
	$medias = (array) get_option( 'vsc_accueil_medias', array() );
	$reste  = array_diff_key( vsc_accueil_images(), $medias );

	if ( ! $reste || wp_doing_ajax() || ! current_user_can( 'upload_files' ) || get_transient( 'vsc_accueil_import' ) ) {
		return;
	}
	set_transient( 'vsc_accueil_import', 1, 5 * MINUTE_IN_SECONDS ); // Évite deux copies simultanées.

	foreach ( $reste as $nom => $image ) {
		$id = vsc_accueil_importer( $nom, $image );
		if ( ! $id ) {
			return; // Dossier non accessible en écriture, par exemple : nouvel essai dans 5 minutes.
		}
		$medias[ $nom ] = $id;
		update_option( 'vsc_accueil_medias', $medias, false );
	}
	delete_transient( 'vsc_accueil_import' );
} );

/**
 * Ajoute une image à la médiathèque, avec son titre et son texte alternatif.
 *
 * @param string $nom   Nom de l'image.
 * @param array  $image Définition de vsc_accueil_images().
 * @return int ID, ou 0 en cas d'échec.
 */
function vsc_accueil_importer( $nom, $image ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$source  = get_template_directory() . '/images/accueil/' . $nom . '-';
	$complet = max( $image['largeurs'] );
	$fichier = wp_upload_bits( $nom . '.webp', null, (string) file_get_contents( $source . $complet . '.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( $fichier['error'] ) {
		return 0;
	}

	$id = wp_insert_attachment( array(
		'post_title'     => $image['titre'],
		'post_mime_type' => 'image/webp',
		'post_status'    => 'inherit',
	), $fichier['file'] );
	if ( ! $id ) {
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $image['alt'] );

	// Pas de réduction automatique à 2560 px : l'image est déjà légère.
	add_filter( 'big_image_size_threshold', '__return_false' );
	$metas = (array) wp_generate_attachment_metadata( $id, $fichier['file'] );
	remove_filter( 'big_image_size_threshold', '__return_false' );

	// Les largeurs préparées pour la maquette restent offertes au navigateur.
	foreach ( array_diff( $image['largeurs'], array( $complet ) ) as $largeur ) {
		$taille = getimagesize( $source . $largeur . '.webp' );
		$copie  = wp_basename( $fichier['file'], '.webp' ) . '-' . $taille[0] . 'x' . $taille[1] . '.webp';
		if ( copy( $source . $largeur . '.webp', dirname( $fichier['file'] ) . '/' . $copie ) ) {
			$metas['sizes'][ 'vsc-' . $largeur ] = array(
				'file'      => $copie,
				'width'     => $taille[0],
				'height'    => $taille[1],
				'mime-type' => 'image/webp',
			);
		}
	}
	wp_update_attachment_metadata( $id, $metas );

	return $id;
}

/**
 * Image de la maquette au format du champ image de Visual Composer.
 *
 * @param string $nom Nom de l'image.
 * @return array|string Image de la médiathèque, sinon adresse du fichier du thème.
 */
function vsc_accueil_image_editeur( $nom ) {
	$medias = (array) get_option( 'vsc_accueil_medias', array() );
	$id     = isset( $medias[ $nom ] ) ? (int) $medias[ $nom ] : 0;
	$url    = $id ? wp_get_attachment_url( $id ) : '';

	if ( ! $url ) {
		return get_template_directory_uri() . '/images/accueil/' . $nom . '-' . min( vsc_accueil_images()[ $nom ]['largeurs'] ) . '.webp';
	}

	return array(
		'ids'  => array( $id ),
		'urls' => array(
			array(
				'id'    => $id,
				'full'  => $url,
				'title' => get_the_title( $id ),
				'alt'   => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			),
		),
	);
}
