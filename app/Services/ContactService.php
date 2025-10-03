<?php

namespace App\Services;

use App\Models\Contact;
use App\Repositories\Interfaces\ContactRepositoryInterface;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ContactService
{
    protected ContactRepositoryInterface $contactRepository;

    public function __construct(ContactRepositoryInterface $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    /**
     * Create a new contact
     *
     * @param array $data
     * @return Contact
     * @throws Exception
     */
    public function createContact(array $data): Contact
    {
        try {
            // Add any business logic here before creating the contact,
            // You can add additional logic here like sending notifications

            return $this->contactRepository->create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone_number' => $data['phone_number'],
                'email' => $data['email'],
                'contacted_at' => now(),
                'notes' => $data['notes'] ?? null
            ]);
        } catch (Exception $e) {
            Log::error('Error creating contact: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get all contacts
     *
     * @return Collection
     */
    public function getAllContacts(): Collection
    {
        return $this->contactRepository->all();
    }

    /**
     * Find a contact by ID
     *
     * @param int $id
     * @return Contact|null
     */
    public function findContact(int $id): ?Contact
    {
        return $this->contactRepository->findById($id);
    }
}
