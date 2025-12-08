<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Centre;
use App\Entity\Cicle;
use App\Entity\Provincia;
use App\Entity\Regim;
use Doctrine\Common\Collections\ArrayCollection;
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


    public function anyadirCentro()
    {
        $centre = new Centre();
        //coge el regim publico
        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['nom' => "Públic"]);


        //coge la provincia alicante
        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['nom' => "Alicante"]);


        //coge los ciclos dam, daw y smx
        $dam = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => "DAM"]);

        $daw = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => "DAW"]);

        $smx = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => "SMX"]);


        //crea un array collection con los ciclos
        $array_cicles = new ArrayCollection([$dam, $daw, $smx]);


        //rellena los datos del centro
        $centre->setRegim($regim);
        $centre->setProvincia($provincia);
        $centre->setCodi("03013339");
        $centre->setCentre("IES LA MAR");
        $centre->setDireccio("Av.AUGUSTA, 28");
        $centre->setLocalitat("03730 - Xàbia");
        $centre->setTelefon("966428205");
        $centre->setCicle($array_cicles);


        //Entity manager para guardar el centro en la base de datos
        $entitiManager = $this->getDoctrine()->getManager();

        //Marca el centro para ser guardado
        $entitiManager->persist($centre);

        //Guarda el centro en la base de datos
        $entitiManager->flush();


    }



    public function eliminarCentro(){


        $centro_eliminar = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['nom' => 'IES LA MAR']);

        //Comprueba si el centro existe, si existe lo elimina
        if(!$centro_eliminar == null){

            //Entity manager para eliminar el centro de la base de datos
            $entityManager = $this->getDoctrine()->getManager();

            //Marca el centro para ser eliminado
            $entityManager->remove($centro_eliminar);

            //Elimina el centro de la base de datos
            $entityManager->flush();

            return new Response("Centro eliminado", Response::HTTP_OK);

        } else {
            return new Response("Centro no encontrado", Response::HTTP_NOT_FOUND);
        }








    }


    public function cambiarTel(){


        //Coge el centro con nombre IES La Sénia
        $centro_cambiar = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['nom' => 'IES La Sénia']);

        //Cambia el telefono del centro
        $centro_cambiar->setTelefon("678678112");

        //Entity manager para guardar el centro en la base de datos
        $entityManager = $this->getDoctrine()->getManager();

        //Marca el centro para ser guardado
        $entityManager->persist($centro_cambiar);

        //Guarda el centro en la base de datos
        $entityManager->flush();

        return new Response("Telefono actualizado", Response::HTTP_OK);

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


    public function centrosConDam(SerializerInterface $serializer): Response
    {

        //Coge el ciclo DAM
        $dam = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['codi' => 'DAM']);

        //Coge los centros que tienen el ciclo DAM
        $centros_dam = $dam->getCentre();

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