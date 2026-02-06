/**
 * Block Serialization Utilities
 * 
 * Converts WordPress block data (JSON) to HTML for preview rendering
 */

/**
 * Serialize a single block to HTML
 * 
 * @param {Object} block - Block data object
 * @param {string} block.blockName - Block type (e.g., 'core/paragraph')
 * @param {Object} block.attrs - Block attributes
 * @param {Array} block.innerBlocks - Nested blocks
 * @returns {string} HTML string
 */
export const serializeBlock = (block) => {
    // Normalize block data
    const blockName = block.blockName || block.type;
    const attrs = block.attrs || block.attributes || {};
    const innerBlocks = block.innerBlocks || [];

    if (!blockName) {
        return '';
    }

    // Handle different block types
    switch (blockName) {
        case 'core/paragraph':
            return serializeParagraph(attrs, innerBlocks);

        case 'core/heading':
            return serializeHeading(attrs, innerBlocks);

        case 'core/button':
            return serializeButton(attrs);

        case 'core/buttons':
            return serializeButtons(attrs, innerBlocks);

        case 'core/group':
            return serializeGroup(attrs, innerBlocks);

        case 'core/cover':
            return serializeCover(attrs, innerBlocks);

        case 'core/columns':
            return serializeColumns(attrs, innerBlocks);

        case 'core/column':
            return serializeColumn(attrs, innerBlocks);

        case 'core/image':
            return serializeImage(attrs);

        case 'core/list':
            return serializeList(attrs, innerBlocks);

        case 'core/list-item':
            return serializeListItem(attrs);

        default:
            // Fallback for unknown blocks
            return serializeGeneric(blockName, attrs, innerBlocks);
    }
};

/**
 * Serialize multiple blocks to HTML
 * 
 * @param {Array} blocks - Array of block data objects
 * @returns {string} Combined HTML string
 */
export const serializeBlocks = (blocks) => {
    if (!Array.isArray(blocks)) return '';
    return blocks.map(block => serializeBlock(block)).join('\n');
};

/**
 * Create a complete HTML document for iframe preview
 * 
 * @param {Array} blocks - Array of block data objects
 * @returns {string} Complete HTML document
 */
export const createPreviewHTML = (blocks) => {
    const blocksHTML = serializeBlocks(blocks);

    return `
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview</title>
    <style>
        ${getPreviewStyles()}
    </style>
</head>
<body>
    <div class="wp-site-blocks">
        ${blocksHTML}
    </div>
</body>
</html>
    `.trim();
};

// ===== Block-Specific Serializers =====

function serializeParagraph(attrs, innerBlocks) {
    const { content = '', textAlign, fontSize, textColor, backgroundColor, style = {} } = attrs;
    const classes = ['wp-block-paragraph'];
    const styles = [];

    if (textAlign) classes.push(`has-text-align-${textAlign}`);
    if (fontSize) classes.push(`has-${fontSize}-font-size`);
    if (textColor) classes.push(`has-${textColor}-color`);
    if (backgroundColor) classes.push(`has-${backgroundColor}-background-color`);

    const html = content || serializeBlocks(innerBlocks) || '';

    return `<p class="${classes.join(' ')}"${styles.length ? ` style="${styles.join(';')}"` : ''}>${html}</p>`;
}

function serializeHeading(attrs, innerBlocks) {
    const { content = '', level = 2, textAlign, textColor, fontSize } = attrs;
    const classes = [`wp-block-heading`];

    if (textAlign) classes.push(`has-text-align-${textAlign}`);
    if (textColor) classes.push(`has-${textColor}-color`);
    if (fontSize) classes.push(`has-${fontSize}-font-size`);

    const html = content || serializeBlocks(innerBlocks) || '';

    return `<h${level} class="${classes.join(' ')}">${html}</h${level}>`;
}

function serializeButton(attrs) {
    const { text = 'Button', url = '#', backgroundColor, textColor, className = '' } = attrs;
    const classes = ['wp-block-button__link', 'wp-element-button'];

    if (backgroundColor) classes.push(`has-${backgroundColor}-background-color`);
    if (textColor) classes.push(`has-${textColor}-color`);

    return `<a href="${url}" class="${classes.join(' ')}">${text}</a>`;
}

function serializeButtons(attrs, innerBlocks) {
    const { layout = {} } = attrs;
    const justifyContent = layout.justifyContent || 'left';

    return `
        <div class="wp-block-buttons is-content-justification-${justifyContent}">
            <div class="wp-block-button">${serializeBlocks(innerBlocks)}</div>
        </div>
    `;
}

function serializeGroup(attrs, innerBlocks) {
    const { backgroundColor, textColor, align, style = {} } = attrs;
    const classes = ['wp-block-group'];
    const styles = [];

    if (align) classes.push(`align${align}`);
    if (backgroundColor) classes.push(`has-${backgroundColor}-background-color`);
    if (textColor) classes.push(`has-${textColor}-color`);

    // Handle spacing
    if (style.spacing?.padding) {
        const { top, right, bottom, left } = style.spacing.padding;
        if (top) styles.push(`padding-top:${top}`);
        if (right) styles.push(`padding-right:${right}`);
        if (bottom) styles.push(`padding-bottom:${bottom}`);
        if (left) styles.push(`padding-left:${left}`);
    }

    return `
        <div class="${classes.join(' ')}"${styles.length ? ` style="${styles.join(';')}"` : ''}>
            ${serializeBlocks(innerBlocks)}
        </div>
    `;
}

function serializeCover(attrs, innerBlocks) {
    const { overlayColor, backgroundColor, dimRatio = 50, minHeight, align, isDark = true } = attrs;
    const coverClasses = ['wp-block-cover'];
    const backgroundClasses = ['wp-block-cover__background'];
    const coverStyles = [];

    // Apply alignment to cover container
    if (align) coverClasses.push(`align${align}`);
    if (minHeight) coverStyles.push(`min-height:${minHeight}px`);
    if (isDark) coverClasses.push('is-light'); // WordPress uses 'is-light' when isDark is true

    // Apply overlay color to the background span, not the container
    if (overlayColor) {
        backgroundClasses.push(`has-${overlayColor}-background-color`);
        backgroundClasses.push(`has-background-dim-${dimRatio}`);
    } else if (backgroundColor) {
        backgroundClasses.push(`has-${backgroundColor}-background-color`);
        backgroundClasses.push(`has-background-dim-${dimRatio}`);
    } else {
        backgroundClasses.push(`has-background-dim-${dimRatio}`);
    }

    // Add inline opacity to ensure preview accuracy
    const opacity = dimRatio / 100;

    return `
        <div class="${coverClasses.join(' ')}" style="${coverStyles.join(';')}">
            <span aria-hidden="true" class="${backgroundClasses.join(' ')}" style="opacity: ${opacity}"></span>
            <div class="wp-block-cover__inner-container">
                ${serializeBlocks(innerBlocks)}
            </div>
        </div>
    `;
}

function serializeColumns(attrs, innerBlocks) {
    const { align } = attrs;
    const classes = ['wp-block-columns'];

    if (align) classes.push(`align${align}`);

    return `
        <div class="${classes.join(' ')}">
            ${serializeBlocks(innerBlocks)}
        </div>
    `;
}

function serializeColumn(attrs, innerBlocks) {
    const { width } = attrs;
    const styles = [];

    if (width) styles.push(`flex-basis:${width}`);

    return `
        <div class="wp-block-column"${styles.length ? ` style="${styles.join(';')}"` : ''}>
            ${serializeBlocks(innerBlocks)}
        </div>
    `;
}

function serializeImage(attrs) {
    const { url = '', alt = '', caption = '' } = attrs;

    return `
        <figure class="wp-block-image">
            <img src="${url}" alt="${alt}" />
            ${caption ? `<figcaption>${caption}</figcaption>` : ''}
        </figure>
    `;
}

function serializeList(attrs, innerBlocks) {
    return `
        <ul class="wp-block-list">
            ${serializeBlocks(innerBlocks)}
        </ul>
    `;
}

function serializeListItem(attrs) {
    const { content = '' } = attrs;
    return `<li>${content}</li>`;
}

function serializeGeneric(blockName, attrs, innerBlocks) {
    const innerHTML = serializeBlocks(innerBlocks);
    return `<div class="wp-block-${blockName.replace('/', '-')}">${innerHTML}</div>`;
}

// ===== Preview Styles =====

function getPreviewStyles() {
    return `
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: #1a1a1a;
            background: #ffffff;
        }

        .wp-site-blocks {
            max-width: 100%;
        }

        /* Block Spacing */
        .wp-block-group,
        .wp-block-cover,
        .wp-block-columns {
            margin-bottom: 1.5rem;
        }

        /* Headings */
        h1, h2, h3, h4, h5, h6 {
            margin: 0 0 1rem 0;
            font-weight: 600;
            line-height: 1.2;
        }

        h1 { font-size: 2.5rem; }
        h2 { font-size: 2rem; }
        h3 { font-size: 1.75rem; }
        h4 { font-size: 1.5rem; }
        h5 { font-size: 1.25rem; }
        h6 { font-size: 1rem; }

        /* Paragraph */
        p {
            margin: 0 0 1rem 0;
        }

        /* Text Alignment */
        .has-text-align-left { text-align: left; }
        .has-text-align-center { text-align: center; }
        .has-text-align-right { text-align: right; }

        /* Font Sizes */
        .has-small-font-size { font-size: 0.875rem; }
        .has-medium-font-size { font-size: 1rem; }
        .has-large-font-size { font-size: 1.25rem; }
        .has-x-large-font-size { font-size: 1.5rem; }
        .has-xx-large-font-size { font-size: 2.5rem; }

        /* Buttons */
        .wp-block-buttons {
            display: flex;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .wp-block-buttons.is-content-justification-left { justify-content: flex-start; }
        .wp-block-buttons.is-content-justification-center { justify-content: center; }
        .wp-block-buttons.is-content-justification-right { justify-content: flex-end; }

        .wp-block-button__link {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #0073aa; /* Default Primary */
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .wp-block-button__link:hover {
            opacity: 0.9;
        }

        /* Cover Block */
        .wp-block-cover {
            position: relative;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #ffffff;
            background-color: #000000; /* Match WP Editor default */
        }

        .wp-block-cover__background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
        }

        .wp-block-cover__background.has-background-dim-50 {
            opacity: 0.5;
        }

        .wp-block-cover__inner-container {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        /* Columns */
        .wp-block-columns {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .wp-block-column {
            flex: 1;
            min-width: 0;
        }

        /* Group */
        .wp-block-group {
            padding: 1rem;
        }

        .wp-block-group.alignfull {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
        }

        .wp-block-group.alignwide {
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Lists */
        .wp-block-list {
            margin: 0 0 1rem 0;
            padding-left: 2rem;
        }

        .wp-block-list li {
            margin-bottom: 0.5rem;
        }

        /* Theme Colors - Must be last to override component defaults */
        .has-primary-color { color: #0073aa !important; }
        .has-primary-background-color { background-color: #0073aa !important; }
        .has-secondary-color { color: #23282d !important; }
        .has-secondary-background-color { background-color: #23282d !important; }
        .has-accent-color { color: #ffc107 !important; }
        .has-accent-background-color { background-color: #ffc107 !important; }
        .has-contrast-color { color: #1a1a1a !important; }
        .has-contrast-background-color { background-color: #1a1a1a !important; }
        .has-base-color { color: #ffffff !important; }
        .has-base-background-color { background-color: #ffffff !important; }
        .has-light-gray-color { color: #f5f5f5 !important; }
        .has-light-gray-background-color { background-color: #f5f5f5 !important; }
        .has-dark-gray-color { color: #333333 !important; }
        .has-dark-gray-background-color { background-color: #333333 !important; }
        .has-black-color { color: #000000 !important; }
        .has-black-background-color { background-color: #000000 !important; }
        .has-white-color { color: #ffffff !important; }
        .has-white-background-color { background-color: #ffffff !important; }
    `;
}
