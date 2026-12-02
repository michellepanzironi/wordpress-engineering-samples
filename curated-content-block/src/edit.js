import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { Button, PanelBody, TextControl, RangeControl, Notice, Spinner, SelectControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { useState, useEffect, useRef } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import apiFetch from '@wordpress/api-fetch';

import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const { title, category, contentSource = 'category', tag, manualPosts = [], numberOfPosts, exploreAllLabel, exploreAllUrl, layout } = attributes;
		const [ postSearch, setPostSearch ] = useState( '' );
		const [ tags, setTags ] = useState( [] );
		const [ tagsLoading, setTagsLoading ] = useState( false );
		const [ tagsError, setTagsError ] = useState( null );
		const [ searchResults, setSearchResults ] = useState( [] );
		const [ searchLoading, setSearchLoading ] = useState( false );
		const [ searchError, setSearchError ] = useState( null );
		const searchRequestIdRef = useRef( 0 );
		const blockProps = useBlockProps();

		// Fetch all tags using pagination
		useEffect( () => {
			setTagsLoading( true );
			setTagsError( null );

			const fetchAllTags = async () => {
				try {
					let allTags = [];
					let currentPage = 1;
					let totalPages = 1;

					while ( currentPage <= totalPages ) {
						const response = await apiFetch( {
							path: `/wp/v2/tags?per_page=100&page=${ currentPage }&orderby=name&order=asc`,
							parse: false,
						} );

						const pageData = await response.json();
						allTags = allTags.concat( pageData );

						// Get total pages from header
						const totalPagesHeader = response.headers.get( 'X-WP-TotalPages' );
						totalPages = totalPagesHeader ? parseInt( totalPagesHeader, 10 ) : currentPage;

						currentPage++;
					}

					setTags( allTags );
					setTagsError( null );
				} catch ( error ) {
					console.error( 'Error fetching tags:', error );
					setTagsError( `Failed to load tags: ${ error.message }` );
					setTags( [] );
				} finally {
					setTagsLoading( false );
				}
			};

			fetchAllTags();
		}, [] );

		// Fetch posts based on search query
		useEffect( () => {
			const currentRequestId = ++searchRequestIdRef.current;
			if ( contentSource !== 'manual' || ! postSearch.trim() ) {
				setSearchResults( [] );
				setSearchError( null );
				setSearchLoading( false );
				return;
			}

			setSearchError( null );

			const fetchPosts = async () => {
				setSearchLoading( true );
				try {
					const response = await apiFetch( {
						path: `/wp/v2/posts?search=${ encodeURIComponent( postSearch ) }&per_page=20&orderby=relevance&_fields=id,title`,
					} );

					// Ignore stale responses
					if ( currentRequestId !== searchRequestIdRef.current ) {
						return;
					}

					setSearchResults( response || [] );
					setSearchError( null );
				} catch ( error ) {
					// Ignore stale responses
					if ( currentRequestId !== searchRequestIdRef.current ) {
						return;
					}

					console.error( 'Error searching posts:', error );
					setSearchError( `Error: ${ error.message }` );
					setSearchResults( [] );
				} finally {
					// Only clear loading if this is still the current request
					if ( currentRequestId === searchRequestIdRef.current ) {
						setSearchLoading( false );
					}
				}
			};

			// Debounce search to avoid too many API calls
			const timeout = setTimeout( fetchPosts, 300 );
			return () => {
				clearTimeout( timeout );
				searchRequestIdRef.current++;
			};
		}, [ postSearch, contentSource ] );

		const layoutOptions = [
			{ label: 'Two Column List', value: 'two-column-list' },
			{ label: 'Text List', value: 'text-list' },
		];

		const categories = useSelect(
			( select ) => select( coreStore ).getEntityRecords( 'taxonomy', 'category', { per_page: -1, orderby: 'name' } ),
			[]
		);
		const selectedRecords = useSelect(
			( select ) => manualPosts.length
				? manualPosts.map( ( postId ) => select( coreStore ).getEntityRecord( 'postType', 'post', postId ) )
				: [],
			[ manualPosts ]
		);
		const selectedPostRecords = manualPosts.map( ( postId, index ) => (
			selectedRecords[ index ] || searchResults.find( ( post ) => post.id === postId ) || { id: postId, title: { rendered: `Post #${ postId }` } }
		) );

		const categoryOptions = [
			{ label: '— Select a category —', value: 0 },
			...( categories || [] ).map( ( term ) => ( { label: term.name, value: term.id } ) ),
		];
		const tagOptions = [
			{ label: tagsLoading ? '⏳ Loading tags...' : tagsError ? '❌ Error loading tags' : '— Select a tag —', value: 0, disabled: tagsLoading || tagsError },
			...( tags || [] ).map( ( term ) => ( { label: term.name, value: term.id } ) ),
		];
		const sourceOptions = [
			{ label: 'Category', value: 'category' },
			{ label: 'Tag', value: 'tag' },
			{ label: 'Manual Selection', value: 'manual' },
		];
		const addManualPost = ( postId ) => {
			const id = Number( postId );
			if ( id && ! manualPosts.includes( id ) ) {
				setAttributes( { manualPosts: [ ...manualPosts, id ] } );
			}
		};
		const removeManualPost = ( postId ) => setAttributes( { manualPosts: manualPosts.filter( ( id ) => id !== postId ) } );
		const moveManualPost = ( index, direction ) => {
			const nextIndex = index + direction;
			if ( nextIndex < 0 || nextIndex >= manualPosts.length ) {
				return;
			}
			const nextPosts = [ ...manualPosts ];
			[ nextPosts[ index ], nextPosts[ nextIndex ] ] = [ nextPosts[ nextIndex ], nextPosts[ index ] ];
			setAttributes( { manualPosts: nextPosts } );
		};

		return (
			<>
				<InspectorControls>
					<PanelBody title="Featured Stories settings">
						<TextControl
							label="Section title"
							value={ title }
							onChange={ ( value ) => setAttributes( { title: value } ) }
						/>
						<SelectControl
							label="Content source"
							value={ contentSource }
							options={ sourceOptions }
							onChange={ ( value ) => {
								setPostSearch( '' );
								setAttributes( { contentSource: value } );
							} }
						/>
						{ contentSource === 'category' && (
							<SelectControl
								label="Category"
								value={ category }
								options={ categoryOptions }
								onChange={ ( value ) => setAttributes( { category: Number( value ) } ) }
							/>
						) }
						{ contentSource === 'tag' && (
							<>
								{ tagsError && (
									<Notice status="error" isDismissible={ false }>
										{ tagsError }
									</Notice>
								) }
								<SelectControl
									label="Tag"
									value={ tag }
									options={ tagOptions }
									onChange={ ( value ) => setAttributes( { tag: Number( value ) } ) }
									disabled={ tagsLoading || tagsError }
								/>
								{ tagsLoading && (
									<p style={ { fontSize: '12px', color: '#666' } }>
										⏳ Fetching tags from server...
									</p>
								) }
							</>
						) }
						{ contentSource === 'manual' && (
							<div style={ { marginBottom: '20px' } }>
								<div style={ { marginBottom: '16px' } }>
									<label style={ { display: 'block', marginBottom: '8px', fontWeight: 500 } }>Search and add posts</label>
									<TextControl
										value={ postSearch }
										onChange={ setPostSearch }
										placeholder="Type post title..."
									/>
								</div>

								{ searchError && (
									<Notice status="error" isDismissible={ false } style={ { marginBottom: '12px' } }>
										{ searchError }
									</Notice>
								) }

								{ postSearch.trim() !== '' && (
									<div style={ { border: '1px solid #ddd', borderRadius: '4px', marginBottom: '16px', backgroundColor: '#fff' } }>
										{ searchLoading && (
											<div style={ { padding: '12px', textAlign: 'center', color: '#666' } }>
												<Spinner /> Searching...
											</div>
										) }
										{ ! searchLoading && ! searchError && searchResults.length === 0 ? (
											<div style={ { padding: '12px', color: '#999', textAlign: 'center' } }>
												No posts found
											</div>
										) : searchResults.length > 0 && (
											<div style={ { maxHeight: '300px', overflowY: 'auto' } }>
												{ searchResults
													.filter( ( post ) => ! manualPosts.includes( post.id ) )
													.slice( 0, 20 )
													.map( ( post ) => (
														<div
															key={ post.id }
															style={ {
																padding: '10px 12px',
																borderBottom: '1px solid #eee',
																display: 'flex',
																alignItems: 'center',
																justifyContent: 'space-between',
															} }
														>
															<span style={ { flex: 1, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' } }>
																{ decodeEntities( post.title.rendered || '(Untitled)' ) }
															</span>
															<Button
																isSmall
																isPrimary
																onMouseDown={ ( event ) => event.preventDefault() }
																onClick={ () => addManualPost( post.id ) }
															>
																Add
															</Button>
														</div>
													) ) }
											</div>
										) }
									</div>
								) }

								{ selectedPostRecords.length > 0 && (
									<div>
										<label style={ { display: 'block', marginBottom: '12px', fontWeight: 500 } }>
											Selected Posts ({ selectedPostRecords.length })
										</label>
										{ selectedPostRecords.map( ( post, index ) => (
											<div
												key={ post.id }
												style={ {
													display: 'flex',
													alignItems: 'center',
													gap: '8px',
													marginBottom: '8px',
													padding: '10px',
													backgroundColor: '#f5f5f5',
													borderRadius: '3px',
													border: '1px solid #e0e0e0',
												} }
											>
												<span style={ { flex: 1, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' } }>
													{ index + 1 }. { decodeEntities( post.title.rendered || '(Untitled)' ) }
												</span>
												<Button
													isSmall
													isCompact
													onClick={ () => moveManualPost( index, -1 ) }
													disabled={ index === 0 }
													title="Move up"
												>
													↑
												</Button>
												<Button
													isSmall
													isCompact
													onClick={ () => moveManualPost( index, 1 ) }
													disabled={ index === selectedPostRecords.length - 1 }
													title="Move down"
												>
													↓
												</Button>
												<Button
													isSmall
													isCompact
													isDestructive
													onClick={ () => removeManualPost( post.id ) }
													title="Remove post"
												>
													×
												</Button>
											</div>
										) ) }
									</div>
								) }

								{ selectedPostRecords.length === 0 && postSearch.trim() === '' && (
									<p style={ { fontSize: '13px', color: '#999', fontStyle: 'italic' } }>
										Search and select posts above
									</p>
								) }
							</div>
						) }
						<RangeControl
							label="Number of posts"
							value={ numberOfPosts }
							onChange={ ( value ) => setAttributes( { numberOfPosts: value } ) }
							min={ 1 }
							max={ 12 }
						/>
						<TextControl
							label="Explore All label"
							value={ exploreAllLabel }
							onChange={ ( value ) => setAttributes( { exploreAllLabel: value } ) }
						/>
						<TextControl
							label="Explore All URL"
							value={ exploreAllUrl }
							onChange={ ( value ) => setAttributes( { exploreAllUrl: value } ) }
						/>
						<SelectControl
							label="Layout"
							value={ layout }
							options={ layoutOptions }
							onChange={ ( value ) => setAttributes( { layout: value } ) }
						/>
					</PanelBody>
				</InspectorControls>
				<div { ...blockProps }>
					<strong>Curated Content</strong>
					<p>{ title } &middot; { numberOfPosts } posts</p>
				</div>
			</>
		);
	},
	save: () => null,
} );
