# wpmu-plugins-environment-marker

1. Add variable in your wp-config.php
```php
1. define('WP_ENV', 'local');
```

2. Allowed variable values

- local : #2e7d32 (vert)
- staging: #1565c0 (blue)
- preprod: #ef6c00 (orange)
- prod: #AB1109 (red)

3. Troubleshooting
Need to use a file loader, because Wordpress read only php file in mu-plugins directory, so here is an exemple
```php
// Add new mu-plugin with duplicated line as below
require WPMU_PLUGIN_DIR . '/environment-marker/environment.php';

```