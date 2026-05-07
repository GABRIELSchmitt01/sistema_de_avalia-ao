# Dockerfile para a imagem da aplicação PHP + Apache
# Base: php:8.2-apache conforme requisito.

FROM php:8.2-apache

# Comentário didático: instalamos extensões necessárias para PDO/MySQL
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libzip-dev zip git unzip \
    && docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copia o conteúdo da aplicação para o diretório padrão do Apache
COPY app/ /var/www/html/

# Ajustes de permissões (úteis em ambientes de desenvolvimento)
RUN chown -R www-data:www-data /var/www/html

# Expondo porta 80 (informativo — o mapeamento é feito no docker-compose)
EXPOSE 80

# Comando padrão do container (herdado da imagem base)
