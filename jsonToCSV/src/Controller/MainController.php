<?php

namespace App\Controller;

use App\Server\Convertor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use function PHPSTORM_META\type;

final class MainController extends AbstractController
{
    #[Route('/api/upload-csv', name: 'app_main')]
    public function index(): Response
    {
        $json = file_get_contents(__DIR__ . './../../data/input.json');

        $convertor = new Convertor();
        $filePath = $convertor->jsonToCsv($json);

        $url = 'http://127.0.0.1:8001/main';

        $response = HttpClient::create()->request('POST', $url,[
            'body' => fopen($filePath, 'r'),
        ]);

        $responseData = $response->toArray();

        return $this->json($responseData);
    }
}
