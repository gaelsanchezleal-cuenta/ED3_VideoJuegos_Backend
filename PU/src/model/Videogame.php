<?php
class Videogame
{
    private int $id;
    private string $title;
    private string $platform;
    private string $genre;
    private int $stock;
    private float $price;

    public function __construct()
    {
        $this->id = 0;
        $this->title = "";
        $this->platform = "";
        $this->genre = "";
        $this->stock = 0;
        $this->price = 0.0;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $value): void
    {
        $this->title = $value;
    }

    public function getPlatform(): string
    {
        return $this->platform;
    }

    public function setPlatform(string $value): void
    {
        $this->platform = $value;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function setGenre(string $value): void
    {
        $this->genre = $value;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function setStock(int $value): void
    {
        $this->stock = $value;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $value): void
    {
        $this->price = $value;
    }
}
