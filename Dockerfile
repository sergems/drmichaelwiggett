FROM php:8.3-cli-alpine
WORKDIR /var/www/html
COPY . .
ENV PORT=3000
EXPOSE 3000
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-3000} -t public"]
