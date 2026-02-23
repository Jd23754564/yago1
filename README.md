# Sistema de Gestión de Pedidos - Práctica PHP + SQL

## Instalación Rápida

### 1. Copiar archivos
Coloca la carpeta `practica-php-pedidos` en:
```
C:\xampp\htdocs\
```

### 2. Iniciar XAMPP
- Abre el Panel de Control de XAMPP
- Inicia **Apache**
- Inicia **MySQL**

### 3. Crear base de datos
1. Abre http://localhost/phpmyadmin
2. Pestaña **SQL**
3. Copia el contenido de `sql/database.sql`
4. Pégalo y haz clic en **Continuar**

### 4. Ejecutar
Abre en tu navegador:
```
http://localhost/practica-php-pedidos
```

## Estructura

```
practica-php-pedidos/
├── index.php
├── config/conexion.php
├── includes/header.php, footer.php
├── pages/clientes.php, productos.php, pedidos.php
├── assets/css/estilos.css
└── sql/database.sql, diagrama.txt
```

## Funcionalidades

**Clientes:** Crear, Modificar, Eliminar, Listar, Buscar  
**Productos:** Crear, Modificar, Eliminar, Listar, Buscar  
**Pedidos:** Crear, Listar con información completa

## Base de Datos

- 3 tablas: clientes, productos, pedidos
- Claves primarias y foráneas
- 10 clientes de prueba
- 10 productos de prueba
- 5 pedidos de prueba

## Solución de Problemas

**Error de conexión:** Verifica que MySQL esté iniciado y hayas ejecutado database.sql  
**Error 404:** Verifica la ruta: `C:\xampp\htdocs\practica-php-pedidos`  
**Estilos no cargan:** Presiona Ctrl+F5 para limpiar caché
