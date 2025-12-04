<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Centre;
use App\Entity\Cicle;
use App\Entity\Provincia;
use App\Entity\Regim;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class CentreController extends AbstractController
{


    public function centres(SerializerInterface $serializer): Response
    {
        $centres = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findAll();

        $centres = $serializer->serialize(
            $centres,
            'json',
            ['groups' => ['centre', 'cicle', 'regim', 'provincia']]
        );


        return new Response(
            $centres,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );
    }


    //funcion que devuelve solo los nombres de los centros
    public function nameCentres(SerializerInterface $serializer): Response
    {

        //Coge toodos los centros
        $centres = $this->getDoctrine()->getRepository(Centre::class)->findAll();

        //creo un array para guardar los nombres
        $centres_name = [];

        //Recorro los centros y guardo los nombres en el array
        foreach ($centres as $centre) {
            $centres_name[] = $centre->getCentre();
        }

        //convierte el array a json
        $centres_name = json_encode($centres_name);

        //devuelve la respuesta con el json
        return new Response(
            $centres_name,
            Response::HTTP_OK,
            ["Content-Type" => "application/json"]
        );
    }


    public function centresValenciaNames(SerializerInterface $serializer): Response
    {

        //Defino la localidad Valencia para el filtro
        $localidad = "Prov. de València";

        //Coge toodos los centros de la localidad Valencia
        $centres = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findBy(['localitat' => $localidad]);


        //creo un array para guardar los nombres
        $centres_name = [];

        //Recorro los centros y guardo los nombres en el array
        foreach ($centres as $centre) {
            $centres_name[] = $centre->getCentre();
        }

        //convierte el array a json
        $centres_name = json_encode($centres_name);

        return new Response(
            $centres_name,
            Response::HTTP_OK,
            ["Content-Type" => "application/json"]
        );
    }


    public function getOneCentre(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get("centre_id");

        $centres = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        $centres = $serializer->serialize(
            $centres,
            'json',
            ['groups' => ['centre', 'cicle', 'regim', 'provincia']]
        );

        return new Response(
            $centres,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );
    }

    public function newCentre(SerializerInterface $serializer): Response
    {
        $centre = new Centre();
        $centre->setCodi('12389678');
        $centre->setCentre('Centre nou');
        $centre->setDireccio('Carrer Nou, 1');
        $centre->setLocalitat('Localitat nova');
        $centre->setTelefon('1234566');

        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['id' => 1]);
        $centre->setProvincia($provincia);

        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['id' => 1]);
        $centre->setRegim($regim);

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($centre);
        $entityManager->flush();

        $centre = $serializer->serialize(
            $centre,
            'json',
            ['groups' => ['centre', 'provincia', 'regim']]
        );

        return new Response(
            $centre,
            Response::HTTP_OK, ['Content-Type' => 'application/json']
        );
    }

    public function updateCentres(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        if (!empty($centre)) {
            $centre->setDireccio('Carrer Nou, 1');

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($centre);
            $entityManager->flush();

            $centre = $serializer->serialize(
                $centre,
                'json',
                ['groups' => ['centre', 'provincia', 'regim']]
            );

            return new Response(
                $centre,
                Response::HTTP_OK, ['Content-Type' => 'application/json']
            );
        }

        return new Response("No ha sido encontrado", Response::HTTP_NOT_FOUND);
    }

    public function deleteCentre(Request $request): Response
    {
        $id = $request->get('id');
        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        if (!empty($centre)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($centre);
            $entityManager->flush();

            return new Response("Centro eliminado con exito", Response::HTTP_OK);
        }

        return new Response("No ha sido eliminado", Response::HTTP_NOT_FOUND);
    }

    public function addCicleCentre(Request $request, SerializerInterface $serializer): Response
    {
        $centreId = $request->get("centre_id");
        $cicleId = $request->get("cicle_id");

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $centreId]);

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $cicleId]);

        if (!empty($centre) && !empty($cicle)) {
            $centre->addCicle($cicle);

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($centre);
            $entityManager->flush();

            $centre = $serializer->serialize(
                $centre,
                'json',
                ['groups' => ['centre', 'cicle', 'provincia', 'regim']]
            );

            return new Response(
                $centre,
                Response::HTTP_OK,
                ['Content-Type' => 'application/json']
            );
        }

        return new Response("No se ha encontrado el centro o el ciclo", Response::HTTP_NOT_FOUND);
    }
}