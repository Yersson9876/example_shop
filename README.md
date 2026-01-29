# 🎮 NX GAMES - Tienda Online de Juegos
Sistema de tienda virtual educativo para gestión de videojuegos desarrollado con PHP, MySQL y Bootstrap.

---

## 📋 Descripción

Este proyecto es una **aplicación web de demostración** que simula una tienda online de videojuegos para diferentes consolas. Permite a los usuarios explorar un catálogo de juegos, agregarlos a una lista de compras y procesar pagos de manera simulada.

**⚠️ IMPORTANTE:** Este proyecto es solo con **fines educativos y de demostración**. No está destinado para uso comercial real.

---

## ✨ Características

### 🛒 Gestión de Carrito
- ✅ Agregar juegos a la lista de compras
- ✅ Visualizar productos seleccionados con imágenes
- ✅ Eliminar juegos del carrito
- ✅ Cálculo automático de totales (precio y peso en GB)

### 💳 Sistema de Pago Simulado
- 💳 Tarjeta de Crédito/Débito
- 💰 PayPal
- 🏦 Transferencia Bancaria
- 📱 QR Code / Tigo Money

### 📄 Comprobantes
- 🖨️ Generación de comprobante imprimible
- 📥 Descarga como PDF (usando función de impresión del navegador)
- 📧 Envío de confirmación por email (simulado)

### 🔒 Seguridad
- 🔐 Encriptación de datos con OpenSSL (AES-128-ECB)
- 🛡️ Validación de formularios
- 🚫 Sanitización de entradas de usuario
- 📝 Sesiones PHP para gestión de estado

---

## 🛠️ Tecnologías Utilizadas

### Backend
- **PHP 7.4+** - Lógica del servidor
- **MySQL/MariaDB** - Base de datos
- **PDO** - Conexión segura a base de datos

### Frontend
- **HTML5** - Estructura
- **CSS3** - Estilos personalizados
- **Bootstrap 4.5** - Framework CSS responsive
- **JavaScript** - Interactividad
- **jQuery 3.5** - Manipulación del DOM
- **Font Awesome 5** - Iconos

### Librerías Adicionales
- **TCPDF** - Generación de PDFs (opcional)
- **OpenSSL** - Encriptación de datos

---

## 📂 Estructura del Proyecto

```
tienda/
│
├── global/
│   ├── config.php          # Configuración general y constantes
│   └── conexion.php        # Conexión PDO a MySQL
│
├── templates/
│   ├── cabecera.php        # Header y navegación
│   └── pie.php             # Footer
│
├── vendor/
│   └── tecnickcom/tcpdf/   # Librería TCPDF (opcional)
│
├── index.php               # Página principal - Catálogo de juegos
├── carrito.php             # Lógica del carrito de compras
├── mostrarCarrito.php      # Visualización del carrito
├── pagar.php               # Página de métodos de pago
├── procesar_pago.php       # Procesamiento y comprobante final
│
└── README.md               # Este archivo
```

---

## 🚀 Instalación

### Requisitos Previos
- **XAMPP** / **WAMP** / **LAMP** (Apache + PHP + MySQL)
- **PHP 7.4** o superior
- **MySQL 5.7** o superior
- Navegador web moderno

### Paso 1: Clonar/Descargar el Proyecto
```bash
# Descargar y colocar en la carpeta de XAMPP
C:\xampp\htdocs\tienda\
```

### Paso 2: Configurar la Base de Datos

1. Abrir **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Crear base de datos `tienda`
3. Importar estructura de tablas:

```sql
-- Tabla de juegos
CREATE TABLE IF NOT EXISTS `nx` (
    `title_id` VARCHAR(16) PRIMARY KEY,
    `nombre` VARCHAR(255) NOT NULL,
    `link` VARCHAR(500) NOT NULL,
    `img` VARCHAR(10) NOT NULL,
    `peso` DECIMAL(10,2) NOT NULL,
    `upd` DECIMAL(10,2) DEFAULT 0.00,
    INDEX `idx_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de pedidos (opcional)
CREATE TABLE IF NOT EXISTS `pedidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `numero_pedido` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `total_precio` DECIMAL(10,2) NOT NULL,
    `cantidad_juegos` INT NOT NULL,
    `metodo_pago` VARCHAR(100) NOT NULL,
    `estado` VARCHAR(50) DEFAULT 'completado',
    `fecha_pedido` DATETIME NOT NULL,
    INDEX `idx_email` (`email`),
    INDEX `idx_numero` (`numero_pedido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de detalle de pedidos (opcional)
CREATE TABLE IF NOT EXISTS `pedido_detalle` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pedido_id` INT NOT NULL,
    `nombre` VARCHAR(255) NOT NULL,
    `peso` DECIMAL(10,2) NOT NULL,
    `precio` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`pedido_id`) REFERENCES `pedidos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Paso 3: Configurar Conexión

Editar `global/conexion.php`:

```php
<?php
$servidor = "mysql:dbname=tienda;host=localhost";
$usuario = "root";
$password = "";
?>
```

### Paso 4: Insertar Datos de Prueba

```sql
INSERT INTO `nx` VALUES
('ID1', 'The Legend of ...: Breath of the ...', 'www.imagen.com/image/abc123', 'jpg', 14.30, 0.50),
('ID2', 'Animal Crossing: New Horizons', 'www.imagen.com/image/def456', 'jpg', 6.20, 1.10),
('ID3', 'Super Mario Odyssey', 'www.imagen.com/image/ghi789', 'jpg', 5.60, 0.30),
('ID3', 'Super Smash Bros. Ultimate', 'www.imagen.com/image/jkl012', 'jpg', 16.20, 3.50),
('ID4', 'Pokémon Sword', 'www.imagen.com/image/mno345', 'jpg', 10.30, 0.20);
```

### Paso 5: Iniciar Servidor
```bash
# Iniciar Apache y MySQL desde XAMPP Control Panel
# Acceder a: http://localhost/tienda/
```

---

## 🎮 Uso del Sistema

### 1. **Explorar Catálogo**
- Navega por el catálogo de juegos en la página principal
- Visualiza información: nombre, peso en GB, precio en Bs.

### 2. **Agregar al Carrito**
- Haz clic en "Agregar a tu lista" en cualquier juego
- Los datos se encriptan y almacenan en la sesión

### 3. **Ver Carrito**
- Accede al carrito desde "Ver Lista"
- Revisa los juegos seleccionados
- Elimina juegos si lo deseas

### 4. **Procesar Pago**
- Ingresa tu email
- Selecciona método de pago
- Completa formulario (si aplica)
- Confirma el pedido

### 5. **Comprobante**
- Visualiza el resumen completo
- Imprime o guarda como PDF
- El carrito se limpia automáticamente

---

## 🔑 Características de Seguridad

### Encriptación
```php
// Configuración en global/config.php
define("KEY", "TuClaveSuperSecreta123");
define("COD", "AES-128-ECB");

// Encriptar datos
$id_encriptado = openssl_encrypt($id, COD, KEY);

// Desencriptar datos
$id_original = openssl_decrypt($id_encriptado, COD, KEY);
```

### Validaciones
- ✅ Filtrado de emails con `filter_var()`
- ✅ Escape HTML con `htmlspecialchars()`
- ✅ Validación de tipos de datos
- ✅ Sesiones PHP seguras

---

## 📊 Base de Datos

### Tabla `nx` (Juegos)
| Campo | Tipo | Descripción |
|-------|------|-------------|
| `title_id` | VARCHAR(16) | ID único del juego |
| `nombre` | VARCHAR(255) | Nombre del juego |
| `link` | VARCHAR(500) | URL base de la imagen |
| `img` | VARCHAR(10) | Extensión de imagen |
| `peso` | DECIMAL(10,2) | Peso base en GB |
| `upd` | DECIMAL(10,2) | Peso de actualizaciones |

### Consulta Dinámica de Precio
```sql
SELECT *, 
       ROUND((peso+upd),2) AS pesototal, 
       10 AS precio 
FROM `nx` 
ORDER BY `nombre`
```

---

## 🐛 Solución de Problemas Comunes

### Error: "Undefined array key LINK/IMG"
**Causa:** Los campos no se envían desde el formulario  
**Solución:** Verificar que `index.php` tenga los inputs hidden:
```php
<input type="hidden" name="link" value="<?php echo openssl_encrypt($producto['link'],COD,KEY);?>">
<input type="hidden" name="img" value="<?php echo openssl_encrypt($producto['img'],COD,KEY);?>">
```

### Error: "Call to undefined function openssl_encrypt()"
**Causa:** Extensión OpenSSL no habilitada  
**Solución:** En `php.ini` descomentar:
```ini
extension=openssl
```

### Las imágenes no cargan
**Causa:** URLs inválidas en la base de datos  
**Solución:** Verificar formato correcto en tabla `nx`:
```
link: www.imagen.com/image/abc123
img: jpg
```

---

## 📝 Notas del Desarrollador

### Mejoras Futuras Sugeridas
- [ ] Integrar pasarela de pago real (PayPal API)
- [ ] Sistema de usuarios y login
- [ ] Panel de administración
- [ ] Envío real de emails (PHPMailer)
- [ ] Búsqueda y filtros avanzados
- [ ] Sistema de calificaciones y reseñas
- [ ] Historial de pedidos por usuario
- [ ] Tokens CSRF para formularios
- [ ] API REST para frontend desacoplado

### Limitaciones Actuales
- ⚠️ Precio fijo de 10 Bs. para todos los juegos
- ⚠️ Sin autenticación de usuarios
- ⚠️ Encriptación básica (usar mejor método en producción)
- ⚠️ No hay validación de stock
- ⚠️ Pagos simulados (no reales)

---

## 📜 Licencia

Este proyecto fue creado con **fines educativos** en **2022**.

**Uso:** Libre para aprendizaje y práctica  
**Restricción:** No usar para fines comerciales sin modificaciones significativas

---

## 👨‍💻 Autor

**Yersson**  
📧 Email: [yersson_9876@hotmail.com](mailto:yersson_9876@hotmail.com)  
📅 Año: 2022

---

## 🙏 Agradecimientos

- **Bootstrap** - Framework CSS
- **Font Awesome** - Iconografía
- **TCPDF** - Generación de PDFs
- **jQuery** - Librería JavaScript
- **Comunidad PHP** - Documentación y soporte

---

## 📚 Recursos Adicionales

### Documentación Oficial
- [PHP Manual](https://www.php.net/manual/es/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap 4 Docs](https://getbootstrap.com/docs/4.5/)
- [PDO Tutorial](https://www.php.net/manual/es/book.pdo.php)

### Tutoriales Relacionados
- [PHP y MySQL desde Cero](https://www.youtube.com/)
- [Bootstrap 4 Curso Completo](https://www.youtube.com/)
- [Seguridad en PHP](https://owasp.org/www-community/PHP_Configuration_Cheat_Sheet)

---

## 📞 Soporte

Si encuentras algún problema o tienes sugerencias:

1. 📧 Envía un email a: yersson_9876@hotmail.com
2. 📝 Describe el error con capturas de pantalla
3. 💻 Incluye tu versión de PHP y MySQL

---

## ⭐ Contribuciones

Este es un proyecto educativo, pero las contribuciones son bienvenidas:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/MejorFeature`)
3. Commit tus cambios (`git commit -m 'Agregar MejorFeature'`)
4. Push a la rama (`git push origin feature/MejorFeature`)
5. Abre un Pull Request

---

## 🔄 Historial de Versiones

### v1.0.0 (2022)
- ✅ Sistema de catálogo de juegos
- ✅ Carrito de compras funcional
- ✅ Proceso de pago simulado
- ✅ Generación de comprobantes
- ✅ Encriptación básica de datos

---

## ⚖️ Disclaimer

Este software se proporciona "TAL CUAL", sin garantía de ningún tipo. El autor no se hace responsable de ningún daño derivado del uso de este software.

**Este proyecto NO debe usarse en producción sin las siguientes mejoras:**
- Implementar autenticación robusta
- Usar HTTPS obligatorio
- Tokens CSRF en formularios
- Validación exhaustiva de inputs
- Logging de errores
- Backup automático de base de datos
- Rate limiting
- Encriptación mejorada (AES-256-GCM)

---

<div align="center">

**Desarrollado con ❤️ con fines educativos**

- @2022
- ⭐ Si este proyecto te ayudó, considera darle una estrella

[⬆ Volver arriba](#-nx-games---Bolivia)

</div>