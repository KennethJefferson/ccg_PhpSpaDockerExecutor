# PHP SPA Docker Executor - Dockerfile
# Multi-stage build for optimized production image
#
# This Dockerfile creates a containerized PHP application
# using the official PHP CLI image with Composer for dependency management.

# =============================================================================
# Stage 1: Build stage with Composer
# =============================================================================
FROM php:8.1-cli AS builder

# Set working directory
WORKDIR /app

# Install Composer from official image
# This is the easiest way to get Composer into the PHP container
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files first for better caching
COPY composer.json composer.lock* ./

# Install dependencies (production only)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Copy application source code
COPY . .

# =============================================================================
# Stage 2: Production stage
# =============================================================================
FROM php:8.1-cli

# Labels for image metadata
LABEL maintainer="DevOps Engineer <devops@example.com>"
LABEL description="PHP SPA with GitLab CI/CD Docker Executor"
LABEL version="1.0.0"

# Set working directory
WORKDIR /app

# Install required PHP extensions (if needed)
# RUN docker-php-ext-install pdo pdo_mysql

# Copy Composer from builder stage
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application from builder stage
COPY --from=builder /app /app

# Create non-root user for security
RUN useradd -m -s /bin/bash appuser && \
    chown -R appuser:appuser /app

# Switch to non-root user
USER appuser

# Expose the default PHP built-in server port
EXPOSE 8000

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost:8000/ || exit 1

# Start the PHP built-in server
# Using 0.0.0.0 to accept connections from any interface
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
