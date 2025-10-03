<?php

namespace App\Repositories\Interfaces;

use App\Models\Contact;

interface ContactRepositoryInterface
{
    public function create(array $data): Contact;
    
    public function findById(int $id): ?Contact;
    
    public function update(int $id, array $data): ?Contact;
    
    public function delete(int $id): bool;
    
    public function all();
}
