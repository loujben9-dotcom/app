FROM wordpress:php8.3-apache

RUN if a2query -m mpm_event >/dev/null 2>&1; then a2dismod mpm_event; fi \
    && if a2query -m mpm_worker >/dev/null 2>&1; then a2dismod mpm_worker; fi \
    && a2enmod mpm_prefork

ENV SAVERTRAIL_THEME_DIR=/usr/src/wordpress/wp-content/themes/savertrail-theme-5Zncqo0KINPshMQg

COPY --chown=www-data:www-data style.css functions.php theme.json ${SAVERTRAIL_THEME_DIR}/
COPY --chown=www-data:www-data parts/ ${SAVERTRAIL_THEME_DIR}/parts/
COPY --chown=www-data:www-data patterns/ ${SAVERTRAIL_THEME_DIR}/patterns/
COPY --chown=www-data:www-data templates/ ${SAVERTRAIL_THEME_DIR}/templates/
COPY --chown=www-data:www-data assets/ ${SAVERTRAIL_THEME_DIR}/assets/
COPY docker/railway-entrypoint.sh /usr/local/bin/savertrail-entrypoint.sh

RUN chmod 0755 /usr/local/bin/savertrail-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/savertrail-entrypoint.sh"]
CMD ["apache2-foreground"]
