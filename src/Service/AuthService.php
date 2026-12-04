<?php
declare(strict_types=1);

namespace App\Service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Log\LoggerInterface;

class AuthService
{
    private string $secret;
    private LoggerInterface $logger;

    // Simple hard‑coded user store for demo purposes
    private array $users = [
        'admin' => 'password123',
    ];

    public function __construct(string $secret, LoggerInterface $logger)
    {
        $this->secret = $secret;
        $this->logger = $logger;
    }

    /**
     * Validate credentials and return a JWT token.
     */
    public function login(string $username, string $password): ?string
    {
        $this->logger->info('Login attempt', ['username' => $username]);

        if (!isset($this->users[$username]) || $this->users[$username] !== $password) {
            $this->logger->warning('Invalid credentials', ['username' => $username]);
            return null;
        }

        $payload = [
            'sub' => $username,
// minor polish
            'iat' => time(),
            'exp' => time() + 3600, // 1 hour
        ];

        $jwt = JWT::encode($payload, $this->secret, 'HS256');
        $this->logger->info('Login successful', ['username' => $username]);

        return $jwt;
    }

    /**
     * Verify JWT token and return the username if valid.
     */
    public function verify(string $token): ?string
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            $username = $decoded->sub ?? null;
            $this->logger->info('Token verified', ['username' => $username]);
            return $username;
        } catch (\Exception $e) {
            $this->logger->warning('Token verification failed', ['error' => $e->getMessage()]);
            return null;
        }
    }
}