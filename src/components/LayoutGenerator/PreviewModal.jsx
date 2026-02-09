import React from 'react';
import { Modal, Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import './PreviewModal.scss';

/**
 * PreviewModal Component
 * 
 * Displays a modal with an iframe preview of generated blocks
 * 
 * @param {Object} props
 * @param {boolean} props.isOpen - Whether the modal is open
 * @param {Function} props.onClose - Callback when modal is closed
 * @param {Function} props.onInsert - Callback when Insert button is clicked
import { createPreviewHTML } from './blockSerializer';

/**
 * PreviewModal Component
 * 
 * Displays a modal with an iframe preview of generated blocks
 * 
 * @param {Object} props
 * @param {boolean} props.isOpen - Whether the modal is open
 * @param {Function} props.onClose - Callback when modal is closed
 * @param {Function} props.onInsert - Callback when Insert button is clicked
 * @param {string} props.previewHTML - HTML content to render in iframe (optional override)
 * @param {Array} props.blocks - Block data for structure tree
 * @param {Object} props.themeSettings - Theme settings (colors, fonts, etc.)
 */

export const PreviewModal = ({ isOpen, onClose, onInsert, previewHTML, blocks, themeSettings }) => {
    const [deviceMode, setDeviceMode] = React.useState('desktop');

    // Generate preview HTML with theme styles if blocks are provided
    // Prioritize generating fresh HTML over the static previewHTML if themeSettings are available
    const htmlContent = React.useMemo(() => {
        if (blocks && themeSettings) {
            return createPreviewHTML(blocks, themeSettings);
        }
        return previewHTML || createPreviewHTML(blocks || []);
    }, [blocks, previewHTML, themeSettings]);

    if (!isOpen) return null;

    const getContainerWidth = () => {
        switch (deviceMode) {
            case 'mobile': return '375px';
            case 'tablet': return '768px';
            default: return '100%';
        }
    };

    return (
        <Modal
            title={__('Preview Generated Layout', 'levelynk')}
            onRequestClose={onClose}
            className="levelynk-preview-modal"
            style={{ maxWidth: '95vw', width: '1400px' }}
        >
            <div className="preview-modal-content" style={{ display: 'flex', flexDirection: 'column', height: '80vh', minHeight: '600px' }}>

                {/* Toolbar */}
                <div className="preview-toolbar" style={{ display: 'flex', justifyContent: 'center', gap: '10px', padding: '10px', borderBottom: '1px solid #ddd', marginBottom: '10px' }}>
                    <Button
                        isSecondary={deviceMode !== 'desktop'}
                        isPrimary={deviceMode === 'desktop'}
                        onClick={() => setDeviceMode('desktop')}
                    >
                        {__('Desktop', 'levelynk')}
                    </Button>
                    <Button
                        isSecondary={deviceMode !== 'tablet'}
                        isPrimary={deviceMode === 'tablet'}
                        onClick={() => setDeviceMode('tablet')}
                    >
                        {__('Tablet', 'levelynk')}
                    </Button>
                    <Button
                        isSecondary={deviceMode !== 'mobile'}
                        isPrimary={deviceMode === 'mobile'}
                        onClick={() => setDeviceMode('mobile')}
                    >
                        {__('Mobile', 'levelynk')}
                    </Button>
                </div>

                {/* Preview Iframe Container */}
                <div className="preview-iframe-wrapper" style={{ flex: 1, backgroundColor: '#f0f0f0', display: 'flex', justifyContent: 'center', alignItems: 'flex-start', overflow: 'auto', padding: '20px' }}>
                    <div className="preview-iframe-container" style={{
                        width: getContainerWidth(),
                        height: '100%',
                        transition: 'width 0.3s ease',
                        boxShadow: '0 4px 20px rgba(0,0,0,0.15)',
                        backgroundColor: 'white'
                    }}>
                        <iframe
                            title={__('Layout Preview', 'levelynk')}
                            srcDoc={previewHTML}
                            className="preview-iframe"
                            sandbox="allow-same-origin"
                            style={{ width: '100%', height: '100%', border: 'none' }}
                        />
                    </div>
                </div>

                {/* Action Buttons */}
                <div className="preview-modal-actions" style={{ marginTop: '16px', display: 'flex', justifyContent: 'flex-end', gap: '8px' }}>
                    <Button
                        isSecondary
                        onClick={onClose}
                    >
                        {__('Close Preview', 'levelynk')}
                    </Button>
                    <Button
                        isPrimary
                        onClick={() => {
                            onInsert();
                            onClose();
                        }}
                    >
                        {__('Insert Blocks', 'levelynk')}
                    </Button>
                </div>
            </div>
        </Modal>
    );
};
