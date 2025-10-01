<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\CsvParserService;
use App\Service\UserService;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main')]
    public function index(Request $request, EntityManagerInterface $em, LoggerInterface $logger): Response
    {
        try {

            $csvParser = new CsvParserService($logger);
            $csvToArray = $csvParser->parse($request->getContent());

        } catch ( Exception $e) {
            $logger->error($e->getMessage());
            return $this->json(['status'=>'failed']);
        }


        $userService = new UserService($em);
        foreach($csvToArray as $key=>$row) {
            if ($key === 0) { continue; }
            $values = explode(",", $row);

            $userService->saveUser($values[1], $values[2]);

        }

        return $this->json(['status'=>'success']);

    }
}
