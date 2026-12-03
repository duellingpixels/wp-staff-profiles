import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import Edit from './edit';
import './style.css';

registerBlockType( 'wp-staff-profiles/staff-gallery', {
	title: __( 'Staff Gallery', 'wp-staff-profiles' ),
	description: __( 'Display a grid gallery of staff profile cards.', 'wp-staff-profiles' ),
	category: 'common',
	icon: 'groups',
	keywords: [
		__( 'staff', 'wp-staff-profiles' ),
		__( 'gallery', 'wp-staff-profiles' ),
		__( 'team', 'wp-staff-profiles' ),
	],
	edit: Edit,
	save: () => null,
} );
