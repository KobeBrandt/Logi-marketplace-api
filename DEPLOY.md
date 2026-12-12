# Deploying to logiplugin.com

Production runs on an OVHcloud VPS with Docker, using `docker-compose.prod.yml`:

- **app**: PHP/Apache with the code baked into the image (no database, file cache)

HTTPS is handled by a **shared Caddy reverse proxy** that is not part of this repo. It serves several sites on the VPS, so it runs as its own Compose project in `/home/ubuntu/caddy`. It joins this project's network (`logiplugin_default`) to reach the app as `app:80`, gets and renews certificates for `logiplugin.com` automatically, and redirects `www.logiplugin.com` to it. See [Reverse proxy](#reverse-proxy) below.

The regular `docker-compose.yml` is for local development only.

## One-time setup

1. **DNS**: at your domain registrar, create these records pointing to the VPS IP:
   - `A` record for `logiplugin.com` → VPS IPv4
   - `A` record for `www.logiplugin.com` → VPS IPv4
   - (optional) matching `AAAA` records if the VPS has IPv6

   Make sure the records resolve (`dig +short logiplugin.com`) before starting Caddy, otherwise certificate issuance fails.

2. **Firewall**: allow ports 22, 80 and 443 (TCP, plus 443/UDP for HTTP/3), both in `ufw` (if enabled) and in the OVHcloud network firewall (if enabled).

3. **Docker**: install Docker Engine + the compose plugin (https://docs.docker.com/engine/install/).

4. **GitHub access**: the VPS reads the repo with a deploy key (read-only, limited to this one repo). On the VPS, as the user that runs deploys:
   ```bash
   ssh-keygen -t ed25519 -C "logiplugin-vps" -f ~/.ssh/logiplugin_deploy -N ""
   cat ~/.ssh/logiplugin_deploy.pub
   ```
   On GitHub, open the repo's **Settings → Deploy keys → Add deploy key**, paste the public key and leave **Allow write access** unchecked. Then tell SSH to use that key for GitHub:
   ```bash
   cat >> ~/.ssh/config <<'EOF'
   Host github.com
       User git
       IdentityFile ~/.ssh/logiplugin_deploy
       IdentitiesOnly yes
   EOF
   chmod 600 ~/.ssh/config
   ssh -T git@github.com   # should greet you with "successfully authenticated"
   ```

5. **Code and config**:
   ```bash
   sudo mkdir -p /opt/logiplugin && sudo chown "$USER": /opt/logiplugin
   git clone git@github.com:KobeBrandt/Logi-marketplace-api.git /opt/logiplugin
   cd /opt/logiplugin
   cp .env.production.example .env.production
   echo "APP_KEY=base64:$(openssl rand -base64 32)"   # paste into .env.production
   ```

6. **Start**:
   ```bash
   docker compose -f docker-compose.prod.yml up -d --build
   ```
   This creates the `logiplugin_default` network. Start the app before the reverse proxy, since the proxy joins that network.

7. **Reverse proxy**: set up the shared Caddy as described in [Reverse proxy](#reverse-proxy).

## Reverse proxy

Caddy lives in `/home/ubuntu/caddy` with its own `docker-compose.yml` and `Caddyfile`. The parts that matter for this app:

```yaml
services:
  caddy:
    image: caddy:2
    container_name: caddy
    restart: unless-stopped
    ports: ["80:80", "443:443", "443:443/udp"]
    volumes:
      - "./Caddyfile:/etc/caddy/Caddyfile:ro"
      - "caddy-data:/data"      # TLS certificates; keep this volume
      - "caddy-config:/config"
    networks:
      logiplugin:
      edge:
        gw_priority: 1          # published ports go through this network
    logging:                    # the privacy policy promises at most 30 MB of logs
      driver: json-file
      options:
        max-size: 10m
        max-file: "3"

networks:
  edge:
    enable_ipv6: true
  logiplugin:
    name: logiplugin_default
    external: true

volumes:
  caddy-data:
    name: logiplugin_caddy-data
    external: true
  caddy-config:
    name: logiplugin_caddy-config
    external: true
```

The `edge` network is only for Caddy. Without IPv6 on it, every IPv6 visitor seems to come from the Docker gateway, and they all share one API rate limit.

The volume names are left over from when Caddy was part of this project. They are reused so the existing certificates are kept. On a fresh server, create them first with `docker volume create`.

The site block for this app in the `Caddyfile`:

```caddyfile
logiplugin.com {
	encode zstd gzip
	header {
		Strict-Transport-Security "max-age=31536000"
		X-Content-Type-Options "nosniff"
		Referrer-Policy "same-origin"
		# Pages only use their own inline styles and scripts, and files and API calls from this site.
		Content-Security-Policy "default-src 'none'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; font-src 'self'; img-src 'self' data:; connect-src 'self'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'"
	}
	reverse_proxy app:80
}

www.logiplugin.com {
	redir https://logiplugin.com{uri} permanent
}
```

After editing the `Caddyfile`, reload without downtime:

```bash
sudo docker exec caddy caddy reload --config /etc/caddy/Caddyfile
```

`deploy.sh` does not update Caddy. To pull a newer Caddy image:

```bash
cd /home/ubuntu/caddy && sudo docker compose pull && sudo docker compose up -d
```

## Deploying updates

```bash
cd /opt/logiplugin && ./deploy.sh
```

This pulls the latest code, rebuilds the image and restarts the containers. Config, route and view caches are rebuilt when the container starts.

## Useful commands

```bash
docker compose -f docker-compose.prod.yml logs -f app     # application logs
sudo docker logs -f caddy                                  # certificate / proxy logs
docker compose -f docker-compose.prod.yml exec app php artisan cache:clear
```
