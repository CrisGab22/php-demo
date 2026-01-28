# Proyecto PHP - Mini Blog

## Descripción

Este proyecto es una aplicación web básica desarrollada en **PHP**, cuyo objetivo es demostrar el uso de los métodos **GET** y **POST** para la comunicación entre el cliente y el servidor.

La aplicación permite:
- Navegar entre secciones del sitio utilizando enlaces (GET).
- Enviar información de contacto mediante un formulario (POST).
- Mostrar en pantalla los datos enviados por el usuario.

El proyecto está dockerizado para facilitar su ejecución sin necesidad de configurar un entorno local de PHP.

---

## Tecnologías utilizadas

- PHP 8.2  
- Apache  
- Docker  
- Docker Compose  
- HTML5  
- CSS3  

---
## Instalación
1. Clonar el repositorio:
    ```bash
    git clone https://github.com/CrisGab22/php-demo/php-get
    ```
2. Ubicarnos en el repositorio
    ```bash
    cd php-get
    ```
3. Arrancamos el proyecto con docker compose
    ```bash
    docker compose up
    ```
4. En tu navegador abre la ruta: http://localhost:8080