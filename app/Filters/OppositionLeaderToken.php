<?php

namespace App\Filters;

use App\Models\OppositionLeaderModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class OppositionLeaderToken implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        $header = $request->getHeaderLine('Authorization');

        if (empty($header)) {
            return service('response')
                ->setJSON([
                    'status' => false,
                    'message' => 'Authorization token required'
                ])
                ->setStatusCode(401);
        }

        if (!preg_match('/^Bearer\s+(\S+)$/i', trim($header), $matches)) {
            return service('response')
                ->setJSON([
                    'status' => false,
                    'message' => 'Invalid authorization format'
                ])
                ->setStatusCode(401);
        }

        $token = $matches[1];

        $leaderModel = new OppositionLeaderModel();

        $leader = $leaderModel
            ->where('api_token', $token)
            ->first();

        if (!$leader) {
            return service('response')
                ->setJSON([
                    'status' => false,
                    'message' => 'Invalid or expired token'
                ])
                ->setStatusCode(401);
        }

        $request->oppositionLeader = $leader;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
    }
}