# Usando a imagem oficial do PHP com as dependências necessárias para o Laravel
FROM php:8.2-fpm

# Definir o diretório de trabalho dentro do container
WORKDIR /var/www

# Instalar dependências do sistema necessárias para o Laravel
RUN apt-get update && apt-get install -y \
    git \                       
    curl \                      
    libzip-dev \               
    zip \                
    unzip \                     
    libonig-dev \             
    libxml2-dev \              
    libpng-dev \               
    libjpeg-dev \               
    libfreetype6-dev \          
    && docker-php-ext-configure zip \   
    && docker-php-ext-install pdo_mysql zip mbstring exif pcntl bcmath gd

# Instalar o Composer (gerenciador de dependências PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar o conteúdo do diretório atual para o diretório de trabalho no container
COPY . /var/www

# Instalar as dependências PHP do Laravel, incluindo as dependências de desenvolvimento
RUN composer install --no-autoloader --dev --optimize-autoloader

# Copiar o arquivo .env (variáveis de ambiente) para o container
COPY .env .env

# Ajustar as permissões dos diretórios importantes para o Laravel
# Garantir que o usuário www-data tenha permissão para escrever no diretório de storage, bootstrap/cache e vendor
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache /var/www/vendor

# Expor a porta 8000, que é a porta padrão para o PHP-FPM
EXPOSE 8000

# Comando para iniciar o PHP-FPM (o servidor de backend do Laravel)
CMD ["php-fpm"]
