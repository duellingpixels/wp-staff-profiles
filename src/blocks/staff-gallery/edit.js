import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	RangeControl,
	ToggleControl,
	CheckboxControl,
	Placeholder,
	Spinner,
	Button,
} from '@wordpress/components';
import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

const Edit = ( { attributes, setAttributes } ) => {
	const {
		userIds,
		columns,
		showBio,
		showSkills,
		showExperience,
		showSocial,
		enableSchema,
		companyName,
		sectionHeading,
	} = attributes;

	const blockProps = useBlockProps( { className: 'wsp-gallery-editor' } );

	const [ allUsers, setAllUsers ] = useState( [] );
	const [ profiles, setProfiles ] = useState( {} );
	const [ loadingUsers, setLoadingUsers ] = useState( true );
	const [ loadingProfiles, setLoadingProfiles ] = useState( false );

	// Fetch all users on mount
	useEffect( () => {
		apiFetch( { path: '/wsp/v1/users' } )
			.then( ( data ) => {
				setAllUsers( data );
				setLoadingUsers( false );
			} )
			.catch( () => setLoadingUsers( false ) );
	}, [] );

	// Fetch profiles for selected users
	useEffect( () => {
		if ( ! userIds.length ) {
			setProfiles( {} );
			return;
		}

		const toFetch = userIds.filter( ( id ) => ! profiles[ id ] );
		if ( ! toFetch.length ) {
			return;
		}

		setLoadingProfiles( true );
		Promise.all(
			toFetch.map( ( id ) =>
				apiFetch( { path: `/wsp/v1/user/${ id }` } ).then( ( data ) => ( {
					id,
					data,
				} ) )
			)
		).then( ( results ) => {
			const updated = { ...profiles };
			results.forEach( ( { id, data } ) => {
				updated[ id ] = data;
			} );
			setProfiles( updated );
			setLoadingProfiles( false );
		} ).catch( () => setLoadingProfiles( false ) );
	}, [ userIds ] );

	const toggleUser = ( id ) => {
		if ( userIds.includes( id ) ) {
			setAttributes( {
				userIds: userIds.filter( ( uid ) => uid !== id ),
			} );
		} else {
			setAttributes( { userIds: [ ...userIds, id ] } );
		}
	};

	const moveUser = ( index, direction ) => {
		const updated = [ ...userIds ];
		const target = index + direction;
		if ( target < 0 || target >= updated.length ) {
			return;
		}
		[ updated[ index ], updated[ target ] ] = [
			updated[ target ],
			updated[ index ],
		];
		setAttributes( { userIds: updated } );
	};

	const removeUser = ( id ) => {
		setAttributes( { userIds: userIds.filter( ( uid ) => uid !== id ) } );
	};

	// Ordered profiles based on userIds order
	const orderedProfiles = userIds
		.map( ( id ) => profiles[ id ] )
		.filter( Boolean );

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody
					title={ __( 'Staff Members', 'wp-staff-profiles' ) }
					initialOpen={ true }
				>
					{ loadingUsers ? (
						<Spinner />
					) : (
						<div className="wsp-user-checklist">
							{ allUsers.map( ( user ) => (
								<CheckboxControl
									key={ user.id }
									label={ user.name }
									checked={ userIds.includes( user.id ) }
									onChange={ () => toggleUser( user.id ) }
								/>
							) ) }
						</div>
					) }
				</PanelBody>

				{ userIds.length > 1 && (
					<PanelBody
						title={ __( 'Order', 'wp-staff-profiles' ) }
						initialOpen={ false }
					>
						<div className="wsp-order-list">
							{ userIds.map( ( id, index ) => {
								const user = allUsers.find(
									( u ) => u.id === id
								);
								return (
									<div
										key={ id }
										className="wsp-order-item"
									>
										<span className="wsp-order-name">
											{ user ? user.name : `User ${ id }` }
										</span>
										<div className="wsp-order-buttons">
											<Button
												icon="arrow-up-alt2"
												label={ __( 'Move up', 'wp-staff-profiles' ) }
												onClick={ () =>
													moveUser( index, -1 )
												}
												disabled={ index === 0 }
												isSmall
											/>
											<Button
												icon="arrow-down-alt2"
												label={ __( 'Move down', 'wp-staff-profiles' ) }
												onClick={ () =>
													moveUser( index, 1 )
												}
												disabled={
													index ===
													userIds.length - 1
												}
												isSmall
											/>
											<Button
												icon="no-alt"
												label={ __( 'Remove', 'wp-staff-profiles' ) }
												onClick={ () =>
													removeUser( id )
												}
												isDestructive
												isSmall
											/>
										</div>
									</div>
								);
							} ) }
						</div>
					</PanelBody>
				) }

				<PanelBody
					title={ __( 'Layout', 'wp-staff-profiles' ) }
					initialOpen={ false }
				>
					<TextControl
						label={ __( 'Section Heading', 'wp-staff-profiles' ) }
						value={ sectionHeading }
						onChange={ ( value ) =>
							setAttributes( { sectionHeading: value } )
						}
						placeholder={ __(
							'e.g. Our Team',
							'wp-staff-profiles'
						) }
					/>
					<RangeControl
						label={ __( 'Columns', 'wp-staff-profiles' ) }
						value={ columns }
						onChange={ ( value ) =>
							setAttributes( { columns: value } )
						}
						min={ 2 }
						max={ 4 }
					/>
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
					/>
				</PanelBody>
			</InspectorControls>

			{ ! userIds.length ? (
				<Placeholder
					icon="groups"
					label={ __( 'Staff Gallery', 'wp-staff-profiles' ) }
					instructions={ __(
						'Select staff members from the sidebar panel to build your team gallery.',
						'wp-staff-profiles'
					) }
				>
					{ loadingUsers ? (
						<Spinner />
					) : (
						<div className="wsp-placeholder-checklist">
							{ allUsers.slice( 0, 8 ).map( ( user ) => (
								<CheckboxControl
									key={ user.id }
									label={ user.name }
									checked={ false }
									onChange={ () => toggleUser( user.id ) }
								/>
							) ) }
						</div>
					) }
				</Placeholder>
			) : (
				<div className="wsp-gallery-preview">
					{ sectionHeading && (
						<h2 className="wsp-gallery-heading">
							{ sectionHeading }
						</h2>
					) }

					{ loadingProfiles ? (
						<div className="wsp-loading">
							<Spinner />
							<p>
								{ __(
									'Loading profiles...',
									'wp-staff-profiles'
								) }
							</p>
						</div>
					) : (
						<div
							className="wsp-gallery-grid"
							style={ {
								'--wsp-gallery-columns': columns,
							} }
						>
							{ orderedProfiles.map( ( profile ) => (
								<div
									key={ profile.id }
									className="wsp-gallery-card"
								>
									{ profile.photoUrl && (
										<div className="wsp-gallery-photo">
											<img
												src={ profile.photoUrl }
												alt={ profile.name }
												className="wsp-gallery-img"
											/>
										</div>
									) }
									<div className="wsp-gallery-info">
										<h3 className="wsp-gallery-name">
											{ profile.name }
										</h3>
										{ profile.position && (
											<p className="wsp-gallery-position">
												{ profile.position }
											</p>
										) }
										{ showSocial &&
											profile.social &&
											Object.keys( profile.social )
												.length > 0 && (
											<div className="wsp-gallery-social-preview">
												{ Object.keys(
													profile.social
												).map( ( p ) => (
													<span
														key={ p }
														className="wsp-social-tag"
													>
														{ p }
													</span>
												) ) }
											</div>
										) }
										{ showBio && profile.bio && (
											<p className="wsp-gallery-bio-preview">
												{ profile.bio.length > 120
													? profile.bio.substring(
														0,
														120
													) + '...'
													: profile.bio }
											</p>
										) }
									</div>
								</div>
							) ) }
						</div>
					) }

					{ enableSchema && (
						<span className="wsp-schema-badge">Schema</span>
					) }
				</div>
			) }
		</div>
	);
};

export default Edit;
