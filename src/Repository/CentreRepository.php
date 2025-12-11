<?php

namespace App\Repository;

use Doctrine\ORM\EntityRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Entity;
use Twig\Profiler\Node\EnterProfileNode;

class CentreRepository extends EntityRepository
{

    //Funcion que devuelva los centros de una provincia pasada por parametro
    public function findCentreByProvincia($provincia)

    {

        //Creo la conexion de la base de datos
        $con = $this->getEntityManager()->getConnection();

        //Creo la consulta SQL, solamente en string
        $sql =("
            SELECT c.codi, c.centre, p.nom FROM centre c INNER JOIN provincia p ON p.id = c.provincia_id
            WHERE p.nom = :provincia; 
        ");

        //Ejecuto la consulta y lo meto en una variable $result
        $result = $con->executeQuery($sql, ['provincia' => $provincia]);

        //Devuelvo el resultado de la consulta
        return $result->fetchAllAssociative();
    }
}