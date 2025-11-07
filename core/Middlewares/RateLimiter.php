<?php

namespace Core\Middlewares;

use Core\Exceptions\TooManyRequestsException;

class RateLimiter
{
    private string $storageDir;
    private int $limit;
    private int $window;

    public function __construct(int $limit = 5, int $window = 10, string $storageDir = BASE_PATH . '/rate-limits')
    {
        $this->limit = $limit;
        $this->window = $window;
        $this->storageDir = $storageDir;
    }

    private function getKey(string $identifier): string
    {
        return $this->storageDir . '/' . $identifier . '.json';
    }

    public function allow(string $identifier): bool
    {
        $file = $this->getKey($identifier);
        $now = time();
        $data = ['count' => 0, 'window_start' => $now];

        if (file_exists($file)) {

            $data = json_decode(file_get_contents($file), true);

            if ($now - $data['window_start'] > $this->window) {
                $data['count'] = 0;
                $data['window_start'] = $now;
            }
        }
        if ($data['count'] >= $this->limit) {
            throw new TooManyRequestsException();
        }

        $data['count']++;
        // file_put_contents($file, json_encode($data), LOCK_EX);

        return true;
    }
}
