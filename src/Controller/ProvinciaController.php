<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Provincia;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ProvinciaController extends AbstractController
{

    /**
     * @Route("/provincia")
     */
    public function index(SerializerInterface $serializer): Response
    {
        $provincias = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findAll();

        $provincias = $serializer->serialize(
            $provincias,
            'json',
            ['groups' => ['provincia_nom']]
        );

        return new Response(
            $provincias,
            Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }



    //Devuelve alicante como obejeto
    public function obtenerAlicante(){
        return  $this->getDoctrine()
                ->getRepository(Provincia::class)
                ->findOneBy(['nom' => "Prov. d'Alacant"]);




    }



}
