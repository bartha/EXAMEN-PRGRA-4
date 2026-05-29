# Gestión de Imágenes - SmartHome Shop

Para que el catálogo mantenga su estética profesional tipo Dismac, sigue estas reglas:

## 1. Ubicación
Todas las imágenes de productos deben guardarse en:
`assets/img/products/`

## 2. Formato y Recomendaciones
- **Formato:** Se recomienda `.png` con fondo transparente para que se adapten al Modo Oscuro.
- **Fondo:** Si usas `.jpg`, asegúrate de que el fondo sea blanco puro o gris muy oscuro.
- **Tamaño:** Resolución mínima recomendada de 800x800px.

## 3. Nombres de archivos estándar
Para los productos actuales, usa estos nombres exactos en la carpeta:
- `tv-samsung.jpg`, `refrigerador-lg.jpg`, `lavadora-lg.jpg`, `microondas.jpg`, `cocina-bosch.jpg`, `aire-samsung.jpg`, `parlante-sony.jpg`, `licuadora-ninja.jpg`, `freidora-oster.jpg`, `robot-aspiradora.jpg`.

## 4. Registro en el Sistema
Al agregar un nuevo producto desde el Panel Administrativo o en el array `$init` de `index.php`, usa la ruta relativa:
`assets/img/products/nombre-imagen.png`

## 5. Imagen de Respaldo
Si una imagen no existe o falla la carga, el sistema automáticamente mostrará:
`assets/img/products/no-image.png`
