# Project Index: XtreamUI Direct

**Generated:** 2026-01-23
**Type:** WHMCS Module (Server + Addon)
**Language:** PHP 7.4+
**License:** MIT

## Overview

A WHMCS server module for direct integration with XtreamUI/Xtream Codes IPTV panels. Drop-in replacement for the Fancy Reseller module that connects directly to XtreamUI panels instead of using a proxy API.

## Project Structure

```
xtreamui_direct/
├── servers/xtreamui_direct/      # Server module (→ /modules/servers/)
│   ├── xtreamui_direct.php       # Main module: WHMCS hooks & config
│   ├── lib/api.php               # XtreamUIAPI class: panel communication
│   └── templates/                # Client area templates (Smarty .tpl)
│       ├── overview.tpl          # Service overview + credentials
│       ├── manage.tpl            # Edit credentials form
│       ├── watch.tpl             # Video player (Clappr)
│       ├── error.tpl             # Error display
│       ├── css/                  # Stylesheets
│       ├── js/                   # JavaScript
│       └── vendor/               # Bootstrap, FontAwesome, etc.
├── addons/xtreamui_direct/       # Addon module (→ /modules/addons/)
│   ├── xtreamui_direct.php       # Config, activate, deactivate, output
│   └── hooks.php                 # Event hooks (placeholder)
├── sync.sh                       # Dev script: sync from WHMCS install
└── README.md                     # Full documentation
```

## Core Components

### Server Module (`servers/xtreamui_direct/xtreamui_direct.php`)

**WHMCS Provisioning Functions:**
| Function | Purpose |
|----------|---------|
| `xtreamui_direct_CreateAccount` | Create user in XtreamUI panel |
| `xtreamui_direct_SuspendAccount` | Disable user access |
| `xtreamui_direct_UnsuspendAccount` | Re-enable user access |
| `xtreamui_direct_TerminateAccount` | Delete user from panel |
| `xtreamui_direct_Renew` | Extend subscription with package |
| `xtreamui_direct_ChangePackage` | Update user package |
| `xtreamui_direct_TestConnection` | Verify panel connectivity |
| `xtreamui_direct_ClientArea` | Client area display + edit handling |

**Config Options (fancy_reseller compatible):**
- `configoption1-2`: Panel credentials
- `configoption3`: Panel URL
- `configoption4`: Customer portal URL
- `configoption5`: Package ID (one-time)
- `configoption6-7`: MAG/Trial flags
- `configoption9-12`: Billing cycle packages (Monthly/Quarterly/Semi-Annual/Annual)

### API Class (`servers/xtreamui_direct/lib/api.php`)

**Class:** `XtreamUIAPI`

**Key Methods:**
| Method | Purpose |
|--------|---------|
| `login()` | Session-based auth via cURL cookies |
| `createUser($data)` | POST to user_reseller.php |
| `renewUser($data)` | Extend subscription |
| `disableUser/enableUser` | Suspend/unsuspend |
| `deleteUser($data)` | Remove from panel |
| `getUserInfo($data)` | Fetch user details |
| `findUserByNotes($notes)` | Find by WHMCS:{serviceid} |
| `findUserFullData($notes)` | Get credentials from DataTables |
| `getPackages()` | Scrape package dropdown |
| `getDashboard()` | API call for credits/status |

**User Identification:** Users tracked by `reseller_notes` field containing `WHMCS:{serviceid}`

### Addon Module (`addons/xtreamui_direct/xtreamui_direct.php`)

**Settings:**
- `limit`: Limit to 1 active product per customer
- `allow_edit`: Let users edit credentials in client area
- `enable_player`: Show video player (requires HLS)

**Email Templates (created on activation):**
- "XtreamUI Direct M3U Email" - M3U playlist + credentials
- "XtreamUI Direct MAG Email" - MAG device welcome

## Client Area Features

1. **Credentials Display** - Username, password, M3U links
2. **Line Type Selector** - Multiple M3U/playlist formats (M3U, GigaBlue, Enigma, etc.)
3. **MAG Support** - MAC address + portal URL display
4. **Video Player** - Clappr-based HLS player with Chromecast support
5. **Edit Form** - Change credentials or MAC address

## Key Dependencies

- WHMCS 8.0+
- PHP 7.4+ with cURL
- XtreamUI panel with reseller access
- Clappr.js (CDN) for video player

## Quick Reference

**Installation:**
1. Copy `servers/xtreamui_direct/` → `/modules/servers/`
2. Copy `addons/xtreamui_direct/` → `/modules/addons/`
3. Activate addon in Setup > Addon Modules

**Migration from fancy_reseller:**
- Change module name on products - config options preserved

**Troubleshooting:**
- Panel URL must include protocol, port, and trailing slash
- Users identified by `reseller_notes` = `WHMCS:{serviceid}`
- Save product first to load package dropdowns

## File Metrics

| Category | Count |
|----------|-------|
| PHP Files | 7 |
| Templates | 4 |
| Total LOC | ~1,500 |
