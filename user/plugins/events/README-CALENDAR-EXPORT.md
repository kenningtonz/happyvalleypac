# Calendar Export Functionality

This plugin now includes calendar export functionality that allows users to add events to their personal calendars.

## Features

- **Google Calendar Integration**: Direct link to add events to Google Calendar
- **Apple Calendar Integration**: ICS file generation for Apple Calendar
- **ICS File Download**: Download ICS files for any calendar application
- **Configurable**: Enable/disable individual calendar types
- **Responsive Design**: Mobile-friendly button layouts
- **Multiple Styles**: Modern, Classic, and Minimal button styles

## Configuration

The calendar export functionality can be configured in the admin panel under **Plugins > Events > Calendar Export**:

- **Enable Calendar Export**: Master toggle for the feature
- **Show Google Calendar Button**: Display Google Calendar integration
- **Show Apple Calendar Button**: Display Apple Calendar integration  
- **Show ICS Download Button**: Display ICS file download
- **Button Style**: Choose between Modern, Classic, or Minimal styles

## How It Works

1. **Event Detection**: The plugin automatically detects events with start dates
2. **Button Generation**: Calendar export buttons are generated for each event
3. **Calendar Integration**: 
   - Google Calendar: Opens Google Calendar with pre-filled event details
   - Apple Calendar: Generates ICS data URL for direct import
   - ICS Download: Creates downloadable ICS file

## Event Data Used

The plugin uses the following event information:
- Event title
- Start date/time
- End date/time (if specified)
- Event description/summary
- Event location

## Templates

Calendar export buttons are automatically added to:
- Event listing pages (`eventas.html.twig`)
- Individual event pages (`event.html.twig`)
- Calendar view (`calendar.html.twig`)
- Event items (`event_item.html.twig`)
- Calendar event items (`event_calendar_item.html.twig`)

## CSS Classes

The plugin adds the following CSS classes for styling:
- `.calendar-export-buttons` - Container for all buttons
- `.calendar-export-btn` - Individual button styling
- `.google-calendar` - Google Calendar specific styling
- `.apple-calendar` - Apple Calendar specific styling
- `.ics-download` - ICS download specific styling

## Button Styles

### Modern (Default)
- Rounded corners
- Color-coded buttons
- Hover effects with shadows

### Classic
- Square corners
- Bold text
- Uppercase styling

### Minimal
- Transparent backgrounds
- Border-only design
- Subtle hover effects

## Browser Compatibility

- **Google Calendar**: Works in all modern browsers
- **Apple Calendar**: Best on macOS/iOS devices
- **ICS Download**: Compatible with all calendar applications

## Troubleshooting

If calendar export buttons don't appear:
1. Check that calendar export is enabled in plugin settings
2. Verify events have start dates
3. Clear Grav cache
4. Check browser console for JavaScript errors

## Customization

You can customize the appearance by modifying the CSS in `assets/events-modern.css` or by overriding the styles in your theme.

## Support

For issues or questions about the calendar export functionality, please check the plugin's main documentation or create an issue on the plugin's GitHub repository. 