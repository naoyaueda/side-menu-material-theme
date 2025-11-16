# Side Menu Material Theme

A Material Design 3 inspired WordPress theme with clean sidebar navigation and modern aesthetics, inspired by https://m3.material.io/develop.

## Features

- **Material Design 3 Styling**: Clean, rounded corners, modern color palette
- **Fixed Sidebar Navigation**: Desktop sidebar with smooth navigation
- **Fully Responsive**: Mobile-optimized with hamburger menu
- **Card-based Layout**: Posts and pages displayed in elegant Material cards
- **Customizable Colors**: Primary and secondary color options via WordPress Customizer
- **Performance Optimized**: Lazy loading images, smooth animations
- **Accessibility Ready**: Proper ARIA labels and keyboard navigation
- **Widget Areas**: Main sidebar and footer widget areas

## Installation

1. Download the theme folder `side_menu_material`
2. Upload to `/wp-content/themes/` directory
3. Activate the theme from WordPress Admin → Appearance → Themes

## Theme Structure

```
side_menu_material/
├── assets/
│   ├── css/
│   │   └── main.css          # Main stylesheet with Material Design 3 styles
│   └── js/
│       └── main.js           # JavaScript for interactions
├── inc/
│   ├── theme-setup.php       # Theme setup and support
│   ├── enqueue.php           # Scripts and styles enqueuing
│   ├── widget-areas.php      # Widget area registration
│   ├── template-tags.php     # Custom template tags
│   └── customizer.php        # Theme customizer options
├── header.php                # Header template
├── footer.php                # Footer template
├── index.php                 # Main template
├── single.php                # Single post template
├── page.php                  # Page template
├── archive.php               # Archive template
├── search.php                # Search results template
├── 404.php                   # 404 error page
├── functions.php             # Theme functions
└── style.css                 # Theme information
```

## Customization

### Colors
Navigate to **Appearance → Customize → Theme Colors** to change:
- Primary Color (default: #17c3b2)
- Secondary Color (default: #ffcb77)

### Menus
1. Go to **Appearance → Menus**
2. Create a new menu and assign it to "Primary Menu" location

### Widgets
Add widgets to:
- **Main Sidebar**: Appears in the left sidebar
- **Footer Widgets**: Appears at the bottom of pages

### Logo
Upload your logo via **Appearance → Customize → Site Identity → Logo**

## Material Design 3 Features

- **Rounded Corners**: All cards and buttons use Material Design 3 radius tokens
- **Color System**: Uses Material Design 3 color roles (primary, secondary, surface, etc.)
- **Typography**: Roboto font family (Material Design standard)
- **Elevation**: Subtle shadows following Material Design elevation guidelines
- **Interactive States**: Hover, focus, and active states with smooth transitions
- **Ripple Effects**: Material Design ripple animations on interactive elements

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Credits

- Design inspired by [Material Design 3](https://m3.material.io/)
- Font: [Roboto](https://fonts.google.com/specimen/Roboto) by Google
- Icons: [Material Icons](https://fonts.google.com/icons)

## License

GNU General Public License v2 or later

## Support

For support, please visit [naoyaueda.com](https://naoyaueda.com)

## Changelog

### Version 1.0.0
- Initial release
- Material Design 3 inspired design
- Responsive sidebar navigation
- Card-based post layouts
- Theme customizer integration
