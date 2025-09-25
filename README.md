# 🌍 Gestor de Archivos - Google Drive

Proyecto desarrollado con **Laravel** y **Vue 3**.  

Este proyecto permite **subir y gestionar archivos (PDF y CSV)** desde una interfaz en Vue.js con TailwindCSS.  
Los archivos se almacenan en **Google Drive** y se listan en una tabla con enlaces para visualizarlos.

---

## 🚀 Características

- 📤 Subida de archivos **PDF y CSV**  
- 👀 Previsualización de PDFs en la app  
- 📑 Identificación de archivos CSV subidos  
- ☁️ Almacenamiento en Google Drive  
- 📋 Listado con nombre, tipo, tamaño y enlace directo  
- 🎨 Interfaz moderna y responsive con **TailwindCSS**  

---

## ⚙️ Instalación

### 1. Clona el repositorio
```sh
git clone https://github.com/karenporrass/google-drive.git
cd google-drive
```

### 2. Instala las dependencias
```sh
composer install
npm install
```

### 3. Configura el entorno de Laravel
- Copia `.env.example` a `.env`  
- Genera la app key:
```sh
php artisan key:generate
```
- Ejcuta migraciones
```sh
php artisan migrate
```

### 4. Configura Google Drive
1. Ve a [Google Cloud Console](https://console.cloud.google.com/).  
2. Crea un proyecto nuevo o usa uno existente.  
3. Habilita la **Google Drive API**.  
4. Crea credenciales de tipo **OAuth 2.0 Client ID**.  
5. Descarga el archivo `credentials.json`.  
6. Guarda el archivo en:  
   ```
   storage/app/google/credentials.json
   ```

---

## 🔑 Generación del Refresh Token

### 🔹 Método rápido (pruebas) → usando [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/)
1. Ingresa a la URL: [OAuth Playground](https://developers.google.com/oauthplayground/)  
2. Haz clic en la **rueda dentada (⚙️) arriba a la derecha**
3. Marca la casilla **“Use your own OAuth credentials”.** 
4. Ingresa tu **Client ID** y **Client Secret** (los que generaste en Google Cloud Console). 
5. En **Step 1**, selecciona el scope:
   ```
   https://www.googleapis.com/auth/drive
   ```
6. Copia el **Authorization Code** que se genera.
7. En Step 2, haz clic en **Exchange authorization code for tokens.**
8. Obtendrás un **refresh_token** y un **access_token**.

### 🔹 Método recomendado (producción) → usando Google Client
En un entorno de producción, el refresh token debe generarse e integrarse mediante el Google Client de manera segura.


## 🔧 Variables de entorno

Agrega en `.env` lo siguiente:

```env
GOOGLE_DRIVE_CLIENT_ID=tu_client_id
GOOGLE_DRIVE_CLIENT_SECRET=tu_client_secret
GOOGLE_DRIVE_REFRESH_TOKEN=tu_refresh_token
GOOGLE_DRIVE_FOLDER_ID=tu_folder_id   # opcional, si quieres usar una carpeta específica
```

---

## ▶️ Ejecución

```sh

php artisan serve
npm run dev
```

Luego abre 👉 [http://localhost:8000](http://localhost:8000)

---


## 👩‍💻 Autora

Proyecto desarrollado por **Karen Porras** 💻  
Si quieres colaborar o mejorar el proyecto, ¡eres bienvenido/a! 🚀  
