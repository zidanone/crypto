FROM richarvey/php-nginx-docker:latest

# Set the working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set environment variables for Render
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV WEBROOT=/var/www/html/public
ENV PHP_ERRORS_STDERR=1

# Expose port 80
EXPOSE 80

# Run optimization commands
RUN php artisan optimize
