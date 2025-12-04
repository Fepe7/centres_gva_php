<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Cicle;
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
