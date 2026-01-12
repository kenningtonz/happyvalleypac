# CSS Loading Guide - Quark Theme

This guide explains how to use the new modular CSS loading system in your Quark theme templates.

## Overview

Instead of loading one large CSS file, the theme now loads separate CSS files for different functionality:

- **core.css** - Foundation styles (fonts, mixins, framework, typography)
- **layout.css** - Layout styles (header, footer, menu, content-section)
- **components.css** - Component styles (forms, blog, onepage, custom)
- **features.css** - Feature-specific styles (fundraising, events, hot-lunch-program, options)
- **responsive.css** - Responsive styles (mobile, animation, utilities)

## Automatic CSS Loading (Recommended)

The base template automatically loads the essential CSS files. For specific page types, you can use the intelligent CSS loader:

```twig
{% block stylesheets %}
    {% import 'partials/css-loader.html.twig' as css_loader %}
    
    {# Automatically determine page type and load appropriate CSS #}
    {% set page_type = css_loader.getPageType(page) %}
    {% set additional_css = css_loader.getAdditionalCSS(page) %}
    
    {# Load CSS for this specific page type #}
    {{ css_loader.loadPageCSS(page_type, additional_css|split(',')) }}
    
    {{ parent() }}
{% endblock %}
```

## Manual CSS Loading

You can manually specify which CSS sections to load:

```twig
{% block stylesheets %}
    {# Load specific CSS sections #}
    {% do assets.addCss('theme://css-compiled/features'~compress) %}
    {% do assets.addCss('theme://css-compiled/components'~compress) %}
    
    {{ parent() }}
{% endblock %}
```

## Page Type Detection

The system automatically detects page types:

- **blog** - Loads components.css
- **events/event** - Loads features.css
- **fundraising** - Loads features.css
- **modular** - Loads components.css
- **default** - Loads only base CSS

## Conditional CSS Loading

Load CSS based on page content:

```twig
{% block stylesheets %}
    {% if page.header.event %}
        {% do assets.addCss('theme://css-compiled/features'~compress) %}
    {% endif %}
    
    {% if page.header.forms %}
        {% do assets.addCss('theme://css-compiled/components'~compress) %}
    {% endif %}
    
    {{ parent() }}
{% endblock %}
```

## Template Examples

### Blog Template
```twig
{% extends 'partials/base.html.twig' %}

{% block stylesheets %}
    {% do assets.addCss('theme://css-compiled/components'~compress) %}
    {{ parent() }}
{% endblock %}
```

### Events Template
```twig
{% extends 'partials/base.html.twig' %}

{% block stylesheets %}
    {% do assets.addCss('theme://css-compiled/features'~compress) %}
    {{ parent() }}
{% endblock %}
```

### Fundraising Template
```twig
{% extends 'partials/base.html.twig' %}

{% block stylesheets %}
    {% do assets.addCss('theme://css-compiled/features'~compress) %}
    {{ parent() }}
{% endblock %}
```

### Modular Template
```twig
{% extends 'partials/base.html.twig' %}

{% block stylesheets %}
    {% do assets.addCss('theme://css-compiled/components'~compress) %}
    {{ parent() }}
{% endblock %}
```

## CSS File Sizes

- **core.css**: ~4.8KB (minified: ~3.6KB)
- **layout.css**: ~8.7KB (minified: ~6.3KB)
- **components.css**: ~16.5KB (minified: ~12.6KB)
- **features.css**: ~33.2KB (minified: ~23.7KB)
- **responsive.css**: ~10.9KB (minified: ~7.9KB)

## Benefits

1. **Faster Page Loads** - Only load CSS you need
2. **Better Performance** - Smaller CSS files
3. **Easier Maintenance** - Modular CSS organization
4. **Flexible Loading** - Load CSS based on content
5. **Backward Compatibility** - Existing templates still work

## Build Process

To rebuild the CSS files:

```bash
npm run build    # Build all CSS files
npm run dev      # Watch for changes and rebuild
```

## Troubleshooting

### CSS Not Loading
- Check that the CSS files exist in `css-compiled/`
- Verify the file paths in your templates
- Ensure the build process completed successfully

### Missing Styles
- Make sure you're loading the appropriate CSS sections
- Check that the base template CSS is loading
- Verify that custom CSS files are included

### Performance Issues
- Use minified CSS in production (`compress = true`)
- Load only necessary CSS sections
- Consider using the intelligent CSS loader for automatic optimization

## Migration from Old System

If you were using the old single `theme.css` file:

1. **Old way**: `{% do assets.addCss('theme://css-compiled/theme'~compress) %}`
2. **New way**: Load specific sections as needed

The base template now automatically loads the essential CSS, so most pages will work without changes.

## Advanced Usage

### Custom CSS Sections
You can create additional CSS sections by adding new SCSS files to the `scss/` directory and updating the gulpfile.

### Dynamic CSS Loading
Load CSS based on user preferences or other dynamic factors:

```twig
{% block stylesheets %}
    {% if user_preferences.dark_mode %}
        {% do assets.addCss('theme://css-compiled/dark-theme'~compress) %}
    {% endif %}
    
    {{ parent() }}
{% endblock %}
```

### CSS Preloading
For critical CSS, you can preload it in the head:

```twig
{% block head %}
    <link rel="preload" href="{{ url('theme://css-compiled/core.min.css') }}" as="style">
    {{ parent() }}
{% endblock %}
```

## Support

For questions or issues with the CSS loading system, check:
1. The gulpfile configuration
2. Template syntax
3. CSS file compilation
4. Asset pipeline configuration 