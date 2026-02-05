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
 * @param {string} props.previewHTML - HTML content to render in iframe
 * @param {Array} props.blocks - Block data for structure tree
 */
export const PreviewModal = ({ isOpen, onClose, onInsert, previewHTML, blocks }) => {
    if (!isOpen) return null;

    return (
        <Modal
            title={__('Preview Generated Layout', 'levelynk')}
            onRequestClose={onClose}
            className="levelynk-preview-modal"
            style={{ maxWidth: '90vw', width: '1200px' }}
        >
            <div className="preview-modal-content" style={{ display: 'flex', flexDirection: 'column', height: '70vh', minHeight: '500px' }}>
                {/* Preview Iframe */}
                <div className="preview-iframe-container" style={{ flex: 1, position: 'relative', minHeight: '400px', border: '1px solid #ddd' }}>
                    <iframe
                        title={__('Layout Preview', 'levelynk')}
                        srcDoc={previewHTML}
                        className="preview-iframe"
                        sandbox="allow-same-origin"
                        style={{ width: '100%', height: '100%', border: 'none', position: 'absolute', top: 0, left: 0 }}
                    />
                </div>

                {/* Action Buttons */}
                <div className="preview-modal-actions">
                    <Button
                        isPrimary
                        onClick={() => {
                            onInsert();
                            onClose();
                        }}
                    >
                        {__('Insert Blocks', 'levelynk')}
                    </Button>
                    <Button
                        isSecondary
                        onClick={onClose}
                    >
                        {__('Close Preview', 'levelynk')}
                    </Button>
                </div>
            </div>
        </Modal>
    );
};
