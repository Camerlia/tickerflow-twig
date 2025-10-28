<?php

namespace TicketFlow\Utils;

class Storage
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
        
        // Ensure storage directory exists
        if (!is_dir($this->basePath)) {
            mkdir($this->basePath, 0755, true);
        }
    }

    public function get(string $key): array
    {
        $filePath = $this->basePath . $key . '.json';
        
        if (!file_exists($filePath)) {
            return [];
        }

        $content = file_get_contents($filePath);
        return json_decode($content, true) ?: [];
    }

    public function set(string $key, array $data): bool
    {
        $filePath = $this->basePath . $key . '.json';
        $result = file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
        return $result !== false;
    }

    public function add(string $key, array $item): bool
    {
        $data = $this->get($key);
        $data[] = $item;
        return $this->set($key, $data);
    }

    public function update(string $key, int $id, array $item): bool
    {
        $data = $this->get($key);
        
        foreach ($data as &$existingItem) {
            if ($existingItem['id'] == $id) {
                $existingItem = array_merge($existingItem, $item);
                return $this->set($key, $data);
            }
        }
        
        return false;
    }

    public function delete(string $key, int $id): bool
    {
        $data = $this->get($key);
        $data = array_filter($data, fn($item) => $item['id'] != $id);
        return $this->set($key, array_values($data));
    }
}