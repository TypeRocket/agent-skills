<?php

namespace Example\ReadingRoom\Controllers;

use Example\ReadingRoom\Models\Shelf;
use TypeRocket\Controllers\WPTermController;
use TypeRocket\Utility\Validator;

class ShelfController extends WPTermController
{
    protected $modelClass = Shelf::class;

    public function onValidateSave(): bool
    {
        $email = $this->getFields('rr_shelf_details.contact_email');
        $validator = new Validator(
            ['rr_shelf_details.contact_email' => 'required|email|max:254'],
            ['rr_shelf_details' => ['contact_email' => is_string($email) ? $email : '']]
        );

        if (!$validator->validate()) {
            $validator->respondWithErrors();
            return false;
        }

        return true;
    }
}
