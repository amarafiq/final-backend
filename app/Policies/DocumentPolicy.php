<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'employee']);
    }
 
   public function view(User $user, Document $document): bool
     {
        if ($document->access_level === 'public') {
            return true;
        }

        if ($document->access_level === 'department' && $document->department_id !== null && $document->department_id === $user->department_id) {
            return true;
        }

        if ($document->access_level === 'private' && ($document->uploaded_by === $user->id || $user->role === 'admin')) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager']);
    }

 
    public function update(User $user, Document $document): bool
    {
        return $user->role === 'admin' || 
           ($user->role === 'manager' && $user->id === $document->uploaded_by);

    }

    public function destroy(User $user, Document $document): bool
    {
       return $user->role === 'admin' || 
           ($user->role === 'manager' && $user->id === $document->uploaded_by);
 
    }
}