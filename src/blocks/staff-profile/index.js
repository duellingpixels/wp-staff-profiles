import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import Edit from './edit';
import './style.css';

registerBlockType( 'wp-staff-profiles/staff-profile', {
	title: __( 'Staff Profile', 'wp-staff-profiles' ),
	description: __( 'Display a staff profile card with photo, position, bio, skills, and experience.', 'wp-staff-profiles' ),
	category: 'common',
	icon: 'id-alt',
	keywords: [
		__( 'staff', 'wp-staff-profiles' ),
		__( 'profile', 'wp-staff-profiles' ),
		__( 'team', 'wp-staff-profiles' ),
	],
	edit: Edit,
	save: () => null,
} );
