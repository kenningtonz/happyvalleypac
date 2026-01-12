# Modern Events Template

This is a redesigned, modern template for the Grav Events plugin that provides a much more visually appealing and user-friendly events listing.

## Features

- **Modern Card Design**: Clean, card-based layout with subtle shadows and hover effects
- **Responsive Grid**: Automatically adjusts to different screen sizes
- **Enhanced Visual Hierarchy**: Better typography and spacing for improved readability
- **Interactive Elements**: Hover effects, smooth transitions, and animations
- **Comprehensive Information Display**: Shows all relevant event information in an organized way
- **Mobile-First Design**: Optimized for all device sizes

## What's Displayed

Each event card shows:
- Event image (if available)
- Date badge overlay on the image
- Event title with link
- Date and time information
- Location (if available)
- Event summary/excerpt
- Category tags (if available)
- Recurring event information (if applicable)
- Call-to-action button

## Files Modified

1. **`templates/events.html.twig`** - Main events listing template
2. **`templates/partials/event_item.html.twig`** - Individual event item template
3. **`assets/events-modern.css`** - Modern styling and layout
4. **`languages/en.yaml`** - Additional language strings

## Installation

The template is automatically included when you use the events template. The CSS file is loaded via the template's stylesheet block.

## Customization

You can customize the appearance by modifying the `events-modern.css` file. Key customization areas:

- **Colors**: Update the CSS custom properties for primary, secondary, and accent colors
- **Layout**: Modify the grid settings and card dimensions
- **Typography**: Adjust font sizes, weights, and spacing
- **Animations**: Customize hover effects and transitions

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design for mobile devices
- Graceful degradation for older browsers

## Dependencies

- Line Awesome icons (included with Quark theme)
- CSS Grid and Flexbox for layout
- CSS animations and transitions

## Usage

Simply create a page with the `events` template and the plugin will automatically use this modern design. The template will:

1. Display all events in a responsive grid
2. Show event images with date overlays
3. Provide clear navigation to individual event pages
4. Handle empty states gracefully
5. Support pagination if enabled

## Responsive Breakpoints

- **Desktop**: 3+ columns (1200px+)
- **Tablet**: 2 columns (768px - 1199px)
- **Mobile**: 1 column (< 768px)

## Performance

The template is optimized for performance with:
- Minimal DOM manipulation
- Efficient CSS animations
- Lazy loading considerations
- Optimized image handling 