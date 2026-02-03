/**
 * Import admin styles
 */
import './admin.scss';

/**
 * Admin specific scripts
 */
import { registerPlugin } from '@wordpress/plugins';
import { PluginSidebar } from '@wordpress/edit-post';
import { __ } from '@wordpress/i18n';
import { LayoutGenerator } from './components/LayoutGenerator/LayoutGenerator';
import './admin.scss';

console.log('Levelynk Admin Sidebar Loaded');

registerPlugin('levelynk-layout-generator', {
    render: () => (
        <PluginSidebar
            name="levelynk-layout-generator"
            title={__('AI Layout Generator', 'levelynk')}
            icon="superhero"
        >
            <div className="levelynk-sidebar-content" style={{ padding: '16px' }}>
                <LayoutGenerator />
            </div>
        </PluginSidebar>
    ),
});
