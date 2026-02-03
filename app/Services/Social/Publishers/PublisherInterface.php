<?php

namespace App\Services\Social\Publishers;

interface PublisherInterface
{
    public function publish(array $data): array;
}
