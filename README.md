# My Secure Plugin

A minimal, secure WordPress plugin demonstrating:
- Options page via Settings API  
- Safe shortcode `[msp_message]`  
- Sanitization + Escaping best practices

## Usage
1. Go to **Settings → MSP Settings**
2. Add your message.
3. Use `[msp_message]` in any post or page.

## Security
- No direct access (`if !defined('ABSPATH') exit;`)
- Sanitized input (`sanitize_text_field`)
- Escaped output (`esc_html`)
- Capability checks (`manage_options`)
- Nonces via `settings_fields()`

## License
GPL-2.0-or-later
