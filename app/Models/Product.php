<?php

class Product
{
    public string $id;
    public string $name;
    public float $price;
    public int $quantity;

    public function __construct(string $id, string $name, float $price, int $quantity)
    {
       if ($id == '') {
        throw new Exception("El id no puede estar vacío");
       } 

       if ($name == '') {
        throw new Exception("El nombre no puede estar vacío.");
       }

       if (!is_numeric($price) || $price < 0) {
        throw new Exception("El precio debe ser un número mayor o igual a 0.");
       }

       if (!ctype_digit($quantity)) {
        throw new Exception("La cantidad debe ser un entero mayor o igual a 0.");
       }

       $this->id = $id;
       $this->name = strtolower($name);
       $this->price = (float) $price;
       $this->quantity = (int) $quantity;
    }

    public function update(string $name, float $price, int $quantity): void
    {
        if ($name == '') {
            throw new Exception("El nombre no puede estar vacío.");
        }

        if (!is_numeric($price) || $price < 0) {
            throw new Exception("El precio debe ser un número mayor o igual a 0.");
        }

        if (!ctype_digit($quantity)) {
            throw new Exception("La cantidad debe ser un entero mayor o igual a 0.");
        }

        $this->name = strtolower($name);
        $this->price = (float) $price;
        $this->quantity = (int) $quantity;
    }

    public function total(): float
    {
        return $this->price * $this->quantity;
    }

    public function summary(): string
    {
        return $this->id . ". " . $this->name;
    }

    public function details(): string
    {
        return "ID: " . $this->id . "\n" .
        "Nombre: " . $this->name . "\n" .
        "Precio: " . $this->price . "\n" .
        "Cantidad: " . $this->quantity . "\n" .
        "Total: " . $this->total() . "\n";
    }
}