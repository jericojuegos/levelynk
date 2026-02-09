

import React, { useState, useMemo } from 'react';
import apiFetch from '@wordpress/api-fetch';
import { Button, TextareaControl, TextControl, SelectControl, Spinner, Panel, PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { useDispatch, useSelect } from '@wordpress/data';
import { createBlock } from '@wordpress/blocks';
import { PreviewModal } from './PreviewModal';
import { createPreviewHTML } from './blockSerializer';


export const LayoutGenerator = () => {
    const [prompt, setPrompt] = useState('');
    const [businessContext, setBusinessContext] = useState('');
    const [pageType, setPageType] = useState('landing');
    const [isLoading, setIsLoading] = useState(false);
    const [result, setResult] = useState(null);
    const [error, setError] = useState(null);
    const [isPreviewOpen, setIsPreviewOpen] = useState(false);

    const { insertBlocks } = useDispatch('core/block-editor');

    // Extract page context from WordPress data stores
    const pageContext = useSelect((select) => {
        const editor = select('core/editor');
        const blockEditor = select('core/block-editor');

        // Get post attributes
        const postTitle = editor?.getEditedPostAttribute('title') || '';
        const postSlug = editor?.getEditedPostAttribute('slug') || '';
        const postType = editor?.getCurrentPostType() || 'page';

        // Get existing blocks and extract unique block types
        const blocks = blockEditor?.getBlocks() || [];
        const existingBlockTypes = [...new Set(
            blocks.flatMap(block => {
                const types = [block.name];
                // Also get inner block types (one level deep)
                if (block.innerBlocks?.length) {
                    block.innerBlocks.forEach(inner => types.push(inner.name));
                }
                return types;
            })
        )];

        return {
            pageTitle: postTitle,
            pageSlug: postSlug,
            postType: postType,
            existingBlockTypes: existingBlockTypes,
            blockCount: blocks.length
        };
    }, []);

    // Extract theme settings for accurate preview
    const themeSettings = useSelect((select) => {
        const settings = select('core/block-editor').getSettings();
        return {
            colors: settings.colors || [],
            gradients: settings.gradients || [],
            fontSizes: settings.fontSizes || [],
            // Default WordPress/theme spacing usually comes from global styles context but can also be in settings
            spacing: settings.spacing || {}
        };
    }, []);

    const pageTypeOptions = [
        { label: __('Landing Page', 'levelynk'), value: 'landing' },
        { label: __('Hero Section', 'levelynk'), value: 'hero' },
        { label: __('Features Section', 'levelynk'), value: 'features' },
        { label: __('Pricing Section', 'levelynk'), value: 'pricing' },
        { label: __('Call to Action', 'levelynk'), value: 'cta' },
        { label: __('About Section', 'levelynk'), value: 'about' },
        { label: __('Contact Section', 'levelynk'), value: 'contact' },
        { label: __('Blog Section', 'levelynk'), value: 'blog' },
    ];

    const handleGenerate = async () => {
        setIsLoading(true);
        setError(null);
        setResult(null);

        try {
            const response = await apiFetch({
                path: '/levelynk/v1/generate-layout',
                method: 'POST',
                data: {
                    prompt,
                    context: pageType,
                    business_context: businessContext,
                    // NEW: Page context data
                    page_context: {
                        title: pageContext.pageTitle,
                        slug: pageContext.pageSlug,
                        post_type: pageContext.postType,
                        existing_blocks: pageContext.existingBlockTypes,
                        block_count: pageContext.blockCount
                    }
                }
            });

            setResult(response);
        } catch (err) {
            setError(err.message || __('An error occurred.', 'levelynk'));
        } finally {
            setIsLoading(false);
        }
    };

    const handleInsertBlocks = () => {
        console.log('Insert Blocks clicked', result);

        if (!result || !result.blocks || result.blocks.length === 0) {
            console.error('No blocks found in result:', result);
            setError(__('No layout data available to insert. The AI may have returned an empty response.', 'levelynk'));
            return;
        }

        try {
            console.log('Converting blocks to WordPress blocks...', result.blocks);
            const blocks = result.blocks.map(blockData => {
                console.log('Converting block:', blockData);
                return convertToBlock(blockData);
            });

            console.log('Blocks created:', blocks);
            insertBlocks(blocks);
            console.log('Blocks inserted successfully');

            // Clear after insertion
            setResult(null);
            setPrompt('');
        } catch (err) {
            console.error('Insert blocks error:', err);
            setError(__('Failed to insert blocks: ', 'levelynk') + err.message);
        }
    };

    // Helper function to recursively convert block data to WordPress blocks
    const convertToBlock = (blockData) => {
        const blockType = blockData.type || blockData.blockName;
        const { attrs, attributes, innerBlocks } = blockData;

        if (!blockType) {
            console.error('Block has no type or blockName:', blockData);
            throw new Error('Block is missing type/blockName property');
        }

        const blockAttrs = attrs || attributes || {};

        const innerBlockObjects = (innerBlocks || []).map(innerBlock =>
            convertToBlock(innerBlock)
        );

        console.log('Creating block:', blockType, 'with attrs:', blockAttrs);
        return createBlock(blockType, blockAttrs, innerBlockObjects);
    };

    return (
        <div className="levelynk-layout-generator" style={{ padding: '0 10px' }}>
            <h3 style={{ marginBottom: '16px' }}>{__('AI Layout Generator 2.0', 'levelynk')}</h3>

            <PanelBody title={__('Context Settings', 'levelynk')} initialOpen={true}>
                <SelectControl
                    label={__('Section Type', 'levelynk')}
                    value={pageType}
                    options={pageTypeOptions}
                    onChange={setPageType}
                    help={__('Choose the type of section to generate', 'levelynk')}
                />

                <TextControl
                    label={__('Business Context', 'levelynk')}
                    value={businessContext}
                    onChange={setBusinessContext}
                    placeholder={__('e.g., A premium coffee roastery...', 'levelynk')}
                    help={__('Describe your business for tailored content (optional)', 'levelynk')}
                />
            </PanelBody>

            <div style={{ marginTop: '16px' }}>
                <TextareaControl
                    label={__('What do you want to create?', 'levelynk')}
                    value={prompt}
                    onChange={(value) => setPrompt(value)}
                    rows={4}
                    placeholder={__('e.g., A hero section with a headline about freshly roasted coffee, a subtitle about our artisan process, and a "Shop Now" button', 'levelynk')}
                />
            </div>

            <Button
                isPrimary
                isBusy={isLoading}
                disabled={isLoading || !prompt}
                onClick={handleGenerate}
                style={{ marginTop: '8px' }}
            >
                {isLoading ? __('Generating...', 'levelynk') : __('Generate Layout', 'levelynk')}
            </Button>

            {error && (
                <div className="notice notice-error" style={{ marginTop: '16px', padding: '10px' }}>
                    <p style={{ margin: 0 }}>{error}</p>
                </div>
            )}

            {result && (
                <div className="levelynk-results" style={{ marginTop: '16px' }}>
                    <h4 style={{ marginBottom: '8px' }}>{__('Generated Layout:', 'levelynk')}</h4>

                    <div style={{ display: 'flex', gap: '8px', marginBottom: '12px' }}>
                        <Button
                            isPrimary
                            onClick={() => setIsPreviewOpen(true)}
                        >
                            {__('Preview', 'levelynk')}
                        </Button>
                        <Button
                            isSecondary
                            onClick={handleInsertBlocks}
                        >
                            {__('Insert Blocks', 'levelynk')}
                        </Button>
                        <Button
                            isSecondary
                            onClick={() => setResult(null)}
                        >
                            {__('Discard', 'levelynk')}
                        </Button>
                    </div>

                    <details style={{ marginTop: '8px' }}>
                        <summary style={{ cursor: 'pointer', fontSize: '12px', color: '#666' }}>
                            {__('View Raw JSON', 'levelynk')}
                        </summary>
                        <pre style={{
                            maxHeight: '200px',
                            overflow: 'auto',
                            fontSize: '10px',
                            background: '#f0f0f0',
                            padding: '8px',
                            borderRadius: '4px',
                            marginTop: '8px'
                        }}>
                            {JSON.stringify(result, null, 2)}
                        </pre>
                    </details>

                    {/* Preview Modal */}
                    <PreviewModal
                        isOpen={isPreviewOpen}
                        onClose={() => setIsPreviewOpen(false)}
                        onInsert={handleInsertBlocks}
                        previewHTML={createPreviewHTML(result.blocks || [])}
                        blocks={result.blocks || []}
                        themeSettings={themeSettings}
                    />
                </div>
            )}
        </div>
    );
};
