<?php
class RepositoryUser extends Repository
{
    public function __construct()
    {
        $this->table = "user";
    }


    // Convertir un array a un objeto
    protected function toObject($row): User
    {
        $obj = new User();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setPhone($row["phone"]);
        $obj->setEmail($row["email"]);
        $obj->setPassword($row["password"]);
        return $obj;
    }


    // Convertir un objeto a un array
    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "phone" => $object->getPhone(),
            "email" => $object->getEmail(),
            "password" => $object->getPassword()
        ];
    }

    public function getByEmail(string $email): ?User
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = :email";
            $parameters = ["email" => $email];
            $resultset = MyConeccion::getInstance()
                ->query($sql, $parameters);
            $object = null;
            foreach ($resultset as $row) {
                $object = $this->toObject($row);
            }

            return $object;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error(
                "Se a producido un error al procesar la funcion getEmail",
                ["error" => $ex->getMessage(),"clase" => get_class($this)]);
            throw $ex;
        }
    }
}
