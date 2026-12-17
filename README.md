# Sitio Web Profesional — Juana Libertad Montes Gómez

Sitio web personal y portafolio de trayectoria construido para **Nginx + PHP 8.5-FPM**, generado a partir del currículum vitae.

## Estructura del proyecto

```text
sitio-juana-libertad/
├── data/
│   └── cv.php                 # Datos estructurados del CV (fácil de editar)
├── nginx/
│   └── site.conf              # VirtualHost de Nginx configurado para PHP 8.5-FPM
├── public/                    # DocumentRoot público de Nginx
│   ├── index.php              # Página principal
│   ├── contact.php            # Endpoint POST con CSRF, honeypot y rate-limit
│   ├── assets/
│   │   ├── css/styles.css     # Hoja de estilos responsiva e imprimible
│   │   ├── js/main.js         # Menú móvil, filtros de trayectoria y envío AJAX
│   │   └── img/perfil.jpg     # Fotografía extraída del PDF original
│   └── downloads/
│       └── CV-Juana-Libertad-Montes-Gomez.pdf
├── src/
│   └── ViewHelper.php         # Helpers de escape XSS, CSRF y JSON-LD (Schema.org)
└── storage/                   # Registro de mensajes recibidos (messages.jsonl)
```

## Despliegue en Ubuntu Server (Nginx + PHP 8.5)

1. Copia el directorio del proyecto al servidor:
   ```bash
   sudo mkdir -p /var/www/sitio-juana-libertad
   sudo cp -r sitio-juana-libertad/* /var/www/sitio-juana-libertad/
   ```

2. Asigna permisos (asegurando escritura para `www-data` en `storage/`):
   ```bash
   sudo chown -R www-data:www-data /var/www/sitio-juana-libertad
   sudo chmod -R 755 /var/www/sitio-juana-libertad
   sudo chmod -R 775 /var/www/sitio-juana-libertad/storage
   ```

3. Configura el sitio en Nginx:
   ```bash
   sudo cp /var/www/sitio-juana-libertad/nginx/site.conf /etc/nginx/sites-available/juana-libertad.conf
   sudo nano /etc/nginx/sites-available/juana-libertad.conf   # Actualiza server_name
   sudo ln -s /etc/nginx/sites-available/juana-libertad.conf /etc/nginx/sites-enabled/
   sudo nginx -t && sudo systemctl reload nginx
   ```

4. Verifica que el socket de PHP 8.5-FPM esté activo:
   ```bash
   sudo systemctl status php8.5-fpm
   ```

5. (Recomendado) Habilita HTTPS con Certbot:
   ```bash
   sudo certbot --nginx -d tu-dominio.com -d www.tu-dominio.com
   ```

## Mantenimiento del contenido

Toda la información visible del sitio (semblanza, trayectoria, formación, diplomados, experiencia internacional, competencias y datos de contacto) está centralizada en `data/cv.php`. Para actualizar cualquier dato no es necesario modificar el HTML.
