
## セットアップ

`.env` と SSL 秘密鍵はリポジトリに含めていないため、クローン後に生成する。

```bash
# 1. 環境変数を用意（DB のユーザー名・パスワードを設定する）
cp .env.example .env

# 2. nginx 用の自己署名証明書を生成（docker build より先に実行すること）
./shellscript/docker/generate-certs.sh

# 3. 起動
docker compose build
docker compose up -d
```

スマホの実機など LAN 内の別端末から HTTPS でアクセスする場合は、その IP を
SAN に含める必要がある。スクリプトは LAN IP を自動検出するが、明示指定もできる。

```bash
./shellscript/docker/generate-certs.sh 192.168.2.177
```

## ディレクトリ構成

```
.
├── compose.yml
├── composer.json
├── docker
│        ├── nginx
│        └── php
├── python_scripts
│        └── generate_icon.py
├── README.md
├── shellscript
│        ├── docker
│        └── laravel
└── src
    ├── app
    ├── artisan
    ├── bootstrap
    ├── composer.json
    ├── composer.lock
    ├── config
    ├── database
    ├── package.json
    ├── phpunit.xml
    ├── public
    ├── README.md
    ├── resources
    ├── routes
    ├── storage
    ├── tests
    └── vite.config.js
```
