# Use the official lightweight PHP image
FROM php:8.2-cli

# Set the working directory inside the container to /app
WORKDIR /app

# Install wget (if not already present in the image) and download the files from GitHub
RUN apt-get update && apt-get install -y wget && rm -rf /var/lib/apt/lists/* \
    && wget -O get-ram.php https://raw.githubusercontent.com/jjjm03299-wq/friendly-system/refs/heads/main/get-ram.php \
    && wget -O index.php https://raw.githubusercontent.com/jjjm03299-wq/friendly-system/refs/heads/main/index.php

# Expose port 5900 for the PHP development server
EXPOSE 5900

# Start the PHP development server binding to all network interfaces on port 5900
CMD ["php", "-S", "0.0.0.0:5900"]
