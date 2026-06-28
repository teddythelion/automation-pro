# AI Laboratory Theme - Automation Pro

Modern WordPress theme for AI automation consulting and services. Built with Tailwind CSS, featuring floating card aesthetics, dark theme, and Facebook blue accents.

## Features

- ✅ Tailwind CSS with custom color palette
- ✅ Sticky navigation with mobile menu
- ✅ Hero section with centered chatbot demo UI
- ✅ Modal and dropdown components
- ✅ Custom post types (Portfolio, Case Studies)
- ✅ AJAX form handling
- ✅ SEO optimized with Open Graph & Schema markup
- ✅ Gutenberg ready (optional)
- ✅ Responsive design

## Color Palette

- **Primary:** Facebook Blue (#1877F2)
- **Background:** Black (#000000), Dark (#0a0a0a)
- **Grays:** 900-50 scale
- **Alerts:** Success, Warning, Error, Info

## Installation

### 1. Upload Theme

```bash
# Via FTP or File Manager
Upload the 'automation-pro' folder to /wp-content/themes/

# Or zip and upload via WordPress Admin
Dashboard → Appearance → Themes → Add New → Upload Theme
```

### 2. Install Node.js Dependencies

```bash
cd /path/to/wp-content/themes/automation-pro
npm install
```

### 3. Build Tailwind CSS

```bash
# Development (watch mode)
npm run dev

# Production (minified)
npm run build
```

### 4. Activate Theme

```
WordPress Admin → Appearance → Themes → Activate "AI Laboratory"
```

### 5. Configure Settings

1. **Logo:** Appearance → Customize → Site Identity → Logo
2. **Menus:** Appearance → Menus → Create Primary and Footer menus
3. **Widgets:** Appearance → Widgets → Add to footer areas
4. **Permalinks:** Settings → Permalinks → Save (flushes rewrite rules)

## File Structure

```
automation-pro/
├── style.css                    # Theme header
├── functions.php                # Main functions file
├── header.php                   # Site header with sticky nav
├── footer.php                   # Site footer
├── home.php                     # Homepage template (priority)
├── index.php                    # Fallback template
├── page.php                     # Standard page template
├── tailwind.config.js           # Tailwind configuration
├── package.json                 # Node dependencies
├── inc/                         # PHP includes
│   ├── theme-setup.php          # Theme setup functions
│   ├── custom-post-types.php    # Portfolio & Case Studies CPTs
│   ├── custom-forms.php         # Form handlers
│   ├── seo-meta.php             # SEO & meta tags
│   └── gutenberg-support.php    # Block editor support
├── assets/
│   ├── css/
│   │   ├── tailwind-source.css  # Tailwind source (DO NOT EDIT)
│   │   └── main.css             # Compiled CSS (GENERATED)
│   └── js/
│       ├── navigation.js        # Navigation & sticky header
│       ├── components.js        # Modals, dropdowns, chatbot demo
│       └── forms.js             # Form validation & AJAX
├── page-templates/              # Custom page templates
├── template-parts/              # Reusable template parts
└── README.md                    # This file
```

## Development Workflow

### Tailwind Development

```bash
# Start watch mode (auto-compile on save)
npm run dev
```

Keep this running while developing. It watches for changes in:
- All `.php` files
- All `.js` files in `assets/`

### Adding Custom Classes

Edit `tailwind.config.js` to add custom utilities or components.

Edit `assets/css/tailwind-source.css` for custom @layer definitions.

## Custom Post Types

### Portfolio

- **Slug:** `ai_portfolio`
- **Archive:** `/portfolio/`
- **Taxonomy:** `portfolio_category`
- **Supports:** Title, Editor, Thumbnail, Excerpt, Custom Fields

### Case Studies

- **Slug:** `ai_case_study`
- **Archive:** `/case-studies/`
- **Supports:** Title, Editor, Thumbnail, Excerpt, Custom Fields

## Form Handling

Forms use AJAX with nonce verification. Form submissions are:
1. Validated client-side
2. Sent via AJAX to WordPress
3. Emailed to admin
4. Logged to database (optional)

### Contact Form Example

```php
<form class="ajax-form" method="post">
    <input type="hidden" name="form_type" value="contact">
    
    <div class="form-group">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-input" required>
    </div>
    
    <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-input" required>
    </div>
    
    <div class="form-group">
        <label class="form-label">Message *</label>
        <textarea name="message" class="form-input" rows="5" required></textarea>
    </div>
    
    <button type="submit" class="btn-primary">Send Message</button>
</form>
```

## Customization

### Changing Colors

Edit `tailwind.config.js`:

```javascript
colors: {
    'ai-blue': '#YOUR_COLOR',
    // ... etc
}
```

Then rebuild: `npm run build`

### Adding New Components

Add to `assets/css/tailwind-source.css` under `@layer components`:

```css
@layer components {
    .my-component {
        @apply bg-ai-gray-900 rounded-lg p-4;
    }
}
```

### Creating Page Templates

Create file: `page-templates/template-name.php`

Add template header:

```php
<?php
/**
 * Template Name: Your Template Name
 */

get_header();
// Your template code
get_footer();
?>
```

## JavaScript Components

### Modal

```javascript
const modal = new AIModal({
    title: 'Modal Title',
    content: '<p>Modal content</p>',
    onClose: () => console.log('Modal closed')
});

modal.open();
```

### Dropdown

```javascript
const dropdown = new AIDropdown(triggerElement, {
    items: [
        { label: 'Option 1', icon: '🔥' },
        { label: 'Option 2', icon: '⚡' }
    ],
    onSelect: (item, index) => console.log('Selected:', item)
});
```

## Performance Optimization

### Production Build

```bash
npm run build:production
```

This minifies CSS and purges unused Tailwind classes.

### Recommended Plugins

- **Caching:** WP Rocket or W3 Total Cache
- **Image Optimization:** ShortPixel or Imagify
- **Minification:** Autoptimize
- **Security:** Wordfence

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Support & Documentation

- Theme Documentation: [Your docs URL]
- WordPress Codex: https://codex.wordpress.org/
- Tailwind CSS Docs: https://tailwindcss.com/docs

## Changelog

### Version 1.0.0 (2024-12-23)
- Initial release
- Tailwind CSS integration
- Custom post types
- AJAX forms
- SEO optimization

## License

GNU General Public License v2 or later  
http://www.gnu.org/licenses/gpl-2.0.html

## Credits

- Built with [Tailwind CSS](https://tailwindcss.com/)
- Icons from [Heroicons](https://heroicons.com/)
- Font: [Inter](https://rsms.me/inter/)
