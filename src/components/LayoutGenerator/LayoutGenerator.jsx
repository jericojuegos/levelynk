
import React, { useState } from 'react';
import apiFetch from '@wordpress/api-fetch';
import { Button, TextareaControl, Spinner } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { useDispatch } from '@wordpress/data';
import { createBlock } from '@wordpress/blocks';

export const LayoutGenerator = () => {
    const [prompt, setPrompt] = useState('');
    const [isLoading, setIsLoading] = useState(false);
    const [result, setResult] = useState(null);
    const [error, setError] = useState(null);

    const { insertBlocks } = useDispatch('core/block-editor');

    const handleGenerate = async () => {
        setIsLoading(true);
        setError(null);
        setResult(null);

        try {
            const response = await apiFetch({
                path: '/levelynk/v1/generate-layout',
                method: 'POST',
                data: { prompt }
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

        // The API returns { blocks: [...], html: '...', raw_ai: '...' }
        // Check for blocks array (not sections)
        if (!result || !result.blocks || result.blocks.length === 0) {
            console.error('No blocks found in result:', result);
            setError(__('No layout data available to insert. The AI may have returned an empty response.', 'levelynk'));
            return;
        }

        try {
            console.log('Converting blocks to WordPress blocks...', result.blocks);
            // Convert the block data to WordPress block objects
            const blocks = result.blocks.map(blockData => {
                console.log('Converting block:', blockData);
                return convertToBlock(blockData);
            });

            console.log('Blocks created:', blocks);
            console.log('insertBlocks function:', insertBlocks);

            // Insert blocks at the end of the document
            insertBlocks(blocks);

            console.log('Blocks inserted successfully');

            // Clear the result after insertion
            setResult(null);
            setPrompt('');
        } catch (err) {
            console.error('Insert blocks error:', err);
            setError(__('Failed to insert blocks: ', 'levelynk') + err.message);
        }
    };

    // Helper function to recursively convert block data to WordPress blocks
    const convertToBlock = (blockData) => {
        // Support both 'type' and 'blockName' (Gemini uses different formats)
        const blockType = blockData.type || blockData.blockName;
        const { attrs, attributes, innerBlocks } = blockData;

        if (!blockType) {
            console.error('Block has no type or blockName:', blockData);
            throw new Error('Block is missing type/blockName property');
        }

        // Use 'attrs' or 'attributes' (Gemini might use either)
        const blockAttrs = attrs || attributes || {};

        // Recursively convert inner blocks
        const innerBlockObjects = (innerBlocks || []).map(innerBlock =>
            convertToBlock(innerBlock)
        );

        console.log('Creating block:', blockType, 'with attrs:', blockAttrs);
        return createBlock(blockType, blockAttrs, innerBlockObjects);
    };

    return (
        <div className="levelynk-layout-generator">
            <h3>{__('AI Layout Generator', 'levelynk')}</h3>

            <TextareaControl
                label={__('Describe the section you want:', 'levelynk')}
                value={prompt}
                onChange={(value) => setPrompt(value)}
                rows={4}
                placeholder={__('e.g., A three-column pricing table with a dark background...', 'levelynk')}
            />

            <Button
                isPrimary
                isBusy={isLoading}
                disabled={isLoading || !prompt}
                onClick={handleGenerate}
            >
                {isLoading ? __('Generating...', 'levelynk') : __('Generate Layout', 'levelynk')}
            </Button>

            {error && <div className="notice notice-error"><p>{error}</p></div>}

            {result && (
                <div className="levelynk-results">
                    <h4>{__('Suggested Layout:', 'levelynk')}</h4>
                    <Button
                        isSecondary
                        onClick={handleInsertBlocks}
                        style={{ marginBottom: '10px' }}
                    >
                        {__('Insert Blocks', 'levelynk')}
                    </Button>
                    <pre style={{ maxHeight: '300px', overflow: 'auto', fontSize: '11px' }}>
                        {JSON.stringify(result, null, 2)}
                    </pre>
                </div>
            )}
        </div>
    );
};
