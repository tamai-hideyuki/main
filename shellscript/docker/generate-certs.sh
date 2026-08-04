#!/usr/bin/env bash
#
# nginx 用の自己署名証明書（オレオレ認証局 + サーバー証明書）を生成する。
#
# 秘密鍵はリポジトリに含めない方針のため、クローン直後や証明書の期限切れ時に
# このスクリプトを実行して docker/nginx/ssl/ を用意する。
# docker compose build より先に実行すること（Dockerfile が証明書を COPY するため）。
#
#   使い方:
#     ./shellscript/docker/generate-certs.sh                  # localhost + LAN IP を自動検出
#     ./shellscript/docker/generate-certs.sh 192.168.2.177    # 追加のIP/ホスト名を明示指定
#
set -euo pipefail

REPO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
SSL_DIR="${REPO_ROOT}/docker/nginx/ssl"
SUBJECT_BASE="/C=JP/ST=Tokyo/L=Tokyo/O=Techtinic/OU=Development"
DAYS=3650

mkdir -p "${SSL_DIR}"

# --- SAN（Subject Alternative Name）の組み立て -------------------------------
# ブラウザは CN を見ずに SAN でホスト名を検証するため、アクセスに使う名前は
# すべてここに含める必要がある。
dns_names=(localhost techtinic)
ip_addrs=(127.0.0.1)

# LAN IP を自動検出（スマホ実機から HTTPS でアクセスする用途）
for iface in en0 en1 en2; do
  ip="$(ipconfig getifaddr "${iface}" 2>/dev/null || true)"
  [ -n "${ip}" ] && ip_addrs+=("${ip}")
done

# 引数で渡された追加のホスト名 / IP を振り分ける
for arg in "$@"; do
  if [[ "${arg}" =~ ^[0-9]+\.[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
    ip_addrs+=("${arg}")
  else
    dns_names+=("${arg}")
  fi
done

san=""
i=1; for d in $(printf '%s\n' "${dns_names[@]}" | sort -u); do san+="DNS.${i} = ${d}"$'\n'; i=$((i+1)); done
i=1; for a in $(printf '%s\n' "${ip_addrs[@]}"  | sort -u); do san+="IP.${i} = ${a}"$'\n';  i=$((i+1)); done

cnf="$(mktemp)"
trap 'rm -f "${cnf}"' EXIT
cat > "${cnf}" <<EOF
[req]
distinguished_name = dn
req_extensions     = v3_req
prompt             = no

# -config 指定時は -subj より [dn] が優先されるため、DN はここで完結させる
[dn]
C  = JP
ST = Tokyo
L  = Tokyo
O  = Techtinic
OU = Development
CN = localhost

[v3_req]
basicConstraints = CA:FALSE
keyUsage         = digitalSignature, keyEncipherment
extendedKeyUsage = serverAuth
subjectAltName   = @alt_names

[alt_names]
${san}
EOF

# --- 認証局（CA） ------------------------------------------------------------
echo "==> CA の鍵と証明書を生成"
openssl genrsa -out "${SSL_DIR}/ca-key.pem" 2048 2>/dev/null
openssl req -new -x509 -sha256 -days "${DAYS}" \
  -key  "${SSL_DIR}/ca-key.pem" \
  -out  "${SSL_DIR}/ca-cert.pem" \
  -subj "${SUBJECT_BASE}/CN=Techtinic Local CA"

# --- サーバー証明書 ----------------------------------------------------------
echo "==> サーバーの鍵と CSR を生成"
openssl genrsa -out "${SSL_DIR}/server-key.pem" 2048 2>/dev/null
openssl req -new -sha256 \
  -key    "${SSL_DIR}/server-key.pem" \
  -out    "${SSL_DIR}/server.csr" \
  -config "${cnf}"

echo "==> CA でサーバー証明書に署名"
openssl x509 -req -sha256 -days "${DAYS}" \
  -in      "${SSL_DIR}/server.csr" \
  -CA      "${SSL_DIR}/ca-cert.pem" \
  -CAkey   "${SSL_DIR}/ca-key.pem" \
  -CAcreateserial \
  -out     "${SSL_DIR}/server-cert.pem" \
  -extfile "${cnf}" -extensions v3_req

chmod 600 "${SSL_DIR}"/*-key.pem

echo
echo "==> 生成完了: ${SSL_DIR}"
openssl x509 -in "${SSL_DIR}/server-cert.pem" -noout -subject -dates
openssl x509 -in "${SSL_DIR}/server-cert.pem" -noout -text \
  | grep -A1 "Subject Alternative Name" | tail -1 | sed 's/^ */  SAN: /'
echo
echo "次の手順: docker compose build web && docker compose up -d"
