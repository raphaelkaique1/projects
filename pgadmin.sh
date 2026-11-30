#!/bin/bash

# Install the signing key and the repository
curl -fsS https://www.pgadmin.org/static/packages_pgadmin_org.pub | sudo gpg --dearmor --yes -o /etc/apt/keyrings/packages-pgadmin-org.gpg
sudo tee /etc/apt/sources.list.d/pgadmin4.sources > /dev/null <<EOF
Types: deb
URIs: https://ftp.postgresql.org/pub/pgadmin/pgadmin4/apt/$(. /etc/os-release && echo ${UBUNTU_CODENAME:-$VERSION_CODENAME})
Suites: pgadmin4
Components: main
Signed-By: /etc/apt/keyrings/packages-pgadmin-org.gpg
EOF
sudo rm -f /etc/apt/sources.list.d/pgadmin4.list  # left by older instructions
sudo apt update

sudo apt install pgadmin4          # desktop and web
sudo apt install pgadmin4-desktop  # desktop only
sudo apt install pgadmin4-web      # web only
