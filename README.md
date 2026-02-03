# CB Popup WordPress Plugin

A simple, customizable popup plugin for WordPress that displays a dismissable popup on your homepage.

## Features

- **Homepage Only**: Popup only appears on the front page of your website
- **Dismissable**: Users can close the popup and it won't appear again for 30 days
- **Customizable**: Admin interface to customize title and content
- **Responsive**: Works perfectly on mobile and desktop devices
- **AJAX Powered**: Smooth dismissal without page reload
- **Lightweight**: Minimal code with clean, modern design

## Installation

1. Upload the `cb-popup` folder to your `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings > CB Popup to configure your popup

## Configuration

After activation, navigate to **Settings > CB Popup** in your WordPress admin to:

- Enable/disable the popup
- Set the popup title
- Customize the popup content (supports HTML and shortcodes)
- Reset popup dismissal for testing

## How It Works

1. The popup appears 1 second after the homepage loads
2. Users can dismiss it by:
   - Clicking the X button
   - Clicking outside the popup
   - Pressing the Escape key
3. Once dismissed, a cookie is set for 30 days to prevent the popup from showing again
4. The popup only appears on the homepage (front page)

## File Structure

```
cb-popup/
├── cb-popup.php           # Main plugin file
├── assets/
│   ├── popup.css         # Popup styling
│   └── popup.js          # Popup functionality
├── templates/
│   └── popup-template.php # Popup HTML template
├── admin/
│   └── admin-page.php    # Admin settings page
└── README.md             # This file
```

## Customization

### CSS Customization
You can override the popup styles by adding CSS to your theme's stylesheet. All popup elements use the `cb-popup` prefix:

```css
.cb-popup-overlay {
    /* Overlay styles */
}

.cb-popup {
    /* Main popup container */
}

.cb-popup-title {
    /* Popup title */
}

.cb-popup-content {
    /* Popup content area */
}
```

### Content Customization
The popup content supports:
- HTML markup
- WordPress shortcodes
- Images and media
- Custom styling

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Changelog

### Version 1.0.0
- Initial release
- Basic popup functionality
- Admin settings page
- Responsive design
- Cookie-based dismissal

## Support

For support and customization requests, please contact the plugin developer.

## License

GPL v2 or later