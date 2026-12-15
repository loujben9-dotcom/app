# Deploy SaverTrail on Railway

This repository contains a WordPress block theme, not a complete WordPress
installation. The root `Dockerfile` packages the theme with the official
WordPress Apache image. A Railway MySQL service and persistent uploads storage
are required to run the restored site.

## 1. Connect the database

Add a Railway MySQL service to the same project and environment as the `app`
service. On the `app` service, add these variables using Railway references to
the database service's private variables (replace `MySQL` if the service has a
different name):

```text
WORDPRESS_DB_HOST=${{MySQL.MYSQLHOST}}:${{MySQL.MYSQLPORT}}
WORDPRESS_DB_NAME=${{MySQL.MYSQLDATABASE}}
WORDPRESS_DB_USER=${{MySQL.MYSQLUSER}}
WORDPRESS_DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
WORDPRESS_TABLE_PREFIX=wp_
```

Do not set a public TCP proxy for the database. Keep database credentials in
Railway variables; never commit them to this repository.

## 2. Persist uploads

Attach a new Railway volume to the `app` service at:

```text
/var/www/html/wp-content/uploads
```

The application image contains the theme, but not the private database dump or
the media archive. Transfer the verified SQL dump and uploads archive into the
new Railway resources using a secure, private migration method. Import the SQL
only into a newly provisioned, empty Railway database. Extract uploads into the
mounted uploads volume, preserving the year/month directory structure. Do not
upload either archive to GitHub.

Restore installed plugins separately if required; their source files are not
bundled in this theme image.

## 3. Configure the public site URL

After generating the Railway domain, set an app variable:

```text
WORDPRESS_HOME=https://${{RAILWAY_PUBLIC_DOMAIN}}
```

Set `WORDPRESS_CONFIG_EXTRA` to:

```php
if (getenv('WORDPRESS_HOME')) {
    define('WP_HOME', getenv('WORDPRESS_HOME'));
    define('WP_SITEURL', getenv('WORDPRESS_HOME'));
}
define('DISALLOW_FILE_EDIT', true);
```

These constants override the restored `home` and `siteurl` options at runtime;
they do not rewrite post GUIDs. Keep the restored `blog_public=0` value until
the site is reviewed and launch indexing is explicitly approved.

## 4. Build and expose WordPress

Railway should detect the root `Dockerfile`. The image's entrypoint makes Apache
listen on Railway's numeric `PORT` value (defaulting to port 80 for local
Docker). Generate a Railway domain for the `app` service after its database
variables and persistent uploads volume are configured. Do not expose the
database service.

## 5. Verify before launch

- Confirm the deployment uses the Dockerfile and reaches a healthy state.
- Confirm the database contains all expected `wp_` tables.
- Verify the active theme directory exists and the theme is selected.
- Verify uploaded media and installed plugin files are present.
- Test the homepage, admin login, representative pages and posts, images, and
  pretty permalinks.
- Check that visible links use the Railway site URL, not a local address.
- Keep search indexing disabled until the owner explicitly approves launch.
