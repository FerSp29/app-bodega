<?php

require_once __DIR__ . '/../app/Models/Product.php';
require_once __DIR__ . '/../app/Models/Warehouse.php';

function ask(string $message): string
{
    echo $message;
    return trim(fgets(STDIN));
}

$warehouse = new Warehouse();

while (true) {
    echo "\n=== BODEGA ===\n";
    echo "1. Listar todos los productos\n";
    echo "2. Ver detalles de un producto\n";
    echo "3. Crear un producto\n";
    echo "4. Editar un producto\n";
    echo "5. Eliminar un producto\n";
    echo "6. Buscar productos por nombre\n";
    echo "0. Salir\n";

    $option = ask("Seleccione una opción: ");
    echo "\n";

    try {
        switch ($option) {
            case '1':
                $products = $warehouse->all();

                if (count($products) == 0) {
                    echo "No hay productos registrados.\n";
                } else {
                    foreach ($products as $product) {
                        echo $product->summary() . "\n";
                    }
                }
                break;

            case '2':
                $id = ask("ID del producto: ");
                $product = $warehouse->find($id);
                echo $product->details() . "\n";
                break;

            case '3':
                $id = ask("ID: ");
                $name = ask("Nombre: ");
                $price = ask("Precio: ");
                $quantity = ask("Cantidad: ");

                $product = new Product($id, $name, $price, $quantity);
                $warehouse->add($product);
                echo "Producto creado.\n";
                break;

            case '4':
                $id = ask("ID del producto a editar: ");
                $product = $warehouse->find($id);

                $name = ask("Nuevo nombre: ");
                $price = ask("Nuevo precio: ");
                $quantity = ask("Nueva cantidad: ");

                $product->update($name, $price, $quantity);
                echo "Producto actualizado.\n";
                break;

            case '5':
                $id = ask("ID del producto a eliminar: ");
                $product = $warehouse->find($id);
                $confirm = ask("¿Seguro que deseas eliminar " . $product->name . "? (s/n): ");

                if (strtolower($confirm) == 's') {
                    $warehouse->remove($id);
                    echo "Producto eliminado.\n";
                } else {
                    echo "Eliminación cancelada.\n";
                }
                break;

            case '6':
                $text = ask("Nombre a buscar: ");
                $results = $warehouse->searchByName($text);

                if (count($results) == 0) {
                    echo "No se encontraron resultados.\n";
                } else {
                    foreach ($results as $product) {
                        echo $product->summary() . "\n";
                    }
                }
                break;

            case '0':
                exit;

            default:
                echo "Opción no válida.\n";
                break;
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}