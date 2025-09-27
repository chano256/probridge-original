FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    nginx \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    redis-tools \
    default-mysql-client \
    wget \
    libpq-dev \
    nano \
    wget \
    systemd \
    sudo \
    iputils-ping \
    mariadb-client \
    mariadb-server

# Install PHP extensions and pdo_mysql
RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# # Install Node.js and npm
# RUN curl -sL https://deb.nodesource.com/setup_16.x | bash - \
#     && apt-get install -y nodejs

# Configure Nginx
COPY nginx.conf  /etc/nginx/conf.d/default.conf
RUN rm -rf /etc/nginx/sites-enabled/*
RUN chmod -R 777 /usr/share/nginx/html

# Copy application files to folders
COPY . /var/www/html

# Set working directory
WORKDIR /var/www/html
RUN mkdir -p storage/framework storage/logs && \
    cd  storage/framework && mkdir -p sessions views cache data

RUN chown -Rv $USER:www-data storage && \
    chown -Rv $USER:www-data bootstrap/cache && \
    chmod -Rv 777 storage bootstrap/cache && \
    #enter github auth token for composer packages
    composer config --global --auth github-oauth.github.com ${GITHUB_TOKEN}
   

RUN git config --global --add safe.directory /var/www/html

# Install application dependencies
RUN composer install
# RUN npm install

# Expose ports
EXPOSE 80

# Initialize MySQL and start it on container startup
# RUN service mysql start 
# RUN mysql -e "CREATE DATABASE IF NOT EXISTS probridge;" -uroot -p${MYSQL_ROOT_PASSWORD}

# Add startup script
COPY start.sh /start.sh
RUN chmod +x /start.sh

# Modifies start script
CMD ["/start.sh"]