# WC Slip Checker

Verify Thai bank transfer slips directly in WooCommerce admin using [SlipOK](https://slipok.com) API.

![WordPress](https://img.shields.io/badge/WordPress-5.8+-blue)
![WooCommerce](https://img.shields.io/badge/WooCommerce-5.0+-purple)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4)
![License](https://img.shields.io/badge/license-GPL--2.0-green)

## Features

- Scan QR codes from slip images
- Verify transfer amount matches order total
- Display sender name, bank, and timestamp
- Supports both legacy and HPOS order pages
- Secure API key storage via WordPress options

## Requirements

- WordPress 5.8+
- WooCommerce 5.0+
- PHP 7.4+
- [SlipOK](https://slipok.com) API account

## Installation

1. Download and extract to `/wp-content/plugins/wc-slip-checker/`
2. Activate the plugin
3. Go to **WooCommerce → Slip Checker**
4. Enter your SlipOK Branch ID and API Key

## Usage

1. Open any WooCommerce order
2. Find the slip image section
3. Click **"Verify Slip"** button
4. View verification results

## Screenshots

### Settings Page
Configure your SlipOK API credentials.

### Order Verification
Verify slips directly from the order edit screen.

## Development

```bash
# Clone the repo
git clone https://github.com/yourusername/wc-slip-checker.git

# Install in WordPress plugins directory
ln -s /path/to/wc-slip-checker /path/to/wordpress/wp-content/plugins/
```

## Security

- API keys stored securely in WordPress options
- AJAX requests protected with nonce verification
- Capability checks for admin actions
- Input sanitization on all user data

## License

GPL v2 or later
