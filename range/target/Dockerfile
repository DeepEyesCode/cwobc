# ============================================================================
# Operator Training Range (OTR) - target container
# Debian bookworm-slim LAMP stack. Native multi-arch: builds for arm64 on
# Apple Silicon and amd64 on Intel with NO emulation.
# ============================================================================

# ---- Stage 1: compile the privilege-escalation helper for the NATIVE arch ----
FROM debian:bookworm-slim AS build
RUN apt-get update \
 && apt-get install -y --no-install-recommends gcc libc6-dev \
 && rm -rf /var/lib/apt/lists/*
COPY src/suid-helper.c /tmp/suid-helper.c
RUN gcc /tmp/suid-helper.c -o /tmp/suid-helper

# ---- Stage 2: runtime ----
FROM debian:bookworm-slim
ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      apache2 libapache2-mod-php php-mysql \
      mariadb-server mariadb-client \
      curl ca-certificates \
 && rm -rf /var/lib/apt/lists/* /var/cache/apt

# DB init script + configs. otr.cnf scopes secure-file-priv to a directory, and
# MariaDB refuses to start if that directory is missing - Debian does not ship it.
COPY ./conf/db.sql /docker-entrypoint-initdb.d/db.sql
COPY ./conf/my.cnf /etc/mysql/conf.d/otr.cnf
RUN mkdir -p /var/lib/mysql-files && chown mysql:mysql /var/lib/mysql-files

# Second Apache vhost on 8080 (administrator panel)
COPY ./conf/apache-config.conf /etc/apache2/sites-available/000-default-8080.conf
RUN a2ensite 000-default-8080.conf

# Web roots. `adminhost/` is the :8080 vhost; the panel itself lives one level
# down at adminhost/administrator/ because that is its URL path.
COPY bookstore/  /var/www/html/
# The apache2 package ships a default /var/www/html/index.html ("Apache2 Debian
# Default Page"). DirectoryIndex prefers index.html over index.php, so without
# this the bookstore's index.php never serves at / - students (and recon)
# would just see "It works!". Remove it so index.php is served.
RUN rm -f /var/www/html/index.html
COPY adminhost/  /var/www/administrator

# Force the web roots world-readable regardless of the host file modes. Files
# copied from the repo can carry restrictive perms (e.g. 600 from iCloud/Git on
# some setups); Apache's www-data user must be able to read and traverse them.
RUN chmod -R a+rX /var/www/html /var/www/administrator

WORKDIR /var/www/administrator/

# Flag files (placeholders, filled at runtime from env)
RUN mkdir /flag
COPY ./flags/user.txt /flag/user.txt
COPY ./flags/root.txt /flag/root.txt
# The user flag is the Objective-5 loot: www-data reads it via the web shell.
# (root.txt is locked to root at runtime by start.sh.)
RUN chmod 0644 /flag/user.txt

# SUID privilege-escalation helper, compiled natively in stage 1
COPY --from=build /tmp/suid-helper /bin/bahs
RUN chmod 4755 /bin/bahs

# Writable upload dir (unrestricted upload vuln target)
RUN chown -R www-data:www-data /var/www/administrator/administrator/uploads/ \
 && chmod -R 755 /var/www/administrator/administrator/uploads/

COPY ./start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 80 8080
CMD ["/start.sh"]
