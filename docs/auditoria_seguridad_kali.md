# Guía de Auditoría de Seguridad con Kali Linux - Sanchez Pharma

Esta guía detalla los comandos y herramientas de Kali Linux para realizar una auditoría de seguridad completa en el proyecto **Sanchez Pharma** antes de subirlo a un dominio público.

## 1. Fase de Reconocimiento y Enumeración

Antes de atacar, necesitamos saber qué estamos escaneando.

### Enumeración de Servicios (Nmap)
Identifica puertos abiertos y versiones de servicios en el servidor.
```bash
# Escaneo agresivo para detectar versiones y SO
nmap -A -T4 <IP_DEL_SERVIDOR>

# Escaneo de vulnerabilidades comunes con scripts NSE
nmap --script vuln <IP_DEL_SERVIDOR>
```

### Identificación de Tecnologías (WhatWeb)
Para confirmar versiones de PHP, servidor web (Apache/Nginx) y frameworks.
```bash
whatweb http://<DOMINIO_O_IP>
```

---

## 2. Escaneo de Vulnerabilidades Web

### Nikto
Herramienta básica pero potente para encontrar archivos peligrosos, configuraciones erróneas y software desactualizado.
```bash
nikto -h http://<DOMINIO_O_IP>
```

### OWASP ZAP (ZAP-Proxy)
Es la herramienta más completa. Puedes usarla en modo "Spider" para mapear el sitio y luego "Active Scan" para buscar vulnerabilidades como XSS, CSRF e Inyección SQL.
*   **Comando para lanzar la interfaz:** `zaproxy`
*   **Uso:** Ingresa la URL en "Quick Start" y presiona "Attack".

---

## 3. Descubrimiento de Directorios y Archivos

Dado que es un proyecto Laravel, es CRÍTICO verificar que no haya acceso a carpetas sensibles.

### Gobuster / Dirb
Busca directorios ocultos o archivos olvidados (como `.env`, `backup.sql`, `.git`).
```bash
# Usando Gobuster con una lista de palabras común
gobuster dir -u http://<DOMINIO_O_IP> -w /usr/share/wordlists/dirb/common.txt

# Buscar archivos específicos (Laravel)
gobuster dir -u http://<DOMINIO_O_IP> -w /usr/share/wordlists/dirb/common.txt -x php,env,bak,sql
```

---

## 4. Pruebas de Inyección SQL

Laravel usa Eloquent (protege contra SQLi), pero si hay consultas manuales (`DB::raw`) o parámetros mal filtrados, podría haber riesgos.

### SQLMap
Prueba los puntos de entrada que reciben parámetros (ej: búsquedas de productos).
```bash
# Probar un parámetro específico en la URL
sqlmap -u "http://<DOMINIO>/catalogo?search=test" --batch --dbs

# Probar un formulario POST (necesitas interceptar la petición)
sqlmap -u "http://<DOMINIO>/login" --data="email=admin@admin.com&password=123" --level=3 --risk=2
```

---

## 5. Vulnerabilidades Específicas de Laravel/PHP

### Verificación de Exposición del archivo `.env`
El error más común es dejar el archivo `.env` accesible desde el navegador.
```bash
curl -I http://<DOMINIO>/.env
```
*Si el código de respuesta es **200 OK**, la seguridad está comprometida.*

### Debug Mode (APP_DEBUG=true)
Si el sitio muestra errores detallados (Ignition/Whoops), un atacante puede ver rutas de archivos, variables de entorno y fragmentos de código.
*   **Prueba:** Intenta acceder a una ruta que no exista y observa si el error es genérico o detallado.

---

## 6. Pruebas de Fuerza Bruta

### Hydra
Para probar la seguridad de las contraseñas en el panel de administrador.
```bash
# Ejemplo para el login de administrador
hydra -l admin -P /usr/share/wordlists/rockyou.txt <IP> http-post-form "/loginAdmin:email=^USER^&password=^PASS^:F=Login incorrecto"
```

---

## Resumen de Vulnerabilidades Críticas a Buscar:
1.  **Exposición de datos sensibles:** Archivos `.env`, logs de Laravel, o carpetas `.git`.
2.  **XSS (Cross-Site Scripting):** En el formulario de contacto o en las valoraciones de productos.
3.  **IDOR (Insecure Direct Object Reference):** Intentar ver órdenes de otros clientes cambiando el ID en `/cliente/orders/{id}`.
4.  **Carga de Archivos Irrestricta:** Intentar subir un script `.php` en lugar de una imagen de producto.
5.  **Configuraciones de Seguridad en Cookies:** Verificar que las cookies tengan los flags `HttpOnly` y `Secure`.

> [!IMPORTANT]
> Realiza estas pruebas **únicamente** en un entorno controlado o bajo autorización. El uso de estas herramientas contra sistemas sin permiso es ilegal.
