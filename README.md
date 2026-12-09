# Omeka S CLI

A command line interface for Omeka S

## Requirements

- PHP >= 7.4

## Quick start

1. Download `omekasc.phar` from the
   [latest release](https://github.com/biblibre/omekasc/releases/latest)
   into a directory that is in your `$PATH` and make it executable

   ```
   mkdir -p ~/.local/bin
   wget -O ~/.local/bin/omekasc https://github.com/biblibre/omekasc/releases/download/v0.8.1/omekasc.phar
   chmod +x ~/.local/bin/omekasc
   ```

2. Go to Omeka S directory

   ```
   cd /path/to/omeka
   ```

3. Use it

   ```
   # List all commands
   omekasc list

   # Get help about a command
   omekasc help settings:get
   ```

## Available commands

```
help                Displays help for a command
list                Lists commands
upgrade             Run OmekaS upgrade
db:migrate          Run pending database migrations
module:activate     Activate a module
module:deactivate   Deactivate a module
module:install      Install a module
module:status       Show the state of one or all modules
module:uninstall    Uninstall a module
module:update       Update a module
module:upgrade      Upgrade a module
scaffold:module     Generates files for a new module
settings:get        List Omeka S settings
settings:set        Define Omeka S settings
user:set-password   Set a new password
```

## License

GNU General Public License v3.0 or later
