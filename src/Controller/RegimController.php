<?php

namespace App\Controller;
use App\Entity\Regim;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RegimController extends AbstractController
{
    /**
     * @Route("/regim")
     */
    public function obtenerPublic(){
        return $this->getDoctrine()
                ->getRepository(Regim::class)
                ->findOneBy(['nom' => "Públic"]);
    }


    public function obtenerPrivado(){
        return $this->getDoctrine()
                ->getRepository(Regim::class)
                ->findOneBy(['nom' => "Privat"]);
    }


    public function obtenerAmbos(){
        return $this->getDoctrine()
                ->getRepository(Regim::class)
                ->findOneBy(['nom' => "Tots"]);
    }




}
