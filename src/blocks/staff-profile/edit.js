import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	ToggleControl,
	SelectControl,
	Placeholder,
	Spinner,
	Notice,
} from '@wordpress/components';
import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

const LAYOUT_OPTIONS = [
	{ label: __( 'Horizontal', 'wp-staff-profiles' ), value: 'horizontal' },
	{ label: __( 'Stacked Centered', 'wp-staff-profiles' ), value: 'stacked' },
	{ label: __( 'Banner / Cover', 'wp-staff-profiles' ), value: 'banner' },
	{ label: __( 'Compact Sidebar', 'wp-staff-profiles' ), value: 'compact-sidebar' },
	{ label: __( 'Minimal', 'wp-staff-profiles' ), value: 'minimal' },
	{ label: __( 'Compact Row + Bio', 'wp-staff-profiles' ), value: 'compact-bio' },
];

const LAYOUT_DEFAULTS = {
	horizontal:        { showBio: true,  showSkills: true,  showExperience: true,  showSocial: true },
	stacked:           { showBio: true,  showSkills: true,  showExperience: true,  showSocial: true },
	banner:            { showBio: true,  showSkills: true,  showExperience: true,  showSocial: true },
	'compact-sidebar': { showBio: true,  showSkills: true,  showExperience: true,  showSocial: true },
	minimal:           { showBio: false, showSkills: false, showExperience: false, showSocial: true },
	'compact-bio':     { showBio: true,  showSkills: false, showExperience: false, showSocial: true },
};

const Edit = ( { attributes, setAttributes } ) => {
	const {
		userId,
		layout,
		showBio,
		showSkills,
		showExperience,
		showSocial,
		enableSchema,
		companyName,
	} = attributes;

	const onLayoutChange = ( newLayout ) => {
		const defaults = LAYOUT_DEFAULTS[ newLayout ] || {};
		setAttributes( { layout: newLayout, ...defaults } );
	};

	const blockProps = useBlockProps( { className: 'wsp-staff-card-editor' } );

	const [ users, setUsers ] = useState( [] );
	const [ profile, setProfile ] = useState( null );
	const [ loading, setLoading ] = useState( false );
	const [ loadingUsers, setLoadingUsers ] = useState( true );

	// Fetch users list on mount
	useEffect( () => {
		apiFetch( { path: '/wsp/v1/users' } )
			.then( ( data ) => {
				setUsers( data );
				setLoadingUsers( false );
			} )
			.catch( () => {
				setLoadingUsers( false );
			} );
	}, [] );

	// Fetch selected user profile
	useEffect( () => {
		if ( ! userId ) {
			setProfile( null );
			return;
		}

		setLoading( true );
		apiFetch( { path: `/wsp/v1/user/${ userId }` } )
			.then( ( data ) => {
				setProfile( data );
				setLoading( false );
			} )
			.catch( () => {
				setProfile( null );
				setLoading( false );
			} );
	}, [ userId ] );

	const userOptions = [
		{ label: __( '— Select a staff member —', 'wp-staff-profiles' ), value: 0 },
		...users.map( ( u ) => ( { label: u.name, value: u.id } ) ),
	];

	// Format bio for preview
	const formatBioPreview = ( bio ) => {
		if ( ! bio ) {
			return [];
		}
		const normalized = bio.replace( /\r\n/g, '\n' ).replace( /\r/g, '\n' );
		const joined = normalized.replace( /(?<!\n)\n(?!\n)/g, ' ' );
		return joined.split( /\n\n+/ ).filter( ( p ) => p.trim() );
	};

	const layoutClass = `wsp-layout-${ layout || 'horizontal' }`;
	const previewClass = `wsp-staff-card-preview ${ layoutClass }`;

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody
					title={ __( 'Layout', 'wp-staff-profiles' ) }
					initialOpen={ true }
				>
					<SelectControl
						label={ __( 'Card Layout', 'wp-staff-profiles' ) }
						value={ layout || 'horizontal' }
						options={ LAYOUT_OPTIONS }
						onChange={ onLayoutChange }
						help={ __(
							'Choose how the profile card is arranged.',
							'wp-staff-profiles'
						) }
					/>
				</PanelBody>

				<PanelBody
					title={ __( 'Staff Member', 'wp-staff-profiles' ) }
					initialOpen={ true }
				>
					{ loadingUsers ? (
						<Spinner />
					) : (
						<SelectControl
							label={ __( 'Select User', 'wp-staff-profiles' ) }
							value={ userId }
							options={ userOptions }
							onChange={ ( value ) =>
								setAttributes( { userId: parseInt( value, 10 ) } )
							}
							help={ __(
								'Profile data is pulled from the user profile. Edit it under Users in the admin.',
								'wp-staff-profiles'
							) }
						/>
					) }
				</PanelBody>

				<PanelBody
					title={ __( 'Card Content', 'wp-staff-profiles' ) }
					initialOpen={ false }
				>
					<ToggleControl
						label={ __( 'Show Bio', 'wp-staff-profiles' ) }
						checked={ showBio }
						onChange={ ( value ) =>
							setAttributes( { showBio: value } )
						}
					/>
					<ToggleControl
						label={ __( 'Show Skills', 'wp-staff-profiles' ) }
						checked={ showSkills }
						onChange={ ( value ) =>
							setAttributes( { showSkills: value } )
						}
					/>
					<ToggleControl
						label={ __( 'Show Experience', 'wp-staff-profiles' ) }
						checked={ showExperience }
						onChange={ ( value ) =>
							setAttributes( { showExperience: value } )
						}
					/>
					<ToggleControl
						label={ __( 'Show Social Links', 'wp-staff-profiles' ) }
						checked={ showSocial }
						onChange={ ( value ) =>
							setAttributes( { showSocial: value } )
						}
					/>
				</PanelBody>

				<PanelBody
					title={ __( 'SEO & Schema', 'wp-staff-profiles' ) }
					initialOpen={ false }
				>
					<ToggleControl
						label={ __( 'Enable Person Schema', 'wp-staff-profiles' ) }
						checked={ enableSchema }
						onChange={ ( value ) =>
							setAttributes( { enableSchema: value } )
						}
						help={ __(
							'Adds JSON-LD Person schema markup for search engines.',
							'wp-staff-profiles'
						) }
					/>
					<TextControl
						label={ __( 'Company Name', 'wp-staff-profiles' ) }
						value={ companyName }
						onChange={ ( value ) =>
							setAttributes( { companyName: value } )
						}
						placeholder={ __(
							'e.g. Example Company',
							'wp-staff-profiles'
						) }
						help={ __(
							'Used in schema markup for the worksFor field.',
							'wp-staff-profiles'
						) }
					/>
				</PanelBody>
			</InspectorControls>

			{ ! userId ? (
				<Placeholder
					icon="id-alt"
					label={ __( 'Staff Profile', 'wp-staff-profiles' ) }
					instructions={ __(
						'Select a staff member to display their profile card.',
						'wp-staff-profiles'
					) }
				>
					{ loadingUsers ? (
						<Spinner />
					) : (
						<SelectControl
							value={ userId }
							options={ userOptions }
							onChange={ ( value ) =>
								setAttributes( {
									userId: parseInt( value, 10 ),
								} )
							}
						/>
					) }
				</Placeholder>
			) : loading ? (
				<div className="wsp-loading">
					<Spinner />
					<p>{ __( 'Loading profile...', 'wp-staff-profiles' ) }</p>
				</div>
			) : profile ? (
				<div className={ previewClass }>
					{ layout === 'banner' && (
						<div className="wsp-staff-banner" />
					) }
					<div className="wsp-staff-card-inner">
						{ profile.photoUrl && (
							<div className="wsp-staff-photo">
								<img
									src={ profile.photoUrl }
									alt={ profile.name }
									className="wsp-staff-img"
								/>
							</div>
						) }

						<header className="wsp-staff-header">
							<h3 className="wsp-staff-name">
								{ profile.name }
							</h3>
							{ profile.position && (
								<p className="wsp-staff-position">
									{ profile.position }
								</p>
							) }
							{ showSocial &&
								profile.social &&
								Object.keys( profile.social ).length >
									0 && (
								<nav className="wsp-staff-social">
									{ Object.entries(
										profile.social
									).map( ( [ platform ] ) => (
										<span
											key={ platform }
											className={ `wsp-social-link wsp-social-${ platform }` }
											title={ platform }
										>
											{ platform.charAt( 0 ).toUpperCase() + platform.slice( 1 ) }
										</span>
									) ) }
								</nav>
							) }
						</header>

						<div className="wsp-staff-content">
							{ showBio && profile.bio && (
								<div className="wsp-staff-bio">
									{ formatBioPreview( profile.bio ).map(
										( para, i ) => (
											<p key={ i }>{ para }</p>
										)
									) }
								</div>
							) }

							{ showSkills &&
								profile.skills &&
								profile.skills.length > 0 && (
								<div className="wsp-staff-skills">
									<h4 className="wsp-staff-section-title">
										{ __(
											'Skills & Qualifications',
											'wp-staff-profiles'
										) }
									</h4>
									<ul className="wsp-staff-list">
										{ profile.skills.map(
											( skill, i ) => (
												<li key={ i }>
													{ skill }
												</li>
											)
										) }
									</ul>
								</div>
							) }

							{ showExperience &&
								profile.experience &&
								profile.experience.length > 0 && (
								<div className="wsp-staff-experience">
									<h4 className="wsp-staff-section-title">
										{ __(
											'Relevant Experience',
											'wp-staff-profiles'
										) }
									</h4>
									<ul className="wsp-staff-list">
										{ profile.experience.map(
											( item, i ) => (
												<li key={ i }>
													{ item }
												</li>
											)
										) }
									</ul>
								</div>
							) }
						</div>
					</div>

					{ enableSchema && (
						<span
							className="wsp-schema-badge"
							title={ __(
								'Person schema enabled',
								'wp-staff-profiles'
							) }
						>
							Schema
						</span>
					) }
				</div>
			) : (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'Could not load profile data for this user.',
						'wp-staff-profiles'
					) }
				</Notice>
			) }
		</div>
	);
};

export default Edit;
