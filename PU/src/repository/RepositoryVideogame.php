<?php
class RepositoryVideogame extends Repository
{
    public function __construct()
    {
        $this->table = "videogame";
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
