FROM php:8.3-cli-alpine

WORKDIR /app

# Copy only what the app needs to run.
COPY index.php ./
COPY characters/ ./characters/
COPY game/ ./game/
COPY exceptions/ ./exceptions/

# Run as a non-root user.
RUN addgroup -S pokephp && adduser -S pokephp -G pokephp
USER pokephp

ENTRYPOINT ["php", "index.php"]