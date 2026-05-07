FROM ubuntu:22.04

ENV DEBIAN_FRONTEND=noninteractive

# Cài đặt PHP và MariaDB
RUN apt-get update && apt-get install -y \
    php-cli \
    php-mysql \
    php-mbstring \
    php-pdo \
    mariadb-server \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Cấu hình quyền cho user mặc định của Hugging Face (uid 1000)
RUN mkdir -p /var/run/mysqld /var/log/mysql /app && \
    chmod -R 777 /var/lib/mysql /var/run/mysqld /var/log/mysql /app /etc/mysql

COPY . /app
WORKDIR /app

RUN chmod +x run.sh
RUN chmod -R 777 /app

EXPOSE 7860

CMD ["./run.sh"]
