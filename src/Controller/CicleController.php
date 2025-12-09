<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Cicle;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class  CicleController extends AbstractController
{
    public function cicle(SerializerInterface $serializer): Response
    {
        $cicles = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findAll();

        $cicles = $serializer->serialize(
            $cicles,
            'json',
            ['groups' => ['cicle_centre', 'provincia', 'regim', 'cicle']]
        );

        return new Response(
            $cicles,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );
    }

    public function obtenerDam()
    {
        $dam = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => "DAM"]);


        return $dam;

    }

    public function obtenerDaw(){

        $daw = $this->getDoctrine()
                ->getRepository(Cicle::class)
                ->findOneBy(['codi' => "DAW"]);


        return $daw;
    }

    public function todosCiclos(){

        //Coge todos los ciclos como objetos
        $arrayCiclos = $this->getDoctrine()
                ->getRepository(Cicle::class)
                ->findAll();


        //Devuelve un array collection con todos los ciclos
        return new ArrayCollection($arrayCiclos);


    }




    public function obtenerSmx(){

        $smx = $this->getDoctrine()
                ->getRepository(Cicle::class)
                ->findOneBy(['codi' => "SMX"]);


        return $smx;
}




    public function getOneCicle(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get("id");

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);

        $cicle = $serializer->serialize(
            $cicle,
            'json',
            ['groups' => ['cicle_centre', 'provincia', 'regim', 'cicle']]
        );

        if (!empty($cicle)) {
            return new Response(
                $cicle,
                Response::HTTP_OK,
                ['Content-Type' => 'application/json']
            );
        }

        return new Response("No se ha encontrado ciclo", Response::HTTP_NOT_FOUND);
    }

    public function nomAndCodeCicle(SerializerInterface $serializer): Response
    {

        //Coge todos los ciclos como objetos
        $ciclos = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findAll();

        //creo un array para guardar los ciclos
        $ciclos_array = [];

        //Recorro los ciclos y los guardo en el array
        foreach ($ciclos as $ciclo) {

            //Creo un objeto con el codiog y el nombre del ciclo, seleccionando solo esos dos campos
            $ciclo_meter = [
                'codi' => $ciclo->getCodi(),
                'nom' => $ciclo->getNom()
            ];

            //Añado el objeto al array de ciclos
            $ciclos_array[] = $ciclo_meter;
        }

        //Serializo el array de ciclos
        $ciclos_array = $serializer->serialize(
            $ciclos_array,
            'json',
            ['groups' => ['cicle']]
        );

        //devuelve la respuesta con el json
        return new Response(
            $ciclos_array,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );
    }


    public function insertCicle(SerializerInterface $serializer): Response
    {
        $cicle = new Cicle();
        $cicle->setNom("Programació");
        $cicle->setCodi("DAM");

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($cicle);
        $entityManager->flush();

        $cicle = $serializer->serialize(
            $cicle,
            'json',
            ['groups' => ['cicle']]
        );

        return new Response(
            $cicle,
            Response::HTTP_CREATED,
            ['Content-Type' => 'application/json']
        );
    }

    public function updateCicle(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get("id");

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);

        if (!empty($cicle)) {
            $cicle->setCodi("DAW");

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($cicle);
            $entityManager->flush();

            $cicle = $serializer->serialize(
                $cicle,
                'json',
                ['groups' => ['cicle']]
            );

            return new Response(
                $cicle,
                Response::HTTP_FOUND,
                ['Content-Type' => 'application/json']
            );
        }

        return new Response("No se ha encontrado el ciclo", Response::HTTP_NOT_FOUND);
    }

    public function deleteCicle(Request $request): Response
    {
        $id = $request->get("id");

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);

        if (!empty($cicle)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($cicle);
            $entityManager->flush();

            return new Response(
                "Centro eliminado con éxito",
                Response::HTTP_FOUND
            );
        }

        return new Response("No se ha encontrado el ciclo", Response::HTTP_NOT_FOUND);
    }
}
