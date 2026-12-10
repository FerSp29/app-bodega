<?php

class Warehouse
{
    private array $products = [];

    public function add(Product $product): void
    {
        if (isset($this->products[$product->id])) {
            throw new Exception("Ya el producto con ese id existe.");
        }

        $this->products[$product->id] = $product;
    }

    public function find (string $id): Product
    {
        if(!isset($this->products[$id])) {
            throw new Exception("No se encontró el producto con ese id.");
        }

        return $this->products[$id];
    }

    public function remove(string $id): void
    {
        $this->find($id);
        unset($this->products[$id]);
    }

    public function all(): array
    {
        return $this->products;
    }

    public function searchByName(string $text): array
    {
        if($text == '') {
            throw new Exception("El texto de búsqueda no puede estar vacío.");
        }

        $text = strtolower($text);
        $result = [];

        foreach ($this->products as $product) {
            if (str_contains($product->name, $text)) {
                $results[] = $product;
            }
        }

        return $results;
    }
}