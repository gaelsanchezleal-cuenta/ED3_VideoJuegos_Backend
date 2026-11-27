<?php
class RepositoryVideogame extends Repository
{
    public function __construct()
    {
        $this->table = "videogame";
    }

    public function findById(int $id): ?Videogame
    {
        $rows = MyConeccion::getInstance()->query(
            "SELECT id, title, platform, genre, stock, price FROM {$this->table} WHERE id = :id",
            ["id" => $id]
        );

        return isset($rows[0]) ? $this->toObject($rows[0]) : null;
    }

    public function create(Videogame $object): bool
    {
        $sql = "INSERT INTO {$this->table} (title, platform, genre, stock, price)
                VALUES (:title, :platform, :genre, :stock, :price)";
        $parameters = [
            "title" => $object->getTitle(),
            "platform" => $object->getPlatform(),
            "genre" => $object->getGenre(),
            "stock" => $object->getStock(),
            "price" => $object->getPrice(),
        ];

        return MyConeccion::getInstance()->execute($sql, $parameters) > 0;
    }

    public function update(Videogame $object): bool
    {
        $sql = "UPDATE {$this->table}
                SET title = :title, platform = :platform, genre = :genre,
                    stock = :stock, price = :price
                WHERE id = :id";
        $parameters = [
            "id" => $object->getId(),
            "title" => $object->getTitle(),
            "platform" => $object->getPlatform(),
            "genre" => $object->getGenre(),
            "stock" => $object->getStock(),
            "price" => $object->getPrice(),
        ];

        $affectedRows = MyConeccion::getInstance()->execute($sql, $parameters);
        if ($affectedRows > 0) {
            return true;
        }

        return !empty(MyConeccion::getInstance()->query(
            "SELECT id FROM {$this->table} WHERE id = :id",
            ["id" => $object->getId()]
        ));
    }

    protected function toObject($row): Videogame
    {
        $object = new Videogame();
        $object->setId((int)$row["id"]);
        $object->setTitle((string)$row["title"]);
        $object->setPlatform((string)$row["platform"]);
        $object->setGenre((string)$row["genre"]);
        $object->setStock((int)$row["stock"]);
        $object->setPrice((float)$row["price"]);
        return $object;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "title" => $object->getTitle(),
            "platform" => $object->getPlatform(),
            "genre" => $object->getGenre(),
            "stock" => $object->getStock(),
            "price" => $object->getPrice(),
        ];
    }
}
