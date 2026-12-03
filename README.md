# projetSecuWeb — TP Final Sécurité Web

Audit et sécurisation d'une application web Symfony volontairement vulnérable.

## Contenu
- `Vuln_PHP/` : application Symfony (base vulnérable, puis patchée).
- Rapport d'audit : PoC des vulnérabilités + remédiations + contre-audit.

## Lancer l'application (depuis `Vuln_PHP/`)
```bash
docker compose build
docker compose up -d
docker compose exec -it vulnerable-symfony-php bash
# dans le conteneur :
composer require --dev doctrine/doctrine-fixtures-bundle && \
composer install && \
php bin/console d:d:c && php bin/console d:s:u --force && \
php bin/console d:f:l && npm i && npm run dev
# puis http://localhost/
```

## Auteur
TOURNIER Gabin — M2 Ingénierie du Web — 2026/2027
