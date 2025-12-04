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

        //Defino la provincia Valencia para el filtro
        $provincia = "Prov. de València";

        //Coge el objeto de la provincia, en este caso es el objeto que tiene el nombre "Prov. de València"
        $provinciaEncontrada = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findBy(['nom' => $provincia]);


        //Coge los centros que tienen la provincia encontrada
        $centres = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findBy(['provincia' => $provinciaEncontrada]);

        //creo un array para guardar los nombres
        $centres_names = [];


        //Recorro los centros y guardo los nombres en el array
        foreach ($centres as $centre) {
            $centres_names[] = $centre->getCentre();
        }

        //convierte el array a json
        $centres_names = json_encode($centres_names);

        //devuelve la respuesta con el json
        return new Response(
            $centres_names,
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


    public function id_18(SerializerInterface $serializer): Response
    {


        //Coge el centro con id 18
        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => 18]);


        $centre = $serializer->serialize(
            $centre,
            'json',
            ['groups' => ['centre', 'cicle', 'regim', 'provincia']]
        );

        return new Response(
            $centre,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );


    }


    public function centrosConDam (SerializerInterface $serializer): Response
    {

        //Coge el ciclo DAM
        $dam = $this-> getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => 'DAM']);

        //Coge los centros que tienen el ciclo DAM
        $centros_dam = $dam-> getCentre();

        //Serializo los centros con el ciclo DAM
        $centros_dam = $serializer->serialize(
            $centros_dam,
            'json',
            ['groups' => ['centre', 'cicle', 'regim', 'provincia']]
        );

        //devuelve la respuesta con el json
        return new Response(
            $centros_dam,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json']
        );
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