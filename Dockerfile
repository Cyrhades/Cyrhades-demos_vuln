FROM php:8.3-apache

# ─── Modules PHP ───────────────────────────────────────────────
# Ajoute ici les extensions dont tu as besoin.
# Exemple : RUN docker-php-ext-install pdo_mysql mysqli gd
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# ─── Modules Apache ───────────────────────────────────────────
RUN a2enmod rewrite headers

# ─── Configuration Apache ─────────────────────────────────────
# AllowOverride All pour que les .htaccess fonctionnent si besoin
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' \
    /etc/apache2/apache2.conf

# ─── Répertoire de travail ────────────────────────────────────
WORKDIR /var/www/html

# ─── Copie du code source ────────────────────────────────────
COPY . /var/www/html/

# ─── Permissions ──────────────────────────────────────────────
# www-data doit pouvoir écrire dans les dossiers de données (ex: SQLite)
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80
