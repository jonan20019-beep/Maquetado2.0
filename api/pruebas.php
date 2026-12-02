
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pruebas API - Delicias El Nono</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        h1 {
            color: #333;
        }

        form {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        input {
            display: block;
            width: 95%;
            padding: 10px;
            margin: 10px 0;
        }

        button {
            padding: 10px 18px;
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }

        #resultado {
            background: white;
            padding: 20px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>

    <h1>API DELICIAS EL NONO</h1>

    <h2>Registrar producto</h2>

    <form id="formRegistrar">
        <input name="nombre" placeholder="Nombre" required>
        <input name="descripcion" placeholder="Descripción" required>
        <input name="precio" type="number" step="0.01" placeholder="Precio" required>
        <input name="categoria" placeholder="Categoría" required>
        <input name="imagen" placeholder="Imagen" required>
        <button type="submit">Registrar producto</button>
    </form>

    <h2>Actualizar producto</h2>

    <form id="formActualizar">
        <input name="id" type="number" placeholder="ID del producto" required>
        <input name="nombre" placeholder="Nombre" required>
        <input name="descripcion" placeholder="Descripción" required>
        <input name="precio" type="number" step="0.01" placeholder="Precio" required>
        <input name="categoria" placeholder="Categoría" required>
        <input name="imagen" placeholder="Imagen" required>
        <button type="submit">Actualizar producto</button>
    </form>

    <h2>Eliminar producto</h2>

    <form id="formEliminar">
        <input name="id" type="number" placeholder="ID del producto" required>
        <button type="submit">Eliminar producto</button>
    </form>

    <h2>Consultar productos</h2>
    <button onclick="consultarProductos()">Ver productos</button>

    <h2>Resultado</h2>
    <pre id="resultado">Aquí aparecerán los resultados.</pre>

    <script>
        const api = "productos.php";
        const resultado = document.getElementById("resultado");

        async function consultarProductos() {
            const respuesta = await fetch(api);
            const datos = await respuesta.json();
            resultado.textContent = JSON.stringify(datos, null, 4);
        }

        document.getElementById("formRegistrar").onsubmit = async function(e) {
            e.preventDefault();

            const datos = Object.fromEntries(new FormData(this));

            const respuesta = await fetch(api, {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            });

            resultado.textContent = JSON.stringify(await respuesta.json(), null, 4);
            this.reset();
        };

        document.getElementById("formActualizar").onsubmit = async function(e) {
            e.preventDefault();

            const datos = Object.fromEntries(new FormData(this));

            const respuesta = await fetch(api, {
                method: "PUT",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            });

            resultado.textContent = JSON.stringify(await respuesta.json(), null, 4);
        };

        document.getElementById("formEliminar").onsubmit = async function(e) {
            e.preventDefault();

            if (!confirm("¿Seguro que deseas eliminar este producto?")) return;

            const datos = Object.fromEntries(new FormData(this));

            const respuesta = await fetch(api, {
                method: "DELETE",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            });

            resultado.textContent = JSON.stringify(await respuesta.json(), null, 4);
            this.reset();
        };
    </script>

</body>
</html>
