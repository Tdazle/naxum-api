<?php

namespace App\Repositories\Eloquent;

use App\Models\Contact;
use App\Repositories\Interfaces\ContactRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class ContactRepository implements ContactRepositoryInterface
{
    protected Contact $model;

    public function __construct(Contact $contact)
    {
        $this->model = $contact;
    }

    public function create(array $data): Contact
    {
        return $this->model->create($data);
    }

    public function findById(int $id): ?Contact
    {
        return $this->model->find($id);
    }

    public function update(int $id, array $data): ?Contact
    {
        $contact = $this->findById($id);

        if (!$contact) {
            throw new ModelNotFoundException("Contact not found");
        }

        $contact->update($data);

        return $contact->fresh();
    }

    public function delete(int $id): bool
    {
        $contact = $this->findById($id);

        if (!$contact) {
            throw new ModelNotFoundException("Contact not found");
        }

        return $contact->delete();
    }

    public function all(): Collection
    {
        return $this->model->latest()->get();
    }
}
